<?php

namespace App\Livewire\Jobs;

use App\Models\Work;
use App\Models\WorkImage;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class ManageJobs extends Component
{
    public string $search = '';

    public string $tipo = '';

    public function delete(Work $work): void
    {
        $paths = $work->images()->pluck('path')->all();

        $work->delete();

        foreach ($paths as $path) {
            if (! WorkImage::where('path', $path)->exists()) {
                Storage::disk('public')->delete($path);
            }
        }

        session()->flash('status', 'Trabajo eliminado correctamente.');
    }

    public function render()
    {
        $works = Work::query()
            ->with('images')
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('titulo', 'like', "%{$this->search}%")
                        ->orWhere('descripcion', 'like', "%{$this->search}%");
                });
            })
            ->when($this->tipo !== '', function ($query) {
                $query->where('tipo', $this->tipo);
            })
            ->latest()
            ->paginate(12);

        return view('livewire.jobs.manage-jobs', ['jobs' => $works]);
    }
}
