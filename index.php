<?php
// Cerebro · Guía de referencia — páginas públicas.
declare(strict_types=1);
require __DIR__ . '/app/lib.php';
require __DIR__ . '/app/layout.php';
require __DIR__ . '/app/visual.php';
require __DIR__ . '/app/aportes.php';
require __DIR__ . '/app/pruebas.php';
require __DIR__ . '/app/laboratorio.php';
require __DIR__ . '/app/recursos.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$route = trim((string)($_GET['r'] ?? ''), '/');
if ($route === '' && isset($_GET['c'])) $route = 'capitulo/' . (int)$_GET['c'];

if ($route === '') { page_home(); exit; }
if (preg_match('#^capitulo/(\d+)$#', $route, $m)) { ($it = find_cap((int)$m[1])) ? page_item($it) : page_404(); exit; }
if ($route === 'visual') { page_visual_index(); exit; }
if (preg_match('#^visual/([a-z]+)$#', $route, $m)) { page_visual($m[1]); exit; }
if ($route === 'laboratorio') { page_lab_index(); exit; }
if (preg_match('#^laboratorio/([a-z]+)$#', $route, $m)) { page_lab($m[1]); exit; }
if ($route === 'preguntas') { page_preguntas(); exit; }
if ($route === 'calculadora') { page_calculadora(); exit; }
if ($route === 'datos') { page_datos(); exit; }
if ($route === 'consulta') { page_consulta(); exit; }
if ($route === 'pruebas') { page_pruebas_index(); exit; }
if (preg_match('#^pruebas/([a-z]+)$#', $route, $m)) { page_prueba($m[1]); exit; }
if (preg_match('#^pagina/([a-z0-9-]+)$#', $route, $m)) { ($it = find_slug($m[1])) ? page_item($it) : page_404(); exit; }
match ($route) {
    'aportar' => ap_submit(),
    'admin' => page_admin(),
    'indice' => page_index(),
    'buscar' => page_search((string)($_GET['q'] ?? '')),
    'asistente' => page_assistant(),
    'completo' => page_full(),
    'sitemap.xml' => page_sitemap(),
    default => page_404(),
};

// ---------- Ilustración: una red de neuronas dentro de la silueta del cerebro ----------
function network_svg(): string {
    mt_srand(7);
    $inside = function (float $x, float $y): bool {
        $dx = ($x - 230) / 190; $dy = ($y - 175) / 125;
        return $dx * $dx + $dy * $dy < 1 && !($x > 300 && $y > 255);
    };
    $pts = [];
    while (count($pts) < 70) {
        $x = mt_rand(40, 420); $y = mt_rand(50, 300);
        if ($inside($x, $y)) $pts[] = [$x, $y];
    }
    $cols = ['#3E6FA8', '#2F7F86', '#7B5EA7', '#C98A1E', '#C4553D'];
    $edges = '';
    foreach ($pts as $a => [$x1, $y1]) foreach ($pts as $b => [$x2, $y2]) {
        if ($b <= $a) continue;
        $d = hypot($x1 - $x2, $y1 - $y2);
        if ($d < 62) $edges .= '<line x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '" stroke-opacity="' . round(0.55 - $d / 140, 2) . '"/>';
    }
    $nodes = '';
    foreach ($pts as $k => [$x, $y]) {
        $c = $cols[(int)floor(($x - 40) / 77) % 5];
        $r = $k % 9 === 0 ? 6.5 : ($k % 3 === 0 ? 4.5 : 3);
        $nodes .= '<circle cx="' . $x . '" cy="' . $y . '" r="' . $r . '" fill="' . $c . '"' . ($k % 9 === 0 ? ' class="hub"' : '') . '/>';
    }
    return '<svg class="aura net" viewBox="0 0 460 380" role="img" aria-label="Ilustración: una red de neuronas conectadas con la forma de un cerebro visto de lado">'
        . '<ellipse cx="230" cy="175" rx="205" ry="140" fill="#3E6FA8" opacity=".06"/>'
        . '<g stroke="#3E6FA8" stroke-width="1.3">' . $edges . '</g>' . $nodes
        . '<path d="M318,300 C320,330 314,355 310,372" stroke="#5F6B7A" stroke-width="10" stroke-linecap="round" fill="none" opacity=".35"/>'
        . '</svg>';
}

