# Relatório Técnico e Manual de Manutenção: Painel Web PHP + Supabase + Render

Este documento consolida toda a arquitetura, estrutura de arquivos, medidas de segurança, fluxo de deploy contínuo e procedimentos de manutenção da camada analítica em **PHP 8.2** do **Sistema LUPEON** (`ma2-lupeon`), conectada ao **Supabase** e hospedada no **Render**.

---

## 1. Visão Geral da Arquitetura

O sistema opera em um **modelo híbrido** que separa a entrada operacional de dados da camada gerencial e analítica:

```text
[Planilha Google Sheets + Apps Script] (apps-script/)
       │  (Entrada de coletas, fretes e extra-fretes + Sincronização REST)
       ▼
[Banco Relacional Supabase / PostgreSQL]
       │  (Tabela: controle_lupeon | Exposta via API REST /rest/v1)
       ▼
[Painel Web PHP 8.2 + Apache] (web/ em container Docker no Render)
       ├──► index.php     (Consulta paginada e filtros dinâmicos)
       ├──► auditoria.php (Rastreamento de pendências e gargalos por dias)
       └──► sla.php       (Consolidação histórica de prazos por evento)
```

* **Por que essa divisão:** O Google Sheets mantém a agilidade da operação diária, enquanto o PHP no servidor assume consultas pesadas, paginação em lotes e cálculos de datas sem travar a planilha.
* **URL de Produção:** `https://ma2-lupeon.onrender.com`.

---

## 2. Estrutura de Arquivos do Módulo Web (`web/`)

A pasta `web/` concentra exclusivamente a aplicação PHP que vai para o servidor web, dividida por responsabilidade:

### Infraestrutura, Conexão e Layout
* **`config.php` (Local — ignorado pelo Git):** Armazena as credenciais locais para desenvolvimento no XAMPP. Nunca deve ser enviado ao GitHub.
* **`config.example.php` (Versionado no GitHub):** Molde público que lê as variáveis de ambiente do servidor (`getenv()` / `$_ENV`) e serve de base para o container Docker gerar o `config.php` em produção.
* **`SupabaseClient.php`:** Cliente HTTP orientado a objetos construído com a extensão nativa **`cURL`** do PHP. Centraliza os cabeçalhos de autenticação (`apikey` e `Authorization: Bearer`), aplica filtros de consulta na API REST do Supabase e implementa a paginação automática em lotes (`buscarTodos`) para contornar o limite padrão de linhas por requisição da API.
* **`header.php`:** Cabeçalho modularizado incluído no topo de todas as páginas internas. Contém a barra de navegação entre módulos, o carregamento de estilos (Pico.css / CSS customizado em tema escuro) e a trava de verificação de sessão antes de qualquer saída HTML.

### Autenticação e Controle de Acesso
* **`login.php`:** Formulário de autenticação que compara a senha enviada via `POST` contra `PAINEL_SENHA` utilizando `hash_equals()` (proteção contra ataques de temporização) e grava `$_SESSION['autenticado'] = true`.
* **`logout.php`:** Encerra a sessão ativa (`session_destroy()`) e redireciona o usuário de volta para `login.php`.

### Módulos Analíticos
* **`index.php` (Painel de Registros):** Tela principal de monitoramento da tabela `controle_lupeon` com paginação e filtros por DT, Nota Fiscal, tipo de evento e status de upload.
* **`auditoria.php` (Auditoria de Pendências):** Filtra registros que ainda não possuem upload concluído, calcula o tempo de espera em dias usando `DateTimeImmutable` e classifica a criticidade em **Atenção** ($\ge 15$ dias) e **Crítico** ($\ge 30$ dias).
* **`sla.php` (Análise de SLA):** Consome todo o histórico concluído em lotes (`buscarTodos`) para calcular volume total, prazo médio, menor tempo e maior tempo entre a data de coleta e a data de upload, agrupados por evento.

---

## 3. Medidas de Segurança Implementadas

1. **Isolamento de Credenciais:** O arquivo `web/config.php` está listado no `.gitignore`. Chaves reais nunca são gravadas no código-fonte público; em produção, são injetadas em memória pelo painel do Render.
2. **Bloqueio por Sessão na Linha 1:** O `header.php` inicia a sessão (`session_start()`) e verifica `empty($_SESSION['autenticado'])` antes de renderizar qualquer tag HTML. Qualquer tentativa de acesso direto a `index.php`, `auditoria.php` ou `sla.php` sem login é redirecionada imediatamente para `login.php`.
3. **Comparação Segura de Senha:** O uso de `hash_equals($senhaPainel, $senhaDigitada)` evita vazamento de informações por tempo de resposta na validação da senha.
4. **Sanitização de Saída:** Dados vindos do banco ou de mensagens de erro passam por `htmlspecialchars()` antes de serem exibidos na interface, prevenindo XSS.

---

## 4. Containerização e Hospedagem (Docker + Render)

O deploy é totalmente automatizado via integração entre o repositório GitHub (`sousa2008/spreadsheet-automation-tool`, branch `main`) e o serviço **`ma2-lupeon`** no Render.

### Anatomia do `Dockerfile` (na raiz do repositório)
```dockerfile
FROM php:8.2-apache
COPY web/ /var/www/html/
RUN cp /var/www/html/config.example.php /var/www/html/config.php
EXPOSE 80
CMD sed -i "s/80/${PORT:-80}/g" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf && apache2-foreground
```

