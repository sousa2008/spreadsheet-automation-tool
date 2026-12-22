<?php
//DRY (Don't Repeat Yourself) - Cria o header uma vez para usar em diversas telas
if (session_status() === PHP_SESSION_NONE) {
    session_start();        // só chama a sessão se não houver sessão aberta
}

if (empty($_SESSION['autenticado'])) {
    header('Location: login.php');          // se a sessão não tiver autenticada, joga para tela de login
    exit;
}

$paginaAtual = $paginaAtiva ?? basename($_SERVER['PHP_SELF'] ?? '');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="theme-color" content="#14532d">
    <title><?= htmlspecialchars($tituloPagina ?? 'Controle Lupeon — MA2 Transportes') /*torna o nome variavel dependendo da pagina*/?></title>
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
            --info-strong: #1e40af;
            --info-pressed: #1e3a8a;
            --info-tint: #eff6ff;
            --info-border: #bfdbfe;
            --info-ink: #1e40af;

            --danger: #b91c1c;
            --danger-tint: #fef2f2;
            --danger-border: #fecaca;
            --danger-ink: #b91c1c;

            --warning: #b45309;
            --warning-tint: #fffbeb;
            --warning-border: #fde68a;
            --warning-ink: #92400e;

            --topbar: #14532d;
            --topbar-raised: #166534;
            --topbar-border: #166534;
            --topbar-text: #f8fafc;
            --topbar-muted: #d1fae5;
            --topbar-icon: #a7f3d0;
            --topbar-accent: #4ade80;

            --radius-lg: 12px;
            --radius: 8px;
            --radius-sm: 6px;

            --shadow-card: 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-button: 0 1px 2px rgba(15, 23, 42, 0.08);
            --focus-ring: 0 0 0 3px rgba(21, 128, 61, 0.16);

            --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
            --ease-standard: cubic-bezier(0.4, 0, 0.2, 1);

            --font-ui: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            --font-mono: ui-monospace, SFMono-Regular, Consolas, "Liberation Mono", monospace;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html {
            scrollbar-color: var(--border-strong) var(--canvas);
            scrollbar-width: thin;
            -webkit-text-size-adjust: 100%;
        }

        body {
            margin: 0;
            min-height: 100vh;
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

        a { color: var(--info-ink); text-underline-offset: 3px; }
        button, input, select, textarea { font: inherit; }
        button, a { -webkit-tap-highlight-color: transparent; }

        ::-webkit-scrollbar { width: 10px; height: 10px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: var(--border-strong);
            border: 3px solid var(--canvas);
            border-radius: 999px;
        }
        ::-webkit-scrollbar-thumb:hover { background: var(--border-hover); }

        :focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .skip-link {
            position: absolute;
            top: -64px;
            left: 16px;
            z-index: 100;
            padding: 10px 14px;
            border-radius: var(--radius);
            background: var(--text);
            color: #ffffff;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: top 0.16s ease;
        }
        .skip-link:focus { top: 12px; }

        /* ===== Barra superior ===== */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            background: var(--topbar);
            border-bottom: 1px solid var(--topbar-border);
            color: var(--topbar-text);
        }
        .topbar-inner {
            display: flex;
            align-items: center;
            gap: 24px;
            max-width: 1200px;
            min-height: 60px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .brand {
            flex: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--topbar-text);
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: -0.015em;
            line-height: 1.2;
            text-decoration: none;
            border-radius: 6px;
        }
        .brand:focus-visible { outline-color: var(--topbar-accent); }
        .brand-mark {
            flex: none;
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background: var(--topbar-raised);
            color: #ffffff;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.1);
        }
        .brand-name { white-space: nowrap; }
        .brand-name span { color: var(--topbar-accent); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2px;
            min-width: 0;
        }
        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 34px;
            padding: 0 11px;
            border-radius: 6px;
            color: var(--topbar-muted);
            font-size: 0.84375rem;
            font-weight: 500;
            line-height: 1.2;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.14s ease, color 0.14s ease;
        }
        .nav-link svg { flex: none; color: var(--topbar-icon); transition: color 0.14s ease; }
        .nav-link:hover { background: var(--topbar-raised); color: #ffffff; }
        .nav-link:hover svg { color: #e2e8f0; }
        .nav-link.active {
            background: var(--topbar-raised);
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08);
        }
        .nav-link.active svg { color: var(--topbar-accent); }
        .nav-link:focus-visible { outline-color: var(--topbar-accent); }
        .nav-label-short { display: none; }

        .topbar-actions {
            flex: none;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: auto;
        }
        .btn-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 34px;
            padding: 0 11px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 6px;
            background: transparent;
            color: var(--topbar-muted);
            font-size: 0.8125rem;
            font-weight: 600;
            line-height: 1.2;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
        }
        .btn-logout:hover {
            background: color-mix(in srgb, var(--danger-border) 14%, transparent);
            border-color: color-mix(in srgb, var(--danger-border) 40%, transparent);
            color: var(--danger-border);
        }
        .btn-logout:active { background: color-mix(in srgb, var(--danger-border) 24%, transparent); }
        .btn-logout:focus-visible { outline-color: var(--topbar-accent); }

        /* ===== Estrutura da página ===== */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px 24px 48px;
        }
        .page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px 20px;
            margin-bottom: 18px;
        }
        .page-heading { min-width: 0; max-width: 72ch; }
        .page-title-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px 12px;
        }
        .page-head h1 {
            margin: 0;
            color: var(--text);
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.022em;
            line-height: 1.2;
            text-wrap: balance;
        }
        .page-subtitle {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 0.875rem;
            line-height: 1.55;
        }
        .page-subtitle strong { color: var(--text-secondary); font-weight: 650; }

        .tag {
            display: inline-flex;
            align-items: center;
            height: 20px;
            padding: 0 6px;
            border: 1px solid var(--border);
            border-radius: 4px;
            background: var(--surface-subtle);
            color: var(--muted);
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            line-height: 1;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .page-meta {
            flex: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding-top: 4px;
            color: var(--muted);
            font-size: 0.75rem;
            font-weight: 500;
            line-height: 1.3;
            white-space: nowrap;
        }
        .page-meta svg { color: var(--muted-soft); }
        .page-meta strong {
            color: var(--text);
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        /* ===== Botões ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            letter-spacing: -0.005em;
            line-height: 1.2;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease, transform 0.1s ease, box-shadow 0.16s ease;
        }
        .btn svg { flex: none; }
        .btn:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .btn:active { transform: translateY(1px); box-shadow: none; }

        .btn-primary {
            background: var(--accent);
            border-color: var(--accent-strong);
            color: #ffffff;
            box-shadow: var(--shadow-button);
        }
        .btn-primary:hover { background: var(--accent-strong); border-color: var(--accent-strong); }
        .btn-primary:active { background: var(--accent-pressed); border-color: var(--accent-pressed); }

        .btn-secondary {
            background: var(--surface);
            border-color: var(--border-strong);
            color: var(--text-secondary);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .btn-secondary:hover {
            background: var(--info-tint);
            border-color: var(--info);
            color: var(--info-ink);
        }
        .btn-secondary:active {
            background: #dbeafe;
            border-color: var(--info-strong);
            color: var(--info-pressed);
        }
        .btn-secondary:focus-visible { outline-color: var(--info); }

        .btn-sm { min-height: 34px; padding: 0 12px; border-radius: 7px; font-size: 0.8125rem; }
        .btn-block { width: 100%; }

        /* ===== Painéis e cartões ===== */
        .panel, .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
        }
        .card { padding: 20px 24px; }

        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px 16px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
        }
        .panel-heading { min-width: 0; }
        .panel-title {
            margin: 0;
            color: var(--text);
            font-size: 0.9375rem;
            font-weight: 650;
            letter-spacing: -0.01em;
            line-height: 1.3;
        }
        .panel-subtitle {
            margin: 2px 0 0;
            color: var(--muted);
            font-size: 0.8125rem;
            line-height: 1.45;
        }
        .count-chip {
            flex: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 24px;
            padding: 0 7px;
            border: 1px solid var(--border);
            border-radius: 5px;
            background: var(--surface-subtle);
            color: var(--muted);
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        /* ===== Formulários e filtros ===== */
        input, select, textarea { font-family: inherit; }
        input[type="text"], input[type="search"], input[type="password"], select, textarea {
            width: 100%;
            min-height: 42px;
            padding: 0 12px;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius);
            background: var(--surface-subtle);
            color: var(--text);
            font-size: 0.875rem;
            line-height: 1.4;
            transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
        }
        textarea { padding: 12px 14px; }
        input::placeholder, textarea::placeholder { color: var(--muted-soft); opacity: 1; }
        input[type="text"]:hover, input[type="search"]:hover, input[type="password"]:hover, select:hover, textarea:hover { border-color: var(--border-hover); }
        input[type="text"]:focus, input[type="search"]:focus, input[type="password"]:focus, select:focus, textarea:focus {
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

        .input-wrap, .select-wrap { position: relative; display: flex; align-items: center; }
        .input-icon {
            position: absolute;
            left: 12px;
            display: inline-flex;
            color: var(--muted-soft);
            pointer-events: none;
        }
        .input-icon + input { padding-left: 36px; }
        .select-wrap select {
            appearance: none;
            -webkit-appearance: none;
            padding-right: 36px;
            cursor: pointer;
        }
        .select-chevron {
            position: absolute;
            right: 12px;
            display: inline-flex;
            color: var(--muted-soft);
            pointer-events: none;
        }

        .filter-panel { padding: 14px 16px; margin-bottom: 18px; }
        .filter-form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .filter-form .search-field { flex: 2 1 260px; min-width: 220px; }
        .filter-form .status-field { flex: 1 1 190px; min-width: 176px; max-width: 260px; }
        .filter-form .filter-actions {
            flex: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .filter-form .btn { min-height: 42px; }

        /* Ferramentas compactas no cabeçalho das tabelas */
        .panel-tools {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
            min-width: 0;
        }
        .table-tool {
            position: relative;
            display: flex;
            align-items: center;
            min-width: 0;
        }
        .table-tool-search { width: 184px; }
        .table-tool-event { width: 168px; }
        .panel-tools .input-icon { left: 10px; }
        .panel-tools .input-icon + input { padding-left: 30px; }
        .panel-tools .select-chevron { right: 9px; }
        .panel-tools input[type="search"],
        .panel-tools select {
            height: 34px;
            min-height: 34px;
            padding-top: 0;
            padding-bottom: 0;
            border-color: var(--border);
            border-radius: 7px;
            background: var(--surface);
            font-size: 0.8125rem;
        }
        .panel-tools input[type="search"] { padding-left: 30px; padding-right: 8px; }
        .panel-tools select {
            appearance: none;
            -webkit-appearance: none;
            padding-left: 10px;
            padding-right: 30px;
        }
        .panel-tools input[type="search"]:hover,
        .panel-tools select:hover { border-color: var(--border-hover); }

        /* ===== Tabelas ===== */
        .table-panel { overflow: hidden; }
        .table-wrap {
            width: 100%;
            max-height: min(64vh, 640px);
            overflow: auto;
            background: var(--surface);
            overscroll-behavior: contain;
            scrollbar-color: var(--border-strong) var(--surface);
            scrollbar-width: thin;
        }
        .table-wrap::-webkit-scrollbar { width: 10px; height: 10px; }
        .table-wrap::-webkit-scrollbar-track { background: var(--surface); }
        .table-wrap::-webkit-scrollbar-thumb {
            background: var(--border-strong);
            border: 3px solid var(--surface);
            border-radius: 999px;
        }
        .table-wrap::-webkit-scrollbar-thumb:hover { background: var(--border-hover); }
        .table-wrap:focus-visible { outline-offset: -2px; }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
            font-size: 0.875rem;
        }
        .table-registros { min-width: 760px; }
        .table-auditoria { min-width: 800px; }
        .table-sla { min-width: 640px; }

        thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            padding: 10px 16px;
            border-bottom: 1px solid var(--border);
            background: var(--surface-subtle);
            color: var(--muted-soft);
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            line-height: 1.4;
            text-transform: uppercase;
            white-space: nowrap;
        }
        tbody td {
            padding: 11px 16px;
            border-bottom: 1px solid var(--border);
            background: var(--surface);
            color: var(--text-secondary);
            line-height: 1.45;
            vertical-align: middle;
            transition: background-color 0.12s ease;
        }
        tbody tr:last-child td { border-bottom: none; }

        /* Tabelas operacionais: linhas mais baixas para caber mais registros na tela. */
        .table-auditoria thead th,
        .table-sla thead th { padding: 8px 14px; }
        .table-auditoria tbody td,
        .table-sla tbody td { padding: 7px 14px; line-height: 1.35; }

        /* Primeira coluna fixa: a referência (evento, atraso, DT) nunca sai de vista
           quando a tabela rola na horizontal. */
        thead th:first-child,
        tbody td:first-child {
            position: sticky;
            left: 0;
            border-right: 1px solid var(--border);
        }
        thead th:first-child {
            z-index: 4;
            background: var(--surface-subtle);
        }
        tbody td:first-child { z-index: 1; }
        tbody tr.empty-row td:first-child {
            position: static;
            border-right: none;
        }

        /* Prioridade vira sinal na borda da linha, sem badge repetido em cada registro. */
        .table-auditoria thead th:first-child,
        .table-auditoria tbody tr[data-nivel] td:first-child { border-left: 4px solid transparent; }
        .table-auditoria tbody tr.nivel-critico td:first-child { border-left-color: var(--danger); }
        .table-auditoria tbody tr.nivel-atencao td:first-child { border-left-color: var(--warning); }
        .table-auditoria tbody tr.nivel-recente td:first-child { border-left-color: var(--border-strong); }
        .table-auditoria tbody tr.empty-row td:first-child { border-left: 0; }

        tbody tr:hover td { background: var(--surface-subtle); }
        tbody tr.empty-row:hover td { background: transparent; }

        .cell-id {
            color: var(--text);
            font-weight: 650;
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.005em;
            white-space: nowrap;
        }
        .cell-nf {
            color: var(--text-secondary);
            font-weight: 550;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
        .cell-muted {
            color: var(--muted);
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
        .cell-days {
            color: var(--text);
            font-weight: 650;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
        .cell-days .unit { margin-left: 3px; color: var(--muted); font-weight: 500; }
        th.cell-num, td.cell-num {
            text-align: right;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
        .cell-num .unit { margin-left: 2px; color: var(--muted); font-weight: 500; }
        .cell-num strong { color: var(--text); font-weight: 650; }
        .event-name { color: var(--text); font-weight: 650; }
        .cell-mono {
            font-family: var(--font-mono);
            font-size: 0.8125rem;
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.01em;
        }
        .cell-action { width: 84px; text-align: right; white-space: nowrap; }
        th.cell-action { text-align: right; }

        /* Status operacional: texto curto com ícone, sem pílula. */
        .status-line {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--muted);
            font-size: 0.75rem;
            font-weight: 650;
            letter-spacing: 0.015em;
            line-height: 1.3;
            white-space: nowrap;
        }
        .status-line svg { flex: none; width: 14px; height: 14px; }
        .status-subiu { color: var(--accent-ink); }
        .status-falta { color: var(--danger-ink); }
        .status-nao-liberado { color: var(--warning-ink); }
        .status-neutro { color: var(--muted); }

        .row-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 26px;
            padding: 0 8px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--surface);
            color: var(--text-secondary);
            font-family: inherit;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
        }
        .row-action:hover { background: var(--surface-hover); border-color: var(--border-hover); color: var(--text); }
        .row-action:active { background: var(--border); }
        .row-action:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px 14px;
            padding: 12px 16px;
            border-top: 1px solid var(--border);
            background: var(--surface);
        }
        .table-status {
            color: var(--muted);
            font-size: 0.8125rem;
            line-height: 1.4;
        }
        .table-status strong { color: var(--text); font-weight: 650; font-variant-numeric: tabular-nums; }
        .table-status .sep { margin: 0 5px; color: var(--border-strong); }
        .pagination-actions { display: flex; align-items: center; gap: 8px; }

        /* ===== Badges ===== */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.055em;
            line-height: 1.35;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .badge::before {
            content: "";
            flex: none;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }
        .badge-subiu { background: var(--accent-tint); border-color: var(--accent-border); color: var(--accent-ink); }
        .badge-falta { background: var(--danger-tint); border-color: var(--danger-border); color: var(--danger-ink); }
        .badge-nao-liberado { background: var(--warning-tint); border-color: var(--warning-border); color: var(--warning-ink); }
        .badge-default { background: var(--surface-subtle); border-color: var(--border); color: var(--muted); }

        /* ===== Medidor de magnitude =====
           A barra é o dado em escala: volume concluído e média de dias no SLA.
           O número ao lado continua sendo a fonte da verdade. */
        .meter {
            position: relative;
            display: block;
            width: 64px;
            height: 3px;
            margin: 4px 0 0 auto;
            border-radius: 999px;
            background: var(--border);
            overflow: hidden;
        }
        .meter-fill {
            display: block;
            width: 100%;
            height: 100%;
            border-radius: inherit;
            background: var(--muted-soft);
            transform: scaleX(var(--v, 0));
            transform-origin: left center;
        }
        .meter-info .meter-fill { background: var(--info); }
        .meter-neutral .meter-fill { background: var(--muted-soft); }

        /* ===== KPIs ===== */
        .kpi-grid {
            display: grid;
            gap: 10px;
            margin-bottom: 14px;
        }
        .kpi-grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .kpi-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .kpi-card {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
            width: 100%;
            min-width: 0;
            padding: 12px 14px 11px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--surface);
            box-shadow: var(--shadow-card);
            color: var(--text);
            font: inherit;
            text-align: left;
        }
        button.kpi-card {
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            transition: border-color 0.14s ease, background-color 0.14s ease, box-shadow 0.14s ease;
        }
        @media (hover: hover) {
            .kpi-card:hover { border-color: var(--border-hover); }
            button.kpi-card:hover { box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06); }
        }
        .kpi-filter.is-active,
        .kpi-filter[aria-pressed="true"] {
            border-color: var(--text);
            box-shadow: inset 0 0 0 1px var(--text);
        }
        .kpi-filter.is-active:hover,
        .kpi-filter[aria-pressed="true"]:hover {
            border-color: var(--text);
            box-shadow: inset 0 0 0 1px var(--text);
        }
        .kpi-filter:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .kpi-label {
            color: var(--muted);
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            line-height: 1.35;
            text-transform: uppercase;
        }
        .kpi-value {
            color: var(--text);
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.025em;
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }
        .kpi-value.is-danger { color: var(--danger-ink); }
        .kpi-value.is-warning { color: var(--warning-ink); }
        .kpi-value.is-neutral { color: var(--text-secondary); }
        .kpi-value.is-info { color: var(--info-ink); }
        .kpi-value .kpi-unit {
            margin-left: 4px;
            color: var(--muted);
            font-size: 0.8125rem;
            font-weight: 600;
            letter-spacing: 0;
        }
        .kpi-help {
            color: var(--muted);
            font-size: 0.75rem;
            line-height: 1.35;
        }

        /* ===== Alertas e estados vazios ===== */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 10px 12px;
            border: 1px solid transparent;
            border-radius: var(--radius);
            font-size: 0.8125rem;
            line-height: 1.5;
        }
        .alert svg { flex: none; margin-top: 2px; }
        .alert strong { font-weight: 650; }
        .alert-error {
            background: var(--danger-tint);
            border-color: var(--danger-border);
            color: var(--danger-ink);
        }
        .alert-copy { display: flex; flex-direction: column; gap: 1px; min-width: 0; }
        .alert-help { color: #7f1d1d; }

        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 42px 20px;
            text-align: center;
        }
        .empty-icon {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            margin-bottom: 5px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface-subtle);
            color: var(--muted-soft);
        }
        .empty-title {
            color: var(--text);
            font-size: 0.9375rem;
            font-weight: 650;
            letter-spacing: -0.01em;
            line-height: 1.4;
        }
        .empty-help {
            max-width: 42ch;
            color: var(--muted);
            font-size: 0.8125rem;
            line-height: 1.5;
        }
        .empty-state.is-compact { gap: 4px; padding: 26px 16px; }
        .empty-state.is-compact .empty-title { font-size: 0.875rem; }
        .text-action {
            margin-top: 4px;
            padding: 2px 0;
            border: 0;
            background: none;
            color: var(--info-ink);
            font: inherit;
            font-size: 0.8125rem;
            font-weight: 600;
            line-height: 1.4;
            text-decoration: underline;
            text-underline-offset: 2px;
            cursor: pointer;
        }
        .text-action:hover { color: var(--info-strong); }
        .text-action:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; border-radius: 4px; }

        /* ===== Diálogo de detalhes ===== */
        .detail-dialog {
            width: min(440px, calc(100vw - 32px));
            max-height: calc(100dvh - 32px);
            margin: auto;
            padding: 0;
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            background: var(--surface);
            color: var(--text);
            box-shadow: 0 24px 48px -24px rgba(15, 23, 42, 0.4);
            overflow: auto;
        }
        .detail-dialog::backdrop { background: rgba(15, 23, 42, 0.44); }
        .detail-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 16px;
            border-bottom: 1px solid var(--border);
        }
        .detail-head h2 {
            margin: 0;
            color: var(--text);
            font-size: 0.9375rem;
            font-weight: 650;
            letter-spacing: -0.01em;
            line-height: 1.3;
        }
        .detail-close {
            flex: none;
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            padding: 0;
            border: 1px solid transparent;
            border-radius: 6px;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            transition: background-color 0.14s ease, color 0.14s ease;
        }
        .detail-close:hover { background: var(--surface-hover); color: var(--text); }
        .detail-close:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 16px;
            margin: 0;
            padding: 16px;
        }
        .detail-grid > div { min-width: 0; }
        .detail-grid > .detail-wide { grid-column: 1 / -1; }
        .detail-grid dt {
            color: var(--muted);
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            line-height: 1.3;
            text-transform: uppercase;
        }
        .detail-grid dd {
            margin: 3px 0 0;
            color: var(--text);
            font-size: 0.8125rem;
            font-weight: 550;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }
        .detail-grid dd.is-mono { font-family: var(--font-mono); font-variant-numeric: tabular-nums; font-weight: 500; }
        .detail-prioridade { display: inline-flex; align-items: center; gap: 6px; }
        .detail-prioridade::before {
            content: "";
            flex: none;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--border-strong);
        }
        .detail-prioridade.nivel-critico::before { background: var(--danger); }
        .detail-prioridade.nivel-atencao::before { background: var(--warning); }
        .detail-foot {
            display: flex;
            justify-content: flex-end;
            padding: 11px 16px;
            border-top: 1px solid var(--border);
            background: var(--surface-subtle);
        }

        /* ===== Movimento =====
           Curto e só no que ajuda a perceber a entrada: cabeçalho, KPIs e medidores do SLA.
           A tabela aparece pronta; nenhuma linha ou painel grande é animado. */
        @media (prefers-reduced-motion: no-preference) {
            @keyframes surface-in {
                from { transform: translate3d(0, 4px, 0); }
            }
            @keyframes meter-grow {
                from { transform: scaleX(0); }
            }
            @keyframes dialog-in {
                from { opacity: 0; transform: translate3d(0, 4px, 0); }
            }

            .page-head { animation: surface-in 0.18s var(--ease-out) backwards; }

            .kpi-grid > .kpi-card { animation: surface-in 0.2s var(--ease-out) backwards; }
            .kpi-grid > .kpi-card:nth-child(2) { animation-delay: 24ms; }
            .kpi-grid > .kpi-card:nth-child(3) { animation-delay: 48ms; }
            .kpi-grid > .kpi-card:nth-child(4) { animation-delay: 72ms; }

            .meter-fill {
                animation: meter-grow 0.28s var(--ease-out) 80ms backwards;
            }
            .detail-dialog[open] { animation: dialog-in 0.14s var(--ease-out) backwards; }
        }

        /* ===== Responsivo ===== */
        @media (max-width: 960px) {
            .kpi-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 880px) {
            .topbar-inner {
                flex-wrap: wrap;
                gap: 0 12px;
                row-gap: 4px;
                min-height: 0;
                padding: 6px 12px 0;
            }
            .brand { order: 1; }
            .topbar-actions { order: 2; }
            .nav-links {
                order: 3;
                flex-basis: 100%;
                gap: 2px;
                margin: 0 -4px;
                padding: 0 0 5px;
                overflow-x: auto;
                scrollbar-width: none;
            }
            .nav-links::-webkit-scrollbar { display: none; }
            .nav-link { padding: 0 10px; }
        }

        @media (max-width: 820px) {
            .filter-form .search-field { flex: 1 1 100%; min-width: 0; }
            .filter-form .status-field { flex: 1 1 240px; max-width: 320px; }
            .filter-form .filter-actions { margin-left: auto; }
            .panel-head-auditoria { flex-wrap: wrap; align-items: flex-start; }
            .panel-head-auditoria .panel-tools { flex: 1 1 100%; justify-content: flex-start; }
            .panel-head-auditoria .table-tool-search { flex: 1 1 180px; width: auto; }
            .panel-head-auditoria .table-tool-event { flex: 0 1 200px; width: auto; }
        }

        @media (max-width: 760px) {
            .kpi-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .kpi-grid-3 > .kpi-card:last-child:nth-child(odd) { grid-column: 1 / -1; }
        }

        @media (max-width: 640px) {
            .container { padding: 20px 16px 40px; }
            .page-head { margin-bottom: 16px; }
            .page-head h1 { font-size: 1.3125rem; }
            .panel-head { padding: 12px 14px; }
            thead th, tbody td { padding-left: 14px; padding-right: 14px; }
            .nav-label-full { display: none; }
            .nav-label-short { display: inline; }
        }

        @media (max-width: 540px) {
            .filter-panel { padding: 12px; }
            .filter-form .status-field { flex: 1 1 100%; max-width: none; }
            .filter-form .filter-actions { flex: 1 1 100%; width: 100%; margin-left: 0; }
            .filter-form .filter-actions .btn { flex: 1 1 0; }
            .panel-head-auditoria .panel-tools { flex-direction: column; align-items: stretch; }
            .panel-head-auditoria .table-tool-search,
            .panel-head-auditoria .table-tool-event { flex: 0 0 auto; width: 100%; }
            .panel-head-auditoria .count-chip { align-self: flex-start; }
            .table-footer { padding: 12px 14px; }
            .pagination-actions { width: 100%; }
            .pagination-actions .btn { flex: 1 1 0; }
        }

        @media (max-width: 440px) {
            .kpi-card { padding: 11px 12px 10px; }
            .brand-mark { width: 28px; height: 28px; }
            .btn-logout { padding: 0 10px; }
            .detail-grid { grid-template-columns: 1fr; }
            .detail-grid > .detail-wide { grid-column: auto; }
        }

        @media (max-width: 350px) {
            .kpi-grid-4, .kpi-grid-3 { grid-template-columns: 1fr; }
            .kpi-grid-3 > .kpi-card:last-child:nth-child(odd) { grid-column: auto; }
        }

        /* Alvos de toque de 44px em telas sensíveis ao toque; campos com 16px evitam zoom no iOS. */
        @media (pointer: coarse) {
            input[type="text"], input[type="search"], input[type="password"], select, textarea { font-size: 1rem; }
            .brand, .nav-link, .btn, .btn-sm, .filter-form .btn { min-height: 44px; }
            .btn-logout { height: 44px; padding: 0 12px; }
            .panel-tools input[type="search"], .panel-tools select { height: 44px; min-height: 44px; font-size: 1rem; }
            .row-action { height: 44px; padding: 0 12px; }
            .text-action { padding: 10px 0; }
            .detail-close { width: 44px; height: 44px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; scroll-behavior: auto !important; animation: none !important; }
            .btn:active, .btn-logout:active { transform: none; }
            .detail-dialog[open] { animation: none !important; }
        }


    </style>
