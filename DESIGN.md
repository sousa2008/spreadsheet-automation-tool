---
name: MA2 Transportes — LUPEON
description: Sistema interno de automação e gestão de transportes (modais Apps Script no Google Sheets + painel web PHP).
colors:
  canvas: "#f8fafc"
  surface: "#ffffff"
  surface-subtle: "#f8fafc"
  surface-hover: "#f1f5f9"
  border: "#e2e8f0"
  border-strong: "#cbd5e1"
  border-hover: "#94a3b8"
  text: "#0f172a"
  text-secondary: "#334155"
  muted: "#475569"
  muted-soft: "#64748b"
  accent: "#15803d"
  accent-strong: "#166534"
  accent-pressed: "#14532d"
  accent-tint: "#f0fdf4"
  accent-border: "#bbf7d0"
  accent-ink: "#166534"
  info: "#1d4ed8"
  info-strong: "#1e40af"
  info-pressed: "#1e3a8a"
  info-tint: "#eff6ff"
  info-tint-strong: "#dbeafe"
  info-border: "#bfdbfe"
  info-ink: "#1e40af"
  danger: "#b91c1c"
  danger-tint: "#fef2f2"
  danger-border: "#fecaca"
  danger-ink: "#b91c1c"
  danger-help: "#7f1d1d"
  warning: "#b45309"
  warning-tint: "#fffbeb"
  warning-border: "#fde68a"
  warning-ink: "#92400e"
  topbar: "#14532d"
  topbar-raised: "#166534"
  topbar-border: "#166534"
  topbar-text: "#f8fafc"
  topbar-muted: "#d1fae5"
  topbar-icon: "#a7f3d0"
  topbar-accent: "#4ade80"
  selection: "#dcfce7"
typography:
  root:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: "normal"
  brand:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "1rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "-0.015em"
  nav:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "0.84375rem"
    fontWeight: 500
    lineHeight: 1.2
    letterSpacing: "normal"
  page-title:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "1.5rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "-0.022em"
  page-title-compact:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "1.3125rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "-0.022em"
  login-title-compact:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "1.375rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "-0.024em"
  button:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "0.9375rem"
    fontWeight: 600
    lineHeight: 1.2
    letterSpacing: "-0.005em"
  caption:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "0.75rem"
    fontWeight: 400
    lineHeight: 1.45
    letterSpacing: "normal"
  modal-title:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "1.125rem"
    fontWeight: 700
    lineHeight: 1.3
    letterSpacing: "-0.015em"
  body:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: "normal"
  meta:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "0.8125rem"
    fontWeight: 400
    lineHeight: 1.45
    letterSpacing: "normal"
  metric:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "1.75rem"
    fontWeight: 700
    lineHeight: 1.1
    letterSpacing: "-0.025em"
  data:
    fontFamily: 'ui-monospace, SFMono-Regular, Consolas, "Liberation Mono", monospace'
    fontSize: "0.8125rem"
    fontWeight: 400
    lineHeight: 1.65
    letterSpacing: "normal"
  badge:
    fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    fontSize: "0.6875rem"
    fontWeight: 700
    lineHeight: 1.4
    letterSpacing: "0.07em"
rounded:
  xs: "4px"
  col-chip: "5px"
  sm: "6px"
  nav: "7px"
  md: "8px"
  lg: "10px"
  xl: "12px"
  pill: "999px"
spacing:
  "1": "2px"
  "2": "4px"
  "3": "8px"
  "4": "10px"
  "5": "12px"
  "6": "14px"
  "7": "16px"
  "8": "20px"
  "9": "24px"
  "10": "28px"
