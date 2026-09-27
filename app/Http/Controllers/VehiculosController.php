<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\View\View;

class VehiculosController extends Controller
{
    public function index(): View
    {
        return view('admin.vehicles.index');
    }

    public function create(): View
    {
        return view('admin.vehicles.create');
    }

    public function edit(Vehicle $vehicle): View
    {
        $vehicle->load(['images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')]);

        return view('admin.vehicles.edit', compact('vehicle'));
    }
}