// ---------- Portada ----------
function page_home(): void {
    layout_start('Inicio', 'Guía de referencia sobre el cerebro: cómo percibimos, pensamos y sentimos, por qué duele la cabeza y cómo cuidarlo, con la evidencia de cada afirmación.', null, true);
    ?>
    <section class="hero">
      <div>
        <h1><span>Cómo funciona el cerebro.</span><span>Cómo vemos, pensamos y sentimos.</span><span>Por qué duele la cabeza.</span></h1>
        <p class="sub">Una guía gratuita y rigurosa, escrita para cualquier persona curiosa, para quien tiene un problema de salud y quiere entenderlo, y para estudiantes y profesionales. Cada afirmación sobre lo que funciona lleva su grado de evidencia.</p>
        <form class="hero-search" action="<?= h(url('buscar')) ?>" method="get" role="search">
          <?= icon('search', 20) ?><input type="search" name="q" placeholder="¿Qué quieres saber? Memoria, visión, dopamina…" aria-label="Buscar en la guía">
          <button type="submit">Buscar</button>
        </form>
        <div class="hero-cta">
          <a class="btn btn-ai" href="<?= h(url('visual/mapa')) ?>"><?= icon('brain', 20) ?> Explora el mapa del cerebro</a>
          <?php if (ai_configured()): ?><a class="btn" href="<?= h(url('asistente')) ?>"><?= icon('chat', 20) ?> Pregunta a la guía</a><?php endif; ?>
          <a class="btn" href="<?= h(url('capitulo/1')) ?>"><?= icon('book', 20) ?> Empieza a leer</a>
        </div>
      </div>
      <?= network_svg() ?>
    </section>

    <section class="band">
      <h2>El cerebro en imágenes</h2>
      <p class="intro">Infografías interactivas: toca cada zona para ver qué hace.</p>
      <div class="vx-grid">
        <?php foreach (VISUALS as $slug => [$t, $d, $ic, $c]): ?>
          <a class="vx-card" href="<?= h(url('visual/' . $slug)) ?>" style="--pc:<?= $c ?>"><span class="vx-ico"><?= icon($ic, 26) ?></span><strong><?= h($t) ?></strong><span><?= h($d) ?></span></a>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="sister" style="border-left-color:#2F7F86">
      <span class="vx-ico" style="--pc:#2F7F86"><?= icon('compass', 30) ?></span>
      <div><h2>¿Es normal o conviene consultarlo?</h2>
      <p>Un test general y dieciséis cuestionarios sobre personalidad, autoestima, alta sensibilidad, TDAH, autismo, ansiedad, ánimo, trauma, alcohol, juego, tabaco, desgaste laboral y más, con sus límites bien explicados. Orientan, no diagnostican, y tus respuestas no salen de tu dispositivo.</p>
      <a class="btn" href="<?= h(url('pruebas')) ?>"><?= icon('list', 18) ?> Ver las pruebas</a> <a class="btn" href="<?= h(url('laboratorio')) ?>"><?= icon('flask', 18) ?> Entrar al laboratorio</a></div>
    </section>

    <section class="band">
      <h2>Seis ideas para empezar</h2>
      <p class="intro">Lo que más sorprende a quien empieza a leer sobre el cerebro.</p>
      <div class="ideas">
        <?php
        $ideas = [
            ['El cerebro no duele', 'No tiene receptores del dolor: lo que duele en una cefalea son las meninges, los vasos y los nervios que los rodean.', 1, '#C4553D'],
            ['No usamos solo el 10 %', 'Todo el cerebro trabaja a lo largo del día. Es uno de los mitos más repetidos.', 1, '#7B5EA7'],
            ['La dopamina no es el placer', 'Señala la diferencia entre lo que esperabas y lo que obtienes: tiene más que ver con el deseo y el aprendizaje.', 3, '#3E6FA8'],
            ['Ver es predecir', 'El cerebro rellena el punto ciego, corrige las sombras y anticipa el movimiento. Las ilusiones muestran sus atajos.', 24, '#2F7F86'],
            ['El dolor lo interpreta el cerebro', 'Puede haber daño sin dolor y dolor sin daño. Las expectativas cambian lo que sentimos: el placebo libera endorfinas reales.', 9, '#C98A1E'],
            ['Releer engaña', 'La sensación de dominar un tema al releerlo es una ilusión. Ponerse a prueba y espaciar el estudio funcionan mucho mejor.', 28, '#3C8D5A'],
        ];
        foreach ($ideas as [$t, $d, $n, $c]): ?>
          <a class="idea" href="<?= h(url('capitulo/' . $n)) ?>" style="--tc:<?= $c ?>"><strong><?= h($t) ?></strong><span><?= h($d) ?></span><small>Capítulo <?= $n ?></small></a>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="band">
      <h2>¿Qué necesitas?</h2>
      <div class="vx-grid tres">
        <?php foreach ([['Tengo una duda', 'Respuestas cortas a lo que más se pregunta, con cuándo consultar.', 'preguntas', 'chat', '#B3541E'],
            ['Es una emergencia', 'Qué hacer y qué no ante un ictus, una convulsión o una crisis.', 'capitulo/74', 'alert', '#B03A2E'],
            ['Quiero ayudar a alguien', 'Qué decir en casa, en clase o en el trabajo.', 'capitulo/75', 'users', '#5B6FB5'],
            ['Tengo un diagnóstico', 'Trabajo, permiso de conducir, estudios, ayudas y derechos.', 'capitulo/76', 'kit', '#2F7F86'],
            ['Soy profesional', 'Derivación, interpretación de pruebas y tratamientos nuevos.', 'capitulo/79', 'stethoscope', '#4A5A8C'],
            ['Investigo o desarrollo', 'Datos abiertos, estándares, normativa y cifras con su fuente.', 'capitulo/83', 'flask', '#7B5EA7']] as [$t, $d, $u, $i, $c]): ?>
          <a class="vx-card" href="<?= h(url($u)) ?>" style="--pc:<?= $c ?>"><span class="vx-ico"><?= icon($i, 28) ?></span><strong><?= $t ?></strong><span><?= $d ?></span></a>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="band">
      <h2>El libro, de principio a fin</h2>
      <p class="intro">Doce partes y 91 capítulos, del funcionamiento de una neurona a cómo estudiar, pensar mejor y cuidar el cerebro.</p>
      <div class="journey">
        <?php
        $plan = [['i', 'El órgano y sus piezas'], ['ii', 'Percibir el mundo'], ['iii', 'Mover y sentir'], ['iv', 'Pensar'], ['v', 'El cerebro a lo largo de la vida'], ['vi', 'Cuando algo falla'], ['vii', 'Cuidar el cerebro'], ['viii', 'Personalidad y salud mental'], ['ix', 'Otras enfermedades y cómo pedir ayuda'], ['x', 'Guía práctica para el día a día'], ['xi', 'Para profesionales e investigadores'], ['xii', 'Temas a fondo']];
        $parts = [];
        foreach (items() as $it) if ($it['kind'] === 'parte' && preg_match('/^parte-([ivx]+)-/', $it['slug'], $mm)) $parts[$mm[1]] = $it;
        foreach ($plan as [$r, $label]):
            [$col, $ic] = part_theme('parte-' . $r . '-x');
            $it = $parts[$r] ?? null;
            $count = $it ? count(array_filter(items(), fn($x) => $x['part'] === $it['slug'] && $x['kind'] === 'cap')) : 0; ?>
          <<?= $it ? 'a href="' . h(item_url($it)) . '"' : 'div' ?> class="stop<?= $it ? '' : ' soon' ?>" style="--pc:<?= $col ?>">
            <span class="roman"><?= strtoupper($r) ?> <?= icon($ic, 22) ?></span>
            <strong><?= h($label) ?></strong>
            <span><?= $it ? $count . ' capítulos' : 'En preparación' ?></span>
          </<?= $it ? 'a' : 'div' ?>>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="sister">
      <span class="vx-ico" style="--pc:#B03A2E"><?= icon('book', 30) ?></span>
      <div><h2>Guía hermana: la migraña</h2>
      <p>Si te interesa el dolor de cabeza, la guía <em>Migraña: del gen a la sinapsis, del síntoma al tratamiento</em> explica en 62 capítulos qué es, cómo se trata y cómo prevenirla, con remedios clasificados según la evidencia. A lo largo de este libro, los recuadros <strong>Puente con la migraña</strong> conectan ambos.</p>
      <a class="btn" href="https://migrana.smasp.org"><?= icon('book', 18) ?> Ir a la guía de migraña</a></div>
    </section>

    <section class="alarm">
      <?= icon('alert', 34) ?>
      <div><h2>Reconocer un ictus: llama al 112</h2>
      <p>Si de forma brusca aparece la <strong>boca torcida</strong>, la <strong>debilidad o el adormecimiento de un brazo o una pierna</strong>, la <strong>dificultad para hablar o entender</strong>, la pérdida de visión, el vértigo con imposibilidad de caminar o el peor dolor de cabeza de tu vida, llama al 112 y anota la hora. En el ictus, cada minuto cuenta.</p></div>
    </section>

    <section class="band">
      <h2>Llévatelo</h2>
      <div class="downloads">
        <a class="btn" href="<?= h(url('descargas/Cerebro_Guia_de_Referencia_2026.docx')) ?>"><?= icon('download', 20) ?> Descargar el libro en Word</a>
        <a class="btn" href="<?= h(url('completo')) ?>"><?= icon('print', 20) ?> Versión completa para imprimir o PDF</a>
        <a class="btn" href="<?= h(url('indice')) ?>"><?= icon('list', 20) ?> Índice completo</a>
      </div>
    </section>
    <?php
    layout_end();
}

