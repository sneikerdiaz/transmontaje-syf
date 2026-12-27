<section id="bolsa-trabajo" class="mt-12 rounded-2xl border border-brand-stone bg-white p-6 shadow-panel md:p-8" aria-labelledby="job-board-title">
    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-blue">Bolsa de colaboración</p>
    <h2 id="job-board-title" class="mt-2 font-display text-3xl font-bold uppercase text-brand-navy">Profesionales y autónomos</h2>
    <p class="mt-3 max-w-3xl text-sm leading-relaxed text-brand-ink-soft">Comparte tu especialidad, ubicación y disponibilidad para posibles trabajos. Revisamos los perfiles en función de las necesidades de cada obra.</p>
    @if (session('job_board_status'))
        <p role="status" class="mt-5 rounded-lg border border-brand-green/30 p-4 text-brand-green">{{ session('job_board_status') }}</p>
    @endif
    @if (\App\Models\JobApplication::registrationEnabled() && \Illuminate\Support\Facades\Schema::hasTable('job_applications'))
        <form method="POST" action="{{ route('tsyf.trabajo.store') }}" class="mt-8 space-y-6">
            @csrf
            @if ($errors->any())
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
                        <label for="job-{{ $field }}" class="block text-sm font-bold text-brand-navy">{{ $label }}</label>
                        <input id="job-{{ $field }}" name="{{ $field }}" type="{{ $type }}" maxlength="{{ $length }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" @required($required) class="mt-2 w-full rounded-md border-brand-stone px-4 py-3 text-brand-ink focus:border-brand-blue focus:ring-brand-blue" @error($field) aria-invalid="true" aria-describedby="job-{{ $field }}-error" @enderror>
                        @error($field)<p id="job-{{ $field }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                <div>
                    <label for="job-profile" class="block text-sm font-bold text-brand-navy">Tipo de perfil</label>
                    <select id="job-profile" name="profile_type" required class="mt-2 w-full rounded-md border-brand-stone px-4 py-3 focus:border-brand-blue focus:ring-brand-blue">
                        <option value="">Selecciona un perfil</option>
                        <option value="autonomo" @selected(old('profile_type') === 'autonomo')>Autónomo/a</option>
                        <option value="profesional" @selected(old('profile_type') === 'profesional')>Profesional / empleo</option>
                    </select>
                    @error('profile_type')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="job-availability" class="block text-sm font-bold text-brand-navy">Disponibilidad</label>
                    <select id="job-availability" name="availability" required class="mt-2 w-full rounded-md border-brand-stone px-4 py-3 focus:border-brand-blue focus:ring-brand-blue">
                        <option value="">Selecciona disponibilidad</option>
                        @foreach (['ahora'=>'Inmediata','2_semanas'=>'En dos semanas','1_mes'=>'En un mes','consultar'=>'A convenir'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('availability') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('availability')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>
            <div hidden aria-hidden="true"><label for="job-website">No rellenar</label><input id="job-website" type="text" name="website" value="" tabindex="-1" autocomplete="off"></div>
            <div class="rounded-lg border border-brand-stone bg-brand-paper p-4 text-sm leading-relaxed text-brand-ink">
                <p><strong>Responsable:</strong> Transmontaje SYF, S.L. <strong>Finalidad:</strong> valorar candidaturas y contactar para posibles trabajos. <strong>Base:</strong> tu consentimiento voluntario.</p>
                <p class="mt-2"><strong>Conservación:</strong> hasta {{ config('job_board.retention_days') }} días. El acceso se limita al equipo autorizado. Puedes retirar tu consentimiento o ejercer tus derechos en <a class="underline" href="mailto:{{ config('job_board.privacy_contact') }}">{{ config('job_board.privacy_contact') }}</a>. Consulta nuestra <a class="underline" href="{{ route('legal.privacy') }}">política de privacidad</a>. No adjuntes documentos, identificadores oficiales ni datos sensibles.</p>
                <label class="mt-4 flex items-start gap-3"><input type="checkbox" name="consent" value="1" required @checked(old('consent') === '1') class="mt-1 rounded border-brand-stone text-brand-blue focus:ring-brand-blue"><span>Consiento que Transmontaje trate estos datos para valorar mi perfil y contactarme por posibles trabajos.</span></label>
                @error('consent')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="inline-flex items-center rounded-md bg-brand-accent px-7 py-3 text-sm font-bold uppercase text-brand-navy">Registrar mi perfil</button>
        </form>
    @else
        <p class="mt-6 rounded-lg border border-brand-stone bg-brand-paper p-4 text-sm text-brand-ink">La bolsa de trabajo está en preparación. Aún no recoge datos personales. Puedes consultar la sección de contacto para información.</p>
    @endif
</section>
