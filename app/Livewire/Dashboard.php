<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Dashboard — Placeholder.
 *
 * En el curso construirás este componente con:
 * - Métricas en tiempo real (wire:poll)
 * - Cola de turnos
 * - Acciones (llamar, completar, no-show)
 * - Propiedades computadas con #[Computed]
 */
#[Layout('layouts.turnocero')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.dashboard');
    }
}
