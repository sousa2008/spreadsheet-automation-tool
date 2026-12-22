# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Operação/logística da MA2 Transportes, em desktop, durante o fechamento diário de coletas. O usuário principal cola blocos de linhas copiadas da aba **COLETAS** da planilha Google Sheets e confirma a gravação em lote de fretes e extra-fretes; em seguida usa o modal de busca para localizar NFs de uma DT. Gestão/coordenação consulta o painel web PHP para conferir o que foi importado.

## Product Purpose

Sistema LUPEON: automatizar a importação, a busca e o acompanhamento de coletas, NFs e SLAs que hoje seriam feitos manualmente em planilhas estáticas. Sucesso operacional significa registrar o lote correto na primeira tentativa e conseguir conferir o resultado sem sair do fluxo da planilha.

## Positioning

A entrada de dados acontece dentro do próprio Google Sheets, com validação anti-duplicidade em memória e espelhamento para um banco relacional (Supabase), enquanto a leitura gerencial acontece em um painel web próprio. Nenhuma planilha genérica oferece esse par entrada-no-Sheets / análise-fora-do-Sheets com a mesma base.

## Operating Context

- Os modais são diálogos HTML do Apps Script abertos a partir do menu da planilha (`exp.html` como hub, `index.html` e `extra.html` para importação, `pesquisa.html` para consulta de NFs por DT).
- O espaço útil é uma janela pequena e estreita embutida no Sheets; a rolagem é cara e o conteúdo precisa caber em poucas centenas de pixels de altura.
- O uso é repetitivo e em sequência: abrir, colar, importar, fechar, repetir. Erros aparecem como `alert()` nativos.
- O painel analítico em `web/` (PHP 8.2 + Supabase) e os modais Apps Script compartilham a mesma linguagem visual: tema claro operacional, canvas `#f8fafc`, superfície `#ffffff`, borda slate `#e2e8f0`, verde esmeralda `#15803d` na ação primária e azul `#1d4ed8` como acento informativo e do fluxo Extra-Fretes, com uma topbar verde-esmeralda profunda (`#14532d`) ancorando a marca no painel.

## Capabilities and Constraints

- Importação em massa de fretes (`id = 1`) e extra-fretes (`id = 2`) por texto colado, processada por `processarDadosColados`.
- Busca reativa por DT/NF via `onEdit` e modal `pesquisa.html`, que injeta JSON no template (`<?= dadosInjetados ?>`) e monta os cartões de NF no cliente.
- Alinhamento de colunas fixo na importação: DT na coluna F, data da coleta na coluna L, NF na coluna W.
- Restrição de escopo: a camada visual dos HTMLs pode ser refeita, mas chamadas `google.script.run`, nomes de funções, IDs, payloads e o fluxo de dados não podem mudar.
- Nenhuma dependência de build, framework ou CDN nos modais: HTML + CSS + JS inline, servidos pelo Apps Script.
- Decisão em aberto: dimensões exatas dos diálogos (`setWidth`/`setHeight`) definidas no back-end, fora do escopo visual.

## Brand Commitments

- Nome e assinatura: "MA2 Transportes" e "LUPEON", com "Lupeon" como parte do lockup no painel (`MA2 Lupeon`).
- Tema claro operacional: canvas `#f8fafc`, superfície `#ffffff`, texto `#0f172a`; verde esmeralda `#15803d` é a ação primária/status `SUBIU` e azul `#1d4ed8` distingue informação e Extra-Fretes. A topbar verde profunda (`#14532d` com acento `#4ade80`) é a âncora de marca, não um tema escuro.
- Idioma de interface: português do Brasil, com termos operacionais próprios (DT, NF, coleta, extra-frete, aba COLETAS).

## Evidence on Hand

- README do repositório com descrição do fluxo e das camadas.
- Implementação real do painel PHP em `web/` (tokens, navbar, cards, badges, tabela).
- Quatro modais funcionais em `apps-script/`.
- Ausentes: logotipo vetorial, manual de marca, dados reais de produção e métricas de uso. Nada disso deve ser inventado.

## Product Principles

1. O modal serve à tarefa, não à marca: cada tela deve deixar claro o que entra, o que será gravado e como sair.
2. Confiança antes de velocidade: a conferência do lote é parte do trabalho, não atrito a esconder.
3. Uma linguagem só: os modais do Sheets e o painel PHP devem parecer o mesmo produto.
4. Silêncio visual para dados densos: cor é sinal (ação, estado, acento), nunca decoração.
5. Nada de lógica nova na interface: a camada visual nunca altera o que o back-end faz.
