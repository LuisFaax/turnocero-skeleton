<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Pantalla de Turnos' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="{{ \App\Livewire\ThemeSwitcher::getFontsUrl() }}" rel="stylesheet"/>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>:root{ {!! \App\Livewire\ThemeSwitcher::getCSSVars() !!} }</style>
    <style>body{background:var(--color-page);font-family:var(--font-sans);margin:0}</style>
    <script>if('wakeLock' in navigator){navigator.wakeLock.request('screen').catch(()=>{})}</script>
</head>
<body>{{ $slot }}</body>
</html>
