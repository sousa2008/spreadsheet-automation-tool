<?php
require_once 'config.php';
require_once 'SupabaseClient.php';

$tituloPagina = 'Análise de SLA — MA2 Transportes';
$paginaAtiva = 'sla.php';
require_once 'header.php';

$supabase = new SupabaseClient($supabaseUrl, $supabaseKey);

// Busca apenas as 3 colunas necessárias dos registros já concluídos
// 1. Filtra no próprio Supabase apenas coletas a partir de 2025
$concluidos = $supabase->buscarTodos(       // buscarTodos usa o DoWhile do SupabaseClient.php para puxar os dados
    'controle_lupeon',
    'select=evento,data_coleta,data_upload&status=eq.SUBIU&data_coleta=gte.2025-01-01'
);

$tempoPorEvento = [];
$totalGeralConcluido = 0;
$somaGeralDias = 0;

foreach ($concluidos as $linha) {

// validação de erros
    if (empty($linha['data_coleta']) || empty($linha['data_upload'])) {
        continue;   
        // valida se tem campos vazios 
    }

    $dataColeta = new DateTimeImmutable($linha['data_coleta']);
    $dataUpload = new DateTimeImmutable($linha['data_upload']);

    if ($dataColeta->format('Y') < '2025' || $dataUpload->format('Y') < '2025') {
        continue;
        //valida se os anos são maiores de 2025, pois se forem menores, é erro
    }

    $dias = (int) $dataColeta->diff($dataUpload)->format('%r%a');
    if ($dias < 0) {
        continue;
        // validação de erro humano (data de upload menor que a de coleta)
    }

    $evento = strtoupper(trim((string) ($linha['evento'] ?? 'SEM EVENTO')));


    /*
    Visão gerada pela IA do array bidimensional, para fins de estudo
 * ESTRUTURA EM MEMÓRIA DE $tempoPorEvento (Array Associativo Bidimensional):
 * Equivalente em JS/TS a um objeto de listas: { "COLETA": [2, 5, 1], "ENTREGA": [3, 1] }
 *
 * 1ª Dimensão (Associativa -> Chave = Nome do Evento)
 *  └── 2ª Dimensão (Indexada -> Lista de prazos em dias empilhados via [])
 *
 * $tempoPorEvento = [
 *     'COLETA' => [
 *         0 => 2,   // 1ª nota de COLETA levou 2 dias
 *         1 => 5,   // 2ª nota de COLETA levou 5 dias
 *         2 => 1,   // 3ª nota de COLETA levou 1 dia
 *     ],
 *     'ENTREGA' => [
 *         0 => 3,   // 1ª nota de ENTREGA levou 3 dias
 *         1 => 1,   // 2ª nota de ENTREGA levou 1 dia
 *     ],
 * ];
 */
    $tempoPorEvento[$evento][] = $dias; // cria o objeto com o nome do evento e os dias



    $totalGeralConcluido++;
    $somaGeralDias += $dias;
}

$metricas = [];
foreach ($tempoPorEvento as $evento => $tempos) {
    $qtd = count($tempos);
    $metricas[] = [
        'evento' => $evento,
        'totalConcluido' => $qtd,
        'menorTempo' => min($tempos),
        'maiorTempo' => max($tempos),
        'mediaDias' => round(array_sum($tempos) / $qtd, 1),
    ];
}

// Ordena do evento com maior volume para o menor
//fn($a, $b) => arrow function do php
usort($metricas, fn($a, $b) => $b['totalConcluido'] <=> $a['totalConcluido']);

//valida erro de divisão por 0
$mediaGeral = $totalGeralConcluido > 0
    ? round($somaGeralDias / $totalGeralConcluido, 1)
    : 0;
