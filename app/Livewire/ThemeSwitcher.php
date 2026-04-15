<?php

namespace App\Livewire;

use Livewire\Component;

/**
 * ThemeSwitcher — Componente Livewire para cambiar el tema visual en tiempo real.
 *
 * Funciona inyectando CSS variables dinámicamente en el <style> del layout.
 * La selección se persiste en la sesión del usuario.
 *
 * Uso en el layout:
 *   <style>:root{ {!! \App\Livewire\ThemeSwitcher::getCSSVars() !!} }</style>
 *   <link href="{{ \App\Livewire\ThemeSwitcher::getFontsUrl() }}" rel="stylesheet"/>
 *   <livewire:theme-switcher />
 */
class ThemeSwitcher extends Component
{
    public string $current = 'slate-noir';
    public bool $open = false;

    /**
     * Presets de temas.
     * Cada preset define TODAS las CSS variables que el design system necesita.
     * Para agregar un preset nuevo, copia uno existente y cambia los valores.
     */
    public static array $presets = [
        'slate-noir' => [
            'name' => 'Slate Noir',
            'type' => 'dark',
            'fonts_url' => 'https://fonts.googleapis.com/css2?family=General+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap',
            'vars' => [
                '--color-accent' => '#f59e0b', '--color-accent-hover' => '#d97706',
                '--color-accent-text' => '#000000', '--color-accent-muted' => 'rgba(245,158,11,0.10)',
                '--color-accent-border' => 'rgba(245,158,11,0.20)',
                '--color-page' => '#121214', '--color-nav' => '#1a1a1e',
                '--color-card' => '#222226', '--color-input' => '#2a2a2f', '--color-elevated' => '#323238',
                '--color-h' => '#f4f4f5', '--color-p' => '#b0b0b8',
                '--color-sub' => '#78788a', '--color-mute' => '#55556a',
                '--color-line' => '#2e2e36', '--color-line-hover' => '#3e3e48', '--color-line-strong' => '#4a4a56',
                '--color-ok' => '#22c55e', '--color-err' => '#ef4444',
                '--color-warn' => '#f59e0b', '--color-info' => '#3b82f6', '--color-purple' => '#8b5cf6',
                '--font-sans' => "'General Sans', system-ui, sans-serif",
                '--font-mono' => "'JetBrains Mono', ui-monospace, monospace",
                '--radius-sm' => '6px', '--radius' => '10px', '--radius-lg' => '14px', '--radius-xl' => '18px',
                '--shadow' => '0 1px 3px rgba(0,0,0,0.2), 0 1px 2px rgba(0,0,0,0.1)',
                '--shadow-lg' => '0 4px 12px rgba(0,0,0,0.25)',
            ],
        ],
        'warm-sand' => [
            'name' => 'Warm Sand', 'type' => 'light',
            'fonts_url' => 'https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap',
            'vars' => [
                '--color-accent' => '#c2410c', '--color-accent-hover' => '#9a3412',
                '--color-accent-text' => '#ffffff', '--color-accent-muted' => 'rgba(194,65,12,0.08)',
                '--color-accent-border' => 'rgba(194,65,12,0.15)',
                '--color-page' => '#faf8f5', '--color-nav' => '#f0ece4',
                '--color-card' => '#ffffff', '--color-input' => '#f5f1ea', '--color-elevated' => '#ebe6dc',
                '--color-h' => '#1a1a1a', '--color-p' => '#44403c',
                '--color-sub' => '#78716c', '--color-mute' => '#a8a29e',
                '--color-line' => '#e5dfd5', '--color-line-hover' => '#d4cdc0', '--color-line-strong' => '#c4bcaf',
                '--color-ok' => '#16a34a', '--color-err' => '#dc2626',
                '--color-warn' => '#d97706', '--color-info' => '#2563eb', '--color-purple' => '#7c3aed',
                '--font-sans' => "'Source Sans 3', system-ui, sans-serif",
                '--font-mono' => "'IBM Plex Mono', ui-monospace, monospace",
                '--radius-sm' => '6px', '--radius' => '10px', '--radius-lg' => '14px', '--radius-xl' => '18px',
                '--shadow' => '0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04)',
                '--shadow-lg' => '0 4px 12px rgba(0,0,0,0.08)',
            ],
        ],
        'cool-mist' => [
            'name' => 'Cool Mist', 'type' => 'light',
            'fonts_url' => 'https://fonts.googleapis.com/css2?family=General+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap',
            'vars' => [
                '--color-accent' => '#4f46e5', '--color-accent-hover' => '#4338ca',
                '--color-accent-text' => '#ffffff', '--color-accent-muted' => 'rgba(79,70,229,0.08)',
                '--color-accent-border' => 'rgba(79,70,229,0.15)',
                '--color-page' => '#f3f4f8', '--color-nav' => '#eaecf2',
                '--color-card' => '#ffffff', '--color-input' => '#f0f1f6', '--color-elevated' => '#e4e6ee',
                '--color-h' => '#111827', '--color-p' => '#374151',
                '--color-sub' => '#6b7280', '--color-mute' => '#9ca3af',
                '--color-line' => '#e2e5ee', '--color-line-hover' => '#cdd1de', '--color-line-strong' => '#b8bece',
                '--color-ok' => '#059669', '--color-err' => '#e11d48',
                '--color-warn' => '#d97706', '--color-info' => '#2563eb', '--color-purple' => '#7c3aed',
                '--font-sans' => "'General Sans', system-ui, sans-serif",
                '--font-mono' => "'JetBrains Mono', ui-monospace, monospace",
                '--radius-sm' => '6px', '--radius' => '10px', '--radius-lg' => '14px', '--radius-xl' => '18px',
                '--shadow' => '0 1px 3px rgba(0,0,0,0.04), 0 1px 2px rgba(0,0,0,0.02)',
                '--shadow-lg' => '0 4px 12px rgba(0,0,0,0.06)',
            ],
        ],
        'midnight-indigo' => [
            'name' => 'Midnight Indigo', 'type' => 'dark',
            'fonts_url' => 'https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=DM+Mono:wght@300;400;500&display=swap',
            'vars' => [
                '--color-accent' => '#6366f1', '--color-accent-hover' => '#4f46e5',
                '--color-accent-text' => '#ffffff', '--color-accent-muted' => 'rgba(99,102,241,0.10)',
                '--color-accent-border' => 'rgba(99,102,241,0.20)',
                '--color-page' => '#0c1222', '--color-nav' => '#111827',
                '--color-card' => '#1a2235', '--color-input' => '#212d44', '--color-elevated' => '#2a3752',
                '--color-h' => '#f1f5f9', '--color-p' => '#94a3b8',
                '--color-sub' => '#64748b', '--color-mute' => '#475569',
                '--color-line' => '#1e2d4a', '--color-line-hover' => '#2a3d5e', '--color-line-strong' => '#334d72',
                '--color-ok' => '#10b981', '--color-err' => '#f43f5e',
                '--color-warn' => '#f59e0b', '--color-info' => '#3b82f6', '--color-purple' => '#8b5cf6',
                '--font-sans' => "'Instrument Sans', system-ui, sans-serif",
                '--font-mono' => "'DM Mono', ui-monospace, monospace",
                '--radius-sm' => '6px', '--radius' => '10px', '--radius-lg' => '14px', '--radius-xl' => '18px',
                '--shadow' => '0 1px 3px rgba(0,0,0,0.3), 0 1px 2px rgba(0,0,0,0.2)',
                '--shadow-lg' => '0 4px 12px rgba(0,0,0,0.35)',
            ],
        ],
        'forest-dew' => [
            'name' => 'Forest Dew', 'type' => 'light',
            'fonts_url' => 'https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700&family=Fira+Code:wght@400;500&display=swap',
            'vars' => [
                '--color-accent' => '#15803d', '--color-accent-hover' => '#166534',
                '--color-accent-text' => '#ffffff', '--color-accent-muted' => 'rgba(21,128,61,0.08)',
                '--color-accent-border' => 'rgba(21,128,61,0.15)',
                '--color-page' => '#f4f7f4', '--color-nav' => '#eaf0ea',
                '--color-card' => '#ffffff', '--color-input' => '#f0f4f0', '--color-elevated' => '#e2eae2',
                '--color-h' => '#1a2e1a', '--color-p' => '#365635',
                '--color-sub' => '#5c7a5b', '--color-mute' => '#8aab89',
                '--color-line' => '#d8e2d8', '--color-line-hover' => '#c0cfc0', '--color-line-strong' => '#a8b8a8',
                '--color-ok' => '#15803d', '--color-err' => '#be123c',
                '--color-warn' => '#b45309', '--color-info' => '#1d4ed8', '--color-purple' => '#7c3aed',
                '--font-sans' => "'Nunito Sans', system-ui, sans-serif",
                '--font-mono' => "'Fira Code', ui-monospace, monospace",
                '--radius-sm' => '6px', '--radius' => '12px', '--radius-lg' => '16px', '--radius-xl' => '20px',
                '--shadow' => '0 1px 3px rgba(0,0,0,0.04), 0 1px 2px rgba(0,0,0,0.02)',
                '--shadow-lg' => '0 4px 12px rgba(0,0,0,0.06)',
            ],
        ],
        'ocean-breeze' => [
            'name' => 'Ocean Breeze', 'type' => 'light',
            'fonts_url' => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap',
            'vars' => [
                '--color-accent' => '#0369a1', '--color-accent-hover' => '#075985',
                '--color-accent-text' => '#ffffff', '--color-accent-muted' => 'rgba(3,105,161,0.08)',
                '--color-accent-border' => 'rgba(3,105,161,0.15)',
                '--color-page' => '#f0f7ff', '--color-nav' => '#e6f0fa',
                '--color-card' => '#ffffff', '--color-input' => '#ebf3fc', '--color-elevated' => '#d8e8f6',
                '--color-h' => '#0c2d48', '--color-p' => '#1e4d6e',
                '--color-sub' => '#4a7fa0', '--color-mute' => '#7bacc8',
                '--color-line' => '#d0e1f2', '--color-line-hover' => '#b0cde6', '--color-line-strong' => '#90b9da',
                '--color-ok' => '#0d9488', '--color-err' => '#e11d48',
                '--color-warn' => '#ca8a04', '--color-info' => '#0369a1', '--color-purple' => '#7c3aed',
                '--font-sans' => "'Plus Jakarta Sans', system-ui, sans-serif",
                '--font-mono' => "'Space Mono', ui-monospace, monospace",
                '--radius-sm' => '6px', '--radius' => '12px', '--radius-lg' => '14px', '--radius-xl' => '18px',
                '--shadow' => '0 1px 3px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.03)',
                '--shadow-lg' => '0 4px 12px rgba(0,0,0,0.08)',
            ],
        ],
    ];

    public function mount(): void
    {
        $this->current = session('lfax_theme', 'slate-noir');
    }

    public function setTheme(string $key): void
    {
        if (! isset(self::$presets[$key])) {
            return;
        }

        $this->current = $key;
        session(['lfax_theme' => $key]);
        $this->open = false;

        // Forzar reload para aplicar las nuevas CSS variables y Google Fonts
        $this->js('window.location.reload()');
    }

    public function toggle(): void
    {
        $this->open = ! $this->open;
    }

    /** Obtener el preset actual desde la sesión. */
    public static function getCurrent(): array
    {
        $key = session('lfax_theme', 'slate-noir');
        return self::$presets[$key] ?? self::$presets['slate-noir'];
    }

    /** Generar string de CSS variables para inyectar en :root. */
    public static function getCSSVars(): string
    {
        $theme = self::getCurrent();
        $css = '';
        foreach ($theme['vars'] as $prop => $val) {
            $css .= "{$prop}:{$val};";
        }
        return $css;
    }

    /** Obtener la URL de Google Fonts del preset actual. */
    public static function getFontsUrl(): string
    {
        return self::getCurrent()['fonts_url'];
    }

    public function render()
    {
        return view('livewire.theme-switcher');
    }
}
