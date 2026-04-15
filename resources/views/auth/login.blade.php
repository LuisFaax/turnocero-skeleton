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

        .a-split {
            display: flex;
            width: 100%;
            min-height: 100dvh
        }

        /* Left */
        .a-left {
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
            .a-left {
                display: flex
            }
        }

        .a-left .gw {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none
        }

        .a-left .gw1 {
            width: 300px;
            height: 300px;
            background: #f59e0b;
            opacity: .04;
            top: -50px;
            right: -50px
        }

        .a-left .gw2 {
            width: 200px;
            height: 200px;
            background: #f59e0b;
            opacity: .03;
            bottom: 10%;
            left: -30px
        }

        /* Right */
        .a-right {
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
            .a-right {
                justify-content: flex-start;
                padding-top: 40px
            }
        }

        .a-form {
            width: 100%;
            max-width: 420px
        }

        @media(max-width:1023px) {
            .a-form {
                max-width: 100%
            }
        }

        /* Features */
        .a-feat {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px;
            border-radius: 10px;
            transition: background .2s
        }

        .a-feat:hover {
            background: #222226
        }

        .a-fi {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0
        }

        .a-fi svg {
            width: 20px;
            height: 20px
        }

        /* Proof */
        .a-proof {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            border-radius: 12px;
            background: #222226;
            border: 1px solid #2e2e36
        }

        .a-avs {
            display: flex
        }

        .a-avs span {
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

        .a-avs span:first-child {
            margin-left: 0
        }

        /* Input */
        .a-input {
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

        .a-input:hover {
            border-color: #3e3e48;
            background: #323238
        }

        .a-input:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, .1);
            background: #323238
        }

        .a-input::placeholder {
            color: #55556a
        }

        .a-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #b0b0b8;
            margin-bottom: 8px
        }

        /* Button */
        .a-btn {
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

        .a-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, .25)
        }

        .a-btn:active {
            transform: translateY(0)
        }

        /* Divider */
        .a-div {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0
        }

        .a-div::before,
        .a-div::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #2e2e36
        }

        .a-div span {
            font-size: 11px;
            color: #55556a;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: .08em
        }

        /* Checkbox */
        .a-chk {
            width: 18px;
            height: 18px;
            border-radius: 5px;
            accent-color: #f59e0b;
            cursor: pointer
        }

        /* Trust */
        .a-trust {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: #55556a
        }

        .a-trust svg {
            width: 14px;
            height: 14px;
            opacity: .5
        }

        /* Error */
        .a-err {
            font-size: 13px;
            margin-top: 8px;
            font-weight: 500;
            color: #ef4444
        }

        /* Logo */
        .a-logo {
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

        .a-logo svg {
            width: 22px;
            height: 22px
        }

        /* Status */
        .a-status {
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
            background: rgba(34, 197, 94, .08);
            border: 1px solid rgba(34, 197, 94, .15)
        }

        .a-status p {
            font-size: 13px;
            font-weight: 500;
            color: #22c55e;
            margin: 0
        }
    </style>
    <link
        href="https://fonts.googleapis.com/css2?family=General+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet" />

    <div class="a-split">

        {{-- LEFT --}}
        <div class="a-left">
            <div class="gw gw1"></div>
            <div class="gw gw2"></div>
            <div style="position:relative;z-index:1">
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:40px">
                    <div class="a-logo"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg></div>
                    <div>
                        <h1 style="font-size:22px;font-weight:700;color:#f4f4f5">TurnoCero</h1>
                        <p style="font-size:12px;color:#78788a;margin-top:4px">Sistema de Turnos + WhatsApp</p>
                    </div>
                </div>
                <h2 style="font-size:28px;font-weight:700;line-height:1.3;color:#f4f4f5;margin-bottom:12px">Gestiona
                    turnos con<br><span style="color:#f59e0b">un mensaje de WhatsApp</span></h2>
                <p style="font-size:14px;color:#78788a;line-height:1.7;margin-bottom:32px">Tu cliente envía "turno" y
                    listo. Sin app, sin QR, sin registro.<br>Tú gestionas todo desde un dashboard en tiempo real.</p>
                <div style="display:flex;flex-direction:column;gap:4px;margin-bottom:40px">
                    @foreach ([['i' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 't' => 'WhatsApp nativo', 'd' => 'El cliente usa lo que ya tiene instalado', 'c' => '#22c55e'], ['i' => 'M13 10V3L4 14h7v7l9-11h-7z', 't' => 'Tiempo real', 'd' => 'Dashboard se actualiza cada 3 segundos', 'c' => '#f59e0b'], ['i' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 't' => 'Analytics completo', 'd' => 'Reportes, horarios pico, tasa de no-shows', 'c' => '#3b82f6'], ['i' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', 't' => 'Multi-negocio', 'd' => 'Escala a múltiples locales con un solo sistema', 'c' => '#8b5cf6']] as $f)
                        <div class="a-feat">
                            <div class="a-fi" style="background:{{ $f['c'] }}18;color:{{ $f['c'] }}"><svg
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
                <div class="a-proof">
                    <div class="a-avs">
                        <span style="background:#f59e0b30;color:#f59e0b">CM</span>
                        <span style="background:#3b82f630;color:#3b82f6">AL</span>
                        <span style="background:#22c55e30;color:#22c55e">JP</span>
                        <span style="background:#8b5cf630;color:#8b5cf6">MR</span>
                    </div>
                    <div>
                        <p style="font-size:13px;font-weight:700;color:#f4f4f5">+1,200 desarrolladores</p>
                        <p style="font-size:11px;color:#78788a;margin-top:3px">ya están construyendo con TurnoCero</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="a-right">
            <div class="a-form">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:32px">
                    <div class="a-logo"><svg fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <path
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg></div>
                    <div>
                        <p style="font-size:16px;font-weight:700;color:#f4f4f5">TurnoCero</p>
                        <p style="font-size:11px;color:#55556a;margin-top:3px">Turnos · WhatsApp</p>
                    </div>
                </div>

                <h2 style="font-size:26px;font-weight:700;color:#f4f4f5;margin-bottom:6px">Bienvenido de vuelta</h2>
                <p style="font-size:15px;color:#78788a;margin-bottom:28px">Ingresa a tu panel de control</p>

                <x-auth-session-status class="a-status" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div style="margin-bottom:20px">
                        <label class="a-label" for="email">Email</label>
                        <input id="email" name="email" type="email" class="a-input" placeholder="tu@correo.com"
                            value="{{ old('email') }}" required autofocus autocomplete="username">
                        @error('email')
                            <p class="a-err">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="margin-bottom:20px">
                        <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                            <label class="a-label" for="password" style="margin:0">Contraseña</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    style="font-size:13px;color:#f59e0b;text-decoration:none;font-weight:500">¿Olvidaste?</a>
                            @endif
                        </div>
                        <input id="password" name="password" type="password" class="a-input" placeholder="••••••••"
                            required autocomplete="current-password">
                        @error('password')
                            <p class="a-err">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px">
                        <input id="remember_me" name="remember" type="checkbox" class="a-chk">
                        <label for="remember_me" style="font-size:14px;color:#78788a;cursor:pointer">Mantener sesión
                            abierta</label>
                    </div>

                    <button type="submit" class="a-btn">Entrar a mi panel</button>
                </form>

                <div class="a-div"><span>o</span></div>

                <p style="text-align:center;font-size:15px;color:#78788a">¿Aún no tienes cuenta? <a
                        href="{{ route('register') }}" style="color:#f59e0b;text-decoration:none;font-weight:700">Crear
                        cuenta gratis →</a></p>

                <div style="display:flex;align-items:center;justify-content:center;gap:12px;margin-top:40px">
                    <div class="a-trust"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>SSL</div>
                    <span style="color:#2e2e36">·</span>
                    <div class="a-trust"><svg fill="none" stroke="currentColor" stroke-width="2"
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
