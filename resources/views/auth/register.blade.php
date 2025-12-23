<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registro - LIBRES</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* ==================== VARIABLES DE TEMA ==================== */
        :root {
            --libres-gold: #d4a520;
            --libres-gold-light: #f0c040;
            --libres-green: #2d8f4e;
            --libres-green-light: #47b06b;
            --libres-green-dark: #1e7a3d;
            --libres-white: #ffffff;
            
            --bg-primary: linear-gradient(135deg, #f0f9f4 0%, #e8f5e9 50%, #f5f5dc 100%);
            --bg-secondary: #ffffff;
            --text-primary: #1a1a2e;
            --text-secondary: #4a5568;
            --text-muted: #718096;
            --card-bg: rgba(255, 255, 255, 0.85);
            --card-border: rgba(45, 143, 78, 0.2);
            --input-bg: rgba(255, 255, 255, 0.9);
            --input-border: rgba(45, 143, 78, 0.3);
            --input-focus: rgba(45, 143, 78, 0.5);
            --shadow-color: rgba(45, 143, 78, 0.15);
        }

        [data-theme="dark"] {
            --bg-primary: linear-gradient(135deg, #0f1419 0%, #1a2a1f 50%, #1f2d1a 100%);
            --bg-secondary: #1a1a2e;
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --card-bg: rgba(30, 40, 35, 0.85);
            --card-border: rgba(212, 165, 32, 0.3);
            --input-bg: rgba(20, 30, 25, 0.8);
            --input-border: rgba(212, 165, 32, 0.3);
            --input-focus: rgba(212, 165, 32, 0.5);
            --shadow-color: rgba(0, 0, 0, 0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-primary);
            min-height: 100vh;
            color: var(--text-primary);
            transition: all 0.3s ease;
            overflow-x: hidden;
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .auth-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 1rem 2rem;
            display: flex;
            justify-content: flex-end;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
        }

        [data-theme="dark"] .auth-header {
            background: rgba(0, 0, 0, 0.2);
        }

        .auth-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6rem 1.5rem 2rem;
        }

        .auth-content {
            width: 100%;
            max-width: 520px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
        }

        .auth-card {
            width: 100%;
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 
                0 4px 6px -1px var(--shadow-color),
                0 10px 20px -5px var(--shadow-color),
                0 20px 50px -12px var(--shadow-color);
            transition: all 0.3s ease;
        }

        .auth-card:hover {
            transform: translateY(-2px);
            box-shadow: 
                0 8px 12px -2px var(--shadow-color),
                0 16px 32px -8px var(--shadow-color);
        }

        .auth-title {
            font-size: 1.75rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .auth-subtitle {
            font-size: 0.95rem;
            color: var(--text-muted);
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.4rem;
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        .form-label .required {
            color: var(--libres-gold);
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            color: var(--text-muted);
            pointer-events: none;
            transition: color 0.3s ease;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            background: var(--input-bg);
            border: 2px solid var(--input-border);
            border-radius: 12px;
            color: var(--text-primary);
            font-size: 0.95rem;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-control.no-icon {
            padding-left: 1rem;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--libres-green);
            box-shadow: 0 0 0 4px var(--input-focus);
        }

        .form-control:focus + .input-icon,
        .form-control:focus ~ .input-icon {
            color: var(--libres-green);
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%234a5568'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1rem;
            padding-right: 2.5rem;
        }

        [data-theme="dark"] select.form-control {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23cbd5e1'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        }

        .form-hint {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 0.35rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 480px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.875rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .btn-primary {
            width: 100%;
            background: linear-gradient(135deg, var(--libres-green) 0%, var(--libres-green-light) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(45, 143, 78, 0.4);
            margin-top: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(45, 143, 78, 0.5);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-icon {
            width: 20px;
            height: 20px;
        }

        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .auth-link {
            color: var(--libres-green);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .auth-link:hover {
            color: var(--libres-green-light);
            text-decoration: underline;
        }

        .alert {
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            font-size: 0.875rem;
        }

        .alert-icon {
            flex-shrink: 0;
            width: 18px;
            height: 18px;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #dc2626;
        }

        [data-theme="dark"] .alert-error {
            color: #fca5a5;
        }

        .alert ul {
            margin: 0;
            padding-left: 1rem;
        }

        .theme-toggle {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 9999px;
            color: var(--text-primary);
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .theme-toggle:hover {
            background: var(--libres-green);
            border-color: var(--libres-green);
            color: white;
            transform: scale(1.02);
        }

        .theme-icon {
            width: 20px;
            height: 20px;
            transition: all 0.3s ease;
        }

        .theme-icon--sun { display: none; }
        .theme-icon--moon { display: block; }
        .theme-label--light { display: none; }
        .theme-label--dark { display: inline; }

        [data-theme="dark"] .theme-icon--sun { display: block; }
        [data-theme="dark"] .theme-icon--moon { display: none; }
        [data-theme="dark"] .theme-label--light { display: inline; }
        [data-theme="dark"] .theme-label--dark { display: none; }

        .bg-decoration {
            position: fixed;
            pointer-events: none;
            z-index: -1;
        }

        .bg-decoration--1 {
            top: -10%;
            right: -10%;
            width: 50vw;
            height: 50vw;
            background: radial-gradient(circle, rgba(45, 143, 78, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .bg-decoration--2 {
            bottom: -15%;
            left: -10%;
            width: 60vw;
            height: 60vw;
            background: radial-gradient(circle, rgba(212, 165, 32, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        @media (max-width: 480px) {
            .auth-container {
                padding: 5rem 1rem 1.5rem;
            }

            .auth-card {
                padding: 1.75rem;
                border-radius: 20px;
            }

            .auth-title {
                font-size: 1.4rem;
            }

            .theme-label--light,
            .theme-label--dark {
                display: none !important;
            }

            .theme-toggle {
                padding: 0.6rem;
            }
        }

        @media (min-width: 768px) {
            .auth-container {
                padding: 4rem 2rem;
            }
        }

        @media (min-width: 1024px) {
            .auth-content {
                max-width: 560px;
            }

            .auth-card {
                padding: 2.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-page">
        <div class="bg-decoration bg-decoration--1"></div>
        <div class="bg-decoration bg-decoration--2"></div>

        <header class="auth-header">
            <button class="theme-toggle" id="themeToggle" type="button" aria-label="Cambiar tema">
                <svg class="theme-icon theme-icon--sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="5"></circle>
                    <line x1="12" y1="1" x2="12" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="23"></line>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                    <line x1="1" y1="12" x2="3" y2="12"></line>
                    <line x1="21" y1="12" x2="23" y2="12"></line>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                </svg>
                <svg class="theme-icon theme-icon--moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
                <span class="theme-label--light">Modo Claro</span>
                <span class="theme-label--dark">Modo Oscuro</span>
            </button>
        </header>

        <main class="auth-container">
            <div class="auth-content">
                {{-- Logo LIBRES (animación suave si viene de login) --}}
                <x-libres-logo size="small" :animated="true" />

                <div class="auth-card">
                    <h1 class="auth-title">Crear cuenta</h1>
                    <p class="auth-subtitle">Regístrate para participar en la campaña LIBRES</p>

                    @if($errors->any())
                        <div class="alert alert-error">
                            <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('registro.submit') }}" method="POST">
                        @csrf

                        <div class="form-row">
                            <div class="form-group">
                                <label for="nombre" class="form-label">Nombre <span class="required">*</span></label>
                                <div class="input-wrapper">
                                    <input 
                                        type="text" 
                                        id="nombre" 
                                        name="nombre" 
                                        class="form-control" 
                                        placeholder="Juan"
                                        value="{{ old('nombre') }}"
                                        required
                                    >
                                    <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="apellidoP" class="form-label">Apellido Paterno <span class="required">*</span></label>
                                <input 
                                    type="text" 
                                    id="apellidoP" 
                                    name="apellidoP" 
                                    class="form-control no-icon" 
                                    placeholder="Pérez"
                                    value="{{ old('apellidoP') }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="apellidoM" class="form-label">Apellido Materno</label>
                            <input 
                                type="text" 
                                id="apellidoM" 
                                name="apellidoM" 
                                class="form-control no-icon" 
                                placeholder="García (opcional)"
                                value="{{ old('apellidoM') }}"
                            >
                        </div>

                        <div class="form-group">
                            <label for="correo" class="form-label">Correo electrónico <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <input 
                                    type="email" 
                                    id="correo" 
                                    name="correo" 
                                    class="form-control" 
                                    placeholder="tu@email.com"
                                    value="{{ old('correo') }}"
                                    required
                                >
                                <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <p class="form-hint">Recibirás un código de verificación en este correo</p>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="password" class="form-label">Contraseña <span class="required">*</span></label>
                                <div class="input-wrapper">
                                    <input 
                                        type="password" 
                                        id="password" 
                                        name="password" 
                                        class="form-control" 
                                        placeholder="Mínimo 8 caracteres"
                                        required
                                    >
                                    <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation" class="form-label">Confirmar <span class="required">*</span></label>
                                <input 
                                    type="password" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    class="form-control no-icon" 
                                    placeholder="Repite tu contraseña"
                                    required
                                >
                            </div>
                        </div>

                        @if(isset($zonas) && $zonas->count())
                        <div class="form-group">
                            <label for="zona_id" class="form-label">Zona (opcional)</label>
                            <select id="zona_id" name="zona_id" class="form-control no-icon">
                                <option value="">Selecciona tu zona...</option>
                                @foreach($zonas as $zona)
                                    <option value="{{ $zona->id }}" {{ old('zona_id') == $zona->id ? 'selected' : '' }}>
                                        {{ $zona->descripcion }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <button type="submit" class="btn btn-primary">
                            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            Registrarme
                        </button>
                    </form>

                    <p class="auth-footer">
                        ¿Ya tienes cuenta? 
                        <a href="{{ route('login') }}" class="auth-link">Inicia sesión</a>
                    </p>
                </div>
            </div>
        </main>
    </div>

    <script>
        (function() {
            const toggle = document.getElementById('themeToggle');
            const html = document.documentElement;
            
            const savedTheme = localStorage.getItem('libres-theme');
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            if (savedTheme) {
                html.setAttribute('data-theme', savedTheme);
            } else if (systemPrefersDark) {
                html.setAttribute('data-theme', 'dark');
            }
            
            toggle.addEventListener('click', () => {
                const currentTheme = html.getAttribute('data-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                
                html.setAttribute('data-theme', newTheme);
                localStorage.setItem('libres-theme', newTheme);
            });
        })();
    </script>
</body>
</html>
