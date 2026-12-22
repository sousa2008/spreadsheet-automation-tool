<?php
require_once 'config.php';
require_once 'SupabaseClient.php';

$tituloPagina = 'Auditoria de Pendências — MA2 Transportes';    //herda para o header, o nome da pagina que queremos
$paginaAtiva = 'auditoria.php';
require_once 'header.php';

$supabase = new SupabaseClient($supabaseUrl, $supabaseKey);

// Busca apenas registros pendentes ordenados da coleta mais antiga para a mais recente
$pendentesBrutos = $supabase->buscar(
    'controle_lupeon',
    'select=*&status=neq.SUBIU&order=data_coleta.asc&limit=500'
);

$hoje = new DateTimeImmutable('today'); //função para puxar data de hoje de forma mais confiavel
$listaAuditada = [];
$totalCritico = 0; // >= 30 dias
$totalAtencao = 0; // 15 a 29 dias
$totalNormal  = 0; // < 15 dias

foreach ($pendentesBrutos as $linha) {
    if (!is_array($linha) || empty($linha['data_coleta'])) {
        continue;       // valida se é um arraya valido e se tem data de coleta valida
    }

    $dataColeta = new DateTimeImmutable($linha['data_coleta']);

    //linha principal da regra de negócio
    // $dataColeta->diff($hoje) calcula o intervalo exato entre a coleta e hoje, devolvendo um objeto DateInterval
    // ->format('%r%a') extrai a diferença total em dias (%a) precedida pelo sinal (%r, que coloca - caso $dataColeta esteja no futuro)
    // max(0, (int) ...) converte o resultado para número inteiro e trava o mínimo em 0 — se houver alguma coleta agendada para amanhã, exibe 0 dias em vez de -1 dias
    $diasAtraso = max(0, (int) $dataColeta->diff($hoje)->format('%r%a'));


        // aqui ocorre a validação do que é critico, atenção e suas classes css
    if ($diasAtraso >= 30) {
        $nivel = 'CRÍTICO';
        $classeBadge = 'badge-critico';
        $totalCritico++;
    } elseif ($diasAtraso >= 15) {
        $nivel = 'ATENÇÃO';
        $classeBadge = 'badge-atencao';
        $totalAtencao++;
    } else {
        $nivel = 'RECENTE';
        $classeBadge = 'badge-normal';
        $totalNormal++;
    }

    //montagem da linha
    $linha['dias_atraso'] = $diasAtraso;
    $linha['nivel'] = $nivel;
    $linha['classe_badge'] = $classeBadge;
    $listaAuditada[] = $linha;
}

