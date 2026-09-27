<?php

namespace App\Livewire\Jobs;

use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

trait JobForm
{
    use WithFileUploads;

    public string $titulo = '';

    public string $descripcion = '';

    public string $tipo = '';

    /**
     * @var array<int, TemporaryUploadedFile>
     */
    public array $images = [];

    protected function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:10000'],
            'tipo' => ['required', 'string', Rule::in(['reparacion', 'chapa_pintura'])],
            'images' => ['nullable', 'array', 'max:12'],
            'images.*' => ['image', 'max:5120'],
        ];
    }

    protected function validationMessages(): array
    {
        return [
            'titulo.required' => 'Indica el nombre del trabajo.',
            'descripcion.max' => 'La descripción es demasiado larga.',
            'tipo.required' => 'Selecciona el tipo de trabajo.',
            'tipo.in' => 'El tipo de trabajo seleccionado no es válido.',
            'images.max' => 'Máximo 12 imágenes por trabajo.',
            'images.*.max' => 'Cada imagen debe pesar menos de 5MB.',
        ];
    }
}
