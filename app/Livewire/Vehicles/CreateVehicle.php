<?php

namespace App\Livewire\Vehicles;

use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Throwable;

class CreateVehicle extends Component
{
    use VehicleForm;

    public function save(): void
    {
        $validated = $this->validate();

        $storedPaths = [];

        try {
            $vehicle = DB::transaction(function () use ($validated, &$storedPaths) {
                $vehicle = Vehicle::create([
                    'marca' => trim($validated['marca']),
                    'modelo' => trim($validated['modelo']),
                    'año' => (int) $validated['año'],
                    'color' => trim($validated['color']),
                    'precio' => $validated['precio'],
                    'transmision' => $validated['transmision'],
                    'motor' => trim($validated['motor']),
                    'detalles' => trim($validated['detalles'] ?? ''),
                ]);

                $imageRows = [];

                foreach ($this->images as $image) {
                    $path = $image->store('venta-vehiculos', 'public');
                    $storedPaths[] = $path;

                    $imageRows[] = [
                        'path' => $path,
                        'original_name' => $image->getClientOriginalName(),
                        'sort_order' => count($imageRows),
                    ];
                }

                if ($imageRows !== []) {
                    $vehicle->images()->createMany($imageRows);
                }

                return $vehicle;
            });
        } catch (ValidationException $exception) {
            $this->cleanupStoredFiles($storedPaths);

            throw $exception;
        } catch (Throwable $exception) {
            $this->cleanupStoredFiles($storedPaths);

            throw $exception;
        }

        session()->flash('status', 'Vehículo guardado correctamente.');

        $this->redirectRoute('admin.vehicles.index', navigate: true);
    }

    public function removeImage(int $index): void
    {
        if (! isset($this->images[$index])) {
            return;
        }

        unset($this->images[$index]);
        $this->images = array_values($this->images);
    }

    public function setCover(int $index): void
    {
        if (! isset($this->images[$index])) {
            return;
        }

        $cover = $this->images[$index];
        unset($this->images[$index]);
        $this->images = array_values($this->images);
        array_unshift($this->images, $cover);
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function cleanupStoredFiles(array $paths): void
    {
        $unique = array_values(array_unique(array_filter($paths, fn ($p) => is_string($p) && $p !== '')));

        if ($unique !== []) {
            Storage::disk('public')->delete($unique);
        }
    }

    public function render()
    {
        return view('livewire.vehicles.create-vehicle');
    }
}
