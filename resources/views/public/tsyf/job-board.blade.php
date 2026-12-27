<section id="bolsa-trabajo" class="mt-12 rounded-2xl border border-brand-stone bg-white p-6 shadow-panel md:p-8" aria-labelledby="job-board-title">
    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-blue">Bolsa de colaboración</p>
    <h2 id="job-board-title" class="mt-2 font-display text-3xl font-bold uppercase text-brand-navy">Profesionales y autónomos</h2>
    <p class="mt-3 max-w-3xl text-sm leading-relaxed text-brand-ink-soft">Elige el registro que corresponde a tu situación: candidatura laboral o colaboración como profesional autónomo. Son finalidades distintas.</p>
    @if (session('job_board_status'))
        <p role="status" class="mt-5 rounded-lg border border-brand-green/30 p-4 text-brand-green">{{ session('job_board_status') }}</p>
    @endif
    @if (\App\Models\JobApplication::registrationEnabled() && \Illuminate\Support\Facades\Schema::hasTable('job_applications'))
        @foreach ([
            'profesional' => ['Bolsa de empleo', 'Valorar tu candidatura y contactar contigo ante futuras ofertas de empleo.'],
            'autonomo' => ['Directorio de profesionales autónomos', 'Valorar tu perfil profesional para futuras contrataciones mercantiles y contactar contigo.'],
        ] as $profile => [$labelProfile, $purpose])
        <form method="POST" action="{{ route('tsyf.trabajo.store') }}" class="mt-8 space-y-6">
            @csrf
            <h3 class="text-xl font-bold text-brand-navy">{{ $labelProfile }}</h3>
            <p class="text-sm">{{ $purpose }}</p>
            <input type="hidden" name="profile_type" value="{{ $profile }}">
            @if ($errors->any() && old('profile_type') === $profile)
                <p role="alert" class="rounded-lg border border-red-300 bg-red-50 p-4 text-red-800">Comprueba los campos indicados antes de enviar.</p>
            @endif
            <div class="grid gap-5 md:grid-cols-2">
                @foreach ([
                    ['name','Nombre y apellidos','text',120,true,'name'],
                    ['email','Correo electrónico','email',254,true,'email'],
                    ['phone','Teléfono (opcional)','tel',32,false,'tel'],
                    ['speciality','Especialidad profesional (p. ej. albañilería, electricidad)','text',120,true,'off'],
                    ['area','Municipio o zona de trabajo','text',120,true,'address-level2'],
                ] as [$field,$label,$type,$length,$required,$autocomplete])
                    <div>
                        <label for="job-{{ $profile }}-{{ $field }}" class="block text-sm font-bold text-brand-navy">{{ $label }}</label>
                        <input id="job-{{ $profile }}-{{ $field }}" name="{{ $field }}" type="{{ $type }}" maxlength="{{ $length }}" value="{{ old('profile_type') === $profile ? old($field) : '' }}" autocomplete="{{ $autocomplete }}" @required($required) class="mt-2 w-full rounded-md border-brand-stone px-4 py-3 text-brand-ink focus:border-brand-blue focus:ring-brand-blue" @error($field) aria-invalid="true" aria-describedby="job-{{ $profile }}-{{ $field }}-error" @enderror>
                        @if (old('profile_type') === $profile) @error($field)<p id="job-{{ $profile }}-{{ $field }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror @endif
                    </div>
                @endforeach
                <div>
                    <label for="job-{{ $profile }}-availability" class="block text-sm font-bold text-brand-navy">Disponibilidad</label>
                    <select id="job-{{ $profile }}-availability" name="availability" required class="mt-2 w-full rounded-md border-brand-stone px-4 py-3 focus:border-brand-blue focus:ring-brand-blue">
                        <option value="">Selecciona disponibilidad</option>
                        @foreach (['ahora'=>'Inmediata','2_semanas'=>'En dos semanas','1_mes'=>'En un mes','consultar'=>'A convenir'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('profile_type') === $profile && old('availability') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @if (old('profile_type') === $profile) @error('availability')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror @endif
                </div>
            </div>
            <div hidden aria-hidden="true"><label for="job-{{ $profile }}-website">No rellenar</label><input id="job-{{ $profile }}-website" type="text" name="website" value="" tabindex="-1" autocomplete="off"></div>
            <div class="rounded-lg border border-brand-stone bg-brand-paper p-4 text-sm leading-relaxed text-brand-ink">
                <p><strong>Responsable:</strong> TRANSMONTAJE.SYF, S.L. (B72576085). <strong>Finalidad:</strong> {{ $purpose }} <strong>Base:</strong> tu consentimiento voluntario para pertenecer a este registro de futuras oportunidades.</p>
                <p class="mt-2"><strong>Conservación:</strong> hasta {{ config('job_board.retention_days') }} días. El acceso interno se limita a Gerencia y RR. HH. expresamente autorizados. No se utilizarán estos datos para publicidad. Puedes retirar tu consentimiento o ejercer tus derechos en <a class="underline" href="mailto:{{ config('job_board.privacy_contact') }}">{{ config('job_board.privacy_contact') }}</a>. También puedes reclamar ante la Agencia Española de Protección de Datos. Consulta nuestra <a class="underline" href="{{ route('legal.privacy') }}">política de privacidad</a>. No adjuntes documentos, identificadores oficiales ni datos sensibles.</p>
                <label class="mt-4 flex items-start gap-3"><input type="checkbox" name="consent_{{ $profile }}" value="1" required @checked(old('profile_type') === $profile && old('consent_'.$profile) === '1') class="mt-1 rounded border-brand-stone text-brand-blue focus:ring-brand-blue"><span>{{ $profile === 'autonomo' ? 'Consiento que Transmontaje registre mi perfil autónomo para valorar futuras colaboraciones mercantiles y contactar conmigo.' : 'Consiento que Transmontaje conserve mi candidatura en la bolsa de empleo para futuras oportunidades laborales y contacte conmigo.' }}</span></label>
                @error('consent_'.$profile)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="inline-flex items-center rounded-md bg-brand-accent px-7 py-3 text-sm font-bold uppercase text-brand-navy">Registrar mi perfil</button>
        </form>
        @endforeach
    @else
        <p class="mt-6 rounded-lg border border-brand-stone bg-brand-paper p-4 text-sm text-brand-ink">La bolsa de trabajo está en preparación. Aún no recoge datos personales. Puedes consultar la sección de contacto para información.</p>
    @endif
</section>
