<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use App\Models\ServiceImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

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

        $path = $validated['image']->store($config['disk_folder'], $this->mediaDisk());

        return response()->json([
            'url' => route('storage.serve', $path),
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
            'images' => ['required', 'array', 'max:' . $config['max_files']],
            'images.*.path' => ['required', 'string'],
            'images.*.original_name' => ['nullable', 'string'],
            'images.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($model, $validated) {
            $sortOrder = 0;
            foreach ($validated['images'] as $imageData) {
                $model::create([
                    'path' => $imageData['path'],
                    'original_name' => $imageData['original_name'] ?? basename($imageData['path']),
                    'sort_order' => $imageData['sort_order'] ?? $sortOrder++,
                ]);
            }
        });

        return back()->with('status', 'Imágenes guardadas correctamente.');
    }

    public function reorder(Request $request, string $type): JsonResponse
    {
        $this->validateType($type);
        $config = $this->types[$type];
        $model = $config['model'];

        $validated = $request->validate([
            'ordered_ids' => ['required', 'array'],
            'ordered_ids.*' => ['integer', 'exists:' . $model::getTable() . ',id'],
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

        if (! $model::where('path', $path)->exists()) {
            Storage::disk($this->mediaDisk())->delete($path);
        }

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
            if (! $model::where('path', $path)->exists()) {
                Storage::disk($this->mediaDisk())->delete($path);
            }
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
        $active = $this->mediaDisk();
        $fallback = $active === 's3' ? 'public' : 's3';

        foreach ([$active, $fallback] as $diskName) {
            $disk = Storage::disk($diskName);
            if ($disk->exists($path)) {
                $response = $disk->response($path);
                $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable');

                return $response;
            }
        }

        abort(404);
    }

    /**
     * Disco de medios activo: 's3' si MEDIA_DRIVER=s3, si no 'public' (local).
     */
    private function mediaDisk(): string
    {
        return env('MEDIA_DRIVER', 'public') === 's3' ? 's3' : 'public';
    }
}