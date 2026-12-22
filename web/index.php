<?php
//carrega as dependencias
require_once 'config.php';
require_once 'SupabaseClient.php';

$tituloPagina = 'Controle Lupeon — MA2 Transportes';
$paginaAtiva = 'index.php';
require_once 'header.php';

// get para exibir na aba de pesquisa e compartilhar filtros. Ex: index.php?busca=123&status=SUBIU&pagina=2
$busca = trim($_GET['busca'] ?? '');
$status = trim($_GET['status'] ?? '');

// variaveis de funcionamento da paginação 
$porPagina = 100;
$pagina = max(1, (int) ($_GET['pagina'] ?? 1));
$offset = ($pagina - 1) * $porPagina;

$filtros = [
    'select=*',
    'order=id.desc',
    "limit={$porPagina}",
    "offset={$offset}"
];

if ($status !== '') {
    $filtros[] = 'status=eq.' . rawurlencode($status);  //garante a ulr funciondo caso status não seja vazio
}

if ($busca !== '') {
    $buscaLimpa = preg_replace('/[^a-zA-Z0-9-]/', '', $busca);      // regex para filtrar caracteres permitos no postegre
    $filtros[] = "or=(dt.eq.{$buscaLimpa},nf.eq.{$buscaLimpa})";
}

$supabase = new SupabaseClient($supabaseUrl, $supabaseKey);
$dados = $supabase->buscar('controle_lupeon', implode('&', $filtros));




