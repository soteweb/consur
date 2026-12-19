<div class="space-y-6 max-w-4xl">
    <div>
        <h1 class="text-2xl font-black text-slate-900 font-heading">Configuración General & Identidad</h1>
        <p class="text-xs text-slate-500">Personalizá logotipos, datos de contacto, cotización de moneda y enlaces corporativos.</p>
    </div>

    <form wire:submit="save" novalidate class="space-y-6">
        <!-- 0. Identidad de Marca & Logotipos -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-5">
            <h2 class="text-base font-bold text-slate-900 font-heading border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fas fa-paint-brush text-red-600"></i> Identidad Visual & Logotipo
            </h2>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-2">Tipo de Logotipo a mostrar en la Cabecera</label>
                <div class="grid grid-cols-2 gap-4 max-w-md">
                    <label class="flex items-center p-3 rounded-2xl border cursor-pointer transition {{ $site_logo_type === 'text' ? 'border-[#416A8D] bg-sky-50/50 text-[#416A8D] font-bold' : 'border-slate-200 text-slate-600' }}">
                        <input type="radio" wire:model.live="site_logo_type" value="text" class="text-[#416A8D] focus:ring-[#416A8D]">
                        <span class="ml-2.5 text-xs">Texto Estilizado + Badge</span>
                    </label>
                    <label class="flex items-center p-3 rounded-2xl border cursor-pointer transition {{ $site_logo_type === 'image' ? 'border-[#416A8D] bg-sky-50/50 text-[#416A8D] font-bold' : 'border-slate-200 text-slate-600' }}">
                        <input type="radio" wire:model.live="site_logo_type" value="image" class="text-[#416A8D] focus:ring-[#416A8D]">
                        <span class="ml-2.5 text-xs">Imagen de Logotipo</span>
                    </label>
                </div>
            </div>

            @if($site_logo_type === 'text')
                <!-- Opciones de Logo Texto -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Texto Principal</label>
                        <input type="text" wire:model.live="site_logo_text_prefix" placeholder="CONSUR" 
                               class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sufijo / Punto</label>
                        <input type="text" wire:model.live="site_logo_text_suffix" placeholder="." 
                               class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Etiqueta Badge</label>
                        <input type="text" wire:model.live="site_logo_badge" placeholder="TOYOTA" 
                               class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                    </div>

                    <!-- Live Preview del Logo Texto -->
                    <div class="sm:col-span-3 pt-2 flex items-center gap-3">
                        <span class="text-xs text-slate-400 font-semibold">Previsualización:</span>
                        <div class="p-3 bg-white border border-slate-200 rounded-xl inline-flex items-center gap-2">
                            <span class="text-2xl font-black tracking-tighter text-slate-900 font-heading">
                                {{ $site_logo_text_prefix }}<span class="text-red-600">{{ $site_logo_text_suffix }}</span>
                            </span>
                            @if($site_logo_badge)
                                <span class="text-[10px] uppercase font-bold tracking-widest bg-red-600 text-white px-2 py-0.5 rounded">
                                    {{ $site_logo_badge }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <!-- Opciones de Logo Imagen -->
                <div class="space-y-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">URL Logo Principal (Modo Claro)</label>
                        <input type="text" wire:model.live="site_logo_url" placeholder="/images/logoconsurweb.png" 
                               class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">URL Logo Fondo Oscuro (Modo Oscuro / Footer)</label>
                        <input type="text" wire:model.live="site_logo_dark_url" placeholder="/images/logoconsurweb-white.png" 
                               class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                    </div>

                    <!-- Live Preview del Logo Imagen -->
                    @if($site_logo_url || $site_logo_dark_url)
                        <div class="pt-2 flex flex-wrap items-center gap-4">
                            @if($site_logo_url)
                                <div>
                                    <span class="text-[11px] text-slate-400 font-semibold block mb-1">Fondo Claro:</span>
                                    <div class="p-3 bg-white border border-slate-200 rounded-xl inline-flex items-center">
                                        <img src="{{ $site_logo_url }}" class="h-8 w-auto object-contain">
                                    </div>
                                </div>
                            @endif
                            @if($site_logo_dark_url)
                                <div>
                                    <span class="text-[11px] text-slate-400 font-semibold block mb-1">Fondo Oscuro:</span>
                                    <div class="p-3 bg-slate-900 border border-slate-800 rounded-xl inline-flex items-center">
                                        <img src="{{ $site_logo_dark_url }}" class="h-8 w-auto object-contain">
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">URL de Favicon (Opcional)</label>
                <input type="text" wire:model="site_favicon_url" placeholder="https://dominio.com/favicon.ico" 
                       class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
            </div>
        </div>

        <!-- 1. Datos Generales de la Empresa -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
            <h2 class="text-base font-bold text-slate-900 font-heading border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fas fa-building text-[#416A8D]"></i> Datos de Empresa & Operaciones
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nombre Comercial de Empresa</label>
                    <input type="text" wire:model="company_name" class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Horario General de Atención</label>
                    <input type="text" wire:model="schedule_info" class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Enlace de Turnos Online (Turnos 365)</label>
                    <input type="text" wire:model="turnos_url" class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                </div>
            </div>
        </div>

        <!-- 2. Canales de Contacto Directo -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
            <h2 class="text-base font-bold text-slate-900 font-heading border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fas fa-headset text-emerald-600"></i> Canales de Contacto Directo
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp Principal (sin +, solo números)</label>
                    <input type="text" wire:model="contact_whatsapp" class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Teléfono Contact Center</label>
                    <input type="text" wire:model="contact_phone" class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email de Contacto</label>
                    <input type="email" wire:model="contact_email" class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                </div>
            </div>
        </div>

        <!-- 3. Redes Sociales -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
            <h2 class="text-base font-bold text-slate-900 font-heading border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fas fa-share-alt text-red-600"></i> Enlaces a Redes Sociales
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Facebook URL</label>
                    <input type="url" wire:model="facebook_url" class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Instagram URL</label>
                    <input type="url" wire:model="instagram_url" class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">TikTok URL</label>
                    <input type="url" wire:model="tiktok_url" class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">YouTube URL</label>
                    <input type="url" wire:model="youtube_url" class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Spotify URL (Podcast)</label>
                    <input type="url" wire:model="spotify_url" class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">LinkedIn URL</label>
                    <input type="url" wire:model="linkedin_url" class="w-full text-xs rounded-xl border border-slate-200 py-2 focus:ring-2 focus:ring-[#416A8D]">
                </div>
            </div>
        </div>

        <!-- 4. Integración Feed de Instagram (Home) -->
        @php
            $igMode = $instagramStatus['mode'] ?? 'unconfigured';
            $igBadgeClass = match ($igMode) {
                'graph_api' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'json_feed' => 'bg-sky-50 text-sky-700 border-sky-200',
                default => 'bg-amber-50 text-amber-700 border-amber-200',
            };
        @endphp
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900 font-heading flex items-center gap-2">
                    <i class="fab fa-instagram text-red-600"></i> Integración Feed de Instagram (Home)
                </h2>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold border {{ $igBadgeClass }}">
                    {{ $instagramStatus['mode_label'] ?? 'Sin fuente oficial configurada' }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs bg-slate-50 border border-slate-100 rounded-2xl p-4">
                <div>
                    <span class="block text-slate-400 font-semibold">Publicaciones en caché</span>
                    <span class="font-bold text-slate-900">{{ $instagramStatus['last_count'] ?? 0 }}</span>
                </div>
                <div>
                    <span class="block text-slate-400 font-semibold">Última sincronización</span>
                    <span class="font-bold text-slate-900">
                        @if(!empty($instagramStatus['last_sync_at']))
                            {{ \Illuminate\Support\Carbon::parse($instagramStatus['last_sync_at'])->format('d/m/Y H:i') }}
                        @else
                            Pendiente
                        @endif
                    </span>
                </div>
                <div>
                    <span class="block text-slate-400 font-semibold">Vencimiento Token Meta</span>
                    <span class="font-bold text-slate-900">
                        @if(!empty($instagramStatus['token_expires_at']))
                            {{ \Illuminate\Support\Carbon::parse($instagramStatus['token_expires_at'])->format('d/m/Y') }}
                        @else
                            No aplica
                        @endif
                    </span>
                </div>
            </div>

            @if(!empty($instagramStatus['last_error']))
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-700">
                    <strong>Último aviso:</strong> {{ $instagramStatus['last_error'] }}
                </div>
            @endif

            @if($instagramFeedback)
                <div class="rounded-xl border px-4 py-3 text-xs {{ $instagramFeedbackOk ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-amber-50 border-amber-200 text-amber-700' }}">
                    {{ $instagramFeedback }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Usuario de Instagram</label>
                    <input type="text" wire:model="instagram_username" placeholder="consur_toyota"
                           class="w-full max-w-xs text-xs rounded-xl border border-slate-200 py-2 px-3 focus:ring-2 focus:ring-[#416A8D]">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Opción 1 (Recomendada): Token de Acceso Oficial — Meta Graph API</label>
                    <input type="password" wire:model="instagram_access_token" placeholder="IGAA..." autocomplete="new-password"
                           class="w-full text-xs rounded-xl border border-slate-200 py-2 px-3 focus:ring-2 focus:ring-[#416A8D]">
                    <p class="text-[11px] text-slate-500 mt-1">
                        Conexión oficial directa con Meta (sin terceros). El sistema renueva este token automáticamente cada 15 días mediante el scheduler de Laravel.
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Opción 2 (Alternativa rápida): URL Feed JSON — Behold.so</label>
                    <input type="url" wire:model="instagram_feed_url" placeholder="https://feeds.behold.so/..."
                           class="w-full text-xs rounded-xl border border-slate-200 py-2 px-3 focus:ring-2 focus:ring-[#416A8D]">
                    <p class="text-[11px] text-slate-500 mt-1">
                        Se utiliza automáticamente si el Token de Meta está vacío. Debe comenzar con <code>https://</code>.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button type="button" wire:click="syncInstagramNow" wire:loading.attr="disabled" wire:target="syncInstagramNow"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition cursor-pointer disabled:opacity-60">
                    <i class="fas fa-rotate" wire:loading.class="fa-spin" wire:target="syncInstagramNow"></i>
                    <span>Sincronizar Instagram ahora</span>
                </button>

                @if(!empty($instagram_access_token))
                    <button type="button" wire:click="refreshInstagramToken" wire:loading.attr="disabled" wire:target="refreshInstagramToken"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-bold text-xs uppercase tracking-wider rounded-xl transition cursor-pointer disabled:opacity-60">
                        <i class="fas fa-key" wire:loading.class="fa-spin" wire:target="refreshInstagramToken"></i>
                        <span>Renovar Token Meta</span>
                    </button>
                @endif
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3 bg-[#416A8D] hover:bg-[#2c5373] text-white font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-md">
                Guardar Todas las Configuraciones
            </button>
        </div>
    </form>
</div>
