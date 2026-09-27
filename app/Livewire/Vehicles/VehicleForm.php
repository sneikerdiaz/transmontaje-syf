<?php

namespace App\Livewire\Vehicles;

use Illuminate\Validation\Rule;
use Livewire\WithFileUploads;

trait VehicleForm
{
    use WithFileUploads;

    public string $marca = '';

    public string $modelo = '';

    public ?int $año = null;

    public string $color = '';

    public ?float $precio = null;

    public string $transmision = '';

    public string $motor = '';

    public string $detalles = '';

    /**
     * @var array<int, \Livewire\Features\SupportFileUploads\TemporaryUploadedFile>
     */
    public array $images = [];

    protected function rules(): array
    {
        return [
            'marca' => ['required', 'string', 'max:120'],
            'modelo' => ['required', 'string', 'max:120'],
            'año' => ['required', 'integer', 'between:1900,'.(now()->year + 1)],
            'color' => ['required', 'string', 'max:60'],
            'precio' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'transmision' => ['required', 'string', Rule::in(['manual', 'automatica', 'cvt', 'automatizada'])],
            'motor' => ['required', 'string', 'max:120'],
            'detalles' => ['nullable', 'string', 'max:10000'],
            'images' => ['nullable', 'array', 'max:12'],
            'images.*' => ['image', 'max:5120'],
        ];
    }

    protected function validationMessages(): array
    {
        return [
            'marca.required' => 'Indica la marca del vehículo.',
            'modelo.required' => 'Indica el modelo del vehículo.',
            'año.required' => 'Indica el año del vehículo.',
            'año.between' => 'El año debe estar entre 1900 y el año actual.',
            'color.required' => 'Indica el color del vehículo.',
            'precio.required' => 'Indica el precio del vehículo.',
            'precio.numeric' => 'El precio debe ser un número.',
            'transmision.required' => 'Selecciona el tipo de transmisión.',
            'transmision.in' => 'La transmisión seleccionada no es válida.',
            'motor.required' => 'Indica el motor del vehículo.',
            'images.max' => 'Máximo 12 imágenes por vehículo.',
            'images.*.max' => 'Cada imagen debe pesar menos de 5MB.',
        ];
    }
}