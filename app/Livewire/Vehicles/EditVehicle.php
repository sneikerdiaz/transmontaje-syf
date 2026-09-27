<?php

namespace App\Livewire\Vehicles;

use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Throwable;

class EditVehicle extends Component
{
    use VehicleForm;

    public Vehicle $vehicle;

    /**
     * @var array<int, int>
     */
    public array $keepImageIds = [];

    /**
     * Slots combinados (imágenes existentes y nuevas) en orden de visualización.
     *
     * @var array<int, array{type: string, id?: int, index?: int}>
     */
    public array $orderedImageSlots = [];

    public function mount(Vehicle $vehicle): void
    {
        $this->vehicle = $vehicle;
        $this->marca = (string) $vehicle->marca;
        $this->modelo = (string) $vehicle->modelo;
        $this->año = (int) $vehicle->año;
        $this->color = (string) $vehicle->color;
        $this->precio = (float) $vehicle->precio;
        $this->transmision = (string) $vehicle->transmision;
        $this->motor = (string) $vehicle->motor;
        $this->detalles = (string) ($vehicle->detalles ?? '');

        $this->keepImageIds = $vehicle->images()->pluck('id')->all();
        $this->rebuildSlots();
    }

    public function updatedImages(): void
    {
        $this->syncNewSlots();
    }

    /**
     * Reconstruye los slots de imágenes nuevas a partir de $this->images.
     * Conserva el orden y la portada ya elegida entre las existentes.
     */
    private function syncNewSlots(): void
    {
        $existing = array_values(array_filter(
            $this->orderedImageSlots,
            fn (array $slot) => $slot['type'] === 'existing'
        ));

        $slots = $existing;

        foreach (array_keys($this->images) as $index) {
            $slots[] = ['type' => 'new', 'index' => (int) $index];
        }

        $this->orderedImageSlots = $slots;
    }

    private function rebuildSlots(): void
    {
        $slots = [];

        foreach ($this->keepImageIds as $id) {
            $slots[] = ['type' => 'existing', 'id' => (int) $id];
        }

        foreach (array_keys($this->images) as $index) {
            $slots[] = ['type' => 'new', 'index' => (int) $index];
        }

        $this->orderedImageSlots = $slots;
    }

    public function save(): void
    {
        $validated = $this->validate();

        $storedPaths = [];

        try {
            DB::transaction(function () use ($validated, &$storedPaths) {
                $this->vehicle->update([
                    'marca' => trim($validated['marca']),
                    'modelo' => trim($validated['modelo']),
                    'año' => (int) $validated['año'],
                    'color' => trim($validated['color']),
                    'precio' => $validated['precio'],
                    'transmision' => $validated['transmision'],
                    'motor' => trim($validated['motor']),
                    'detalles' => trim($validated['detalles'] ?? ''),
                ]);

                $existing = $this->vehicle->images()->get();
                $keepIndex = array_fill_keys(array_map('intval', $this->keepImageIds), true);

                $imagesToDelete = $existing->filter(fn (VehicleImage $image) => ! isset($keepIndex[$image->id]));

                $orphanedPaths = [];
                foreach ($imagesToDelete as $image) {
                    $orphanedPaths[] = $image->path;
                    $image->delete();
                }

                $existingById = $existing->keyBy('id');
                $nextSort = 0;

                foreach ($this->orderedImageSlots as $slot) {
                    if ($slot['type'] === 'existing') {
                        $image = $existingById[$slot['id']] ?? null;
                        if ($image !== null) {
                            $image->update(['sort_order' => $nextSort]);
                            $nextSort++;
                        }

                        continue;
                    }

                    $uploaded = $this->images[$slot['index']] ?? null;
                    if ($uploaded === null) {
                        continue;
                    }

                    $path = $uploaded->store('venta-vehiculos', 'public');
                    $storedPaths[] = $path;

                    $this->vehicle->images()->create([
                        'path' => $path,
                        'original_name' => $uploaded->getClientOriginalName(),
                        'sort_order' => $nextSort++,
                    ]);
                }

                foreach ($orphanedPaths as $path) {
                    if (! VehicleImage::where('path', $path)->exists()) {
                        Storage::disk('public')->delete($path);
                    }
                }
            });
        } catch (ValidationException $exception) {
            $this->cleanupStoredFiles($storedPaths);

            throw $exception;
        } catch (Throwable $exception) {
            $this->cleanupStoredFiles($storedPaths);

            throw $exception;
        }

        session()->flash('status', 'Vehículo actualizado correctamente.');

        $this->redirectRoute('admin.vehicles.index', navigate: true);
    }

    public function removeImage(int $index): void
    {
        if (! isset($this->images[$index])) {
            return;
        }

        unset($this->images[$index]);

        $this->orderedImageSlots = array_values(array_filter(
            $this->orderedImageSlots,
            fn (array $slot) => $slot['type'] !== 'new' || $slot['index'] !== $index
        ));
    }

    public function removeExistingImage(int $imageId): void
    {
        $this->keepImageIds = array_values(array_diff($this->keepImageIds, [$imageId]));

        $this->orderedImageSlots = array_values(array_filter(
            $this->orderedImageSlots,
            fn (array $slot) => $slot['type'] !== 'existing' || $slot['id'] !== $imageId
        ));
    }

    public function setCover(int $slotIndex): void
    {
        if (! isset($this->orderedImageSlots[$slotIndex])) {
            return;
        }

        $slot = $this->orderedImageSlots[$slotIndex];
        unset($this->orderedImageSlots[$slotIndex]);

        $this->orderedImageSlots = array_values($this->orderedImageSlots);
        array_unshift($this->orderedImageSlots, $slot);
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
        return view('livewire.vehicles.edit-vehicle');
    }
}
