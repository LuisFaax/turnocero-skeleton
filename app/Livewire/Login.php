<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

/**
 * Login — Componente de autenticación.
 *
 * Usa el layout guest (sin sidebar).
 * Ref: https://livewire.laravel.com/docs/components#layouts
 */
#[Layout('layouts.guest')]
#[Title('Iniciar Sesión')]
class Login extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required|min:6')]
    public string $password = '';

    public bool $remember = false;

    public function authenticate(): void
    {
        $this->validate();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->addError('email', 'Las credenciales no coinciden con nuestros registros.');
            return;
        }

        session()->regenerate();

        // IMPORTANTE: No usar redirect() con navigate: true.
        // En Livewire 4 con layouts Blade (no Volt), navigate: true
        // causa renderizado parcial del layout post-login.
        $this->redirect(route('dashboard'));
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