// ---------- Capítulos y páginas ----------
function page_item(array $it): void {
    if ($it['kind'] === 'parte') { page_part($it); return; }
    $r = render_item($it);
    [$col, $ic] = part_theme($it['part']);
    $partIt = $it['part'] ? find_slug($it['part']) : null;
    layout_start(item_label($it), excerpt($it, 160), $it);
    ?>
    <div style="--pc:<?= $col ?>">
      <header class="ch-head">
        <?php if ($it['kind'] === 'cap'): ?><span class="num" aria-hidden="true"><?= $it['num'] ?></span><?php endif; ?>
        <nav class="crumbs"><?= icon($ic, 18) ?><?php if ($partIt): ?><a href="<?= h(item_url($partIt)) ?>"><?= h(nice_part_title($partIt)) ?></a><?php else: ?><a href="<?= h(url('')) ?>">Inicio</a><?php endif; ?></nav>
        <h1><?php if ($it['kind'] === 'cap'): ?><span class="sr-num">Capítulo <?= $it['num'] ?>. </span><?php endif; ?><?= h($it['title']) ?></h1>
        <div class="meta">
          <span><?= icon('clock', 15) ?> <?= reading_minutes($it) ?> min de lectura</span>
          <?php if ($it['rev']): ?><span><?= icon('calendar', 15) ?> Revisado el <?= h(fecha_es($it['rev'])) ?></span><?php endif; ?>
        </div>
      </header>
      <div class="ch-body<?= count($r['toc']) > 2 ? '' : ' no-toc' ?>">
        <article>
          <?php if (count($r['toc']) > 2): ?>
            <details class="mini-toc"><summary>En este capítulo</summary><ol>
              <?php foreach ($r['toc'] as $t): ?><li><a href="#<?= h($t['id']) ?>"><?= h($t['text']) ?></a></li><?php endforeach; ?>
            </ol></details>
          <?php endif; ?>
          <?php if ($it['kind'] === 'cap' && ($vis = visual_for_chapter((int)$it['num']))): ?>
            <div class="vx-links"><?php foreach ($vis as $slug => [$t, $d, $ic, $c]): ?><a href="<?= h(url('visual/' . $slug)) ?>" style="--pc:<?= $c ?>"><span class="vx-ico"><?= icon($ic, 22) ?></span><span><small>Infografía</small><strong><?= h($t) ?></strong></span></a><?php endforeach; ?></div>
          <?php endif; ?>
          <?php if ($it['kind'] === 'cap' && ($prs = array_filter(PRUEBAS, fn($p) => in_array((int)$it['num'], $p['caps'], true)))): ?>
            <div class="vx-links"><?php foreach ($prs as $slug => $p): ?><a href="<?= h(url('pruebas/' . $slug)) ?>" style="--pc:<?= $p['color'] ?>"><span class="vx-ico"><?= icon($p['icono'], 22) ?></span><span><small>Prueba de orientación</small><strong><?= h($p['titulo']) ?></strong></span></a><?php endforeach; ?></div>
          <?php endif; ?>
          <?php if ($it['kind'] === 'cap' && ($labs = array_filter(LABS, fn($l) => in_array((int)$it['num'], $l['caps'], true)))): ?>
            <div class="vx-links"><?php foreach ($labs as $slug => $l): ?><a href="<?= h(url('laboratorio/' . $slug)) ?>" style="--pc:<?= $l['color'] ?>"><span class="vx-ico"><?= icon($l['icono'], 22) ?></span><span><small>Experimento</small><strong><?= h($l['titulo']) ?></strong></span></a><?php endforeach; ?></div>
          <?php endif; ?>
          <div class="prose"><?= $r['html'] ?></div>
          <?php if ($it['kind'] !== 'parte'): $cita = 'SMASP. El cerebro: guía de referencia 2026. ' . ($it['kind'] === 'cap' ? 'Capítulo ' . $it['num'] . '. ' : '') . $it['title'] . '.' . ($it['rev'] ? ' Revisado el ' . fecha_es($it['rev']) . '.' : '') . ' https://cerebro.smasp.org' . item_url($it); ?>
            <details class="cite"><summary><?= icon('book', 16) ?> Cómo citar esta página</summary><p><?= h($cita) ?></p></details>
          <?php endif; ?>
          <?php ap_render($it['kind'] === 'cap' ? 'c' . $it['num'] : 'p-' . $it['slug']); ?>
          <?php prev_next($it); ?>
        </article>
        <?php if (count($r['toc']) > 2): ?>
          <aside class="toc" aria-label="En este capítulo"><h2>En este capítulo</h2><ol>
            <?php foreach ($r['toc'] as $t): ?><li><a href="#<?= h($t['id']) ?>"><?= h($t['text']) ?></a></li><?php endforeach; ?>
          </ol></aside>
        <?php endif; ?>
      </div>
    </div>
    <?php
    layout_end();
}

