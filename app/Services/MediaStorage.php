<?php

namespace App\Services;

use App\Models\GalleryImage;
use App\Models\PressNote;
use App\Models\ProjectImage;
use App\Models\ServiceImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Punto único de acceso al disco de medios.
 *
 * Centraliza el almacenamiento, la resolución de URLs y el borrado seguro de
 * archivos, de modo que el resto de la aplicación no dependa de env() ni de
 * rutas construidas a mano.
 */
class MediaStorage
{
    public function disk(): string
    {
        return (string) config('media.disk', 'public');
    }

    public function store(UploadedFile $file, string $folder = 'projects'): string
    {
        $mimeType = $file->getMimeType() ?: 'application/octet-stream';

        if (strtolower($file->getClientOriginalExtension()) === 'pdf') {
            $mimeType = 'application/pdf';
        }

        $options = [
            'disk' => $this->disk(),
            'ContentType' => $mimeType,
            'CacheControl' => (string) config('media.cache_control', 'public, max-age=31536000, immutable'),
        ];

        if ($mimeType === 'application/pdf') {
            $filename = preg_replace('/[\r\n"]/', '', $file->getClientOriginalName()) ?: 'documento.pdf';
            $options['ContentDisposition'] = 'inline; filename="'.$filename.'"';
        }

        $path = $file->store($folder, $options);

        if ($path === false) {
            throw new RuntimeException('No se pudo guardar el archivo en el disco de medios.');
        }

        return (string) $path;
    }

    /**
     * URL pública directa para media (S3/CDN). Se usa cuando el archivo debe
     * enlazarse desde un snapshot estático sin depender del backend Laravel.
     */
    public function publicUrl(string $path): string
    {
        $path = trim($path);

        if ($path === '') {
            return '';
        }

        if ($this->isExternal($path)) {
            return $path;
        }

        $base = trim((string) config('media.public_url'));

        if ($base !== '') {
            return rtrim($base, '/').'/'.ltrim($path, '/');
        }

        if ($this->disk() === 's3') {
            return Storage::disk('s3')->url($path);
        }

        return route('storage.serve', $path);
    }

    public function url(string $path): string
    {
        $path = trim($path);

        if ($path === '') {
            return '';
        }

        if ($this->isExternal($path)) {
            return $path;
        }

        return route('storage.serve', $path);
    }

    /**
     * Normaliza un valor heredado (URL completa o ruta) a una ruta relativa.
     * Las URLs externas que no pertenecen a /storage/ se conservan tal cual.
     */
    public function pathFromUrl(?string $value): string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return '';
        }

        if (! preg_match('#^https?://#i', $value)) {
            return ltrim($value, '/');
        }

        $urlPath = (string) (parse_url($value, PHP_URL_PATH) ?: '');

        if (preg_match('#/storage/(.+)$#', $urlPath, $matches) === 1) {
            return ltrim($matches[1], '/');
        }

        return $value;
    }

    public function isExternal(string $path): bool
    {
        return preg_match('#^https?://#i', trim($path)) === 1;
    }

    /**
     * Devuelve una respuesta de archivo desde el disco activo o su respaldo.
     */
    public function fileResponse(string $path, ?string $name = null, ?string $mimeType = null): Response
    {
        $active = $this->disk();
        $fallback = $active === 's3' ? 'public' : 's3';
        $headers = array_filter([
            'Content-Type' => $mimeType,
            'Cache-Control' => (string) config('media.cache_control', 'public, max-age=31536000, immutable'),
        ]);

        foreach (array_unique([$active, $fallback]) as $diskName) {
            $disk = Storage::disk($diskName);

            if ($disk->exists($path)) {
                return $disk->response($path, $name, $headers);
            }
        }

        abort(404);
    }

    /**
     * Elimina un archivo del disco activo (y del de respaldo) solo si ninguna
     * imagen de proyecto sigue apuntando a esa ruta. Nunca borra URLs externas.
     */
    public function deleteIfUnreferenced(string $path): void
    {
        $path = trim($path);

        if ($path === '' || $this->isExternal($path)) {
            return;
        }

        if (ProjectImage::query()->where('path', $path)->exists()) {
            return;
        }

        if (GalleryImage::query()->where('path', $path)->exists()) {
            return;
        }

        if (ServiceImage::query()->where('path', $path)->exists()) {
            return;
        }

        if (PressNote::query()->where('document_path', $path)->exists()) {
            return;
        }

        $active = $this->disk();
        $fallback = $active === 's3' ? 'public' : 's3';

        foreach (array_unique([$active, $fallback]) as $diskName) {
            $disk = Storage::disk($diskName);

            if ($disk->exists($path)) {
                $disk->delete($path);
            }
        }
    }
}
