<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use App\Models\ServiceImage;
use App\Services\MediaStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class MediaController extends Controller
{
    protected array $types = [
        'galeria' => [
            'model' => GalleryImage::class,
            'disk_folder' => 'galeria',
            'route_prefix' => 'media.gallery',
            'max_files' => 50,
        ],
        'servicios' => [
            'model' => ServiceImage::class,
            'disk_folder' => 'servicios',
            'route_prefix' => 'media.services',
            'max_files' => 30,
        ],
    ];

    public function __construct(private readonly MediaStorage $media) {}

    public function index(string $type): View
    {
        $this->validateType($type);
        $config = $this->types[$type];
        $model = $config['model'];

        $images = $model::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('media.index', [
            'type' => $type,
            'images' => $images,
            'config' => $config,
        ]);
    }

    public function upload(Request $request, string $type): JsonResponse
    {
        $this->validateType($type);
        $config = $this->types[$type];

        $validated = $request->validate([
            'image' => ['required', 'image', 'max:10240'],
        ]);

        $path = $this->media->store($validated['image'], $config['disk_folder']);

        return response()->json([
            'url' => $this->media->url($path),
            'path' => $path,
            'original_name' => $validated['image']->getClientOriginalName(),
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $this->validateType($type);
        $config = $this->types[$type];
        $model = $config['model'];

        $validated = $request->validate([
            'images' => ['required', 'array', 'max:'.$config['max_files']],
            'images.*.file' => ['required', 'image', 'max:10240'],
            'images.*.original_name' => ['nullable', 'string', 'max:255'],
            'images.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use ($model, $config, $validated, &$storedPaths) {
                foreach ($validated['images'] as $imageData) {
                    $path = $this->media->store($imageData['file'], $config['disk_folder']);
                    $storedPaths[] = $path;

                    $model::create([
                        'path' => $path,
                        'original_name' => $imageData['original_name'] ?? $imageData['file']->getClientOriginalName(),
                        'sort_order' => $imageData['sort_order'] ?? 0,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                $this->media->deleteIfUnreferenced($path);
            }

            throw $exception;
        }

        return back()->with('status', 'Imágenes guardadas correctamente.');
    }

    public function reorder(Request $request, string $type): JsonResponse
    {
        $this->validateType($type);
        $config = $this->types[$type];
        $model = $config['model'];

        $validated = $request->validate([
            'ordered_ids' => ['required', 'array'],
            'ordered_ids.*' => ['integer', 'exists:'.(new $model)->getTable().',id'],
        ]);

        DB::transaction(function () use ($model, $validated) {
            foreach ($validated['ordered_ids'] as $index => $id) {
                $model::where('id', $id)->update(['sort_order' => $index]);
            }
        });

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request, string $type, int $id): JsonResponse
    {
        $this->validateType($type);
        $config = $this->types[$type];
        $model = $config['model'];

        $image = $model::findOrFail($id);
        $path = $image->path;

        $image->delete();

        $this->media->deleteIfUnreferenced($path);

        return response()->json(['success' => true]);
    }

    public function destroyAll(Request $request, string $type): JsonResponse
    {
        $this->validateType($type);
        $config = $this->types[$type];
        $model = $config['model'];

        $paths = $model::pluck('path')->all();

        $model::query()->delete();

        foreach ($paths as $path) {
            $this->media->deleteIfUnreferenced($path);
        }

        return response()->json(['success' => true]);
    }

    private function validateType(string $type): void
    {
        if (! isset($this->types[$type])) {
            abort(404);
        }
    }

    /**
     * Sirve un archivo de medios desde el disco activo (s3 o public) según MEDIA_DRIVER,
     * con S3 a prioridad y local como respaldo para no romper archivos locales.
     */
    public function serve(string $path)
    {
        $active = $this->media->disk();
        $fallback = $active === 's3' ? 'public' : 's3';

        foreach (array_unique([$active, $fallback]) as $diskName) {
            $disk = Storage::disk($diskName);

            if ($disk->exists($path)) {
                $response = $disk->response($path);
                $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable');

                return $response;
            }
        }

        abort(404);
    }
}