function page_part(array $part): void {
    $r = render_item($part);
    [$col, $ic] = part_theme($part['slug']);
    $chs = array_values(array_filter(items(), fn($x) => $x['part'] === $part['slug'] && $x['kind'] !== 'parte'));
    $title = nice_part_title($part);
    $label = preg_replace('/^Parte ([IVX]+) · /u', '', $title);
    layout_start($title, 'Capítulos de ' . $title, $part);
    ?>
    <div style="--pc:<?= $col ?>">
      <header class="part-hero">
        <?= icon($ic, 64) ?>
        <div>
          <h1><?php if (preg_match('/^Parte ([IVX]+)/u', $title, $m)): ?><small>Parte <?= $m[1] ?></small><?php endif; ?><?= h($label) ?></h1>
          <p><?= count($chs) ?> <?= count($chs) === 1 ? 'capítulo' : 'capítulos' ?></p>
        </div>
      </header>
      <?php if (trim(strip_tags($r['html'])) !== ''): ?><div class="part-intro prose"><?= $r['html'] ?></div><?php endif; ?>
      <div class="ch-grid">
        <?php foreach ($chs as $it): ?>
          <a class="ch-card" href="<?= h(item_url($it)) ?>">
            <span class="ci"><?= icon($it['kind'] === 'cap' ? chapter_icon($it['num']) : 'book', 24) ?></span>
            <div><?php if ($it['kind'] === 'cap'): ?><small>Capítulo <?= $it['num'] ?></small><?php endif; ?><strong><?= h($it['title']) ?></strong><span><?= h(excerpt($it, 120)) ?></span></div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php
    layout_end();
}

