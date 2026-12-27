<?php

use App\Http\Controllers\AccountManagementController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\ContentManagementController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TransmontajeController;
use App\Models\PageImage;
use App\Models\PressNote;
use App\Models\Project;
use App\Models\SiteContent;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// Proxy de archivos de medios: sirve desde el disco activo (S3 a prioridad, local como respaldo).
Route::get('/storage/{path}', [MediaController::class, 'serve'])
    ->where('path', '.*')
    ->name('storage.serve');

Route::get('/', function () {
    $projects = Project::query()
        ->with('images')
        ->withCount('pressNotes')
        ->orderBy('sort_order')
        ->take(3)
        ->get();

    $pressNotes = PressNote::query()
        ->with('project')
        ->latest('published_at')
        ->take(3)
        ->get();

    $siteContent = SiteContent::defaults();
    $pageImages = PageImage::defaultUrls();

    if (Schema::hasTable('site_contents')) {
        $content = SiteContent::query()->first();

        if ($content) {
            $siteContent = array_merge($siteContent, $content->only(array_keys($siteContent)));
        }
    }

    if (Schema::hasTable('page_images')) {
        $storedImages = PageImage::query()
            ->whereIn('key', PageImage::keys())
            ->pluck('path', 'key');

        foreach (PageImage::keys() as $key) {
            $path = trim((string) ($storedImages[$key] ?? ''));

            if ($path !== '') {
                $pageImages[$key] = asset('storage/'.$path);
            }
        }
    }

    return view('welcome', compact('siteContent', 'pageImages', 'projects', 'pressNotes'));
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// SEO técnico
Route::get('sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('robots.txt', [SitemapController::class, 'robots'])->name('robots');

// Páginas legales
Route::get('aviso-legal', [LegalController::class, 'show'])
    ->defaults('page', 'notice')
    ->name('legal.notice');
Route::get('privacidad', [LegalController::class, 'show'])
    ->defaults('page', 'privacy')
    ->name('legal.privacy');
Route::get('politica-de-cookies', [LegalController::class, 'show'])
    ->defaults('page', 'cookies')
    ->name('legal.cookies');

// ---- Páginas públicas de TRANSMONTAJE SYF, S.L. (look & feel del sitio) ----
Route::get('empresa', [TransmontajeController::class, 'empresa'])->name('tsyf.empresa');
Route::get('obra-publica', [TransmontajeController::class, 'obraPublica'])->name('tsyf.obra-publica');
Route::get('areas-de-actuacion', [TransmontajeController::class, 'areas'])->name('tsyf.areas');
Route::get('proyectos', [TransmontajeController::class, 'proyectos'])->name('tsyf.proyectos');
Route::get('proyectos/{project:slug}', [TransmontajeController::class, 'proyectoShow'])->name('tsyf.proyecto');
Route::get('notas-de-prensa', [TransmontajeController::class, 'notasPrensa'])->name('tsyf.notas-prensa');
Route::get('notas-de-prensa/{note}/documento', [TransmontajeController::class, 'notaDocumento'])->name('tsyf.nota.document');
Route::get('capacidad-tecnica', [TransmontajeController::class, 'capacidadTecnica'])->name('tsyf.capacidad');
Route::get('calidad-y-medio-ambiente', [TransmontajeController::class, 'calidad'])->name('tsyf.calidad');
Route::get('obra-privada', [TransmontajeController::class, 'obraPrivada'])->name('tsyf.obra-privada');
Route::permanentRedirect('grupo-syf', '/');
Route::get('trabaja-con-nosotros', [TransmontajeController::class, 'trabajaConNosotros'])->name('tsyf.trabajo');
Route::post('trabaja-con-nosotros/bolsa', [JobApplicationController::class, 'store'])
    ->middleware('throttle:3,15')->name('tsyf.trabajo.store');
Route::get('contacto', [TransmontajeController::class, 'contacto'])->name('tsyf.contacto');
Route::post('contacto', [TransmontajeController::class, 'contactoStore'])->middleware('throttle:5,1')
    ->name('tsyf.contacto.store');

// Acceso separado de la administración editorial: rol Gerencia/RRHH + permiso directo.
Route::middleware(['auth', 'verified', 'role:Gerencia|RRHH', 'permission:gestionar bolsa de trabajo'])->group(function () {
    Route::get('admin/bolsa-de-trabajo', [JobApplicationController::class, 'index'])->name('admin.job-board.index');
    Route::delete('admin/bolsa-de-trabajo/{application}', [JobApplicationController::class, 'destroy'])->name('admin.job-board.destroy');
});

Route::middleware(['auth', 'verified', 'role:Administrador|admin'])->group(function () {
    Route::get('content-management', [ContentManagementController::class, 'edit'])
        ->name('content-management.edit');

    Route::put('content-management', [ContentManagementController::class, 'update'])
        ->name('content-management.update');

    // Gestión de proyectos (obra pública) y sus notas de prensa
    Route::get('admin/proyectos', [AdminProjectController::class, 'index'])
        ->name('admin.projects.index');

    Route::get('admin/proyectos/crear', [AdminProjectController::class, 'create'])
        ->name('admin.projects.create');

    Route::get('admin/proyectos/{project}/editar', [AdminProjectController::class, 'edit'])
        ->name('admin.projects.edit');

    Route::delete('admin/proyectos/{project}', [AdminProjectController::class, 'destroy'])
        ->name('admin.projects.destroy');

    Route::post('admin/proyectos/{project}/notas', [AdminProjectController::class, 'storeNote'])
        ->name('admin.projects.notes.store');

    Route::put('admin/proyectos/{project}/notas/{note}', [AdminProjectController::class, 'updateNote'])
        ->name('admin.projects.notes.update');

    Route::delete('admin/proyectos/{project}/notas/{note}', [AdminProjectController::class, 'destroyNote'])
        ->name('admin.projects.notes.destroy');

    // Media management (galería y servicios)
    Route::get('media/{type}', [MediaController::class, 'index'])
        ->name('media.index')
        ->where('type', 'galeria|servicios');

    Route::post('media/{type}/upload', [MediaController::class, 'upload'])
        ->name('media.upload')
        ->where('type', 'galeria|servicios');

    Route::post('media/{type}', [MediaController::class, 'store'])
        ->name('media.store')
        ->where('type', 'galeria|servicios');

    Route::post('media/{type}/reorder', [MediaController::class, 'reorder'])
        ->name('media.reorder')
        ->where('type', 'galeria|servicios');

    Route::delete('media/{type}/{id}', [MediaController::class, 'destroy'])
        ->name('media.destroy')
        ->where('type', 'galeria|servicios');

    Route::delete('media/{type}', [MediaController::class, 'destroyAll'])
        ->name('media.destroyAll')
        ->where('type', 'galeria|servicios');

    Route::get('admin/cuentas', [AccountManagementController::class, 'index'])
        ->name('admin.accounts.index');

    Route::post('admin/cuentas', [AccountManagementController::class, 'store'])
        ->name('admin.accounts.store');

    Route::get('admin/cuentas/{user}/editar', [AccountManagementController::class, 'edit'])
        ->name('admin.accounts.edit');

    Route::put('admin/cuentas/{user}', [AccountManagementController::class, 'update'])
        ->name('admin.accounts.update');

    Route::patch('admin/cuentas/{user}/desactivar', [AccountManagementController::class, 'deactivateUser'])
        ->name('admin.accounts.deactivate');

    Route::patch('admin/cuentas/{user}/reactivar', [AccountManagementController::class, 'reactivateUser'])
        ->name('admin.accounts.reactivate');

    Route::delete('admin/cuentas/{user}/hard-delete', [AccountManagementController::class, 'hardDeleteUser'])
        ->name('admin.accounts.hard-delete');
});

require __DIR__.'/auth.php';
