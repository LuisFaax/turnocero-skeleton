{{-- Dashboard Placeholder — El alumno construirá este componente en el Módulo 4 del curso --}}
<div>

    {{-- Welcome --}}
    <div class="card-flat p-6 mb-5 enter d1">
        <div class="flex items-center gap-4">
            <div class="ibox ix-accent">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div>
                <h1 class="text-[18px] font-bold" style="color:var(--color-h)">¡Bienvenido a TurnoCero!</h1>
                <p class="text-[13px] mt-0.5" style="color:var(--color-sub)">Tu starter kit está listo. Es hora de construir.</p>
            </div>
        </div>
    </div>

    {{-- Status cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5 enter d2">
        <div class="metric">
            <div class="flex items-center gap-3 mb-3">
                <div class="ibox ix-ok"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                <span class="text-[12px] font-medium" style="color:var(--color-sub)">Layout</span>
            </div>
            <p class="text-[20px] font-bold" style="color:var(--color-ok)">Listo</p>
            <p class="text-[11px] mt-1 mono" style="color:var(--color-mute)">Sidebar + topbar + responsive</p>
        </div>
        <div class="metric">
            <div class="flex items-center gap-3 mb-3">
                <div class="ibox ix-ok"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                <span class="text-[12px] font-medium" style="color:var(--color-sub)">Auth</span>
            </div>
            <p class="text-[20px] font-bold" style="color:var(--color-ok)">Listo</p>
            <p class="text-[11px] mt-1 mono" style="color:var(--color-mute)">Login + registro funcionando</p>
        </div>
        <div class="metric">
            <div class="flex items-center gap-3 mb-3">
                <div class="ibox ix-warn"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                <span class="text-[12px] font-medium" style="color:var(--color-sub)">Lógica</span>
            </div>
            <p class="text-[20px] font-bold" style="color:var(--color-warn)">Pendiente</p>
            <p class="text-[11px] mt-1 mono" style="color:var(--color-mute)">Empieza por el Módulo 1</p>
        </div>
    </div>

    {{-- Next steps --}}
    <div class="card-flat overflow-hidden enter d3">
        <div class="px-5 py-3.5" style="border-bottom:1px solid var(--color-line)">
            <h3 class="text-[14px] font-bold" style="color:var(--color-h)">Próximos pasos del curso</h3>
        </div>
        <div class="p-1">
            @foreach([
                ['mod' => 'M1', 'title' => 'Base de datos y modelos', 'desc' => 'Crear migraciones + modelos Business, Turn, Subscription', 'status' => 'pending'],
                ['mod' => 'M2', 'title' => 'Lógica de negocio', 'desc' => 'TurnoService + WhatsAppService', 'status' => 'pending'],
                ['mod' => 'M3', 'title' => 'WhatsApp Webhook', 'desc' => 'Conectar Twilio + recibir mensajes', 'status' => 'pending'],
                ['mod' => 'M4', 'title' => 'Dashboard en tiempo real', 'desc' => 'Componente Livewire con wire:poll', 'status' => 'pending'],
                ['mod' => 'M5', 'title' => 'Pantalla pública', 'desc' => 'Display para TV/tablet del local', 'status' => 'pending'],
                ['mod' => 'M6', 'title' => 'Automatización', 'desc' => 'Scheduler + cleanup de no-shows', 'status' => 'pending'],
                ['mod' => 'M7', 'title' => 'Los 6 módulos restantes', 'desc' => 'Cola, WhatsApp log, Historial, Reportes, Negocio, Suscripción', 'status' => 'pending'],
                ['mod' => 'M8', 'title' => 'Deploy + monetización', 'desc' => 'Servidor, SSL, WhatsApp producción, pricing', 'status' => 'pending'],
            ] as $step)
                <div class="flex items-center gap-4 px-5 py-3.5 transition-colors hover:bg-[var(--color-input)]" style="border-bottom:1px solid var(--color-line)">
                    <span class="av av-sm mono" style="font-size:10px;color:var(--color-accent)">{{ $step['mod'] }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-semibold" style="color:var(--color-h)">{{ $step['title'] }}</p>
                        <p class="text-[11px] mt-0.5" style="color:var(--color-sub)">{{ $step['desc'] }}</p>
                    </div>
                    <span class="bg bg-muted">Pendiente</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Design system showcase --}}
    <div class="card-flat p-5 mt-5 enter d4">
        <p class="label mb-3">Design system incluido</p>
        <div class="flex flex-wrap gap-2 mb-4">
            <span class="bg bg-ok">Success</span>
            <span class="bg bg-err">Error</span>
            <span class="bg bg-warn">Warning</span>
            <span class="bg bg-info">Info</span>
            <span class="bg bg-purple">Purple</span>
            <span class="bg bg-muted">Muted</span>
        </div>
        <div class="flex flex-wrap gap-2 mb-4">
            <button class="btn btn-accent btn-sm">Accent</button>
            <button class="btn btn-ghost btn-sm">Ghost</button>
        </div>
        <div class="flex items-center gap-3">
            <span class="dot dot-ok dot-pulse"></span>
            <span class="dot dot-err"></span>
            <span class="dot dot-warn"></span>
            <span class="dot dot-info"></span>
            <span class="text-[11px] mono" style="color:var(--color-mute)">← Status dots con glow</span>
        </div>
    </div>

    {{-- Theme hint --}}
    <p class="text-center text-[11px] mt-5 mono enter d5" style="color:var(--color-mute)">
        Prueba el botón flotante ↘ para cambiar de tema
    </p>
</div>