?>

    <header class="page-head">
        <div class="page-heading">
            <div class="page-title-row">
                <h1>Controle Lupeon</h1>
                <span class="tag">MA2 Transportes</span>
            </div>
            <p class="page-subtitle">Consulte os registros de coleta por DT, NF ou status.</p>
        </div>
        <span class="page-meta">
            <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2.5" y="2.5" width="11" height="11" rx="1.5"></rect>
                <path d="M5 5.5h6M5 8h6M5 10.5h4"></path>
            </svg>
            Exibindo <strong><?= count($dados) ?></strong> registros
        </span>
    </header>

    <section class="panel filter-panel" aria-label="Filtros de registros">
        <form method="GET" class="filter-form">
            <div class="search-field">
                <label class="sr-only" for="filtroBusca">Buscar por DT ou NF</label>
                <div class="input-wrap">
                    <span class="input-icon" aria-hidden="true">
                        <svg viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="7.1" cy="7.1" r="4.4"></circle>
                            <path d="m10.4 10.4 3 3"></path>
                        </svg>
                    </span>
                    <input type="text" id="filtroBusca" name="busca" placeholder="Buscar por DT ou NF..." value="<?= htmlspecialchars($busca) ?>">
                </div>
            </div>

            <div class="status-field">
                <label class="sr-only" for="filtroStatus">Filtrar por status</label>
                <div class="select-wrap">
                    <select name="status" id="filtroStatus">
                        <option value="" <?= $status === '' ? 'selected' : '' ?>>Todos os status</option>
                        <option value="SUBIU" <?= $status === 'SUBIU' ? 'selected' : '' ?>>SUBIU</option>
                        <option value="FALTA ARQUIVO" <?= $status === 'FALTA ARQUIVO' ? 'selected' : '' ?>>FALTA ARQUIVO</option>
                        <option value="NÃO LIBERADO" <?= $status === 'NÃO LIBERADO' ? 'selected' : '' ?>>NÃO LIBERADO</option>
                    </select>
                    <span class="select-chevron" aria-hidden="true">
                        <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m4 6 4 4 4-4"></path>
                        </svg>
                    </span>
                </div>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2.5 3.5h11L9.6 8.2v3.8l-3.2 1.4V8.2L2.5 3.5Z"></path>
                    </svg>
                    Filtrar
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3.2 8a4.8 4.8 0 1 1 1.3 3.3"></path>
                        <path d="M3 4.8v3.1h3.1"></path>
                    </svg>
                    Limpar
                </a>
            </div>
        </form>
    </section>

    <section class="panel table-panel" aria-labelledby="tituloRegistros">
        <div class="panel-head">
            <div class="panel-heading">
                <h2 class="panel-title" id="tituloRegistros">Registros</h2>
                <p class="panel-subtitle">Resultados do filtro atual</p>
            </div>
            <span class="count-chip"><?= count($dados) ?> nesta página</span>
        </div>

        <div class="table-wrap" tabindex="0" role="region" aria-label="Tabela de registros">
            <table class="table-registros">
                <thead>
                    <tr>
                        <th>DT</th>
                        <th>NF</th>
                        <th>Evento</th>
                        <th>Coleta</th>
                        <th>Upload</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $temFiltroAtivo = ($busca !== '' || $status !== ''); ?>
                    <?php if (empty($dados)): /*Bloco que só aparece caso não haja registros*/?>
                        <tr class="empty-row">
                            <td colspan="6">
                                <div class="empty-state">
                                    <span class="empty-icon" aria-hidden="true">
                                        <svg viewBox="0 0 15 15" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="6.6" cy="6.6" r="4.2"></circle>
                                            <path d="m9.7 9.7 2.9 2.9"></path>
                                        </svg>
                                    </span>
                                    <span class="empty-title"><?= $temFiltroAtivo ? 'Nenhum registro encontrado para esse filtro.' : 'Nenhum registro importado ainda.' ?></span>
                                    <span class="empty-help"><?= $temFiltroAtivo ? 'Tente outro número de DT ou NF, ou selecione outro status.' : 'As coletas registradas pela planilha aparecerão aqui.' ?></span>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dados as $linha): /*Para cada linha do sql, cria a linha da tabela*/ ?>
                            <?php
                                $statusAtual = trim((string) ($linha['status'] ?? ''));
                                if ($statusAtual === '') {
                                    $statusAtual = 'SEM STATUS';
                                }
                                $classeBadge = match ($statusAtual) {
                                    'SUBIU' => 'badge-subiu',
                                    'FALTA ARQUIVO' => 'badge-falta',
                                    'NÃO LIBERADO' => 'badge-nao-liberado',
                                    default => 'badge-default',
                                };
                            ?>
                            <tr>
                                <td class="cell-id"><?= htmlspecialchars((string) ($linha['dt'] ?? '-')) ?></td>
                                <td class="cell-nf"><?= htmlspecialchars((string) ($linha['nf'] ?? '-')) ?></td>
                                <td><?= htmlspecialchars((string) ($linha['evento'] ?? '-')) ?></td>
                                <td class="cell-muted"><?= htmlspecialchars((string) ($linha['data_coleta'] ?? '-')) ?></td>
                                <td class="cell-muted"><?= htmlspecialchars((string) ($linha['data_upload'] ?? '-')) ?></td>
                                <td><span class="badge <?= $classeBadge ?>"><?= htmlspecialchars($statusAtual) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php
            // Variaveis para não quebrar o filtro ao fazer a pagoinação
            $queryAnterior = http_build_query(['busca' => $busca, 'status' => $status, 'pagina' => $pagina - 1]);
            $queryProxima  = http_build_query(['busca' => $busca, 'status' => $status, 'pagina' => $pagina + 1]);
        ?>
        <div class="table-footer">
            <span class="table-status">
                Página <strong><?= $pagina ?></strong>
                <span class="sep">·</span>
                <?= count($dados) ?> registros
            </span>
            <div class="pagination-actions">
                <?php if ($pagina > 1): ?>
                    <a href="?<?= $queryAnterior ?>" class="btn btn-secondary btn-sm">
                        <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M13 8H3"></path>
                            <path d="m6.8 4.2-3.8 3.8 3.8 3.8"></path>
                        </svg>
                        Anterior
                    </a>
                <?php endif; ?>

                <?php if (count($dados) === $porPagina): ?>
                    <a href="?<?= $queryProxima ?>" class="btn btn-secondary btn-sm">
                        Próxima
                        <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 8h10"></path>
                            <path d="m9.2 4.2 3.8 3.8-3.8 3.8"></path>
                        </svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
</body>
</html>
