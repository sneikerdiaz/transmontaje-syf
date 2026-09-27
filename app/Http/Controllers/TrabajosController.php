<?php

namespace App\Http\Controllers;

use App\Models\Work;
use Illuminate\View\View;

class TrabajosController extends Controller
{
    public function index(): View
    {
        return view('admin.jobs.index');
    }

    public function create(): View
    {
        return view('admin.jobs.create');
    }

    public function edit(Work $work): View
    {
        $work->load(['images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')]);

        return view('admin.jobs.edit', compact('work'));
    }
}