function page_index(): void {
    layout_start('Índice', 'Índice completo de la guía de referencia sobre el cerebro.');
    echo '<div class="page"><h1>Índice completo</h1>';
    $open = false;
    foreach (items() as $it) {
        if ($it['kind'] === 'parte') {
            if ($open) echo '</div>';
            [$col] = part_theme($it['slug']);
            echo '<div class="ix-part" style="--pc:' . $col . '"><h2><a href="' . h(item_url($it)) . '">' . h(nice_part_title($it)) . '</a></h2>';
            $open = true; continue;
        }
        echo '<p><a href="' . h(item_url($it)) . '">' . h(item_label($it)) . '</a></p>';
    }
    if ($open) echo '</div>';
    echo '</div>';
    layout_end();
}

function page_search(string $q): void {
    $q = mb_substr(trim($q), 0, 120);
    layout_start($q !== '' ? 'Buscar: ' . $q : 'Buscar', 'Buscador de la guía.');
    $res = $q !== '' ? search($q) : [];
    ?>
    <div class="page">
      <h1>Buscar en la guía</h1>
      <form class="hero-search" action="<?= h(url('buscar')) ?>" method="get" role="search">
        <?= icon('search', 20) ?><input type="search" name="q" value="<?= h($q) ?>" placeholder="Escribe una o varias palabras" aria-label="Buscar" autofocus>
        <button type="submit">Buscar</button>
      </form>
      <?php if ($q !== ''): ?>
        <p class="muted"><?= count($res) ?> resultado<?= count($res) === 1 ? '' : 's' ?> para «<?= h($q) ?>».<?php if (ai_configured()): ?> También puedes <a href="<?= h(url('asistente')) ?>?q=<?= urlencode($q) ?>">preguntárselo al asistente</a>.<?php endif; ?></p>
        <ol class="results">
        <?php foreach ($res as $s): $u = item_url($s['it']) . ($s['id'] ? '#' . $s['id'] : ''); ?>
          <li><a href="<?= h($u) ?>"><?= h(item_label($s['it'])) ?><?php if ($s['sec'] !== $s['it']['title']): ?> › <?= h($s['sec']) ?><?php endif; ?></a><p><?= $s['snippet'] ?></p></li>
        <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </div>
    <?php
    layout_end();
}

