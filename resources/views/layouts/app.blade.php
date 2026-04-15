<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0,viewport-fit=cover"/>
    <title>{{ $title ?? config('app.name', 'LFax') }}</title>

    {{-- Dynamic font loading based on selected theme --}}
    <link rel="preconnect" href="https://fonts.googleapis.com"/><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="{{ \App\Livewire\ThemeSwitcher::getFontsUrl() }}" rel="stylesheet"/>

    @vite(['resources/css/app.css','resources/js/app.js'])

    {{-- Dynamic theme variables injected into :root --}}
    <style>:root{ {!! \App\Livewire\ThemeSwitcher::getCSSVars() !!} }</style>

    <meta name="theme-color" content="{{ \App\Livewire\ThemeSwitcher::getCurrent()['vars']['--color-page'] }}">

    <style>
        body{margin:0;background:var(--color-page);color:var(--color-p);font-family:var(--font-sans);overflow:hidden}
        .shell{display:flex;height:100dvh}

        /* ═══ SIDEBAR ═══ */
        [data-nav="side"] .shell{display:flex;height:100dvh}
        [data-nav="side"] .sb{
            width:250px;min-width:250px;height:100dvh;
            background:var(--color-nav);border-right:1px solid var(--color-line);
            display:flex;flex-direction:column;z-index:100;overflow:hidden;
            transition:width .3s ease,min-width .3s ease,transform .3s ease;
        }
        [data-nav="side"] .sb.mini{width:62px;min-width:62px}
        [data-nav="side"] .sb.mini .hd{display:none!important}
        [data-nav="side"] .sb.mini .nl{justify-content:center;padding:9px 0;margin:1px 6px}
        [data-nav="side"] .topnav{display:none}
        @media(max-width:1024px){
            [data-nav="side"] .sb{position:fixed;left:0;top:0;z-index:200;transform:translateX(-100%)}
            [data-nav="side"] .sb.open{transform:translateX(0)}
        }

        /* ═══ TOP NAV ═══ */
        [data-nav="top"] .shell{display:flex;flex-direction:column;height:100dvh}
        [data-nav="top"] .sb{display:none!important}
        [data-nav="top"] #overlay{display:none!important}
        [data-nav="top"] .topnav{
            display:flex;align-items:center;gap:6px;
            background:var(--color-nav);border-bottom:1px solid var(--color-line);
            padding:0 20px;height:54px;min-height:54px;overflow-x:auto;
        }
        [data-nav="top"] .topnav .tnl{
            display:flex;align-items:center;gap:6px;
            padding:7px 12px;border-radius:var(--radius);
            color:var(--color-sub);font-size:13px;font-weight:500;
            text-decoration:none;white-space:nowrap;transition:all .12s;
        }
        [data-nav="top"] .topnav .tnl:hover{color:var(--color-p);background:var(--color-input)}
        [data-nav="top"] .topnav .tnl.on{color:var(--color-accent);background:var(--color-accent-muted)}
        [data-nav="top"] .topnav .tnl svg{width:16px;height:16px;opacity:.5}
        [data-nav="top"] .topnav .tnl.on svg{opacity:.85}
        [data-nav="top"] .topnav .sep{width:1px;height:24px;background:var(--color-line);margin:0 4px;flex-shrink:0}
        [data-nav="top"] .top-bar .sb-toggle{display:none}

        /* ═══ SHARED ═══ */
        .nl{
            display:flex;align-items:center;gap:9px;
            padding:8px 12px;margin:1px 8px;border-radius:var(--radius);
            color:var(--color-sub);font-size:13px;font-weight:500;
            cursor:pointer;transition:all .12s;text-decoration:none;position:relative;
        }
        .nl:hover{color:var(--color-p);background:var(--color-input)}
        .nl.on{color:var(--color-accent);background:var(--color-accent-muted)}
        .nl.on::before{content:'';position:absolute;left:0;top:50%;transform:translateY(-50%);width:3px;height:16px;border-radius:0 3px 3px 0;background:var(--color-accent)}
        .nl svg{width:17px;height:17px;flex-shrink:0;opacity:.45;transition:opacity .12s}
        .nl:hover svg,.nl.on svg{opacity:.85}
        .nl .tag{margin-left:auto}
        .cat{font-family:var(--font-mono);font-size:9px;font-weight:500;text-transform:uppercase;letter-spacing:.13em;color:var(--color-mute);padding:0 12px;margin:4px 0 2px}

        .top-bar{
            height:50px;min-height:50px;
            background:var(--color-nav);border-bottom:1px solid var(--color-line);
            display:flex;align-items:center;padding:0 18px;gap:10px;
        }
        .top-bar .search{
            background:var(--color-input);border:1px solid var(--color-line);
            color:var(--color-h);border-radius:var(--radius);
            padding:7px 12px 7px 32px;font-size:12.5px;
            font-family:var(--font-sans);outline:none;transition:all .15s;
            width:100%;max-width:240px;
        }
        .top-bar .search:focus{border-color:var(--color-accent);box-shadow:0 0 0 3px var(--color-accent-muted)}
        .top-bar .search::placeholder{color:var(--color-mute)}

        .main-content{flex:1;overflow-y:auto;padding:20px;padding-bottom:100px}
        @media(min-width:1025px){.main-content{padding-bottom:20px}}

        .bx{background:none;border:none;color:var(--color-sub);cursor:pointer;padding:6px;border-radius:var(--radius-sm);transition:all .12s}
        .bx:hover{background:var(--color-input);color:var(--color-p)}

        #overlay{position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:99}
        @media(min-width:1025px){#overlay{display:none!important}}

        .bnav{display:none;position:fixed;bottom:0;left:0;right:0;z-index:90;background:var(--color-nav);border-top:1px solid var(--color-line);padding:4px 0 env(safe-area-inset-bottom,6px)}
        @media(max-width:1024px){.bnav{display:flex;justify-content:space-around}}
        .bnav a,.bnav button{display:flex;flex-direction:column;align-items:center;gap:2px;background:none;border:none;cursor:pointer;color:var(--color-mute);font-size:9px;font-weight:600;padding:6px 12px;text-decoration:none;transition:color .12s}
        .bnav .on{color:var(--color-accent)}
    </style>
</head>
<body data-nav="side">

<div id="overlay" class="hidden" onclick="toggleSidebar()"></div>

<div class="shell">
    {{-- SIDEBAR --}}
    <aside id="sidebar" class="sb">
        <div class="flex items-center gap-2.5 px-4 pt-4 pb-2">
            <div class="w-8 h-8 flex items-center justify-center flex-shrink-0" style="background:var(--color-accent);border-radius:var(--radius);color:var(--color-accent-text)">
                @yield('brand-icon', '')
            </div>
            <div class="hd">
                <p class="text-[13px] font-bold leading-none" style="color:var(--color-h)">@yield('brand-name', config('app.name', 'LFax'))</p>
                <p class="text-[9px] mt-1" style="color:var(--color-mute)">@yield('brand-sub', '')</p>
            </div>
        </div>
        <div style="height:1px;background:var(--color-line);margin:6px 12px"></div>
        <nav class="flex-1 overflow-y-auto py-1 space-y-px">
            @yield('sidebar-nav')
            <div style="height:1px;background:var(--color-line);margin:10px 12px"></div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="nl w-full" style="border:none;cursor:pointer"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg><span class="hd">Cerrar sesión</span></button>
            </form>
        </nav>
        <div class="p-2.5" style="border-top:1px solid var(--color-line)">
            <div class="flex items-center gap-2.5 p-2 rounded-lg cursor-pointer transition-colors hover:bg-[var(--color-input)]">
                <div class="av av-md">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</div>
                <div class="hd overflow-hidden">
                    <p class="text-[12px] font-semibold leading-none truncate" style="color:var(--color-h)">{{ auth()->user()->name ?? 'User' }}</p>
                    <p class="text-[10px] mt-1 truncate" style="color:var(--color-sub)">{{ auth()->user()->email ?? '' }}</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col overflow-hidden">
        <div class="topnav">
            <div class="flex items-center gap-2.5 mr-4 flex-shrink-0">
                <div class="w-7 h-7 flex items-center justify-center" style="background:var(--color-accent);border-radius:var(--radius-sm);color:var(--color-accent-text)">@yield('brand-icon', '')</div>
                <span class="text-[13px] font-bold" style="color:var(--color-h)">@yield('brand-name', config('app.name'))</span>
            </div>
            <div class="sep"></div>
            @yield('topnav-links')
            <div class="flex items-center gap-3 ml-auto flex-shrink-0">
                <div class="av av-sm">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</div>
            </div>
        </div>

        <div class="top-bar">
            <button onclick="toggleSidebar()" class="bx sb-toggle lg:hidden"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><line x1="3" y1="7" x2="21" y2="7"/><line x1="3" y1="12" x2="15" y2="12"/><line x1="3" y1="17" x2="18" y2="17"/></svg></button>
            <div class="hidden sm:flex items-center gap-1.5 text-[11.5px]"><span style="color:var(--color-mute)">@yield('brand-name', config('app.name'))</span><span style="color:var(--color-line-strong)">/</span><span style="color:var(--color-p)">{{ $header ?? 'Dashboard' }}</span></div>
            <div class="flex-1 max-w-xs ml-3 hidden md:block relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5" style="color:var(--color-mute)" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" class="search" placeholder="Buscar..."/>
            </div>
            <div class="flex items-center gap-3 ml-auto">
                <div class="hidden lg:flex items-center gap-2 text-[10px] px-3 py-1.5 rounded-lg mono" style="background:var(--color-input);border:1px solid var(--color-line);color:var(--color-sub)">
                    <span class="dot dot-ok dot-pulse"></span>
                    <span id="live-clock"></span>
                </div>
                <div class="av av-sm">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</div>
            </div>
        </div>

        <div class="main-content">
            {{ $slot }}

            {{-- Theme Switcher floating button --}}
            <livewire:theme-switcher />
        </div>
    </div>
</div>

<div class="bnav">@yield('bottom-nav')</div>
</body>
</html>
