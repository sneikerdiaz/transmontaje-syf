<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class JobApplicationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        abort_unless(JobApplication::registrationEnabled() && Schema::hasTable('job_applications'), 503);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:32', 'regex:/^[0-9+() .-]{6,32}$/'],
            'profile_type' => ['required', Rule::in(['autonomo', 'profesional'])],
            'speciality' => ['required', 'string', 'max:120'],
            'area' => ['required', 'string', 'max:120'],
            'availability' => ['required', Rule::in(['ahora', '2_semanas', '1_mes', 'consultar'])],
            'consent_autonomo' => ['required_if:profile_type,autonomo', 'accepted_if:profile_type,autonomo', 'prohibited_unless:profile_type,autonomo'],
            'consent_profesional' => ['required_if:profile_type,profesional', 'accepted_if:profile_type,profesional', 'prohibited_unless:profile_type,profesional'],
            'website' => ['prohibited'],
        ]);

        unset($data['consent_autonomo'], $data['consent_profesional'], $data['website']);
        $data['email'] = mb_strtolower($data['email']);
        $data['consented_at'] = now();
        $data['expires_at'] = now()->addDays(config('job_board.retention_days'));
        $data['notice_version'] = JobApplication::NOTICE_VERSIONS[$data['profile_type']];
        JobApplication::query()->create($data);

        return redirect(route('tsyf.trabajo').'#bolsa-trabajo')
            ->with('job_board_status', 'Solicitud registrada. Si hay una oportunidad adecuada, podremos contactar contigo. Este registro no garantiza una contratación.');
    }

    public function index(Request $request): Response
    {
        abort_unless(JobApplication::canManage($request->user()), 403);
        abort_unless(Schema::hasTable('job_applications'), 503);
        $applications = JobApplication::query()->unexpired()->latest()->paginate(25);

        return response()->view('admin.job-board.index', compact('applications'))
            ->header('Cache-Control', 'private, no-store, max-age=0')
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }

    public function destroy(Request $request, string $application): RedirectResponse
    {
        abort_unless(JobApplication::canManage($request->user()), 403);
        $request->validate(['confirm_delete' => ['required', 'accepted']]);
        JobApplication::query()->findOrFail($application)->delete();

        return redirect()->route('admin.job-board.index')
            ->with('job_board_status', 'Solicitud eliminada.');
    }
}
