{{-- Theme Switcher — floating button + dropdown --}}
<div class="relative" style="z-index:999">

    {{-- Toggle button --}}
    <button wire:click="toggle"
        class="fixed bottom-24 right-5 lg:bottom-6 lg:right-6 w-11 h-11 rounded-xl flex items-center justify-center transition-all active:scale-95"
        style="background:var(--color-accent);color:var(--color-accent-text);box-shadow:0 4px 14px rgba(0,0,0,.25);border:none;cursor:pointer"
        title="Cambiar tema">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
        </svg>
    </button>

    {{-- Panel --}}
    @if($open)
        <div class="fixed bottom-40 right-5 lg:bottom-20 lg:right-6 w-72"
             style="background:var(--color-card);border:1px solid var(--color-line);border-radius:var(--radius-lg);box-shadow:var(--shadow-lg);overflow:hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-4 py-3" style="border-bottom:1px solid var(--color-line)">
                <div>
                    <p class="text-[13px] font-bold" style="color:var(--color-h)">Tema</p>
                    <p class="text-[10px] mt-0.5 mono" style="color:var(--color-sub)">{{ self::$presets[$current]['name'] ?? 'Custom' }}</p>
                </div>
                <button wire:click="toggle" style="background:none;border:none;cursor:pointer;color:var(--color-sub);padding:4px" title="Cerrar">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Presets --}}
            <div class="p-2 space-y-1 max-h-80 overflow-y-auto">
                @foreach(self::$presets as $key => $preset)
                    <button wire:click="setTheme('{{ $key }}')"
                        class="w-full flex items-center gap-3 p-2.5 rounded-lg transition-all text-left"
                        style="{{ $current === $key
                            ? 'background:var(--color-accent-muted);border:1px solid var(--color-accent-border)'
                            : 'background:transparent;border:1px solid transparent' }};cursor:pointer">

                        {{-- Color swatches --}}
                        <div class="flex flex-shrink-0 -space-x-1">
                            <span class="w-5 h-5 rounded-full border-2" style="background:{{ $preset['vars']['--color-page'] }};border-color:{{ $preset['vars']['--color-line'] }}"></span>
                            <span class="w-5 h-5 rounded-full border-2" style="background:{{ $preset['vars']['--color-card'] }};border-color:{{ $preset['vars']['--color-line'] }}"></span>
                            <span class="w-5 h-5 rounded-full border-2" style="background:{{ $preset['vars']['--color-accent'] }};border-color:{{ $preset['vars']['--color-line'] }}"></span>
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-[12px] font-semibold truncate" style="color:{{ $current === $key ? 'var(--color-accent)' : 'var(--color-h)' }}">
                                {{ $preset['name'] }}
                            </p>
                            <p class="text-[10px] mono" style="color:var(--color-sub)">{{ $preset['type'] }}</p>
                        </div>

                        {{-- Check --}}
                        @if($current === $key)
                            <svg class="w-4 h-4 flex-shrink-0" style="color:var(--color-accent)" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>
    @endif
</div>
