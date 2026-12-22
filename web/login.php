<?php
session_start();        // Inicia uma sessão se visitante automaticamente
require_once 'config.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {        // Se receber método POST (quando a senha é enviada)
    $senhaDigitada = $_POST['senha'] ?? '';         // protege contra envios de campos sem senha

    if (hash_equals($senhaPainel, $senhaDigitada)) { // compara a senha digitada com a existente no config.php        
        $_SESSION['autenticado'] = true;             // guarda o status de verificado no servidor
        header('Location: index.php');               // envia para o index e o 'exit' garante que essa página pare de ser processada
        exit;
    }

    $erro = 'Senha incorreta.';     // só se o if de hash não aceita 
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="theme-color" content="#f8fafc">
    <title>Acesso Restrito — MA2 Lupeon</title>
    <style>
        :root {
            color-scheme: light;

            --canvas: #f8fafc;
            --surface: #ffffff;
            --surface-subtle: #f8fafc;
            --surface-hover: #f1f5f9;
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --border-hover: #94a3b8;

            --text: #0f172a;
            --text-secondary: #334155;
            --muted: #475569;
            --muted-soft: #64748b;

            --accent: #15803d;
            --accent-strong: #166534;
            --accent-pressed: #14532d;
            --accent-tint: #f0fdf4;
            --accent-border: #bbf7d0;
            --accent-ink: #166534;

            --info: #1d4ed8;

            --danger: #b91c1c;
            --danger-tint: #fef2f2;
            --danger-border: #fecaca;
            --danger-ink: #b91c1c;

            --radius-lg: 12px;
            --radius: 8px;
            --radius-sm: 6px;

            --shadow-card: 0 1px 2px rgba(15, 23, 42, 0.04), 0 18px 36px -28px rgba(15, 23, 42, 0.24);
            --shadow-button: 0 1px 2px rgba(15, 23, 42, 0.08);
            --focus-ring: 0 0 0 3px rgba(21, 128, 61, 0.16);

            --font-ui: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html {
            scrollbar-color: var(--border-strong) var(--canvas);
            scrollbar-width: thin;
            -webkit-text-size-adjust: 100%;
        }

        body {
            display: flex;
            align-items: center;
            align-items: safe center;
            justify-content: center;
            min-height: 100vh;
            min-height: 100svh;
            margin: 0;
            padding: 28px 20px;
            background-color: var(--canvas);
            color: var(--text);
            font-family: var(--font-ui);
            font-size: 16px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
            caret-color: var(--accent);
            accent-color: var(--accent);
        }

        ::selection { background: #dcfce7; color: var(--text); }
        button, input { font: inherit; }
        button, a { -webkit-tap-highlight-color: transparent; }
        ::-webkit-scrollbar { width: 10px; height: 10px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: var(--border-strong);
            border: 3px solid var(--canvas);
            border-radius: 999px;
        }
        :focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }

        .login-shell {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
            width: 100%;
            max-width: 408px;
        }

        .login-card {
            padding: 28px 28px 24px;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            background: var(--surface);
            box-shadow: var(--shadow-card);
        }

        .login-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 26px;
        }
        .brand-mark {
            flex: none;
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: var(--radius);
            background: var(--accent-strong);
            color: #ffffff;
        }
        .brand-copy { display: flex; flex-direction: column; gap: 1px; min-width: 0; }
        .brand-name {
            color: var(--text);
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: -0.015em;
            line-height: 1.2;
        }
        .brand-name span { color: var(--accent); }
        .brand-meta {
            color: var(--muted-soft);
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.075em;
            line-height: 1.4;
            text-transform: uppercase;
        }

        .login-intro { margin-bottom: 20px; }
        .login-intro h1 {
            margin: 0;
            color: var(--text);
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.024em;
            line-height: 1.2;
            text-wrap: balance;
        }
        .login-intro p {
            max-width: 36ch;
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 0.875rem;
            line-height: 1.55;
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-bottom: 16px;
            padding: 10px 12px;
            border: 1px solid var(--danger-border);
            border-radius: var(--radius);
            background: var(--danger-tint);
            color: var(--danger-ink);
            font-size: 0.8125rem;
            line-height: 1.5;
        }
        .alert svg { flex: none; margin-top: 2px; }
        .alert-copy { display: flex; flex-direction: column; gap: 1px; min-width: 0; }
        .alert-copy strong { font-weight: 650; }
        .alert-help { color: #7f1d1d; }

        .field { display: flex; flex-direction: column; gap: 7px; }
        .field-label {
            color: var(--text-secondary);
            font-size: 0.8125rem;
            font-weight: 600;
            line-height: 1.4;
        }
        .input-wrap { position: relative; display: flex; align-items: center; }
        input[type="password"], input[type="text"] {
            width: 100%;
            min-height: 44px;
            padding: 0 46px 0 12px;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius);
            background: var(--surface-subtle);
            color: var(--text);
            font-size: 1rem;
            line-height: 1.4;
            transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
        }
        input::placeholder { color: var(--muted-soft); opacity: 1; }
        input:hover { border-color: var(--border-hover); }
        input:focus {
            outline: none;
            background: var(--surface);
            border-color: var(--accent);
            box-shadow: var(--focus-ring);
        }
        input[aria-invalid="true"] { border-color: var(--danger); }
        input[aria-invalid="true"]:focus {
            border-color: var(--danger);
            box-shadow: 0 0 0 3px rgba(185, 28, 28, 0.14);
        }

        .pw-toggle {
            position: absolute;
            top: 50%;
            right: 4px;
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            padding: 0;
            border: none;
            border-radius: var(--radius-sm);
            background: transparent;
            color: var(--muted-soft);
            cursor: pointer;
            transform: translateY(-50%);
            transition: background-color 0.16s ease, color 0.16s ease;
        }
        .pw-toggle:hover { background: var(--surface-hover); color: var(--text); }
        .pw-toggle:focus-visible { outline-offset: 0; }
        .pw-toggle .icon-eye-off { display: none; }
        .pw-toggle.is-visible .icon-eye { display: none; }
        .pw-toggle.is-visible .icon-eye-off { display: block; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            min-height: 44px;
            margin-top: 16px;
            padding: 0 16px;
            border: 1px solid var(--accent-strong);
            border-radius: var(--radius);
            background: var(--accent);
            color: #ffffff;
            font-size: 0.9375rem;
            font-weight: 600;
            letter-spacing: -0.005em;
            line-height: 1.2;
            cursor: pointer;
            box-shadow: var(--shadow-button);
            transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.1s ease, box-shadow 0.16s ease;
        }
        .btn svg { flex: none; }
        .btn:hover { background: var(--accent-strong); border-color: var(--accent-strong); }
        .btn:active {
            background: var(--accent-pressed);
            border-color: var(--accent-pressed);
            transform: translateY(1px);
            box-shadow: none;
        }
        .btn:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }

        .login-foot {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--border);
            color: var(--muted-soft);
            font-size: 0.75rem;
            line-height: 1.45;
        }
        .login-foot svg { flex: none; }
        .login-credit {
            margin: 0;
            color: var(--muted-soft);
            font-size: 0.75rem;
            line-height: 1.5;
            text-align: center;
        }
        .login-credit span { margin: 0 4px; color: var(--border-strong); }

        @media (max-width: 480px) {
            body { padding: 20px 16px; }
            .login-card { padding: 24px 20px 20px; }
            .login-brand { margin-bottom: 22px; }
            .login-intro h1 { font-size: 1.375rem; }
        }

        @media (pointer: coarse) {
            .pw-toggle { right: 0; width: 44px; height: 44px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
            .btn:active { transform: none; }
        }

    </style>
</head>
<body>
    <main class="login-shell">
        <form method="POST" class="login-card">
            <div class="login-brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="19" height="19" fill="none" aria-hidden="true">
                        <path d="M5 17V7.5l7 5.5 7-5.5V17" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
                        <circle cx="19" cy="17" r="2.2" fill="#4ade80"></circle>
                    </svg>
                </span>
                <span class="brand-copy">
                    <span class="brand-name">MA2 <span>Lupeon</span></span>
                    <span class="brand-meta">Portal de controle</span>
                </span>
            </div>

            <div class="login-intro">
                <h1>Acesso restrito</h1>
                <p>Digite a senha do painel para consultar registros, auditoria e análise de SLA.</p>
            </div>

            <?php if ($erro !== ''): ?>
                <div class="alert" id="loginErro" role="alert">
                    <svg viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="8" cy="8" r="6.2"></circle>
                        <path d="M8 4.8v3.7"></path>
                        <path d="M8 11h.01"></path>
                    </svg>
                    <span class="alert-copy">
                        <strong><?= htmlspecialchars($erro) ?></strong>
                        <span class="alert-help">Confira a senha e tente novamente.</span>
                    </span>
                </div>
            <?php endif; ?>

            <div class="field">
                <label class="field-label" for="senhaAcesso">Senha de acesso</label>
                <div class="input-wrap">
                    <input
                        type="password"
                        id="senhaAcesso"
                        name="senha"
                        placeholder="Digite a senha do painel"
                        required
                        autofocus
                        autocomplete="current-password"
                        <?= $erro !== '' ? 'aria-invalid="true" aria-describedby="loginErro"' : '' ?>
                    >
                    <button type="button" class="pw-toggle" id="toggleSenha" aria-label="Mostrar senha" aria-pressed="false" aria-controls="senhaAcesso">
                        <svg class="icon-eye" viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M1.8 8s2.3-4 6.2-4 6.2 4 6.2 4-2.3 4-6.2 4S1.8 8 1.8 8Z"></path>
                            <circle cx="8" cy="8" r="1.9"></circle>
                        </svg>
                        <svg class="icon-eye-off" viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6.4 3.1c.5-.1 1-.16 1.6-.16 3.9 0 6.2 4 6.2 4a11 11 0 0 1-1.7 2.2M9.7 9.7A2.4 2.4 0 0 1 6.3 6.3"></path>
                            <path d="M4.1 4.4A11.3 11.3 0 0 0 1.8 7.94s2.3 4 6.2 4c.8 0 1.5-.17 2.2-.42"></path>
                            <path d="m2.4 2.4 11.2 11.2"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn">
                Entrar no painel
                <svg viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 8h10"></path>
                    <path d="m9.2 4.2 3.8 3.8-3.8 3.8"></path>
                </svg>
            </button>

            <div class="login-foot">
                <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3.2" y="7" width="9.6" height="6.6" rx="1.4"></rect>
                    <path d="M5.4 7V5.2a2.6 2.6 0 0 1 5.2 0V7"></path>
                </svg>
                <span>Uso exclusivo da equipe MA2 Transportes.</span>
            </div>
        </form>

        <p class="login-credit">MA2 Transportes <span>·</span> Sistema interno Lupeon</p>
    </main>

    <script>
        (function () {
            var campo = document.getElementById('senhaAcesso');
            var botao = document.getElementById('toggleSenha');

            if (!campo || !botao) return;

            botao.addEventListener('click', function () {
                var mostrar = campo.type === 'password';
                campo.type = mostrar ? 'text' : 'password';
                botao.classList.toggle('is-visible', mostrar);
                botao.setAttribute('aria-pressed', mostrar ? 'true' : 'false');
                botao.setAttribute('aria-label', mostrar ? 'Ocultar senha' : 'Mostrar senha');
                campo.focus();
            });
        })();
    </script>
</body>
</html>
