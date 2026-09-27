<?php

namespace App\Livewire\Posts;

use App\Models\Post;
use HTMLPurifier;
use HTMLPurifier_Config;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Throwable;

class CreatePost extends Component
{
    use WithFileUploads;

    public string $title = '';

    public string $content = '<p></p>';

    /**
     * @var array<int, TemporaryUploadedFile>
     */
    public array $images = [];

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'max:5120'],
        ];
    }

    public function save(): void
    {
        Gate::authorize('create', Post::class);

        $validated = $this->validate();

        $movedEditorPaths = [];
        $storedDropzonePaths = [];

        try {
            $post = DB::transaction(function () use ($validated, &$movedEditorPaths, &$storedDropzonePaths) {
                // 1) Crear el post primero para obtener un ID real y evitar borradores previos.
                $post = Post::create([
                    'user_id' => Auth::id(),
                    'title' => $validated['title'],
                    'content' => '<p></p>',
                ]);

                // 2) Mover imágenes temporales del editor y reescribir src al destino final.
                [$contentWithFinalUrls] = $this->moveTiptapTemporaryImages(
                    $validated['content'],
                    $movedEditorPaths,
                );

                // 3) Sanear y validar contenido final antes del update definitivo.
                $sanitizedContent = $this->sanitizeRichText($contentWithFinalUrls);

                if ($this->isEmptyRichText($sanitizedContent)) {
                    throw ValidationException::withMessages([
                        'content' => 'Escribe contenido en la publicacion antes de guardar.',
                    ]);
                }

                $post->update([
                    'content' => $sanitizedContent,
                ]);

                // 4) Extraer rutas embebidas del HTML final y persistir metadata de imágenes.
                $embeddedImagePaths = $this->extractEmbeddedStoragePaths($sanitizedContent);
                $embeddedPathIndex = array_fill_keys($embeddedImagePaths, true);

                $editorImageRows = $this->buildEditorImageRowsFromPaths($embeddedImagePaths, $embeddedPathIndex);
                $editorPathsInContent = array_column($editorImageRows, 'path');

                // Si alguna imagen movida quedó fuera del HTML final saneado, se limpia.
                $orphanedEditorPaths = array_values(array_diff($movedEditorPaths, $editorPathsInContent));

                if ($orphanedEditorPaths !== []) {
                    Storage::disk('public')->delete($orphanedEditorPaths);
                    $movedEditorPaths = array_values(array_diff($movedEditorPaths, $orphanedEditorPaths));
                }

                // 5) Procesar imágenes del dropzone y agregarlas a la misma tabla post_images.
                $dropzoneImageRows = $this->storeDropzoneImageRows(
                    count($editorImageRows),
                    $embeddedPathIndex,
                    $storedDropzonePaths,
                );

                $imageRows = array_merge($editorImageRows, $dropzoneImageRows);

                if ($imageRows !== []) {
                    $post->images()->createMany($imageRows);
                }

                return $post;
            });
        } catch (ValidationException $exception) {
            $this->cleanupStoredPublicFiles(array_merge($movedEditorPaths, $storedDropzonePaths));

            throw $exception;
        } catch (Throwable $exception) {
            $this->cleanupStoredPublicFiles(array_merge($movedEditorPaths, $storedDropzonePaths));

            throw $exception;
        }

        $this->reset(['title', 'images']);
        $this->content = '<p></p>';

        session()->flash('status', 'Publicacion creada correctamente.');

        $this->redirectRoute('posts.show', $post, navigate: true);
    }

    public function removeImage(int $index): void
    {
        if (! isset($this->images[$index])) {
            return;
        }

        unset($this->images[$index]);
        $this->images = array_values($this->images);
    }

    private function isEmptyRichText(string $html): bool
    {
        $withoutTags = strip_tags($html);
        $withoutNbsp = preg_replace('/\x{00A0}|&nbsp;/u', ' ', $withoutTags ?? '');

        return trim((string) $withoutNbsp) === '';
    }

    private function sanitizeRichText(string $html): string
    {
        $cachePath = storage_path('app/purifier');
        File::ensureDirectoryExists($cachePath);

        $config = HTMLPurifier_Config::createDefault();
        $config->set('Core.Encoding', 'UTF-8');
        $config->set('Cache.SerializerPath', $cachePath);
        $config->set('HTML.Allowed', implode(',', [
            'p',
            'h2',
            'h3',
            'strong',
            'em',
            'ul',
            'ol',
            'li',
            'blockquote',
            'br',
            'a[href|title|target|rel]',
            'img[src|alt|title|width|height]',
        ]));
        $config->set('Attr.AllowedFrameTargets', ['_blank']);
        $config->set('URI.AllowedSchemes', [
            'http' => true,
            'https' => true,
            'mailto' => true,
        ]);
        $config->set('HTML.Nofollow', true);

        return (new HTMLPurifier($config))->purify($html);
    }

    /**
     * @param  array<int, string>  $movedEditorPaths
     * @return array{0: string}
     */
    private function moveTiptapTemporaryImages(string $html, array &$movedEditorPaths): array
    {
        $sources = $this->extractImageSources($html);

        if ($sources === []) {
            return [$html];
        }

        $replacements = [];

        foreach ($sources as $source) {
            if (isset($replacements[$source])) {
                continue;
            }

            $relativePath = $this->storageRelativePathFromUrl($source);

            if (! $relativePath || ! Str::startsWith($relativePath, 'tmp/posts-editor/')) {
                continue;
            }

            if (! Storage::disk('public')->exists($relativePath)) {
                continue;
            }

            $extension = pathinfo($relativePath, PATHINFO_EXTENSION) ?: 'jpg';
            $finalPath = 'posts/'.Str::ulid().'.'.$extension;

            Storage::disk('public')->move($relativePath, $finalPath);

            $movedEditorPaths[] = $finalPath;
            $replacements[$source] = url(Storage::disk('public')->url($finalPath));
        }

        if ($replacements === []) {
            return [$html];
        }

        return [str_replace(array_keys($replacements), array_values($replacements), $html)];
    }

    /**
     * @param  array<int, string>  $embeddedImagePaths
     * @param  array<string, bool>  $embeddedPathIndex
     * @return array<int, array{path: string, original_name: string, sort_order: int, is_embedded: bool}>
     */
    private function buildEditorImageRowsFromPaths(array $embeddedImagePaths, array $embeddedPathIndex): array
    {
        $rows = [];
        $sortOrder = 0;

        foreach ($embeddedImagePaths as $path) {
            $rows[] = [
                'path' => $path,
                'original_name' => basename($path),
                'sort_order' => $sortOrder,
                'is_embedded' => isset($embeddedPathIndex[$path]),
            ];

            $sortOrder++;
        }

        return $rows;
    }

    /**
     * @param  array<string, bool>  $embeddedPathIndex
     * @param  array<int, string>  $storedDropzonePaths
     * @return array<int, array{path: string, original_name: string, sort_order: int, is_embedded: bool}>
     */
    private function storeDropzoneImageRows(int $startSortOrder, array $embeddedPathIndex, array &$storedDropzonePaths): array
    {
        $rows = [];
        $sortOrder = $startSortOrder;

        foreach ($this->images as $image) {
            $path = $image->store('posts', 'public');
            $storedDropzonePaths[] = $path;

            $rows[] = [
                'path' => $path,
                'original_name' => $image->getClientOriginalName(),
                'sort_order' => $sortOrder,
                'is_embedded' => isset($embeddedPathIndex[$path]),
            ];

            $sortOrder++;
        }

        return $rows;
    }

    /**
     * @return array<int, string>
     */
    private function extractEmbeddedStoragePaths(string $html): array
    {
        $paths = [];
        $pathIndex = [];

        foreach ($this->extractImageSources($html) as $source) {
            $relativePath = $this->storageRelativePathFromUrl($source);

            if (! $relativePath || ! Str::startsWith($relativePath, 'posts/')) {
                continue;
            }

            if (isset($pathIndex[$relativePath])) {
                continue;
            }

            $pathIndex[$relativePath] = true;
            $paths[] = $relativePath;
        }

        return $paths;
    }

    /**
     * @return array<int, string>
     */
    private function extractImageSources(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }

        $previousState = libxml_use_internal_errors(true);
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->loadHTML('<?xml encoding="UTF-8" ?>'.$html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        $sources = [];

        foreach ($dom->getElementsByTagName('img') as $imageNode) {
            $src = trim((string) $imageNode->getAttribute('src'));

            if ($src !== '') {
                $sources[] = $src;
            }
        }

        return $sources;
    }

    private function storageRelativePathFromUrl(string $source): ?string
    {
        $parsedPath = parse_url($source, PHP_URL_PATH);
        $path = is_string($parsedPath) ? $parsedPath : $source;
        $normalizedPath = '/'.ltrim($path, '/');

        if (! Str::startsWith($normalizedPath, '/storage/')) {
            return null;
        }

        $relativePath = Str::after($normalizedPath, '/storage/');

        return $relativePath !== '' ? $relativePath : null;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function cleanupStoredPublicFiles(array $paths): void
    {
        $uniquePaths = array_values(array_unique(array_filter($paths, fn ($path) => is_string($path) && $path !== '')));

        if ($uniquePaths === []) {
            return;
        }

        Storage::disk('public')->delete($uniquePaths);
    }

    public function render()
    {
        return view('livewire.posts.create-post');
    }
}