components:
  topbar:
    backgroundColor: "{colors.topbar}"
    borderColor: "{colors.topbar-border}"
    textColor: "{colors.topbar-text}"
    height: "60px"
  nav-link-active:
    backgroundColor: "{colors.topbar-raised}"
    textColor: "#ffffff"
    rounded: "{rounded.sm}"
    height: "34px"
  button-primary:
    backgroundColor: "{colors.accent}"
    textColor: "#ffffff"
    rounded: "{rounded.md}"
    padding: "0 16px"
    height: "42px"
  button-primary-hover:
    backgroundColor: "{colors.accent-strong}"
    textColor: "#ffffff"
  button-primary-active:
    backgroundColor: "{colors.accent-pressed}"
    textColor: "#ffffff"
  button-secondary:
    backgroundColor: "{colors.surface}"
    borderColor: "{colors.border-strong}"
    textColor: "{colors.text-secondary}"
    rounded: "{rounded.md}"
    height: "42px"
  button-secondary-hover:
    backgroundColor: "{colors.info-tint}"
    borderColor: "{colors.info}"
    textColor: "{colors.info-ink}"
  button-info:
    backgroundColor: "{colors.info}"
    textColor: "#ffffff"
    rounded: "{rounded.md}"
    height: "44px"
  button-info-hover:
    backgroundColor: "{colors.info-strong}"
    textColor: "#ffffff"
  button-quiet-link:
    backgroundColor: "{colors.surface}"
    borderColor: "{colors.border-hover}"
    textColor: "{colors.text}"
    rounded: "{rounded.sm}"
    height: "36px"
  button-quiet-link-hover:
    backgroundColor: "{colors.accent-tint}"
    borderColor: "{colors.accent}"
    textColor: "{colors.accent-ink}"
  input:
    backgroundColor: "{colors.surface-subtle}"
    borderColor: "{colors.border-strong}"
    textColor: "{colors.text}"
    rounded: "{rounded.md}"
    height: "42px"
  textarea:
    backgroundColor: "{colors.surface-subtle}"
    borderColor: "{colors.border-strong}"
    textColor: "{colors.text}"
    rounded: "{rounded.md}"
    padding: "12px 14px"
  card:
    backgroundColor: "{colors.surface}"
    borderColor: "{colors.border}"
    textColor: "{colors.text}"
    rounded: "{rounded.xl}"
    padding: "20px 24px"
  panel:
    backgroundColor: "{colors.surface}"
    borderColor: "{colors.border}"
    rounded: "{rounded.xl}"
  kpi-card:
    backgroundColor: "{colors.surface}"
    borderColor: "{colors.border}"
    rounded: "{rounded.md}"
    padding: "12px 14px 11px"
  badge-subiu:
    backgroundColor: "{colors.accent-tint}"
    borderColor: "{colors.accent-border}"
    textColor: "{colors.accent-ink}"
    rounded: "{rounded.pill}"
    padding: "4px 9px"
  badge-falta:
    backgroundColor: "{colors.danger-tint}"
    borderColor: "{colors.danger-border}"
    textColor: "{colors.danger-ink}"
    rounded: "{rounded.pill}"
    padding: "4px 9px"
  badge-nao-liberado:
    backgroundColor: "{colors.warning-tint}"
    borderColor: "{colors.warning-border}"
    textColor: "{colors.warning-ink}"
    rounded: "{rounded.pill}"
    padding: "4px 9px"
  badge-default:
    backgroundColor: "{colors.surface-subtle}"
    borderColor: "{colors.border}"
    textColor: "{colors.muted}"
    rounded: "{rounded.pill}"
    padding: "4px 9px"
---

# Overview

Linguagem visual única do sistema LUPEON, compartilhada entre o **painel web PHP** (`web/header.php`, `login.php`, `index.php`, `auditoria.php`, `sla.php`) e os **modais HTML do Apps Script** (`apps-script/exp.html`, `index.html`, `extra.html`, `pesquisa.html`).

O tema é **claro e operacional**: canvas `#f8fafc`, superfícies brancas, bordas slate finas e texto `#0f172a`, ancorado por uma **topbar verde-esmeralda profunda** (`#14532d`) que carrega a marca. A interface é **Operate**: densa, silenciosa e legível; cor só aparece como sinal — **verde esmeralda** (`#15803d`) é a ação primária e o status `SUBIU`, **azul** (`#1d4ed8`) é informação, ação secundária em hover e o fluxo de **Extra-Fretes**, **vermelho** é pendência/crítico e **âmbar** é atenção. Expressão vive no acabamento — tipografia nítida, densidade útil, foco visível, estados completos, superfícies do navegador tematizadas —, nunca em decoração.

