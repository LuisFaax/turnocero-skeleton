<div>
    <h1 class="text-[22px] font-bold mb-1" style="color:var(--color-h)">Iniciar sesión</h1>
    <p class="text-[13px] mb-6" style="color:var(--color-sub)">Accede a tu espacio de trabajo</p>

    @if(session('status'))
        <div class="card-flat p-3 mb-4"><p class="text-[12px]" style="color:var(--color-ok)">{{ session('status') }}</p></div>
    @endif

    <form wire:submit="authenticate">
        <div class="mb-4">
            <label class="label">Email</label>
            <input wire:model="email" type="email" class="field" placeholder="tu@correo.com" required autofocus>
            @error('email') <p class="text-[11px] mt-1 mono" style="color:var(--color-err)">{{ $message }}</p> @enderror
        </div>
        <div class="mb-5">
            <label class="label">Contraseña</label>
            <input wire:model="password" type="password" class="field" placeholder="••••••••" required>
            @error('password') <p class="text-[11px] mt-1 mono" style="color:var(--color-err)">{{ $message }}</p> @enderror
        </div>
        <div class="mb-5 flex items-center gap-2">
            <input wire:model="remember" type="checkbox" class="w-4 h-4 rounded" style="accent-color:var(--color-accent)">
            <span class="text-[12px]" style="color:var(--color-sub)">Recordarme</span>
        </div>
        <button type="submit" class="btn btn-accent w-full py-3" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="authenticate">Entrar</span>
            <span wire:loading wire:target="authenticate">Verificando...</span>
        </button>
    </form>
    <p class="text-[12px] text-center mt-5" style="color:var(--color-sub)">¿Primera vez? <a href="{{ route('register') }}" class="font-semibold" style="color:var(--color-accent)">Crear cuenta</a></p>
</div>