// Apoio apenas visual: opções do filtro de evento (não altera a regra de negócio).
$eventosDisponiveis = [];
foreach ($listaAuditada as $itemEvento) {
    $nomeEvento = trim((string) ($itemEvento['evento'] ?? ''));
    if ($nomeEvento !== '') {
        $eventosDisponiveis[$nomeEvento] = true;
    }
}
$eventosDisponiveis = array_keys($eventosDisponiveis);
sort($eventosDisponiveis, SORT_NATURAL | SORT_FLAG_CASE);
?>

    <header class="page-head">
        <div class="page-heading">
            <div class="page-title-row">
                <h1>Auditoria de Pendências</h1>
                <span class="tag">MA2 Transportes</span>
            </div>
            <p class="page-subtitle">Notas fiscais ainda sem status <strong>SUBIU</strong>, ordenadas pelo maior tempo de espera.</p>
        </div>
        <span class="page-meta">
            <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3.2" y="3" width="9.6" height="10.8" rx="1.4"></rect>
                <path d="M5.8 3V2.2h4.4V3"></path>
                <path d="m5.9 8.2 1.5 1.5 2.9-3"></path>
            </svg>
            <strong><?= count($listaAuditada) ?></strong> pendências em aberto
        </span>
    </header>

    <div class="kpi-grid kpi-grid-4" role="group" aria-label="Filtrar pendências por prioridade">
        <button type="button" class="kpi-card kpi-filter is-active" data-filtro-nivel="todos" aria-pressed="true">
            <span class="kpi-label">Total pendente</span>
            <span class="kpi-value"><?= count($listaAuditada) ?></span>
            <span class="kpi-help">Ainda sem status SUBIU</span>
        </button>

        <button type="button" class="kpi-card kpi-filter" data-filtro-nivel="critico" aria-pressed="false">
            <span class="kpi-label">Crítico</span>
            <span class="kpi-value is-danger"><?= $totalCritico ?></span>
            <span class="kpi-help">30 dias ou mais de espera</span>
        </button>

        <button type="button" class="kpi-card kpi-filter" data-filtro-nivel="atencao" aria-pressed="false">
            <span class="kpi-label">Atenção</span>
            <span class="kpi-value is-warning"><?= $totalAtencao ?></span>
            <span class="kpi-help">Entre 15 e 29 dias de espera</span>
        </button>

        <button type="button" class="kpi-card kpi-filter" data-filtro-nivel="recente" aria-pressed="false">
            <span class="kpi-label">Recente</span>
            <span class="kpi-value is-neutral"><?= $totalNormal ?></span>
            <span class="kpi-help">Menos de 15 dias de espera</span>
        </button>
    </div>

    <section class="panel table-panel" aria-labelledby="tituloPendencias">
        <div class="panel-head panel-head-auditoria">
            <div class="panel-heading">
                <h2 class="panel-title" id="tituloPendencias">Pendências em aberto</h2>
                <p class="panel-subtitle">Da coleta mais antiga para a mais recente</p>
            </div>
            <div class="panel-tools">
                <div class="table-tool table-tool-search">
                    <label class="sr-only" for="auditoriaBusca">Buscar por DT ou NF</label>
                    <span class="input-icon" aria-hidden="true">
                        <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="7.1" cy="7.1" r="4.4"></circle>
                            <path d="m10.4 10.4 3 3"></path>
                        </svg>
                    </span>
                    <input type="search" id="auditoriaBusca" placeholder="Buscar DT ou NF" autocomplete="off" spellcheck="false" enterkeyhint="search">
                </div>
                <div class="table-tool table-tool-event">
                    <label class="sr-only" for="auditoriaEvento">Filtrar por evento</label>
                    <select id="auditoriaEvento">
                        <option value="">Todos os eventos</option>
                        <?php foreach ($eventosDisponiveis as $eventoOpcao): ?>
                            <option value="<?= htmlspecialchars($eventoOpcao) ?>"><?= htmlspecialchars($eventoOpcao) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="select-chevron" aria-hidden="true">
                        <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m4 6 4 4 4-4"></path>
                        </svg>
                    </span>
                </div>
                <span class="count-chip" id="auditoriaContador" role="status" aria-live="polite"><?= count($listaAuditada) ?> registros</span>
            </div>
        </div>

        <div class="table-wrap" tabindex="0" role="region" aria-label="Tabela de pendências">
            <table class="table-auditoria">
                <thead>
                    <tr>
                        <th class="cell-num">Atraso</th>
                        <th>DT</th>
                        <th>NF</th>
                        <th>Evento</th>
                        <th>Data Coleta</th>
                        <th>Status Atual</th>
                        <th class="cell-action">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listaAuditada)): ?>
                        <tr class="empty-row">
                            <td colspan="7">
                                <div class="empty-state">
                                    <span class="empty-icon" aria-hidden="true">
                                        <svg viewBox="0 0 16 16" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3.2" y="3" width="9.6" height="10.8" rx="1.4"></rect>
                                            <path d="M5.8 3V2.2h4.4V3"></path>
                                            <path d="m5.9 8.2 1.5 1.5 2.9-3"></path>
                                        </svg>
                                    </span>
                                    <span class="empty-title">Nenhuma pendência encontrada no momento.</span>
                                    <span class="empty-help">Quando surgirem notas sem status SUBIU, elas aparecerão aqui por ordem de espera.</span>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($listaAuditada as $item): /*Monta linha por linha */?>
                            <?php
                                $statusAtual = trim((string) ($item['status'] ?? ''));
                                if ($statusAtual === '') {
                                    $statusAtual = 'SEM STATUS';
                                }
                                $classeStatus = match ($statusAtual) {
                                    'SUBIU' => 'status-subiu',
                                    'FALTA ARQUIVO' => 'status-falta',
                                    'NÃO LIBERADO' => 'status-nao-liberado',
                                    default => 'status-neutro',
                                };
                                $iconeStatus = match ($statusAtual) {
                                    'SUBIU' => '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="8" r="5.6"></circle><path d="m5.6 8.1 1.7 1.7 3.1-3.4"></path></svg>',
                                    'FALTA ARQUIVO' => '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="8" r="5.6"></circle><path d="M8 4.8v3.6"></path><path d="M8 10.7h.01"></path></svg>',
                                    'NÃO LIBERADO' => '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="7" width="8" height="6" rx="1.2"></rect><path d="M5.7 7V5.5a2.3 2.3 0 0 1 4.6 0V7"></path></svg>',
                                    default => '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="8" r="5.6"></circle><path d="M5.6 8h4.8"></path></svg>',
                                };
                                $chaveNivel = match ($item['nivel']) {
                                    'CRÍTICO' => 'critico',
                                    'ATENÇÃO' => 'atencao',
                                    default => 'recente',
                                };
                                $dtItem = (string) ($item['dt'] ?? '-');
                                $nfItem = (string) ($item['nf'] ?? '-');
                                $eventoItem = (string) ($item['evento'] ?? '-');
                                $coletaItem = (string) ($item['data_coleta'] ?? '-');
                            ?>
                            <tr class="nivel-<?= $chaveNivel ?>" data-nivel="<?= $chaveNivel ?>" data-evento="<?= htmlspecialchars(trim($eventoItem)) ?>">
                                <td class="cell-num cell-days cell-mono">
                                    <span class="sr-only">Prioridade <?= htmlspecialchars($item['nivel']) ?>. </span>
                                    <strong><?= (int) $item['dias_atraso'] ?></strong><span class="unit">dias</span>
                                </td>
                                <td class="cell-id cell-mono"><?= htmlspecialchars($dtItem) ?></td>
                                <td class="cell-nf cell-mono"><?= htmlspecialchars($nfItem) ?></td>
                                <td><?= htmlspecialchars($eventoItem) ?></td>
                                <td class="cell-muted cell-mono"><?= htmlspecialchars($coletaItem) ?></td>
                                <td class="cell-status">
                                    <span class="status-line <?= $classeStatus ?>"><?= $iconeStatus ?><?= htmlspecialchars($statusAtual) ?></span>
                                </td>
                                <td class="cell-action">
                                    <button type="button" class="row-action" data-detalhes
                                        data-dt="<?= htmlspecialchars($dtItem) ?>"
                                        data-nf="<?= htmlspecialchars($nfItem) ?>"
                                        data-evento="<?= htmlspecialchars($eventoItem) ?>"
                                        data-coleta="<?= htmlspecialchars($coletaItem) ?>"
                                        data-atraso="<?= (int) $item['dias_atraso'] ?>"
                                        data-nivel="<?= htmlspecialchars($item['nivel']) ?>"
                                        data-nivel-chave="<?= $chaveNivel ?>"
                                        aria-label="Ver detalhes da NF <?= htmlspecialchars($nfItem) ?>">Detalhes</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="empty-row filter-empty" id="auditoriaSemResultado" hidden>
                            <td colspan="7">
                                <div class="empty-state is-compact">
                                    <span class="empty-title">Nenhuma pendência corresponde aos filtros.</span>
                                    <span class="empty-help">Ajuste a busca, o evento ou a prioridade selecionada.</span>
                                    <button type="button" class="text-action" id="auditoriaLimparFiltros">Limpar filtros</button>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <dialog class="detail-dialog" id="dialogDetalhes" aria-labelledby="detalhesTitulo">
        <div class="detail-head">
            <h2 id="detalhesTitulo">Detalhes da pendência</h2>
            <button type="button" class="detail-close" data-fechar-detalhes aria-label="Fechar detalhes">
                <svg viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m4 4 8 8M12 4l-8 8"></path>
                </svg>
            </button>
        </div>
        <dl class="detail-grid">
            <div><dt>DT</dt><dd class="is-mono" data-detail="dt">—</dd></div>
            <div><dt>NF</dt><dd class="is-mono" data-detail="nf">—</dd></div>
            <div><dt>Evento</dt><dd data-detail="evento">—</dd></div>
            <div><dt>Data da coleta</dt><dd class="is-mono" data-detail="coleta">—</dd></div>
            <div><dt>Atraso</dt><dd class="is-mono" data-detail="atraso">—</dd></div>
            <div><dt>Prioridade</dt><dd class="detail-prioridade" data-detail="prioridade">—</dd></div>
            <div class="detail-wide"><dt>Status atual</dt><dd data-detail="status">—</dd></div>
        </dl>
        <div class="detail-foot">
            <button type="button" class="btn btn-secondary btn-sm" data-fechar-detalhes>Fechar</button>
        </div>
    </dialog>