Os modais herdam os mesmos tokens do painel PHP, com recorte próprio de componentes (sem topbar; cartão único no hub; textarea mono na importação; lista de cartões na busca). Preenchimentos com texto branco usam 600/700 (`#15803d` 5,02:1 e `#1d4ed8` 6,70:1); tons claros ficam para tints, bordas e anéis de foco. A topbar usa texto `#f8fafc`/`#d1fae5`, ícones `#a7f3d0` e acento `#4ade80` (`--topbar-accent`) sobre `#14532d`/`#166534`.

## Colors

- **Superfícies**: `--canvas #f8fafc` fundo da página; `--surface #ffffff` cartões, painéis, tabelas e modais; `--surface-subtle #f8fafc` campos, cabeçalho de tabela, blocos internos e chips; `--surface-hover #f1f5f9` hover de linha, botão fantasma e cartão NF. Nos modais `index/extra/pesquisa`, o próprio `body` é `--surface` e os blocos internos usam `--surface-subtle`.
- **Topbar (âncora verde profunda)**: `--topbar #14532d` fundo; `--topbar-raised #166534` hover/ativo de links, marca e borda inferior; `--topbar-text #f8fafc`; `--topbar-muted #d1fae5` links e botão Sair; `--topbar-icon #a7f3d0` ícones em repouso; `--topbar-accent #4ade80` marca (`Lupeon`), ícone da rota ativa, foco e ponto do logo. A topbar é a única superfície saturada escura do painel — o conteúdo permanece claro.
- **Bordas**: `--border #e2e8f0` divisórias e contornos padrão; `--border-strong #cbd5e1` campos e botão secundário; `--border-hover #94a3b8` hover de campo e contorno de botão discreto.
- **Texto**: `--text #0f172a` títulos e dados principais (17,9:1 sobre branco); `--text-secondary #334155` células e rótulos; `--muted #475569` descrições, placeholders e unidades (7,6:1); `--muted-soft #64748b` apenas meta de 11–13px, ícones e dicas (4,6:1 sobre branco/canvas).
- **Ação (verde esmeralda)**: `--accent #15803d` preenchimento primário; hover `#166534`; press `#14532d`; tint `#f0fdf4`; borda `#bbf7d0`; tinta de texto `#166534`. Usado em botão primário, badge `SUBIU`, ícone de sucesso nos modais e foco padrão.
- **Informação / Extra (azul)**: `--info #1d4ed8`; hover `#1e40af`; press `#1e3a8a`; tint `#eff6ff`; borda `#bfdbfe`; tinta `#1e40af`. Usado em KPI informativo/média de SLA, hover e foco do botão secundário, medidor de média, e como acento integral do fluxo `EXTRA-FRETES` (badge, botão, foco, caret e seleção nos modais `extra.html` e no botão azul do hub).
- **Status**: `SUBIU` verde (`accent-ink`); `FALTA ARQUIVO` e `CRÍTICO` vermelho (`danger-ink`/`danger`); `NÃO LIBERADO` e `ATENÇÃO` âmbar (`warning-ink`/`warning`); `SEM STATUS`/padrão neutro (`muted`). Na tabela de `index.php` o status é pílula `.badge`; na Auditoria é texto com ícone `.status-line`; KPIs e prioridade usam os tons diretamente.
- **Superfícies do navegador**: `::selection` `#dcfce7` (`selection`) com texto `--text`; `caret-color` e `accent-color` no acento; scrollbars finas (`--border-strong` sobre o fundo, polegar com borda de 3px); `meta name="theme-color"` `#14532d` nas páginas internas e `#f8fafc` no login.
- **Tons de apoio de estado**: `#dbeafe` (`info-tint-strong`) no press do botão secundário; `#7f1d1d` (`danger-help`) no texto auxiliar de alertas de erro. O press do botão Sair usa `color-mix` de `--danger-border` sobre a topbar.

