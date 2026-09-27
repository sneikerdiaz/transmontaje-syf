<?php

namespace App\Livewire\Vehicles;

use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class ManageVehicles extends Component
{
    public string $search = '';

    public function delete(Vehicle $vehicle): void
    {
        $paths = $vehicle->images()->pluck('path')->all();

        $vehicle->delete();

        foreach ($paths as $path) {
            if (! VehicleImage::where('path', $path)->exists()) {
                Storage::disk('public')->delete($path);
            }
        }

        session()->flash('status', 'Vehículo eliminado correctamente.');
    }

    public function render()
    {
        $vehicles = Vehicle::query()
            ->with('images')
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('marca', 'like', "%{$this->search}%")
                        ->orWhere('modelo', 'like', "%{$this->search}%");
                });
            })
            ->latest()
            ->paginate(12);

        return view('livewire.vehicles.manage-vehicles', ['vehicles' => $vehicles]);
    }
}