function page_assistant(): void {
    layout_start('Asistente', 'Pregunta a la guía: respuestas basadas solo en el contenido del libro.');
    $q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 600);
    ?>
    <div class="assistant">
      <h1><?= icon('chat', 40) ?>Pregunta a la guía</h1>
      <?php if (!ai_configured()): ?>
        <div class="box box-alerta"><p><strong>El asistente se está configurando.</strong> Mientras tanto, usa el <a href="<?= h(url('buscar')) ?>">buscador</a>.</p></div>
      <?php else: ?>
      <p class="muted">Responde solo con el contenido de este libro e indica el capítulo de donde sale cada dato. No sustituye a tu médico ni puede valorar tu caso concreto.</p>
      <div id="chat" class="chat" aria-live="polite"></div>
      <form id="ask" class="ask">
        <textarea id="q" name="q" rows="2" maxlength="600" placeholder="Por ejemplo: ¿cómo convierte el ojo la luz en imágenes?" required><?= h($q) ?></textarea>
        <button type="submit" id="send">Preguntar</button>
      </form>
      <div class="chips">
        <?php foreach (['¿Por qué no duele el cerebro?', '¿Es verdad que solo usamos el 10 % del cerebro?', '¿Qué hace la dopamina?', '¿Por qué no vemos el punto ciego?', '¿Qué son los acúfenos y qué ayuda?', '¿Cómo funciona el efecto placebo?'] as $c): ?>
          <button type="button" class="chip"><?= h($c) ?></button>
        <?php endforeach; ?>
      </div>
      <p class="muted small">Las preguntas se envían a un servicio de inteligencia artificial para generar la respuesta. No escribas datos personales. Si tienes una urgencia, llama al 112.</p>
      <?php endif; ?>
    </div>
    <?php
    layout_end(['assistant' => true]);
}