## Typography

- **Família de interface**: stack do sistema (`-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto…`) em todo o produto. Sem webfont: o modal abre instantâneo e sem requisições externas.
- **Título de página (web)**: `1.5rem` (24px), peso 700, tracking `-0.022em`, `line-height: 1.2`, `text-wrap: balance`; em `≤ 640px` cai para `1.3125rem`. Login: `1.5rem` (`-0.024em`) e `1.375rem` em `≤ 480px`.
- **Título de modal**: `1.125rem` (18px), peso 700, tracking `-0.015em`, `line-height: 1.3`; `1.0625rem` em `≤ 420px`.
- **Título de painel / diálogo web**: `0.9375rem`, peso 650, tracking `-0.01em`, com subtítulo `0.8125rem` em `--muted`.
- **Navegação**: `0.84375rem` (13,5px), peso 500; item ativo peso 600.
- **Corpo**: `0.875rem` (14px) para descrições, células e rótulos; parágrafos de apoio com medida de 36–72ch.
- **Meta**: `0.8125rem` (13px) para notas, alertas e eventos; `0.75rem` para contadores, chips, meta de página e rodapé; `0.6875rem` (11px) em maiúsculas com tracking `0.055–0.07em` para badges, tags, cabeçalhos de tabela e labels de KPI.
- **Métricas**: `1.75rem`, peso 700, tracking `-0.025em`, `font-variant-numeric: tabular-nums`, unidade `0.8125rem` em `--muted`.
- **Dados e mono**: `ui-monospace, Consolas…` em `0.8125rem` para a textarea de colagem, chips de coluna (`Coluna F/L/W`), `kbd` e células numéricas/DT/NF/datas no painel web (`.cell-mono`); números com `font-variant-numeric: tabular-nums`.
- **Campos**: `16px` no login e em dispositivos `pointer: coarse` (evita zoom no iOS); `0.875rem` nos campos padrão do painel e nos campos compactos de tabela.
- **Botões**: `0.9375rem` (15px) no login e nos modais; `0.875rem` no painel web; `0.8125rem` em `.btn-sm`; peso 600, tracking `-0.005em`.

## Layout

- **Topbar (web)**: faixa sticky escura de altura mínima 60px, largura máxima 1200px e padding lateral 24px; em `≤ 880px` quebra em duas linhas compactas (marca + Sair; navegação rolável horizontalmente, padding `6px 12px 0`, `row-gap: 4px`) e `≤ 640px` os rótulos longos viram curtos (`Painel`, `Auditoria`, `SLA`).
- **Container**: `24px 24px 48px`; em `≤ 640px` `20px 16px 40px`.
- **Cabeçalho de página**: título + tag (`MA2 TRANSPORTES`) e subtítulo à esquerda; chip `.page-meta` à direita; quebra em coluna quando falta espaço. Margem inferior de 18px (16px em `≤ 640px`).
- **Grade de KPIs**: 4 colunas (auditoria) ou 3 colunas (SLA) em desktop; 2 colunas em `≤ 960px`/`≤ 760px`; 1 coluna em `≤ 350px`. O terceiro card de SLA ocupa a linha inteira quando fica ímpar em 2 colunas. Gap 10px, margem inferior 14px.
- **Filtros (`index.php`)**: painel branco `padding: 14px 16px`, fórmula `busca flexível | status | ações`; em `≤ 820px` busca ocupa a linha e status limita a 320px; em `≤ 540px` tudo empilha e os botões se dividem em largura total.
- **Ferramentas de tabela (`auditoria.php`)**: no cabeçalho do painel, busca compacta (184px), select de evento (168px) e chip contador ao vivo; em `≤ 820px` descem para uma linha própria com busca flexível; em `≤ 540px` empilham em largura total com o contador alinhado à esquerda.
- **Tabelas**: painel branco com cabeçalho, faixa rolável (`.table-wrap`, `max-height: min(64vh, 640px)`, `overscroll-behavior: contain`, região focável por teclado) e, no Painel, rodapé com paginação. `table-registros` `min-width: 760px`, `table-auditoria` `800px`, `table-sla` `640px`; o cabeçalho é sticky no topo, a **primeira coluna** (DT no Painel; Atraso na Auditoria; Evento no SLA) é sticky à esquerda com divisória de 1px, e a rolagem — vertical e horizontal — é interna, nunca da página. Linhas padrão `11px 16px`; Auditoria e SLA usam densidade operacional `7px 14px` (cabeçalhos `8px 14px`).
- **Diálogo de detalhes (`auditoria.php`)**: `<dialog>` nativo com largura `min(440px, 100vw - 32px)`, altura máxima `100dvh - 32px`, cabeçalho, grade de definições em 2 colunas (1 coluna em `≤ 440px`) e rodapé com `Fechar`.
- **Login**: coluna centralizada de no máximo 408px (cartão + crédito), padding da página `28px 20px`, cartão `28px 28px 24px`; em `≤ 480px` padding `20px 16px` e cartão `24px 20px 20px`.
- **Modais**: hub `exp.html` com cartão em largura total e padding `20px 24px` (body `20px`), ações em grade de 2 colunas que empilha em `≤ 540px`; `index/extra` com coluna de até 560px, body `24px` (`20px` em `≤ 420px`) e textarea `min-height: 168px`; `pesquisa.html` com coluna de até 620px e lista de cartões em coluna (`gap: 8px`). O diálogo hospedeiro define largura/altura; o layout nunca depende de altura fixa nem gera rolagem horizontal.