</main>

<script>
(() => {
    const secao = document.querySelector('.table-panel[aria-labelledby="tituloPendencias"]');
    if (!secao) return;

    const linhas = Array.from(secao.querySelectorAll('.table-auditoria tbody tr[data-nivel]'));
    const botoesNivel = Array.from(document.querySelectorAll('.kpi-filter[data-filtro-nivel]'));
    const busca = document.getElementById('auditoriaBusca');
    const filtroEvento = document.getElementById('auditoriaEvento');
    const contador = document.getElementById('auditoriaContador');
    const semResultado = document.getElementById('auditoriaSemResultado');
    const limpar = document.getElementById('auditoriaLimparFiltros');
    const dialogo = document.getElementById('dialogDetalhes');
    const normalizar = (valor) => (valor || '').toLocaleLowerCase('pt-BR').trim();

    const itens = linhas.map((linha) => {
        const celulas = linha.cells;
        return {
            linha,
            nivel: linha.dataset.nivel || '',
            evento: (linha.dataset.evento || '').trim(),
            busca: normalizar((celulas[1] ? celulas[1].textContent : '') + ' ' + (celulas[2] ? celulas[2].textContent : ''))
        };
    });

    const estado = { nivel: 'todos', busca: '', evento: '' };
    let quadro = 0;

    function aplicar() {
        quadro = 0;
        const termo = normalizar(estado.busca);
        let visiveis = 0;

        for (const item of itens) {
            const mostra = (estado.nivel === 'todos' || item.nivel === estado.nivel)
                && (!estado.evento || item.evento === estado.evento)
                && (!termo || item.busca.includes(termo));
            item.linha.hidden = !mostra;
            if (mostra) visiveis += 1;
        }

        if (semResultado) semResultado.hidden = visiveis !== 0;
        if (contador) {
            const filtrando = estado.nivel !== 'todos' || termo !== '' || estado.evento !== '';
            contador.textContent = filtrando ? `${visiveis} de ${itens.length} registros` : `${itens.length} registros`;
        }
    }

    function agendar() {
        if (quadro) return;
        const pedir = window.requestAnimationFrame || ((fn) => window.setTimeout(fn, 16));
        quadro = pedir(aplicar);
    }

    function selecionarNivel(nivel) {
        estado.nivel = nivel;
        for (const botao of botoesNivel) {
            const ativo = botao.dataset.filtroNivel === nivel;
            botao.classList.toggle('is-active', ativo);
            botao.setAttribute('aria-pressed', ativo ? 'true' : 'false');
        }
        agendar();
    }

    for (const botao of botoesNivel) {
        botao.addEventListener('click', () => selecionarNivel(botao.dataset.filtroNivel));
    }
    if (busca) busca.addEventListener('input', () => { estado.busca = busca.value; agendar(); });
    if (filtroEvento) filtroEvento.addEventListener('change', () => { estado.evento = filtroEvento.value; agendar(); });
    if (limpar) {
        limpar.addEventListener('click', () => {
            if (busca) busca.value = '';
            if (filtroEvento) filtroEvento.value = '';
            estado.busca = '';
            estado.evento = '';
            selecionarNivel('todos');
            if (busca) busca.focus();
        });
    }

    if (dialogo && typeof dialogo.showModal === 'function') {
        const campo = (nome) => dialogo.querySelector('[data-detail="' + nome + '"]');
        const campos = {
            dt: campo('dt'), nf: campo('nf'), evento: campo('evento'), coleta: campo('coleta'),
            atraso: campo('atraso'), prioridade: campo('prioridade'), status: campo('status')
        };
        let ultimoGatilho = null;

        function preencher(botao) {
            const dados = botao.dataset;
            if (campos.dt) campos.dt.textContent = dados.dt || '-';
            if (campos.nf) campos.nf.textContent = dados.nf || '-';
            if (campos.evento) campos.evento.textContent = dados.evento || '-';
            if (campos.coleta) campos.coleta.textContent = dados.coleta || '-';
            if (campos.atraso) campos.atraso.textContent = (dados.atraso || '0') + ' dias';
            if (campos.prioridade) {
                campos.prioridade.textContent = dados.nivel || '-';
                const chave = dados.nivelChave === 'critico' || dados.nivelChave === 'atencao' ? dados.nivelChave : 'recente';
                campos.prioridade.className = 'detail-prioridade nivel-' + chave;
            }
            const linha = botao.closest('tr');
            const statusLinha = linha ? linha.querySelector('.cell-status .status-line') : null;
            if (campos.status && statusLinha) {
                campos.status.textContent = '';
                campos.status.appendChild(statusLinha.cloneNode(true));
            }
        }

        secao.addEventListener('click', (evento) => {
            const botao = evento.target.closest ? evento.target.closest('[data-detalhes]') : null;
            if (!botao || !secao.contains(botao)) return;
            ultimoGatilho = botao;
            preencher(botao);
            dialogo.showModal();
        });

        dialogo.addEventListener('click', (evento) => {
            if (evento.target === dialogo) {
                dialogo.close();
                return;
            }
            const fechar = evento.target.closest ? evento.target.closest('[data-fechar-detalhes]') : null;
            if (fechar) dialogo.close();
        });

        dialogo.addEventListener('close', () => {
            if (ultimoGatilho && document.contains(ultimoGatilho)) {
                const linha = ultimoGatilho.closest('tr');
                if (!linha || !linha.hidden) ultimoGatilho.focus();
            }
            ultimoGatilho = null;
        });
    }
})();
</script>
</body>
</html>