* **`FROM php:8.2-apache`:** Sobe uma imagem Linux oficial com PHP 8.2, servidor web Apache e extensão `cURL` já habilitada.
* **`COPY web/ /var/www/html/`:** Copia apenas a pasta do painel PHP para a raiz pública do Apache, deixando scripts da planilha e arquivos de configuração fora do servidor web.
* **`RUN cp ... config.php`:** Cria o arquivo `config.php` dentro do container a partir do `config.example.php` durante o build, garantindo que o `require_once 'config.php'` funcione mesmo com o arquivo local ignorado no Git.
* **`CMD sed ...`:** Substitui dinamicamente a porta `80` do Apache pela variável `${PORT}` fornecida pelo Render em tempo de execução.

### Variáveis de Ambiente no Render
Configuradas em **Settings > Environment** (`/env`) do serviço `ma2-lupeon`:
* `SUPABASE_URL`: Endpoint REST do projeto (`https://<id>.supabase.co/rest/v1`).
* `SUPABASE_KEY`: Chave de acesso da API do Supabase.
* `PAINEL_SENHA`: Senha de acesso exigida na tela `login.php`.

### Comportamento do Plano Gratuito (Hibernação)
* Após **15 minutos sem requisições**, o Render suspende o container automaticamente para economizar recursos.
* No primeiro acesso após a suspensão, o servidor leva cerca de **30 a 50 segundos** para religar (*cold start*); após acordar, a navegação entre as páginas é instantânea.
* Todo `git push` na branch `main` dispara um novo build e atualização automática do site em ~30 segundos.

---

## 5. Organização do Repositório e Sincronização com `clasp`

Para evitar mistura entre código da planilha, banco de dados e aplicação web, o repositório foi estruturado em domínios isolados:

```text
spreadsheet-automation-tool/
├── apps-script/          # Scripts (.gs / .ts) e modais (.html) da planilha Google Sheets
├── web/                  # Painel analítico em PHP 8.2 (deployado pelo Render)
├── supabase/             # Definições e estrutura SQL do banco PostgreSQL
├── docs/                 # Manuais técnicos (n8n, PHP/Render)
├── Dockerfile            # Receita de build do container PHP/Apache
├── package.json          # Dependências Node/TypeScript (raiz obrigatória)
├── tsconfig.json         # Configuração do compilador TypeScript (raiz obrigatória)
├── .claspignore          # Impede que web/, docs/, Dockerfile e *.ts conflitem no clasp
└── .gitignore            # Protege .clasp.json, node_modules/ e web/config.php
```

* **Vínculo com a Planilha:** O arquivo oculto `.clasp.json` na raiz aponta `"rootDir": "apps-script"`, mantendo `clasp push` e `clasp pull` apontados exclusivamente para a pasta da planilha sem interferir no restante do projeto.

---

## 6. Solução Rápida de Problemas (Troubleshooting)

| Erro / Sintoma | Causa Provável | Como Resolver |
| --- | --- | --- |
| **`Failed opening required 'config.php'`** | O `Dockerfile` não copiou `config.example.php` para `config.php` no build. | Garanta a linha `RUN cp /var/www/html/config.example.php /var/www/html/config.php` no `Dockerfile` e faça `git push`. |
| **`Dockerfile: is a directory`** | Foi criada uma pasta chamada `Dockerfile` em vez de um arquivo sem extensão. | Apague a pasta `Dockerfile`, crie um arquivo chamado `Dockerfile` na raiz e envie ao GitHub. |
| **`Senha incorreta` mesmo digitando certo** | A variável `PAINEL_SENHA` não foi salva no Render ou contém espaços extras nas pontas. | Acesse `dashboard.render.com` $ightarrow$ serviço `ma2-lupeon` $ightarrow$ **Environment**, confira `PAINEL_SENHA` e clique em **Save, rebuild, and deploy**. |
| **Demora de ~40s ao abrir o link** | Hibernação normal do plano gratuito do Render após 15 min de inatividade. | Aguarde o carregamento inicial; as requisições seguintes responderão normalmente. |
| **Tabela vazia ou erro de cURL no painel** | `SUPABASE_URL` (sem `/rest/v1` no final) ou `SUPABASE_KEY` incorretas no Render. | Verifique se `SUPABASE_URL` termina exatamente com `/rest/v1` nas variáveis de ambiente do Render. |
| **`clasp status: Conflicting files found`** | Existem arquivos `.ts` e `.js`/`.gs` com o mesmo nome dentro de `apps-script/`. | Mantenha `**/*.ts` no `.claspignore` (para subir apenas os `.js`/`.gs`) ou remova os `.js` compilados duplicados. |

---

## 7. Roteiro para Revisão Técnica (Próxima Etapa)

Com a infraestrutura estabilizada em produção, a revisão de código linha por linha da pasta `web/` segue esta ordem lógica de dependência:

1. `web/config.php` e `web/config.example.php` (leitura de ambiente e fallback).
2. `web/SupabaseClient.php` (ciclo de vida do `cURL`, headers REST e paginação `buscarTodos`).
3. `web/login.php`, `web/logout.php` e `web/header.php` (sessões HTTP, `hash_equals` e redirecionamentos).
4. `web/index.php` (renderização de tabela, query strings de filtro e paginação).
5. `web/auditoria.php` e `web/sla.php` (cálculo de intervalos com `DateTimeImmutable` e agregação de métricas).