## Elevation & Depth

- Superfície sobre fundo: **borda definida de 1px** (`--border #e2e8f0`) como separação primária; sombra curta `--shadow-card: 0 1px 2px rgba(15, 23, 42, 0.04)` em painéis, cartões, KPIs e chips.
- O cartão de login recebe sombra ambiente curta (`0 18px 36px -28px rgba(15, 23, 42, 0.24)`) somada à sombra de 1px.
- O diálogo de detalhes usa sombra focada (`0 24px 48px -24px rgba(15, 23, 42, 0.4)`) e backdrop `rgba(15, 23, 42, 0.44)` — é a única profundidade modal do painel web.
- Ações: `--shadow-button: 0 1px 2px rgba(15, 23, 42, 0.08)`; no `:active` a sombra some e o botão desce 1px.
- Topbar: plana (sem sombra); o fundo escuro já separa a faixa do conteúdo. Em `@media (hover: hover)`, cards de KPI clicáveis ganham apenas borda `--border-hover` e sombra de 1px extra; não há elevação em cards estáticos.
- O modal `exp.html` usa apenas a sombra curta de 1px; `index/extra/pesquisa` são planos (superfície branca + bordas).
- Sem halos coloridos, glows, gradientes ou sombras difusas largas. As únicas sombras ambientes são a do cartão de login e a do diálogo de detalhes.

## Shapes

- Raios: `12px` painéis/login; `10px` cartão NF, estado vazio, ícone de estado vazio e diálogo; `8px` botões, campos e textarea; `7px` marca, `.btn-sm`, campos compactos de tabela; `6px` links/brand da topbar, Sair, botão de detalhes, botão de fechar e `kbd` em `pesquisa.html`; `5px` chip de contagem e chip de coluna; `4px` tag, `kbd` em `index/extra` e foco de `.text-action`; `999px` badges, pills e medidores.
- Ícones: SVG inline autorados, traço `1.5`, `currentColor`, 14–19px, `aria-hidden="true"`. Sem emoji ou glifos Unicode como ícone. A marca é um "M" branco com ponto verde `#4ade80` sobre quadrado `--topbar-raised` (`30px`, raio 7px; `28px` em `≤ 440px`); no login o mesmo quadrado usa `--accent-strong` (`#166534`).
- Faixa lateral colorida é exceção única da Auditoria: `border-left: 4px` na primeira coluna (sticky) sinaliza prioridade — `--danger` crítico, `--warning` atenção, `--border-strong` recente, transparente no cabeçalho e na linha vazia. Nenhum outro card, KPI ou alerta usa faixa lateral.

