<?php

namespace App\Livewire\Jobs;

use App\Models\Work;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Throwable;

class CreateJob extends Component
{
    use JobForm;

    public function save(): void
    {
        $validated = $this->validate();

        $storedPaths = [];

        try {
            $work = DB::transaction(function () use ($validated, &$storedPaths) {
                $work = Work::create([
                    'titulo' => trim($validated['titulo']),
                    'descripcion' => trim($validated['descripcion'] ?? ''),
                    'tipo' => $validated['tipo'],
                ]);

                $imageRows = [];

                foreach ($this->images as $image) {
                    $path = $image->store('trabajos', 'public');
                    $storedPaths[] = $path;

                    $imageRows[] = [
                        'path' => $path,
                        'original_name' => $image->getClientOriginalName(),
                        'sort_order' => count($imageRows),
                    ];
                }

                if ($imageRows !== []) {
                    $work->images()->createMany($imageRows);
                }

                return $work;
            });
        } catch (ValidationException $exception) {
            $this->cleanupStoredFiles($storedPaths);

            throw $exception;
        } catch (Throwable $exception) {
            $this->cleanupStoredFiles($storedPaths);

            throw $exception;
        }

        session()->flash('status', 'Trabajo guardado correctamente.');

        $this->redirectRoute('admin.jobs.index', navigate: true);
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
        return view('livewire.jobs.create-job');
    }
}
