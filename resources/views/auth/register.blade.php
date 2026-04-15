<x-guest-layout>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box
        }

        html,
        body {
            width: 100%;
            min-height: 100dvh;
            background: #121214;
            font-family: 'General Sans', system-ui, sans-serif
        }

        .r-split {
            display: flex;
            width: 100%;
            min-height: 100dvh
        }

        .r-left {
            display: none;
            flex-direction: column;
            justify-content: center;
            width: 45%;
            padding: 48px;
            position: relative;
            overflow: hidden;
            background: #1a1a1e;
            border-right: 1px solid #2e2e36
        }

        @media(min-width:1024px) {
            .r-left {
                display: flex
            }
        }

        .r-left .gw {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none
        }

        .r-left .gw1 {
            width: 300px;
            height: 300px;
            background: #f59e0b;
            opacity: .04;
            top: -50px;
            right: -50px
        }

        .r-left .gw2 {
            width: 200px;
            height: 200px;
            background: #f59e0b;
            opacity: .03;
            bottom: 10%;
            left: -30px
        }

        .r-right {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 24px;
            overflow-y: auto;
            background: #121214
        }

        @media(max-width:1023px) {
            .r-right {
                justify-content: flex-start;
                padding-top: 40px
            }
        }

        .r-form {
            width: 100%;
            max-width: 420px
        }

        @media(max-width:1023px) {
            .r-form {
                max-width: 100%
            }
        }

        .r-feat {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px;
            border-radius: 10px;
            transition: background .2s
        }

        .r-feat:hover {
            background: #222226
        }

        .r-fi {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0
        }

        .r-fi svg {
            width: 20px;
            height: 20px
        }

        .r-proof {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            border-radius: 12px;
            background: #222226;
            border: 1px solid #2e2e36
        }

        .r-avs {
            display: flex
        }

        .r-avs span {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            margin-left: -8px;
            border: 2.5px solid #1a1a1e
        }

        .r-avs span:first-child {
            margin-left: 0
        }

        .r-input {
            width: 100%;
            background: #2a2a2f;
            border: 1.5px solid #2e2e36;
            color: #f4f4f5;
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 15px;
            font-family: 'General Sans', system-ui, sans-serif;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s
        }

        .r-input:hover {
            border-color: #3e3e48;
            background: #323238
        }

        .r-input:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, .1);
            background: #323238
        }

        .r-input::placeholder {
            color: #55556a
        }

        .r-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #b0b0b8;
            margin-bottom: 8px
        }

        .r-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            font-family: 'General Sans', system-ui, sans-serif;
            cursor: pointer;
            transition: all .2s;
            background: #f59e0b;
            color: #000;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .2)
        }

        .r-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, .25)
        }

        .r-btn:active {
            transform: translateY(0)
        }

        .r-div {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0
        }

        .r-div::before,
        .r-div::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #2e2e36
        }

        .r-div span {
            font-size: 11px;
            color: #55556a;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: .08em
        }

        .r-trust {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: #55556a
        }

        .r-trust svg {
            width: 14px;
            height: 14px;
            opacity: .5
        }

        .r-err {
            font-size: 13px;
            margin-top: 8px;
            font-weight: 500;
            color: #ef4444
        }

        .r-logo {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #f59e0b;
            color: #000
        }

        .r-logo svg {
            width: 22px;
            height: 22px
        }

        .r-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            background: rgba(245, 158, 11, .1);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, .18);
            font-family: 'JetBrains Mono', monospace
        }

        .r-instant {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
            color: #78788a
        }

        .r-instant svg {
            width: 16px;
            height: 16px;
            color: #22c55e
        }
    </style>
    <link
        href="https://fonts.googleapis.com/css2?family=General+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet" />

    <div class="r-split">

        {{-- LEFT --}}
        <div class="r-left">
            <div class="gw gw1"></div>
            <div class="gw gw2"></div>
            <div style="position:relative;z-index:1">
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:40px">
                    <div class="r-logo"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg></div>
                    <div>
                        <h1 style="font-size:22px;font-weight:700;color:#f4f4f5">TurnoCero</h1>
                        <p style="font-size:12px;color:#78788a;margin-top:4px">Sistema de Turnos + WhatsApp</p>
                    </div>
                </div>
                <h2 style="font-size:28px;font-weight:700;line-height:1.3;color:#f4f4f5;margin-bottom:12px">Únete a la
                    nueva<br><span style="color:#f59e0b">generación de developers</span></h2>
                <p style="font-size:14px;color:#78788a;line-height:1.7;margin-bottom:32px">Construye un SaaS real con 3
                    tablas y WhatsApp.<br>Véndelo mañana mismo a cualquier negocio de tu ciudad.</p>
                <div style="display:flex;flex-direction:column;gap:4px;margin-bottom:40px">
                    @foreach ([['i' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 't' => 'WhatsApp nativo', 'd' => 'El cliente usa lo que ya tiene instalado', 'c' => '#22c55e'], ['i' => 'M13 10V3L4 14h7v7l9-11h-7z', 't' => 'Tiempo real', 'd' => 'Dashboard se actualiza cada 3 segundos', 'c' => '#f59e0b'], ['i' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 't' => 'Analytics completo', 'd' => 'Reportes, horarios pico, tasa de no-shows', 'c' => '#3b82f6'], ['i' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 't' => 'Monetizable', 'd' => 'Plan Pro $199/mes · 10 clientes = $1,990/mes', 'c' => '#8b5cf6']] as $f)
                        <div class="r-feat">
                            <div class="r-fi" style="background:{{ $f['c'] }}18;color:{{ $f['c'] }}"><svg
                                    fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path d="{{ $f['i'] }}" />
                                </svg></div>
                            <div>
                                <p style="font-size:13px;font-weight:600;color:#f4f4f5">{{ $f['t'] }}</p>
                                <p style="font-size:12px;color:#78788a;margin-top:4px">{{ $f['d'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="r-proof">
                    <div class="r-avs">
                        <span style="background:#f59e0b30;color:#f59e0b">CM</span>
                        <span style="background:#3b82f630;color:#3b82f6">AL</span>
                        <span style="background:#22c55e30;color:#22c55e">JP</span>
                        <span style="background:#8b5cf630;color:#8b5cf6">MR</span>
                    </div>
                    <div>
                        <p style="font-size:13px;font-weight:700;color:#f4f4f5">+1,200 desarrolladores</p>
                        <p style="font-size:11px;color:#78788a;margin-top:3px">ya están creando proyectos reales</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="r-right">
            <div class="r-form">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:32px">
                    <div class="r-logo"><svg fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <path
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg></div>
                    <div>
                        <p style="font-size:16px;font-weight:700;color:#f4f4f5">TurnoCero</p>
                        <p style="font-size:11px;color:#55556a;margin-top:3px">Turnos · WhatsApp</p>
                    </div>
                </div>

                <h2 style="font-size:26px;font-weight:700;color:#f4f4f5;margin-bottom:6px">Crea tu cuenta</h2>
                <p style="font-size:15px;color:#78788a;margin-bottom:16px">Empieza a construir tu SaaS de turnos</p>

                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:28px">
                    @foreach (['Laravel 13', 'Livewire 4', 'Tailwind v4', 'WhatsApp', 'MySQL'] as $t)
                        <span class="r-badge">{{ $t }}</span>
                    @endforeach
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div style="margin-bottom:16px">
                        <label class="r-label" for="name">Nombre completo</label>
                        <input id="name" name="name" type="text" class="r-input" placeholder="Tu nombre"
                            value="{{ old('name') }}" required autofocus autocomplete="name">
                        @error('name')
                            <p class="r-err">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="margin-bottom:16px">
                        <label class="r-label" for="email">Email</label>
                        <input id="email" name="email" type="email" class="r-input" placeholder="tu@correo.com"
                            value="{{ old('email') }}" required autocomplete="username">
                        @error('email')
                            <p class="r-err">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="margin-bottom:16px">
                        <label class="r-label" for="password">Contraseña</label>
                        <input id="password" name="password" type="password" class="r-input"
                            placeholder="Mínimo 8 caracteres" required autocomplete="new-password">
                        @error('password')
                            <p class="r-err">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="margin-bottom:24px">
                        <label class="r-label" for="password_confirmation">Confirmar contraseña</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="r-input"
                            placeholder="Repite tu contraseña" required autocomplete="new-password">
                    </div>

                    <button type="submit" class="r-btn">Crear cuenta gratis</button>
                </form>

                <div class="r-instant">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span style="font-size:13px;font-weight:500">Acceso inmediato · Sin tarjeta de crédito</span>
                </div>

                <div class="r-div"><span>o</span></div>

                <p style="text-align:center;font-size:15px;color:#78788a">¿Ya tienes cuenta? <a
                        href="{{ route('login') }}"
                        style="color:#f59e0b;text-decoration:none;font-weight:700">Iniciar sesión →</a></p>

                <div style="display:flex;align-items:center;justify-content:center;gap:12px;margin-top:40px">
                    <div class="r-trust"><svg fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>SSL</div>
                    <span style="color:#2e2e36">·</span>
                    <div class="r-trust"><svg fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>GDPR</div>
                </div>
                <p
                    style="text-align:center;font-size:10px;margin-top:10px;color:#55556a;font-family:'JetBrains Mono',monospace">
                    by <a href="https://atentidevs.com" target="_blank"
                        style="color:#f59e0b;text-decoration:none;font-weight:600">atentidevs.com</a></p>
            </div>
        </div>
    </div>
</x-guest-layout>