## Components

- **Topbar (web)**: fundo `--topbar`, borda inferior `--topbar-border`; marca `MA2 Lupeon` (Lupeon em `--topbar-accent`); links com ícone e rótulo em `--topbar-muted`, hover e item ativo em `--topbar-raised` com texto branco e anel interno `rgba(255,255,255,0.08)`; ícone do item ativo em `--topbar-accent`; foco com contorno `--topbar-accent`; botão `Sair` fantasma com borda translúcida que fica vermelho suave (`--danger-border`) no hover.
- **Botões**: `inline-flex` centralizado, altura mínima 42px no painel web (44px em login, modais e `pointer: coarse`; 34px em `.btn-sm`), gap 8–9px, `cursor: pointer`, press de 1px.
  - Verde preenchido (`.btn-primary`, `.btn` do login, modais de Fretes) = ação primária.
  - Secundário (`.btn-secondary`, `.btn-extra` do hub) = superfície branca + borda forte; hover em azul suave (`info-tint`/`info`/`info-ink`), press `#dbeafe`, foco azul.
  - Azul preenchido = fluxo de Extra-Fretes no modal `extra.html` (badge, botão e foco em `--info`).
  - Discreto em lista (`Visualizar NF` e `.btn-link` dos modais) = branco com borda `#94a3b8`; hover em verde suave (`accent-tint`/`accent`/`accent-ink`).
  - Desabilitado: fundo `--surface-hover`, borda `--border-strong`, texto `--muted`, `cursor: not-allowed`, sem spinner. Durante envio (`.is-loading`): fundo `--accent-strong`, opacidade 0.82, `cursor: progress` e spinner CSS de 14px (`::before`, 0,7s linear) — o texto vem do script existente.
