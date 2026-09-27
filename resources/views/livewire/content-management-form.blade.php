<div class="syf-surface p-6 sm:p-8">
    @if (session('status'))
        <div class="mb-6 rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-8" enctype="multipart/form-data">
        <section class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-900">Textos institucionales</h3>

            <div>
                <x-input-label for="mission" value="Mision" />
                <textarea
                    id="mission"
                    wire:model.blur="mission"
                    rows="7"
                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    required
                ></textarea>
                <x-input-error :messages="$errors->get('mission')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="vision" value="Vision" />
                <textarea
                    id="vision"
                    wire:model.blur="vision"
                    rows="7"
                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    required
                ></textarea>
                <x-input-error :messages="$errors->get('vision')" class="mt-2" />
            </div>
        </section>

        <section class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-900">Imagenes de la pagina publica</h3>
            <p class="text-sm text-gray-600">Las imagenes se guardan en storage/app/public/page.</p>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-[1fr_auto] md:items-end">
                <div>
                    <x-input-label for="hero_image" value="Imagen de inicio (Hero)" />
                    <input
                        id="hero_image"
                        type="file"
                        wire:model="hero_image"
                        accept="image/*"
                        class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm"
                    >
                    <p class="mt-2 text-xs text-gray-500">JPG, PNG, WEBP. Maximo 5MB.</p>
                    <x-input-error :messages="$errors->get('hero_image')" class="mt-2" />
                    <div wire:loading wire:target="hero_image" class="mt-2 text-xs text-gray-500">Procesando preview...</div>
                </div>

                <div class="rounded-lg border border-gray-200 bg-gray-50 p-2">
                    @if ($hero_image)
                        <img src="{{ $hero_image->temporaryUrl() }}" alt="Preview hero" class="h-24 w-40 rounded-md object-cover bg-white">
                    @else
                        <img src="{{ $heroPreviewUrl }}" alt="Hero actual" class="h-24 w-40 rounded-md object-cover bg-white">
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-[1fr_auto] md:items-end">
                <div>
                    <x-input-label for="mission_image" value="Imagen de mision" />
                    <input
                        id="mission_image"
                        type="file"
                        wire:model="mission_image"
                        accept="image/*"
                        class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm"
                    >
                    <p class="mt-2 text-xs text-gray-500">JPG, PNG, WEBP. Maximo 5MB.</p>
                    <x-input-error :messages="$errors->get('mission_image')" class="mt-2" />
                    <div wire:loading wire:target="mission_image" class="mt-2 text-xs text-gray-500">Procesando preview...</div>
                </div>

                <div class="rounded-lg border border-gray-200 bg-gray-50 p-2">
                    @if ($mission_image)
                        <img src="{{ $mission_image->temporaryUrl() }}" alt="Preview mision" class="h-24 w-40 rounded-md object-cover bg-white">
                    @else
                        <img src="{{ $missionPreviewUrl }}" alt="Mision actual" class="h-24 w-40 rounded-md object-cover bg-white">
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-[1fr_auto] md:items-end">
                <div>
                    <x-input-label for="vision_image" value="Imagen de vision" />
                    <input
                        id="vision_image"
                        type="file"
                        wire:model="vision_image"
                        accept="image/*"
                        class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm"
                    >
                    <p class="mt-2 text-xs text-gray-500">JPG, PNG, WEBP. Maximo 5MB.</p>
                    <x-input-error :messages="$errors->get('vision_image')" class="mt-2" />
                    <div wire:loading wire:target="vision_image" class="mt-2 text-xs text-gray-500">Procesando preview...</div>
                </div>

                <div class="rounded-lg border border-gray-200 bg-gray-50 p-2">
                    @if ($vision_image)
                        <img src="{{ $vision_image->temporaryUrl() }}" alt="Preview vision" class="h-24 w-40 rounded-md object-cover bg-white">
                    @else
                        <img src="{{ $visionPreviewUrl }}" alt="Vision actual" class="h-24 w-40 rounded-md object-cover bg-white">
                    @endif
                </div>
            </div>
        </section>

        <section class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-900">Datos de contacto</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="contact_email" value="Correo Electronico de Contacto" />
                    <x-text-input
                        id="contact_email"
                        wire:model.blur="contact_email"
                        type="email"
                        class="mt-1 block w-full"
                        autocomplete="email"
                    />
                    <x-input-error :messages="$errors->get('contact_email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="contact_phone" value="Telefono de Contacto" />
                    <x-text-input
                        id="contact_phone"
                        wire:model.blur="contact_phone"
                        type="text"
                        class="mt-1 block w-full"
                    />
                    <x-input-error :messages="$errors->get('contact_phone')" class="mt-2" />
                </div>
            </div>
        </section>

        <section class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-900">Identidad visual</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-[1fr_auto] md:items-end">
                <div>
                    <x-input-label for="logo" value="Logo del sitio (tambien favicon)" />
                    <input
                        id="logo"
                        type="file"
                        wire:model="logo"
                        accept="image/*"
                        class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm"
                    >
                    <p class="mt-2 text-xs text-gray-500">Formatos de imagen. Maximo 2MB.</p>
                    <x-input-error :messages="$errors->get('logo')" class="mt-2" />
                    <div wire:loading wire:target="logo" class="mt-2 text-xs text-gray-500">Procesando preview...</div>
                </div>

                <div class="rounded-lg border border-gray-200 bg-gray-50 p-3">
                    @if ($logo)
                        <img src="{{ $logo->temporaryUrl() }}" alt="Preview logo" class="h-14 w-14 rounded-md object-contain bg-white p-1">
                    @else
                        <img src="{{ $logoPreviewUrl }}" alt="Logo actual" class="h-14 w-14 rounded-md object-contain bg-white p-1">
                    @endif
                </div>
            </div>
        </section>

        <section class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-900">Redes sociales</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="facebook_url" value="Enlace a Facebook" />
                    <x-text-input
                        id="facebook_url"
                        wire:model.blur="facebook_url"
                        type="url"
                        class="mt-1 block w-full"
                        placeholder="https://..."
                    />
                    <x-input-error :messages="$errors->get('facebook_url')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="twitter_url" value="Enlace a Twitter" />
                    <x-text-input
                        id="twitter_url"
                        wire:model.blur="twitter_url"
                        type="url"
                        class="mt-1 block w-full"
                        placeholder="https://..."
                    />
                    <x-input-error :messages="$errors->get('twitter_url')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="instagram_url" value="Enlace a Instagram" />
                    <x-text-input
                        id="instagram_url"
                        wire:model.blur="instagram_url"
                        type="url"
                        class="mt-1 block w-full"
                        placeholder="https://..."
                    />
                    <x-input-error :messages="$errors->get('instagram_url')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="youtube_url" value="Enlace a YouTube" />
                    <x-text-input
                        id="youtube_url"
                        wire:model.blur="youtube_url"
                        type="url"
                        class="mt-1 block w-full"
                        placeholder="https://..."
                    />
                    <x-input-error :messages="$errors->get('youtube_url')" class="mt-2" />
                </div>
            </div>
        </section>

        <div class="flex justify-end">
            <x-primary-button wire:loading.attr="disabled" wire:target="save,logo,hero_image,mission_image,vision_image">
                Guardar cambios
            </x-primary-button>
        </div>
    </form>
</div>
