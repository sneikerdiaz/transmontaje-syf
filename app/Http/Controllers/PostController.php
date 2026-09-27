<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostImage;
use App\Models\SiteContent;
use HTMLPurifier;
use HTMLPurifier_Config;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PostController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Post::class);

        $posts = Post::query()
            ->with(['user', 'images'])
            ->latest()
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function create(): View
    {
        $this->authorize('create', Post::class);

        return view('posts.create');
    }

    public function edit(Post $post): View
    {
        $this->authorize('update', $post);

        $post->load(['images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')]);

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'keep_image_ids' => ['nullable', 'array'],
            'keep_image_ids.*' => ['integer'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'max:5120'],
        ]);

        $post->load(['images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')]);

        $movedEditorPaths = [];
        $storedGalleryPaths = [];

        try {
            DB::transaction(function () use ($post, $request, $validated, &$movedEditorPaths, &$storedGalleryPaths) {
                [$contentWithFinalUrls] = $this->moveTiptapTemporaryImages(
                    $validated['content'],
                    $movedEditorPaths,
                );

                $sanitizedContent = $this->sanitizeRichText($contentWithFinalUrls);

                if ($this->isEmptyRichText($sanitizedContent)) {
                    throw ValidationException::withMessages([
                        'content' => 'Escribe contenido en la publicacion antes de guardar.',
                    ]);
                }

                $embeddedImagePaths = $this->extractEmbeddedStoragePaths($sanitizedContent);
                $embeddedPathIndex = array_fill_keys($embeddedImagePaths, true);

                /** @var Collection<int, PostImage> $existingImages */
                $existingImages = $post->images;

                $existingImageIds = $existingImages->pluck('id')->all();
                $requestedKeepIds = array_map('intval', $validated['keep_image_ids'] ?? []);
                $filteredKeepIds = array_values(array_intersect($requestedKeepIds, $existingImageIds));
                $keepIdIndex = array_fill_keys($filteredKeepIds, true);

                $keptExistingImages = $existingImages
                    ->filter(fn (PostImage $image): bool => isset($keepIdIndex[$image->id]) || isset($embeddedPathIndex[$image->path]))
                    ->values();

                $keptExistingByPath = [];

                foreach ($keptExistingImages as $image) {
                    $keptExistingByPath[$image->path] ??= [];
                    $keptExistingByPath[$image->path][] = $image;
                }

                $assignedExistingIds = [];
                $imageSequence = [];

                foreach ($embeddedImagePaths as $path) {
                    $existingImage = null;

                    if (isset($keptExistingByPath[$path]) && $keptExistingByPath[$path] !== []) {
                        $existingImage = array_shift($keptExistingByPath[$path]);
                    }

                    if ($existingImage instanceof PostImage) {
                        $assignedExistingIds[$existingImage->id] = true;
                        $imageSequence[] = [
                            'existing' => $existingImage,
                            'path' => $existingImage->path,
                            'original_name' => $existingImage->original_name ?: basename($existingImage->path),
                            'is_embedded' => true,
                        ];

                        continue;
                    }

                    if (! Storage::disk('public')->exists($path)) {
                        continue;
                    }

                    $imageSequence[] = [
                        'existing' => null,
                        'path' => $path,
                        'original_name' => basename($path),
                        'is_embedded' => true,
                    ];
                }

                foreach ($keptExistingImages as $image) {
                    if (isset($assignedExistingIds[$image->id])) {
                        continue;
                    }

                    $assignedExistingIds[$image->id] = true;
                    $imageSequence[] = [
                        'existing' => $image,
                        'path' => $image->path,
                        'original_name' => $image->original_name ?: basename($image->path),
                        'is_embedded' => isset($embeddedPathIndex[$image->path]),
                    ];
                }

                foreach ($request->file('images', []) as $image) {
                    $path = $image->store('posts', 'public');
                    $storedGalleryPaths[] = $path;

                    $imageSequence[] = [
                        'existing' => null,
                        'path' => $path,
                        'original_name' => $image->getClientOriginalName(),
                        'is_embedded' => isset($embeddedPathIndex[$path]),
                    ];
                }

                $finalSequence = [];
                $finalPathIndex = [];
                $existingIdsUsedInFinal = [];

                foreach ($imageSequence as $item) {
                    if (isset($finalPathIndex[$item['path']])) {
                        continue;
                    }

                    $finalPathIndex[$item['path']] = true;
                    $finalSequence[] = $item;

                    if ($item['existing'] instanceof PostImage) {
                        $existingIdsUsedInFinal[$item['existing']->id] = true;
                    }
                }

                $imagesToDelete = $existingImages
                    ->filter(fn (PostImage $image): bool => ! isset($existingIdsUsedInFinal[$image->id]))
                    ->values();

                $sortOrder = 0;

                foreach ($finalSequence as $item) {
                    if ($item['existing'] instanceof PostImage) {
                        $existingImage = $item['existing'];
                        $expectedOriginalName = (string) ($item['original_name'] ?: basename($item['path']));
                        $expectedEmbedded = (bool) $item['is_embedded'];

                        if (
                            $existingImage->sort_order !== $sortOrder
                            || (bool) $existingImage->is_embedded !== $expectedEmbedded
                            || (string) ($existingImage->original_name ?? '') !== $expectedOriginalName
                        ) {
                            $existingImage->update([
                                'sort_order' => $sortOrder,
                                'is_embedded' => $expectedEmbedded,
                                'original_name' => $expectedOriginalName,
                            ]);
                        }
                    } else {
                        $post->images()->create([
                            'path' => $item['path'],
                            'original_name' => (string) ($item['original_name'] ?: basename($item['path'])),
                            'sort_order' => $sortOrder,
                            'is_embedded' => (bool) $item['is_embedded'],
                        ]);
                    }

                    $sortOrder++;
                }

                $pathsToDeleteAfterCommit = $this->deleteImagesAndCollectOrphanedPaths($imagesToDelete);

                if ($pathsToDeleteAfterCommit !== []) {
                    DB::afterCommit(fn () => Storage::disk('public')->delete($pathsToDeleteAfterCommit));
                }

                $orphanedMovedEditorPaths = array_values(array_diff($movedEditorPaths, array_keys($finalPathIndex)));

                if ($orphanedMovedEditorPaths !== []) {
                    DB::afterCommit(fn () => Storage::disk('public')->delete($orphanedMovedEditorPaths));
                }

                $post->update([
                    'title' => $validated['title'],
                    'content' => $sanitizedContent,
                ]);
            });
        } catch (ValidationException $exception) {
            $this->cleanupStoredPublicFiles(array_merge($movedEditorPaths, $storedGalleryPaths));

            throw $exception;
        } catch (Throwable $exception) {
            $this->cleanupStoredPublicFiles(array_merge($movedEditorPaths, $storedGalleryPaths));

            throw $exception;
        }

        return redirect()
            ->route('posts.show', $post)
            ->with('status', 'Publicacion actualizada correctamente.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $post->load(['images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')]);

        DB::transaction(function () use ($post) {
            $pathsToDeleteAfterCommit = $this->deleteImagesAndCollectOrphanedPaths($post->images);

            $post->delete();

            if ($pathsToDeleteAfterCommit !== []) {
                DB::afterCommit(fn () => Storage::disk('public')->delete($pathsToDeleteAfterCommit));
            }
        });

        return redirect()
            ->route('posts.index')
            ->with('status', 'Publicacion eliminada correctamente.');
    }

    public function show(Post $post): View
    {
        $this->authorize('view', $post);

        $post->load(['user', 'galleryImages']);

        return view('posts.show', compact('post'));
    }

    public function publicShow(Post $post): View
    {
        $post->load(['user', 'galleryImages']);

        $layoutData = $this->publicLayoutData();

        return view('posts.public-show', array_merge($layoutData, compact('post')));
    }

    public function publicSearch(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $query = trim((string) preg_replace('/\s+/u', ' ', $query));

        $posts = null;
        $totalMatches = 0;
        $isAmbiguous = $query !== '' && mb_strlen($query) <= 2;
        $isTooBroad = false;

        if ($query !== '') {
            $searchQuery = Post::query()
                ->with([
                    'user',
                    'images' => fn ($imageQuery) => $imageQuery->orderBy('sort_order')->orderBy('id'),
                ])
                ->where(function ($builder) use ($query) {
                    $builder
                        ->where('title', 'like', "%{$query}%")
                        ->orWhere('content', 'like', "%{$query}%");
                })
                ->latest();

            $totalMatches = (clone $searchQuery)->count();
            $isTooBroad = $totalMatches > 100;

            if (! $isAmbiguous && ! $isTooBroad) {
                $posts = $searchQuery->paginate(12)->withQueryString();

                $posts->getCollection()->transform(function (Post $post) use ($query) {
                    $post->setAttribute('search_cover_url', $this->resolveCoverImageForSearch($post));
                    $post->setAttribute('search_excerpt', $this->buildSearchExcerpt($post->contenido, $query));

                    return $post;
                });
            }
        }

        $layoutData = $this->publicLayoutData();

        return view('posts.search', array_merge($layoutData, [
            'query' => $query,
            'posts' => $posts,
            'totalMatches' => $totalMatches,
            'isAmbiguous' => $isAmbiguous,
            'isTooBroad' => $isTooBroad,
        ]));
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $this->authorize('create', Post::class);

        $validated = $request->validate([
            'image' => ['required', 'image', 'max:5120'],
        ]);

        // Las imagenes de TipTap se reciben primero en temporal y se consolidan al guardar el post.
        $path = $validated['image']->store('tmp/posts-editor', 'public');
        $publicPath = Storage::disk('public')->url($path);

        return response()->json([
            'url' => $publicPath,
        ]);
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
     * @param  Collection<int, PostImage>  $images
     * @return array<int, string>
     */
    private function deleteImagesAndCollectOrphanedPaths(Collection $images): array
    {
        if ($images->isEmpty()) {
            return [];
        }

        $imageIds = $images->pluck('id')->all();
        $candidatePaths = $images
            ->pluck('path')
            ->filter(fn ($path): bool => is_string($path) && $path !== '')
            ->unique()
            ->values()
            ->all();

        PostImage::query()->whereIn('id', $imageIds)->delete();

        $orphanedPaths = [];

        foreach ($candidatePaths as $path) {
            if (! PostImage::query()->where('path', $path)->exists()) {
                $orphanedPaths[] = $path;
            }
        }

        return $orphanedPaths;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function cleanupStoredPublicFiles(array $paths): void
    {
        $uniquePaths = array_values(array_unique(array_filter($paths, fn ($path): bool => is_string($path) && $path !== '')));

        if ($uniquePaths === []) {
            return;
        }

        Storage::disk('public')->delete($uniquePaths);
    }

    private function resolveCoverImageForSearch(Post $post): string
    {
        $coverImage = $post->images->first();

        if ($coverImage) {
            return asset('storage/'.$coverImage->path);
        }

        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $post->contenido, $matches) === 1) {
            return $matches[1];
        }

        return 'https://dummyimage.com/1200x800/e2e8f0/1e293b.png&text=%3F';
    }

    private function buildSearchExcerpt(string $html, string $query): string
    {
        $plainText = trim((string) preg_replace('/\s+/u', ' ', strip_tags($html)));

        if ($plainText === '') {
            return '';
        }

        $position = mb_stripos($plainText, $query, 0, 'UTF-8');

        if ($position === false) {
            return Str::limit($plainText, 170);
        }

        $snippet = mb_substr($plainText, $position, 170, 'UTF-8');

        if (mb_strlen($plainText, 'UTF-8') > ($position + 170)) {
            $snippet .= '...';
        }

        return $snippet;
    }

    /**
     * @return array{recentPosts: \Illuminate\Support\Collection<int, Post>, siteContent: array<string, mixed>}
     */
    private function publicLayoutData(): array
    {
        $recentPosts = Post::query()
            ->with([
                'images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
            ])
            ->latest()
            ->take(3)
            ->get();

        $siteContent = SiteContent::defaults();

        if (Schema::hasTable('site_contents')) {
            $content = SiteContent::query()->first();

            if ($content) {
                $siteContent = array_merge($siteContent, $content->only(array_keys($siteContent)));
            }
        }

        return [
            'recentPosts' => $recentPosts,
            'siteContent' => $siteContent,
        ];
    }
}
