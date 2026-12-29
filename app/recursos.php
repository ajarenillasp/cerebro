<?php
// Preguntas frecuentes, calculadora de valor predictivo y cifras con su fuente.
declare(strict_types=1);

const PQ_NIVEL = ['normal' => 'Normal', 'consulta' => 'Consulta', 'urgente' => 'Urgente'];

// El contenido sale del capítulo 73: una sola fuente para la web, el libro y esta página.
function preguntas(): array {
    $it = find_cap(73); if (!$it) return [];
    $out = []; $grupo = '';
    foreach (preg_split('/\R(?=##+ )/', md_source($it)) ?: [] as $b) {
        if (preg_match('/^## (.+)/', $b, $m)) $grupo = trim($m[1]);
        if (!preg_match('/^### (.+?) \{\.(normal|consulta|urgente)\}\s*\R(.+)$/s', trim($b), $m)) continue;
        $out[] = ['g' => $grupo, 'q' => trim($m[1]), 'n' => $m[2], 'a' => trim($m[3])];
    }
    return $out;
}

function page_preguntas(): void {
    $ps = preguntas();
    layout_start('Preguntas frecuentes', 'Respuestas cortas a las dudas más comunes sobre el cerebro y la salud mental, con cuándo consultar.');
    echo '<div class="page"><h1>Preguntas frecuentes</h1><p class="lead">Respuestas cortas a lo que más se pregunta sobre el cerebro y la salud mental. No sustituyen a una consulta.</p>';
    echo '<div class="box box-alerta"><p><strong>Llama al <a href="tel:112">112</a></strong> si de golpe se tuerce la boca, falla un brazo o el habla, o llega el peor dolor de cabeza de tu vida. Si piensas en morir, llama al <strong><a href="tel:024">024</a></strong>.</p></div>';
    echo '<div class="pq-filtro" hidden><label for="pq-q">Busca tu duda</label><input id="pq-q" type="search" placeholder="Por ejemplo: hormigueo, dormir, ansiedad" autocomplete="off"><div role="group" aria-label="Filtrar por nivel"><button type="button" data-n="" aria-pressed="true">Todas</button>';
    foreach (PQ_NIVEL as $k => $t) echo '<button type="button" data-n="' . $k . '" aria-pressed="false">' . $t . '</button>';
    echo '</div><p id="pq-n" class="muted small" role="status"></p></div>';
    $g = null; $ld = [];
    foreach ($ps as $p) {
        if ($p['g'] !== $g) { if ($g !== null) echo '</section>'; $g = $p['g']; echo '<section class="pq-g"><h2>' . h($g) . '</h2>'; }
        $html = link_chapters((new ParsedownExtra())->text($p['a']));
        echo '<details class="pq" data-n="' . $p['n'] . '"><summary><span>' . h($p['q']) . '</span><em class="pq-t ' . $p['n'] . '">' . PQ_NIVEL[$p['n']] . '</em></summary>' . $html . '</details>';
        $ld[] = ['@type' => 'Question', 'name' => $p['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($html))]];
    }
    if ($g !== null) echo '</section>';
    echo '<p id="pq-0" hidden>No hay ninguna pregunta con esas palabras. Prueba con otra o <a href="' . h(url('buscar')) . '">busca en todo el libro</a>.</p>';
    echo '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $ld], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>';
    echo vx_sources([45, 72, 74]) . '</div>';
    layout_end(['recursos' => true]);
}

function page_calculadora(): void {
    layout_start('Calculadora de pruebas', 'Calcula qué probabilidad hay de tener un problema según el resultado de una prueba y su frecuencia.');
    echo '<div class="page" style="--pc:#4A5A8C"><h1>¿Qué significa un positivo?</h1><p class="lead">Un resultado depende de la prueba y también de lo frecuente que sea el problema. Mueve los valores y compruébalo.</p><noscript><p><strong>La calculadora necesita JavaScript.</strong></p></noscript>';
    echo '<form id="calc" class="calc"><label for="k-p">Empieza con un ejemplo</label><select id="k-p"><option value="88,85,10">PHQ-9, corte 10, población general</option><option value="88,85,50">PHQ-9, corte 10, consulta especializada</option><option value="96.7,40.1,6.3">GFAP y UCH-L1 tras un golpe leve</option><option value="87.7,96.3,1">Alfa-sinucleína, si se cribara a personas sanas</option><option value="">Mis propios valores</option></select>';
    foreach ([['s', 'Sensibilidad', 'De cada 100 con el problema, cuántos detecta', 88], ['e', 'Especificidad', 'De cada 100 sin él, a cuántos descarta', 85], ['f', 'Frecuencia del problema', 'De cada 100 personas como estas, cuántas lo tienen', 10]] as [$id, $t, $a, $v])
        echo '<div class="calc-c"><label for="k-' . $id . '">' . $t . '</label><small>' . $a . '</small><div><input type="range" min="0.1" max="99.9" step="0.1" id="k-' . $id . '-r" aria-label="' . $t . ', deslizador" value="' . $v . '"><input type="number" inputmode="decimal" min="0.1" max="99.9" step="0.1" id="k-' . $id . '" value="' . $v . '"> %</div></div>';
    echo '</form><section id="k-res" class="pr-res" aria-live="polite" hidden></section><h2>Cómo se usa</h2><p>El <strong>valor predictivo positivo</strong> dice cuántos de los que dan positivo tienen de verdad el problema. Si el problema es raro, hasta una prueba muy buena da muchos falsos positivos. Por eso no conviene hacer pruebas «por si acaso» a quien no tiene síntomas.</p><p class="muted small">El cálculo supone que la sensibilidad y la especificidad son iguales en todos los grupos, y a menudo no lo son. Sirve para aprender y preparar decisiones, no para diagnosticar. Los ejemplos salen de Levis (2019), Welch (2025) y Siderowf (2023); en el tercero la frecuencia es la de lesiones en el TAC, y en el cuarto, un 1 % inventado para el ejemplo.</p>' . vx_sources([80, 81, 45]) . '</div>';
    layout_end(['recursos' => true]);
}

function page_datos(): void {
    $f = dirname(__DIR__) . '/descargas/cifras-cerebro.csv';
    $rows = [];
    if (is_file($f) && ($h = fopen($f, 'r'))) { while (($r = fgetcsv($h, 0, ';', '"', '')) !== false) $rows[] = $r; fclose($h); array_shift($rows); }
    layout_start('Cifras y fuentes', 'Cifras clave sobre el cerebro y sus enfermedades, con población, fuente y DOI. Descarga en CSV.');
    echo '<div class="page"><h1>Cifras y fuentes</h1><p class="lead">' . count($rows) . ' cifras citadas en la guía, cada una con su población y el estudio del que sale. Contrastadas con el resumen de cada artículo en diciembre de 2026.</p><div class="downloads"><a class="btn btn-ai" href="' . h(url('descargas/cifras-cerebro.csv')) . '" download>' . icon('download', 20) . ' Descargar en CSV</a></div><div class="pq-filtro" hidden><label for="dt-q">Filtra la tabla</label><input id="dt-q" type="search" placeholder="Por ejemplo: sueño, Parkinson" autocomplete="off"></div>';
    echo '<div class="dt"><table><thead><tr><th>Tema</th><th>Indicador</th><th>Valor</th><th>Población</th><th>Fuente</th></tr></thead><tbody>';
    foreach ($rows as [$t, $i, $v, $u, $p, $s, $d]) echo '<tr><td data-l="Tema">' . h($t) . '</td><td data-l="Indicador">' . h($i) . '</td><td data-l="Valor"><strong>' . h(ctype_digit($v) && strlen($v) > 3 ? number_format((int)$v, 0, ',', '.') : $v) . '</strong> ' . h($u) . '</td><td data-l="Población">' . h($p) . '</td><td data-l="Fuente"><a href="https://doi.org/' . h($d) . '" rel="noopener">' . h($s) . '</a></td></tr>';
    echo '</tbody></table></div><p class="muted small">Cada cifra vale para la población y el método de su estudio. Antes de reutilizarla, lee el original. El CSV usa punto y coma, coma decimal y codificación UTF-8.</p>' . vx_sources([82, 83]) . '</div>';
    layout_end(['recursos' => true]);
}