?>

    <header class="page-head">
        <div class="page-heading">
            <div class="page-title-row">
                <h1>Análise de SLA por Evento</h1>
                <span class="tag">MA2 Transportes</span>
            </div>
            <p class="page-subtitle">Tempo médio entre a <strong>Data de Coleta</strong> e o <strong>Upload</strong> para registros com status <strong>SUBIU</strong>.</p>
        </div>
        <span class="page-meta">
            <svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="8" cy="8.9" r="4.8"></circle>
                <path d="M8 6.2v2.9l1.8 1.1"></path>
                <path d="M6.4 1.9h3.2"></path>
            </svg>
            <strong><?= count($metricas) ?></strong> eventos monitorados
        </span>
    </header>

    <div class="kpi-grid kpi-grid-3">
        <article class="kpi-card">
            <span class="kpi-label">Total analisado (SUBIU)</span>
            <span class="kpi-value"><?= $totalGeralConcluido ?></span>
            <span class="kpi-help">Coletas concluídas com upload</span>
        </article>

        <article class="kpi-card">
            <span class="kpi-label">Média geral de upload</span>
            <span class="kpi-value is-info"><?= number_format($mediaGeral, 1, ',', '.') ?><span class="kpi-unit">dias</span></span>
            <span class="kpi-help">Entre a coleta e o upload</span>
        </article>

        <article class="kpi-card">
            <span class="kpi-label">Eventos analisados</span>
            <span class="kpi-value is-neutral"><?= count($metricas) ?></span>
            <span class="kpi-help">Eventos com tempo calculado</span>
        </article>
    </div>

    <section class="panel table-panel" aria-labelledby="tituloSla">
        <div class="panel-head">
            <div class="panel-heading">
                <h2 class="panel-title" id="tituloSla">Tempos por evento</h2>
                <p class="panel-subtitle">Média de dias entre a coleta e o upload</p>
            </div>
            <span class="count-chip"><?= count($metricas) ?> eventos</span>
        </div>

        <div class="table-wrap" tabindex="0" role="region" aria-label="Tabela de tempos por evento">
            <table class="table-sla">
                <thead>
                    <tr>
                        <th>Evento</th>
                        <th class="cell-num">Concluídos</th>
                        <th class="cell-num">Média de Dias</th>
                        <th class="cell-num">Menor Tempo</th>
                        <th class="cell-num">Maior Tempo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($metricas)): ?>
                        <tr class="empty-row">
                            <td colspan="5">
                                <div class="empty-state">
                                    <span class="empty-icon" aria-hidden="true">
                                        <svg viewBox="0 0 16 16" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2.5 13h11"></path>
                                            <path d="M4.5 13V9.2M8 13V4.5M11.5 13V7"></path>
                                        </svg>
                                    </span>
                                    <span class="empty-title">Sem métricas concluídas para análise.</span>
                                    <span class="empty-help">Assim que houver uploads com status SUBIU a partir de 2025, os tempos aparecerão aqui.</span>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php
                            // Escalas somente visuais: a maior linha ocupa 100% do medidor.
                            $escalaVolume = max(1, max(array_column($metricas, 'totalConcluido')));
                            $escalaMedia  = max(0.1, max(array_column($metricas, 'mediaDias')));
                        ?>
                        <?php foreach ($metricas as $m): ?>
                            <tr>
                                <td><span class="event-name"><?= htmlspecialchars($m['evento']) ?></span></td>
                                <td class="cell-num cell-mono">
                                    <strong><?= $m['totalConcluido'] ?></strong>
                                    <span class="meter meter-neutral" aria-hidden="true">
                                        <span class="meter-fill" style="--v: <?= number_format($m['totalConcluido'] / $escalaVolume, 3, '.', '') ?>"></span>
                                    </span>
                                </td>
                                <td class="cell-num cell-mono">
                                    <strong><?= number_format($m['mediaDias'], 1, ',', '.') ?></strong><span class="unit">dias</span>
                                    <span class="meter meter-info" aria-hidden="true">
                                        <span class="meter-fill" style="--v: <?= number_format($m['mediaDias'] / $escalaMedia, 3, '.', '') ?>"></span>
                                    </span>
                                </td>
                                <td class="cell-num cell-mono"><strong><?= $m['menorTempo'] ?></strong><span class="unit">d</span></td>
                                <td class="cell-num cell-mono"><strong><?= $m['maiorTempo'] ?></strong><span class="unit">d</span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
