<x-app-layout>
    <x-slot name="header"><h1 class="font-display text-3xl font-semibold">Bolsa de trabajo</h1></x-slot>
    <main class="mx-auto max-w-7xl space-y-6 px-6 py-10">
        <p>Solicitudes vigentes. Usa cada perfil únicamente para su finalidad consentida: selección laboral o colaboración autónoma. No compartas ni exportes la lista. Eliminar una solicitud retira el registro activo.</p>
        @if (session('job_board_status'))<p role="status">{{ session('job_board_status') }}</p>@endif
        <div class="grid gap-5 md:grid-cols-2">
            @forelse($applications as $application)
                <article class="rounded-xl border border-brand-stone bg-white p-6">
                    <h2 class="text-xl font-bold">{{ $application->name }}</h2>
                    <dl class="mt-3 space-y-2 break-words text-sm">
                        <div><dt class="font-bold">Correo</dt><dd>{{ $application->email }}</dd></div>
                        @if ($application->phone)<div><dt class="font-bold">Teléfono</dt><dd>{{ $application->phone }}</dd></div>@endif
                        <div><dt class="font-bold">Perfil</dt><dd>{{ $application->profile_type === 'autonomo' ? 'Directorio de autónomos/as' : 'Bolsa de empleo' }}</dd></div>
                        <div><dt class="font-bold">Especialidad</dt><dd>{{ $application->speciality }}</dd></div>
                        <div><dt class="font-bold">Zona</dt><dd>{{ $application->area }}</dd></div>
                        <div><dt class="font-bold">Disponibilidad</dt><dd>{{ ['ahora'=>'Inmediata','2_semanas'=>'En dos semanas','1_mes'=>'En un mes','consultar'=>'A convenir'][$application->availability] ?? 'Consultar' }}</dd></div>
                        <div><dt class="font-bold">Consentimiento / caducidad</dt><dd>{{ $application->consented_at->format('d/m/Y H:i') }} · {{ $application->expires_at->format('d/m/Y') }} · {{ $application->notice_version }}</dd></div>
                    </dl>
                    <form method="POST" action="{{ route('admin.job-board.destroy', $application) }}" class="mt-5">
                        @csrf
                        @method('DELETE')
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" required name="confirm_delete" value="1"> Confirmo eliminar esta solicitud</label>
                        <button class="mt-3 rounded border border-red-600 px-4 py-2 text-sm text-red-700">Eliminar solicitud</button>
                    </form>
                </article>
            @empty
                <p>No hay solicitudes vigentes registradas.</p>
            @endforelse
        </div>
        {{ $applications->links() }}
    </main>
</x-app-layout>