function page_full(): void {
    layout_start('Versión completa', 'Toda la guía en una sola página, para imprimir o guardar como PDF.', null, false, true);
    echo '<article class="full"><p class="no-print"><button class="btn" onclick="window.print()">' . icon('print', 20) . ' Imprimir o guardar como PDF</button></p>';
    foreach (items() as $it) {
        $r = render_item($it);
        [$col] = part_theme($it['kind'] === 'parte' ? $it['slug'] : $it['part']);
        if ($it['kind'] === 'parte') { echo '<div style="--pc:' . $col . '"><h1 class="part-title">' . h(nice_part_title($it)) . '</h1><div class="prose">' . $r['html'] . '</div></div>'; continue; }
        echo '<section class="full-ch prose" style="--pc:' . $col . '"><h1>' . ($it['kind'] === 'cap' ? $it['num'] . '. ' : '') . h($it['title']) . '</h1>' . $r['html'] . '</section>';
    }
    echo '</article>';
    layout_end();
}

function page_sitemap(): void {
    header('Content-Type: application/xml; charset=utf-8');
    $host = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach (array_merge(['', 'indice', 'visual', 'pruebas', 'laboratorio', 'consulta', 'preguntas', 'calculadora', 'datos'], array_map(fn($k) => 'pruebas/' . $k, array_keys(PRUEBAS)), array_map(fn($k) => 'laboratorio/' . $k, array_keys(LABS)), array_map(fn($k) => 'visual/' . $k, array_keys(VISUALS))) as $p) echo '<url><loc>' . h($host . url($p)) . '</loc></url>';
    foreach (items() as $it) echo '<url><loc>' . h($host . item_url($it)) . '</loc>' . ($it['rev'] ? '<lastmod>' . h($it['rev']) . '</lastmod>' : '') . '</url>';
    echo '</urlset>';
}

function page_404(): void {
    http_response_code(404);
    layout_start('Página no encontrada', '');
    echo '<div class="page"><h1>Esta página no existe</h1><p>Vuelve al <a href="' . h(url('')) . '">inicio</a> o busca lo que necesitas en el <a href="' . h(url('buscar')) . '">buscador</a>.</p></div>';
    layout_end();
}

function prev_next(array $it): void {
    $all = items(); $idx = null;
    foreach ($all as $i => $x) if ($x['file'] === $it['file']) $idx = $i;
    if ($idx === null) return;
    $prev = $all[$idx - 1] ?? null; $next = $all[$idx + 1] ?? null;
    echo '<nav class="prevnext">';
    echo $prev ? '<a class="pn prev" href="' . h(item_url($prev)) . '"><span>Anterior</span><b>' . h(item_label($prev)) . '</b></a>' : '<span></span>';
    echo $next ? '<a class="pn next" href="' . h(item_url($next)) . '"><span>Siguiente</span><b>' . h(item_label($next)) . '</b></a>' : '<span></span>';
    echo '</nav>';
}

function fecha_es(string $d): string {
    $m = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $d, $x)) return $d;
    return (int)$x[3] . ' de ' . $m[(int)$x[2]] . ' de ' . $x[1];
}
