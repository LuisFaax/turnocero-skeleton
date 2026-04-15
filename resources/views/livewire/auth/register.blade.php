<div>
    <h1 class="text-[22px] font-bold mb-1" style="color:var(--color-h)">Crear cuenta</h1>
    <p class="text-[13px] mb-6" style="color:var(--color-sub)">Empieza a construir tu SaaS de turnos</p>

    <form wire:submit="register">
        <div class="mb-4">
            <label class="label">Nombre</label>
            <input wire:model="name" type="text" class="field" placeholder="Tu nombre" required autofocus>
            @error('name') <p class="text-[11px] mt-1 mono" style="color:var(--color-err)">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="label">Email</label>
            <input wire:model="email" type="email" class="field" placeholder="tu@correo.com" required>
            @error('email') <p class="text-[11px] mt-1 mono" style="color:var(--color-err)">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="label">Contraseña</label>
            <input wire:model="password" type="password" class="field" placeholder="Mínimo 8 caracteres" required>
            @error('password') <p class="text-[11px] mt-1 mono" style="color:var(--color-err)">{{ $message }}</p> @enderror
        </div>
        <div class="mb-5">
            <label class="label">Confirmar contraseña</label>
            <input wire:model="password_confirmation" type="password" class="field" placeholder="Repite tu contraseña" required>
        </div>
        <button type="submit" class="btn btn-accent w-full py-3" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="register">Crear cuenta</span>
            <span wire:loading wire:target="register">Creando...</span>
        </button>
    </form>
    <p class="text-[12px] text-center mt-5" style="color:var(--color-sub)">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="font-semibold" style="color:var(--color-accent)">Iniciar sesión</a></p>
</div>