- **Formulários**: campos do painel com fundo `--surface-subtle`, borda `--border-strong`, raio 8px, altura 42px (44px em login); hover escurece a borda; foco troca para fundo branco, borda `--accent` e anel `--focus-ring` de 3px. Estado inválido (`aria-invalid="true"`): borda e anel vermelhos. Select com chevron SVG próprio. Input de senha do login tem botão de mostrar/ocultar (36px, 44px em `pointer: coarse`; ícones olho/olho cortado, `aria-pressed`). Em `pointer: coarse`, campos usam `16px` e alvos interativos (marca, nav, Sair, botões, ferramentas, `Detalhes`, fechar, ações de texto) têm 44px de altura.
- **Ferramentas de tabela**: busca e select compactos de 34px no cabeçalho do painel (borda `--border`, fundo branco, raio 7px, fonte 13px, ícones 15px posicionados); foco herdado dos campos; 44px em `pointer: coarse`.
- **Textarea de colagem (`index/extra`, Apps Script)**: mono, fundo `--surface-subtle`, borda `--border-strong`, `min-height: 168px`, `resize: vertical`; foco em `--surface` + borda `--accent`; placeholder em `--muted-soft`; scrollbar fina tematizada. Abaixo, contador de linhas (`role="status"`, `aria-live="polite"`) que alterna entre `--muted-soft` e `--text-secondary` quando há linhas.
- **Painel de tabela (Painel de Registros)**: painel branco; tabela com cabeçalho sticky em `--surface-subtle`, texto `--muted-soft` em maiúsculas 11px; linhas com divisória de 1px, hover `--surface-subtle` nas células; colunas numéricas alinhadas à direita; DT com peso 650, NF com peso 550, datas em `--muted`, status em pílula `.badge`; rodapé com status da página e botões `Anterior`/`Próxima` (`.btn-secondary.btn-sm` com seta SVG).
- **Tabela de Auditoria**: colunas Atraso (numérica, sticky, com faixa de prioridade), DT, NF, Evento, Data Coleta, Status Atual (`status-line`) e Ação (`Detalhes`, `.row-action`); linhas com `data-nivel`/`data-evento`; KPIs funcionam como filtros de prioridade; busca por DT/NF e select de evento filtram no cliente; chip contador `role="status" aria-live="polite"` mostra `N registros` ou `N de M registros`; linha `.filter-empty` oculta oferece `Limpar filtros`.
- **Status operacional (`.status-line`)**: texto 12px peso 650 com ícone SVG 14px — `SUBIU` verde (check), `FALTA ARQUIVO` vermelho (alerta), `NÃO LIBERADO` âmbar (cadeado), padrão neutro (traço). Substitui a pílula na Auditoria e no diálogo de detalhes.
- **Botão de linha (`.row-action`)**: 26px de altura (44px em `pointer: coarse`), padding lateral 8–12px, borda `--border`, raio 6px, fundo branco, texto 12px peso 600; hover `--surface-hover` + borda `--border-hover`, press `--border`, foco contorno verde de 2px.
- **Badges**: pílula com tint + borda + texto em caixa alta e ponto `::before` de 6px em `currentColor`; no painel web cobre `SUBIU` (verde), `FALTA ARQUIVO` (vermelho), `NÃO LIBERADO` (âmbar) e `SEM STATUS` (neutro). Modais usam pílula sem ponto (`FRETES` verde, `EXTRA-FRETES` azul, `LUPEON` neutro).
- **Medidor de magnitude (`.meter`)**: barra fina de 3px (`width: 64px`, alinhada à direita sob o número, raio 999px) com trilha `--border` e preenchimento em `scaleX(var(--v))` (0–1, origem à esquerda). `meter-info` (`--info`) para média de SLA e `meter-neutral` (`--muted-soft`) para volume concluído. É sempre `aria-hidden="true"`: o número ao lado é a fonte da verdade. Escalas apenas visuais na view: volume normalizado pelo maior `totalConcluido`; média pela maior `mediaDias`.
- **KPIs**: cartão branco compacto (`padding: 12px 14px 11px`, raio 8px) com rótulo em maiúsculas 11px, valor tabular 28px (`is-danger`/`is-warning` em tinta, `is-info` azul, `is-neutral` texto secundário) e ajuda em 12px; sem ícones. Na Auditoria são `<button class="kpi-filter" aria-pressed>` com rótulo acessível no grupo; o selecionado ganha borda e anel interno `--text`; foco verde de 2px.
- **Cabeçalho de página**: título + tag `MA2 Transportes` (20px de altura, borda `--border`, raio 4px, 11px maiúsculas) e subtítulo; chip `.page-meta` com ícone 15px, número em negrito tabular e rótulo (`N pendências em aberto`, `N eventos monitorados`, `Exibindo N registros`). Contador de painel usa `.count-chip` (24px, raio 5px, 12px peso 600).
- **Alertas**: bloco com ícone + texto; erro em vermelho suave (`danger-tint`/`danger-border`/`danger-ink`), com título forte e ajuda em `#7f1d1d`.
- **Estados vazios**: ícone em quadrado `--surface-subtle` (38px, raio 10px), título 15px peso 650 e ajuda em `--muted` com medida de 42ch. Em `index.php`, o texto muda quando há filtro ativo; em `auditoria.php` e `sla.php`, explica quando os dados aparecerão. Variante `.is-compact` (padding 26px, título 14px) com `.text-action` sublinhado para limpar filtros. Em `pesquisa.html`, o estado vazio é 100% CSS (`#results:empty::before`), em caixa tracejada, revelado após 300ms.
- **Diálogo de detalhes (`auditoria.php`)**: `<dialog>` nativo com cabeçalho (`Detalhes da pendência` + fechar 30px), grade `dt`/`dd` (rótulo 11px maiúsculas, valor 13px; campos mono para DT/NF/data/atraso; prioridade com ponto colorido; status clonado da linha) e rodapé `--surface-subtle` com `Fechar`; fecha por botão, `Esc` ou clique no backdrop; devolve o foco ao botão `Detalhes` de origem.
- **Login**: cartão com marca + rótulo `PORTAL DE CONTROLE`, título, descrição, alerta de erro opcional (`role="alert"`), campo de senha com toggle, botão verde de largura total `Entrar no painel`, rodapé com ícone de cadeado e crédito centralizado.
- **Lista de regras e nota (`exp.html`)**: bloco `--surface-subtle` com linhas de 1px e chips mono de coluna; nota informativa com ícone de info em `--accent`.
- **Cartão NF (`pesquisa.html`)**: superfície `--surface-subtle` + borda, hover `--surface-hover` + `--border-strong`; número em 15px peso 700 tabular; evento em 13px `--muted`; quebra de palavra longa permitida; botão `Visualizar NF` à direita.
- **Foco**: `:focus-visible` com `outline: 2px solid` no acento do fluxo (verde; azul no botão secundário; `--topbar-accent` na topbar) e `outline-offset: 2px`; campos usam borda + anel de 3px; `.table-wrap` foca com contorno interno de 2px; `.kpi-filter`, `.row-action`, `.detail-close` e `.text-action` têm contorno verde próprio; `.skip-link` aparece no topo ao focar.
- **Movimento**: no painel web, curto e só para percepção de entrada, dentro de `@media (prefers-reduced-motion: no-preference)`, com `--ease-out: cubic-bezier(0.16, 1, 0.3, 1)`: `.page-head` (`surface-in`, 0,18s, 4px para cima, `backwards`); cards de KPI em cascata (0,2s, atrasos de 24ms, 48ms, 72ms); `.meter-fill` cresce de `scaleX(0)` (0,28s, atraso 80ms); `.detail-dialog[open]` entra com opacidade + 4px (0,14s). A tabela e os painéis aparecem prontos — nenhuma linha ou painel grande é animado. Transições de feedback ficam em 120–160ms (cor/borda/sombra) e press de 100ms; spinner de envio (`is-loading`, 0,7s linear) e fade do estado vazio (180ms) nos modais Apps Script. Em `prefers-reduced-motion: reduce`: sem keyframes, transições e animações desligadas, press sem `transform`; todo o conteúdo aparece no estado final.

