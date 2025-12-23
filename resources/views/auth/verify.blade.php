<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verificar Email - LIBRES</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --libres-gold: #d4a520;
            --libres-gold-light: #f0c040;
            --libres-green: #2d8f4e;
            --libres-green-light: #47b06b;
            --libres-green-dark: #1e7a3d;
            
            --bg-primary: linear-gradient(135deg, #f0f9f4 0%, #e8f5e9 50%, #f5f5dc 100%);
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

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            min-height: 100vh;
            color: var(--text-primary);
            transition: all 0.3s ease;
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
            max-width: 440px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2rem;
        }

        .auth-card {
            width: 100%;
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 10px 40px var(--shadow-color);
            text-align: center;
        }

        .verify-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--libres-green) 0%, var(--libres-green-light) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s ease-in-out infinite;
        }

        .verify-icon svg {
            width: 40px;
            height: 40px;
            color: white;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(45, 143, 78, 0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 20px 10px rgba(45, 143, 78, 0); }
        }

        .auth-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .auth-subtitle {
            color: var(--text-muted);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .email-highlight {
            color: var(--libres-green);
            font-weight: 600;
        }

        .form-group { margin-bottom: 1.5rem; }

        .form-label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--text-secondary);
            text-align: left;
        }

        .code-input {
            width: 100%;
            padding: 1rem;
            background: var(--input-bg);
            border: 2px solid var(--input-border);
            border-radius: 12px;
            color: var(--text-primary);
            font-size: 2rem;
            font-family: monospace;
            text-align: center;
            letter-spacing: 0.75rem;
            transition: all 0.3s ease;
        }

        .code-input:focus {
            outline: none;
            border-color: var(--libres-green);
            box-shadow: 0 0 0 4px var(--input-focus);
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
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(45, 143, 78, 0.5);
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid var(--card-border);
            color: var(--text-primary);
        }

        .btn-secondary:hover {
            background: var(--libres-green);
            border-color: var(--libres-green);
            color: white;
        }

        .divider {
            margin: 1.5rem 0;
            padding-top: 1.5rem;
            border-top: 1px solid var(--card-border);
        }

        .resend-text {
            color: var(--text-muted);
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .dev-note {
            margin-top: 1.5rem;
            padding: 1rem;
            background: rgba(212, 165, 32, 0.1);
            border: 1px solid rgba(212, 165, 32, 0.3);
            border-radius: 12px;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .dev-note code {
            display: block;
            margin-top: 0.5rem;
            padding: 0.5rem;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 6px;
            font-family: monospace;
            font-size: 0.75rem;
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
        }

        .theme-icon { width: 20px; height: 20px; }
        .theme-icon--sun { display: none; }
        .theme-icon--moon { display: block; }
        [data-theme="dark"] .theme-icon--sun { display: block; }
        [data-theme="dark"] .theme-icon--moon { display: none; }

        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .alert-success {
            background: rgba(45, 143, 78, 0.15);
            border: 1px solid rgba(45, 143, 78, 0.3);
            color: var(--libres-green);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #dc2626;
        }

        [data-theme="dark"] .alert-success { color: #6ee7b7; }
        [data-theme="dark"] .alert-error { color: #fca5a5; }

        @media (max-width: 480px) {
            .auth-card { padding: 1.75rem; }
            .code-input { font-size: 1.5rem; letter-spacing: 0.5rem; }
        }
    </style>
</head>
<body>
    <div class="auth-page">
        <header class="auth-header">
            <button class="theme-toggle" id="themeToggle" type="button">
                <svg class="theme-icon theme-icon--sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                <svg class="theme-icon theme-icon--moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
            </button>
        </header>

        <main class="auth-container">
            <div class="auth-content">
                <x-libres-logo size="small" :animated="false" />

                <div class="auth-card">
                    <div class="verify-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>

                    <h1 class="auth-title">Verifica tu correo</h1>
                    <p class="auth-subtitle">
                        Hemos enviado un código de 6 dígitos a<br>
                        <span class="email-highlight">{{ $email }}</span>
                    </p>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-error">
                            @foreach($errors->all() as $error)
                                {{ $error }}
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('verificar.submit') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="codigo" class="form-label">Código de verificación</label>
                            <input 
                                type="text" 
                                id="codigo" 
                                name="codigo" 
                                class="code-input" 
                                placeholder="000000"
                                maxlength="6"
                                required
                                autofocus
                                autocomplete="one-time-code"
                            >
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Verificar
                        </button>
                    </form>

                    <div class="divider">
                        <p class="resend-text">¿No recibiste el código?</p>
                        <form action="{{ route('verificar.reenviar') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-secondary">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Reenviar código
                            </button>
                        </form>
                    </div>

                    <div class="dev-note">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: middle; margin-right: 0.25rem;">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        <strong>Nota de desarrollo:</strong> El código se encuentra en el log de Laravel
                        <code>storage/logs/laravel.log</code>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        (function() {
            const toggle = document.getElementById('themeToggle');
            const html = document.documentElement;
            
            const savedTheme = localStorage.getItem('libres-theme');
            if (savedTheme) html.setAttribute('data-theme', savedTheme);
            else if (window.matchMedia('(prefers-color-scheme: dark)').matches) html.setAttribute('data-theme', 'dark');
            
            toggle.addEventListener('click', () => {
                const newTheme = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                html.setAttribute('data-theme', newTheme);
                localStorage.setItem('libres-theme', newTheme);
            });
        })();
    </script>
</body>
</html>
