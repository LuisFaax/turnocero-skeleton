{{--
    TurnoCero Navigation — plug into LFax Engine layout
    Include this in your Livewire components or create a wrapper layout

    Usage in component:
    #[Layout('layouts.turnocero')]
--}}

@extends('layouts.app')

@section('brand-icon')
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
@endsection

@section('brand-name', 'TurnoCero')
@section('brand-sub', 'Turnos · WhatsApp')

@section('sidebar-nav')
    <div class="cat hd mt-0.5">Turnos</div>
    <a href="{{ route('dashboard') }}" class="nl {{ request()->routeIs('dashboard') ? 'on' : '' }}"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg><span class="hd">Dashboard</span></a>
    <a href="{{ route('turnos') }}" class="nl {{ request()->routeIs('turnos') ? 'on' : '' }}"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg><span class="hd">Cola de Turnos</span></a>
    <a href="{{ route('whatsapp') }}" class="nl {{ request()->routeIs('whatsapp') ? 'on' : '' }}"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg><span class="hd">WhatsApp</span><span class="tag hd"><span class="dot dot-ok dot-pulse"></span></span></a>
    <a href="{{ route('historial') }}" class="nl {{ request()->routeIs('historial') ? 'on' : '' }}"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span class="hd">Historial</span></a>

    <div class="cat hd mt-3">Negocio</div>
    <a href="{{ route('negocio') }}" class="nl {{ request()->routeIs('negocio') ? 'on' : '' }}"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg><span class="hd">Mi Negocio</span></a>
    <a href="{{ route('reportes') }}" class="nl {{ request()->routeIs('reportes') ? 'on' : '' }}"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg><span class="hd">Reportes</span></a>
    <a href="{{ route('suscripcion') }}" class="nl {{ request()->routeIs('suscripcion') ? 'on' : '' }}"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg><span class="hd">Suscripción</span></a>

    <div class="cat hd mt-3">Sistema</div>
    <a href="{{ route('ajustes') }}" class="nl {{ request()->routeIs('ajustes') ? 'on' : '' }}"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg><span class="hd">Ajustes</span></a>
@endsection

@section('topnav-links')
    <a href="{{ route('dashboard') }}" class="tnl {{ request()->routeIs('dashboard') ? 'on' : '' }}"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg>Dashboard</a>
    <a href="{{ route('turnos') }}" class="tnl {{ request()->routeIs('turnos') ? 'on' : '' }}"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>Turnos</a>
    <a href="{{ route('whatsapp') }}" class="tnl {{ request()->routeIs('whatsapp') ? 'on' : '' }}">WhatsApp</a>
    <a href="{{ route('historial') }}" class="tnl {{ request()->routeIs('historial') ? 'on' : '' }}">Historial</a>
    <div class="sep"></div>
    <a href="{{ route('negocio') }}" class="tnl {{ request()->routeIs('negocio') ? 'on' : '' }}">Negocio</a>
    <a href="{{ route('reportes') }}" class="tnl {{ request()->routeIs('reportes') ? 'on' : '' }}">Reportes</a>
    <a href="{{ route('ajustes') }}" class="tnl {{ request()->routeIs('ajustes') ? 'on' : '' }}">Ajustes</a>
@endsection

@section('bottom-nav')
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard')?'on':'' }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg>Inicio</a>
    <a href="{{ route('turnos') }}" class="{{ request()->routeIs('turnos')?'on':'' }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>Turnos</a>
    <a href="{{ route('reportes') }}" class="{{ request()->routeIs('reportes')?'on':'' }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/></svg>Stats</a>
    <button onclick="toggleSidebar()"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><line x1="3" y1="7" x2="21" y2="7"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="17" x2="21" y2="17"/></svg>Menú</button>
@endsection