## Do's and Don'ts

- **Faça** reutilizar os tokens compartilhados entre painel PHP e modais; os dois são o mesmo produto.
- **Faça** manter preenchimentos com texto branco em 600/700 (`#15803d`, `#1d4ed8`); tons claros ficam para tints, bordas e anéis.
- **Faça** reservar o verde esmeralda para ação primária/SUBIU e o azul para informação, hover secundário e Extra-Fretes; a topbar verde profunda é a âncora de marca, o restante permanece claro.
- **Faça** manter a tabela operacional densa: no máximo uma animação de entrada curta para cabeçalho/KPIs/medidores/diálogo; tabelas aparecem prontas.
- **Faça** preservar IDs, nomes de função, `onclick`, `google.script.run`, sessão, atributos de dados e regras de negócio PHP — a camada visual não muda o fluxo de dados (filtros e diálogo da Auditoria operam apenas sobre linhas já renderizadas).
- **Faça** manter tudo inline (CSS/JS no próprio arquivo, sem CDN, framework ou build) e os arquivos em UTF-8 sem BOM.
- **Faça** garantir alvos de toque de 44px e campos com 16px em `pointer: coarse`.
- **Não** estenda a topbar verde profunda para o conteúdo, cards ou tabelas — o tema é claro.
- **Não** adicione faixas coloridas laterais fora da primeira coluna da Auditoria, gradientes, glows, vidro/blur decorativo, sombras difusas largas ou emojis como ícone.
- **Não** use mono como fantasia "técnica": só para dados, coordenadas de planilha, teclas e conteúdo colado.
- **Não** troque o tema claro nem a paleta verde/azul por uma identidade nova sem pedido explícito.
- **Não** crie kickers/eyebrows acima de títulos nem numeração decorativa de seções.