</head>
<body>
    <a href="#conteudo" class="skip-link">Pular para o conteúdo</a>

    <header class="topbar">
        <div class="topbar-inner">
            <a href="index.php" class="brand" aria-label="MA2 Lupeon — ir para o painel">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" aria-hidden="true">
                        <path d="M5 17V7.5l7 5.5 7-5.5V17" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
                        <circle cx="19" cy="17" r="2.2" fill="#4ade80"></circle>
                    </svg>
                </span>
                <span class="brand-name">MA2 <span>Lupeon</span></span>
            </a>

            <nav class="nav-links" aria-label="Navegação principal">
                <a href="index.php" class="nav-link<?= $paginaAtual === 'index.php' ? ' active' : '' ?>"<?= $paginaAtual === 'index.php' ? ' aria-current="page"' : '' ?>>
                    <svg viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 2.2h5l3 3v8.6H4z"></path>
                        <path d="M9 2.2v3h3"></path>
                        <path d="M6 8h4M6 10.6h4"></path>
                    </svg>
                    <span class="nav-label-full">Painel de Registros</span>
                    <span class="nav-label-short">Painel</span>
                </a>
                <a href="auditoria.php" class="nav-link<?= $paginaAtual === 'auditoria.php' ? ' active' : '' ?>"<?= $paginaAtual === 'auditoria.php' ? ' aria-current="page"' : '' ?>>
                    <svg viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3.2" y="3" width="9.6" height="10.8" rx="1.4"></rect>
                        <path d="M5.8 3V2.2h4.4V3"></path>
                        <path d="m5.9 8.2 1.5 1.5 2.9-3"></path>
                    </svg>
                    <span class="nav-label-full">Auditoria de Pendências</span>
                    <span class="nav-label-short">Auditoria</span>
                </a>
                <a href="sla.php" class="nav-link<?= $paginaAtual === 'sla.php' ? ' active' : '' ?>"<?= $paginaAtual === 'sla.php' ? ' aria-current="page"' : '' ?>>
                    <svg viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="8" cy="8.9" r="4.8"></circle>
                        <path d="M8 6.2v2.9l1.8 1.1"></path>
                        <path d="M6.4 1.9h3.2"></path>
                    </svg>
                    <span class="nav-label-full">Análise de SLA</span>
                    <span class="nav-label-short">SLA</span>
                </a>
            </nav>

            <div class="topbar-actions">
                <a href="logout.php" class="btn-logout">
                    <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6.2 3H3.8A1.3 1.3 0 0 0 2.5 4.3v7.4A1.3 1.3 0 0 0 3.8 13h2.4"></path>
                        <path d="M10.2 5.2 13 8l-2.8 2.8"></path>
                        <path d="M13 8H6.2"></path>
                    </svg>
                    <span>Sair</span>
                </a>
            </div>
        </div>
    </header>

    <main class="container" id="conteudo">
