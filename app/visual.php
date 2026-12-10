<?php
// Infografías del libro del cerebro, con datos del propio libro.
declare(strict_types=1);

const VISUALS = [
    'mapa'     => ['Mapa del cerebro', 'Los lóbulos y las estructuras principales, qué hacen y qué pasa si se lesionan. Toca cada zona.', 'brain', '#3E6FA8', [1, 4]],
    'neurona'  => ['La neurona y la sinapsis', 'Las partes de una neurona y los cinco pasos de una sinapsis, con los principales mensajeros.', 'flask', '#7B5EA7', [2, 3]],
    'vision'   => ['Del ojo a la corteza', 'El camino de la visión, por qué cada hemisferio ve la mitad del mundo y qué se pierde según dónde esté la lesión.', 'eye', '#2F7F86', [6, 7]],
    'sentidos' => ['Los sentidos comparados', 'Receptores, rutas y curiosidades de cada sentido, y su relación con la migraña.', 'waves', '#C98A1E', [6, 7, 8, 9, 10]],
    'cifras'   => ['El cerebro en cifras', 'Neuronas, energía, cables y conexiones: los números que dan la escala del cerebro.', 'users', '#C4553D', [1, 2, 4]],
];

function visual_for_chapter(int $n): array {
    $out = [];
    foreach (VISUALS as $slug => $v) if (in_array($n, $v[4], true)) $out[$slug] = $v;
    return $out;
}

function vx_sources(array $caps): string {
    $l = [];
    foreach ($caps as $n) { $it = find_cap($n); if ($it) $l[] = '<a href="' . h(item_url($it)) . '">' . $n . '. ' . h($it['title']) . '</a>'; }
    return '<p class="vx-src">' . icon('book', 16) . ' Para leer más: ' . implode(' · ', $l) . '</p>';
}

function vx_head(string $slug): void {
    [$t, $d, $ic, $c] = VISUALS[$slug];
    echo '<header class="vx-head" style="--pc:' . $c . '"><nav class="crumbs">' . icon('eye', 18) . '<a href="' . h(url('visual')) . '">Infografías</a></nav>';
    echo '<div class="vx-title"><span class="vx-ico">' . icon($ic, 34) . '</span><div><h1>' . h($t) . '</h1><p>' . h($d) . '</p></div></div></header>';
}

function page_visual_index(): void {
    layout_start('Infografías', 'El cerebro en imágenes: mapa, neurona y sinapsis, vía visual, sentidos y cifras.');
    echo '<div class="page wide"><h1>El cerebro en imágenes</h1><p class="lead">Infografías interactivas que resumen lo esencial de cada parte del libro. Se irán ampliando con cada nueva parte.</p><div class="vx-grid">';
    foreach (VISUALS as $slug => [$t, $d, $ic, $c]) {
        echo '<a class="vx-card" href="' . h(url('visual/' . $slug)) . '" style="--pc:' . $c . '"><span class="vx-ico">' . icon($ic, 28) . '</span><strong>' . h($t) . '</strong><span>' . h($d) . '</span></a>';
    }
    echo '</div></div>';
    layout_end();
}

function page_visual(string $slug): void {
    if (!isset(VISUALS[$slug])) { page_404(); return; }
    layout_start(VISUALS[$slug][0], VISUALS[$slug][1]);
    echo '<div class="vx">';
    vx_head($slug);
    ('vx_' . $slug)();
    echo vx_sources(VISUALS[$slug][4]);
    ap_render('v-' . $slug);
    echo '</div>';
    layout_end(['visual' => $slug]);
}

/** Zona clicable de un SVG que resalta la tarjeta #card-{id}. */
function hs(string $id, string $label): string {
    return '<g class="hs" data-card="' . $id . '" tabindex="0" role="button" aria-label="' . h($label) . '">';
}

// ---------------------------------------------------------------- 1. Mapa
function vx_mapa(): void {
    $L = [
        'frontal'   => ['Lóbulo frontal', '#3E6FA8', 'Planificar, decidir, controlar impulsos, mantener datos en mente, movimiento voluntario y, en el hemisferio izquierdo, producir el habla (área de Broca).', 'Cambios de personalidad y de conducta, dificultad para planificar, debilidad del lado contrario del cuerpo, dificultad para hablar.'],
        'parietal'  => ['Lóbulo parietal', '#3C8D5A', 'Tacto y posición del cuerpo, atención al espacio, integrar los sentidos, cálculo, orientación.', 'Pérdida de sensibilidad del lado contrario; en el derecho, ignorar la mitad izquierda del espacio (heminegligencia).'],
        'temporal'  => ['Lóbulo temporal', '#C98A1E', 'Audición, comprensión del lenguaje (área de Wernicke), memoria (hipocampo), reconocimiento de caras y objetos, emoción (amígdala).', 'Dificultad para entender el lenguaje, problemas de memoria, crisis epilépticas con sensaciones extrañas.'],
        'occipital' => ['Lóbulo occipital', '#7B5EA7', 'Visión: la corteza visual primaria y las primeras áreas visuales. Aquí se origina el aura de la migraña.', 'Pérdida de la mitad del campo visual de ambos ojos (hemianopsia), alucinaciones visuales simples.'],
        'cerebelo'  => ['Cerebelo', '#2F7F86', 'Coordinar y ajustar el movimiento, el equilibrio y la postura; también participa en el lenguaje y el pensamiento. Contiene alrededor del 80 % de las neuronas.', 'Inestabilidad al caminar, temblor al intentar alcanzar algo, habla «escandida».'],
        'tronco'    => ['Tronco del encéfalo', '#C4553D', 'Respiración, ritmo cardiaco, tensión arterial, sueño y vigilia; paso de las vías motoras y sensitivas; origen de la mayoría de los nervios craneales, como el trigémino.', 'Vértigo, visión doble, dificultad para tragar o hablar, alteración de la conciencia; las lesiones graves comprometen la vida.'],
    ];
    $deep = [
        ['Tálamo', 'Relevo y filtro de casi toda la información sensorial (excepto el olfato) hacia la corteza.'],
        ['Hipotálamo', 'Temperatura, hambre, sed, sueño, hormonas y ritmos diarios. Se activa horas antes de un ataque de migraña.'],
        ['Hipocampo', 'Formar recuerdos nuevos de hechos y episodios; orientarse en el espacio.'],
        ['Amígdala', 'Detectar lo relevante para la supervivencia y dar tono emocional a los recuerdos.'],
        ['Ganglios basales', 'Seleccionar e iniciar movimientos y hábitos; afectados en la enfermedad de Parkinson.'],
        ['Cuerpo calloso', 'Unos 200 millones de fibras que conectan los dos hemisferios.'],
    ];
    $outline = 'M110,230 C80,150 140,70 240,55 C330,40 430,60 480,120 C520,170 515,240 470,275 C440,300 400,300 370,292 C350,300 330,305 310,300 C270,300 240,290 215,285 C170,285 125,270 110,230Z';
    $poly = [
        'frontal' => '0,0 300,0 262,165 300,188 220,190 150,212 0,250',
        'parietal' => '300,0 445,0 425,150 395,200 300,188 262,165',
        'occipital' => '445,0 600,0 600,330 410,330 395,200 425,150',
        'temporal' => '0,250 150,212 220,190 300,188 395,200 410,330 0,330',
    ];
    echo '<div class="mapa"><figure class="vx-figure"><svg viewBox="40 30 500 390" role="img" aria-label="Cerebro visto de lado, con la parte delantera a la izquierda y los lóbulos coloreados">';
    echo '<defs><clipPath id="brainclip"><path d="' . $outline . '"/></clipPath></defs><g clip-path="url(#brainclip)">';
    foreach ($poly as $id => $pts) echo hs($id, $L[$id][0]) . '<polygon class="lobe" points="' . $pts . '" fill="' . $L[$id][1] . '"/></g>';
    echo '</g><path class="brain-line" d="' . $outline . '"/>';
    echo '<path class="gyri" d="M150,130 C190,110 220,140 255,120 M310,85 C340,110 370,95 405,115 M165,180 C200,165 230,185 250,170 M320,140 C350,160 380,140 410,160 M200,250 C240,235 280,255 330,240 M345,255 C370,265 390,250 400,262"/>';
    echo hs('cerebelo', $L['cerebelo'][0]) . '<path class="lobe" fill="' . $L['cerebelo'][1] . '" d="M372,292 C392,330 455,338 490,296 C478,268 420,268 372,292Z"/><path class="gyri" d="M390,300 C420,318 460,316 480,298 M398,310 C425,325 455,322 470,312"/></g>';
    echo hs('tronco', $L['tronco'][0]) . '<path class="lobe" fill="' . $L['tronco'][1] . '" d="M304,296 C302,330 296,365 290,408 L326,408 C328,372 336,336 346,300Z"/></g>';
    foreach ([['Frontal', 170, 150], ['Parietal', 350, 110], ['Occipital', 470, 190], ['Temporal', 290, 250], ['Cerebelo', 432, 312], ['Tronco', 336, 380]] as [$t, $x, $y])
        echo '<text class="lobe-label" x="' . $x . '" y="' . $y . '" text-anchor="middle">' . $t . '</text>';
    echo '<text class="vx-axis small" x="70" y="410">← delante</text><text class="vx-axis small" x="530" y="410" text-anchor="end">detrás →</text>';
    echo '</svg><figcaption>Esquema del hemisferio izquierdo visto de lado. Toca una zona para ver qué hace.</figcaption></figure>';
    echo '<div class="cards">';
    foreach ($L as $id => [$t, $c, $does, $lesion]) {
        echo '<article class="card" id="card-' . $id . '" style="--tc:' . $c . '"><h3>' . h($t) . '</h3><p><strong>Qué hace:</strong> ' . h($does) . '</p><p class="care">' . icon('alert', 15) . ' <span><strong>Si se lesiona:</strong> ' . h($lesion) . '</span></p></article>';
    }
    echo '</div></div>';
    echo '<h2 class="vx-h2">Estructuras profundas</h2><div class="deep">';
    foreach ($deep as [$t, $d]) echo '<div><strong>' . h($t) . '</strong><span>' . h($d) . '</span></div>';
    echo '</div>';
    echo '<div class="box box-ciencia"><p><strong>Un mapa, no un catálogo.</strong> Asignar funciones a zonas es útil, pero casi todas las capacidades dependen de redes que unen muchas regiones. Una zona puede ser imprescindible para algo sin ser «el lugar» donde ocurre.</p></div>';
}

// ---------------------------------------------------------------- 2. Neurona y sinapsis
function vx_neurona(): void {
    $parts = [
        'dendritas' => ['Dendritas', '#3C8D5A', 'Reciben señales de otras neuronas; una neurona de la corteza puede recibir miles de contactos.'],
        'soma' => ['Cuerpo celular', '#3E6FA8', 'Contiene el núcleo y suma las señales que llegan. Si superan el umbral, dispara un impulso.'],
        'axon' => ['Axón', '#7B5EA7', 'Cable único que conduce el impulso: de menos de un milímetro a más de un metro.'],
        'mielina' => ['Mielina', '#C98A1E', 'Envoltura de la glía que aísla el axón y hace que el impulso salte de un nódulo a otro: hasta más de 100 m/s.'],
        'terminal' => ['Terminales', '#C4553D', 'Donde se libera el neurotransmisor sobre la célula siguiente.'],
    ];
    echo '<div class="mapa"><figure class="vx-figure"><svg viewBox="0 0 640 300" role="img" aria-label="Dibujo de una neurona con dendritas, cuerpo celular, axón con mielina y terminales">';
    echo hs('dendritas', 'Dendritas') . '<g class="dend" stroke="#3C8D5A">';
    foreach ([[90, 60], [70, 120], [60, 190], [95, 250], [140, 40], [150, 265]] as [$x, $y]) {
        echo '<path d="M150,150 Q' . (($x + 150) / 2) . ',' . (($y + 150) / 2 + 10) . ' ' . $x . ',' . $y . '"/><path d="M' . (($x + 150) / 2) . ',' . (($y + 150) / 2 + 5) . ' l' . ($x < 120 ? -25 : 0) . ',' . ($y < 150 ? -18 : 18) . '"/>';
    }
    echo '</g></g>';
    echo hs('soma', 'Cuerpo celular') . '<circle cx="155" cy="150" r="38" fill="#3E6FA8" opacity=".9"/><circle cx="155" cy="150" r="13" fill="#fff" opacity=".85"/></g>';
    echo hs('axon', 'Axón') . '<path d="M193,150 L540,150" stroke="#7B5EA7" stroke-width="7" stroke-linecap="round"/></g>';
    echo hs('mielina', 'Mielina') . '<g>';
    for ($x = 220; $x < 500; $x += 62) echo '<rect x="' . $x . '" y="138" width="50" height="24" rx="12" fill="#C98A1E"/>';
    echo '</g></g>';
    echo hs('terminal', 'Terminales') . '<g stroke="#C4553D" stroke-width="5" stroke-linecap="round" fill="#C4553D">';
    foreach ([[590, 100], [600, 150], [590, 200]] as [$x, $y]) echo '<path d="M540,150 Q565,' . (($y + 150) / 2) . ' ' . $x . ',' . $y . '" fill="none"/><circle cx="' . $x . '" cy="' . $y . '" r="9" stroke="none"/>';
    echo '</g></g>';
    echo '<path d="M300,215 L360,215" stroke="var(--ink-2)" stroke-width="2" marker-end="url(#arr)"/><defs><marker id="arr" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto"><path d="M0,0L10,5L0,10z" fill="var(--ink-2)"/></marker></defs><text x="330" y="238" text-anchor="middle" class="vx-axis small">sentido del impulso</text>';
    echo '</svg><figcaption>Toca cada parte de la neurona.</figcaption></figure><div class="cards">';
    foreach ($parts as $id => [$t, $c, $d]) echo '<article class="card" id="card-' . $id . '" style="--tc:' . $c . '"><h3>' . h($t) . '</h3><p>' . h($d) . '</p></article>';
    echo '</div></div>';

    echo '<h2 class="vx-h2">La sinapsis en cinco pasos</h2><div class="syn"><figure class="vx-figure"><svg viewBox="0 0 520 330" role="img" aria-label="Esquema de una sinapsis: terminal con vesículas, hendidura y receptores">';
    echo '<path d="M60,0 L60,120 C60,190 140,205 260,205 C380,205 460,190 460,120 L460,0Z" class="pre"/>';
    foreach ([[180, 120], [230, 150], [290, 140], [340, 115], [260, 95], [205, 170], [320, 172]] as [$x, $y]) echo '<circle cx="' . $x . '" cy="' . $y . '" r="15" class="ves"/><circle cx="' . ($x - 4) . '" cy="' . ($y - 3) . '" r="2.5" class="nt"/><circle cx="' . ($x + 5) . '" cy="' . ($y + 4) . '" r="2.5" class="nt"/>';
    foreach ([[245, 222], [262, 230], [280, 224], [300, 232], [228, 232]] as [$x, $y]) echo '<circle cx="' . $x . '" cy="' . $y . '" r="3" class="nt"/>';
    echo '<path d="M40,330 L40,262 C120,248 400,248 480,262 L480,330Z" class="post"/>';
    foreach ([170, 230, 290, 350] as $x) echo '<rect x="' . ($x - 9) . '" y="246" width="18" height="22" rx="5" class="rec"/>';
    foreach ([[115, 60, '1'], [380, 60, '2'], [210, 120, '3'], [300, 240, '4'], [420, 230, '5']] as [$x, $y, $n]) echo '<g class="stepn"><circle cx="' . $x . '" cy="' . $y . '" r="15"/><text x="' . $x . '" y="' . ($y + 5) . '" text-anchor="middle">' . $n . '</text></g>';
    echo '<text x="40" y="22" class="vx-axis small">Terminal (presináptico)</text><text x="40" y="320" class="vx-axis small">Neurona siguiente (postsináptica)</text>';
    echo '</svg></figure><ol class="syn-steps">';
    foreach (['Llega el impulso eléctrico al final del axón.', 'Se abren canales y entra calcio en el terminal.', 'Las vesículas se fusionan con la membrana y liberan el neurotransmisor a la hendidura (20-40 millonésimas de milímetro).', 'El neurotransmisor se une a sus receptores: la neurona siguiente se excita o se inhibe.', 'La señal se apaga: el neurotransmisor se recapta, se degrada o se difunde. Todo en menos de un milisegundo.'] as $s) echo '<li>' . h($s) . '</li>';
    echo '</ol></div>';

    echo '<h2 class="vx-h2">Los principales mensajeros</h2><div class="nt-grid">';
    $NT = [['Glutamato', 'Acelera', 'El principal excitador; aprendizaje y memoria.', 'Ketamina', '#C4553D'], ['GABA', 'Frena', 'El principal inhibidor.', 'Benzodiacepinas, alcohol', '#3E6FA8'], ['Dopamina', 'Modula', 'Motivación, aprendizaje por recompensa, movimiento.', 'Levodopa, antipsicóticos', '#7B5EA7'], ['Serotonina', 'Modula', 'Ánimo, sueño, apetito, dolor.', 'Antidepresivos ISRS, triptanes', '#2F7F86'], ['Noradrenalina', 'Modula', 'Alerta, atención, estrés.', 'Algunos antidepresivos', '#C98A1E'], ['Acetilcolina', 'Modula', 'Atención, memoria; contracción muscular.', 'Fármacos para el Alzheimer, nicotina', '#3C8D5A'], ['Adenosina', 'Frena', 'Se acumula despiertos y da sueño.', 'Cafeína (la bloquea)', '#5F6B7A'], ['CGRP', 'Modula', 'Neuropéptido clave en el dolor de la migraña.', 'Anticuerpos anti-CGRP, gepantes', '#B5683A']];
    foreach ($NT as [$n, $e, $d, $f, $c]) echo '<div style="--tc:' . $c . '"><header><strong>' . h($n) . '</strong><span>' . h($e) . '</span></header><p>' . h($d) . '</p><small>' . icon('pill', 14) . ' ' . h($f) . '</small></div>';
    echo '</div>';
}

// ---------------------------------------------------------------- 3. Vía visual
function vx_vision(): void {
    $Z = [
        'nervio'   => ['Nervio óptico', '#5F6B7A', 'Lleva la información de un ojo.', 'Ceguera o pérdida de visión de ese ojo solamente.'],
        'quiasma'  => ['Quiasma óptico', '#C98A1E', 'Se cruzan las fibras de la mitad nasal de cada retina.', 'Pérdida de las dos mitades externas del campo visual (hemianopsia bitemporal), típica de los tumores de la hipófisis.'],
        'cintilla' => ['Cintilla, tálamo y radiaciones', '#3C8D5A', 'Cada lado lleva la mitad contraria del mundo visto por los dos ojos.', 'Pérdida de la mitad del campo visual del lado contrario en ambos ojos (hemianopsia homónima).'],
        'v1'       => ['Corteza visual (V1)', '#7B5EA7', 'Mapa del campo visual; detecta bordes y orientaciones. Aquí avanza la onda del aura de la migraña.', 'Hemianopsia homónima, a menudo respetando el centro de la visión. En la migraña, síntomas transitorios: zigzag y punto ciego que se desplazan.'],
    ];
    echo '<div class="mapa"><figure class="vx-figure"><svg viewBox="0 0 600 520" role="img" aria-label="Vía visual vista desde arriba: dos ojos, cruce en el quiasma, tálamo y corteza visual en el lóbulo occipital">';
    echo '<path d="M70,30 L300,150 L300,30Z" fill="#3E6FA8" opacity=".12"/><path d="M530,30 L300,150 L300,30Z" fill="#C4553D" opacity=".12"/>';
    echo '<text x="150" y="26" class="vx-axis small" fill="#3E6FA8">mitad izquierda del campo visual</text><text x="450" y="26" class="vx-axis small" text-anchor="middle">mitad derecha</text>';
    foreach ([220, 380] as $x) echo '<circle cx="' . $x . '" cy="120" r="34" class="eye"/><circle cx="' . $x . '" cy="96" r="9" fill="var(--ink)"/>';
    echo '<text x="178" y="125" text-anchor="end" class="vx-axis small">ojo izquierdo</text><text x="422" y="125" class="vx-axis small">ojo derecho</text>';
    // Fibras: azul = campo izquierdo -> hemisferio derecho; rojo = campo derecho -> hemisferio izquierdo
    echo hs('nervio', 'Nervio óptico') . '<path class="fib b" d="M234,140 C250,190 280,220 300,240 C330,270 360,300 380,330"/><path class="fib b" d="M394,140 C395,200 390,270 380,330"/>';
    echo '<path class="fib r" d="M366,140 C350,190 320,220 300,240 C270,270 240,300 220,330"/><path class="fib r" d="M206,140 C205,200 210,270 220,330"/></g>';
    echo hs('quiasma', 'Quiasma óptico') . '<ellipse cx="300" cy="240" rx="30" ry="16" class="zone"/></g>';
    echo hs('cintilla', 'Cintilla y tálamo') . '<ellipse cx="220" cy="340" rx="24" ry="14" class="zone"/><ellipse cx="380" cy="340" rx="24" ry="14" class="zone"/>';
    echo '<path class="fib r" d="M220,354 C200,400 210,440 250,470"/><path class="fib b" d="M380,354 C400,400 390,440 350,470"/></g>';
    echo hs('v1', 'Corteza visual') . '<path d="M190,470 C220,510 290,515 296,478 Z" fill="#C4553D" opacity=".55"/><path d="M410,470 C380,510 310,515 304,478 Z" fill="#3E6FA8" opacity=".55"/></g>';
    echo '<text x="168" y="340" text-anchor="end" class="vx-axis small">tálamo</text><text x="336" y="246" class="vx-axis small">quiasma</text><text x="300" y="512" text-anchor="middle" class="vx-axis small">corteza occipital (V1)</text>';
    echo '<text x="40" y="455" class="vx-axis small">hemisferio izquierdo</text><text x="560" y="455" text-anchor="end" class="vx-axis small">hemisferio derecho</text>';
    echo '</svg><figcaption>Vista desde arriba. Azul: lo que está a tu izquierda, que procesa el hemisferio derecho. Rojo: lo que está a tu derecha. Toca cada tramo.</figcaption></figure><div class="cards">';
    foreach ($Z as $id => [$t, $c, $d, $l]) echo '<article class="card" id="card-' . $id . '" style="--tc:' . $c . '"><h3>' . h($t) . '</h3><p>' . h($d) . '</p><p class="care">' . icon('alert', 15) . ' <span><strong>Si se lesiona:</strong> ' . h($l) . '</span></p></article>';
    echo '</div></div>';
    echo '<h2 class="vx-h2">Dos corrientes en la corteza</h2><div class="streams"><div style="--tc:#C98A1E"><strong>Vía ventral: «qué»</strong><span>Hacia el lóbulo temporal. Reconoce formas, objetos, colores y caras.</span><small>Si falla: no reconocer objetos o caras (agnosia, prosopagnosia).</small></div><div style="--tc:#3C8D5A"><strong>Vía dorsal: «dónde» y «cómo»</strong><span>Hacia el lóbulo parietal. Localiza, percibe el movimiento y guía la mano.</span><small>Si falla: dificultad para agarrar o para percibir el movimiento.</small></div></div>';
    echo '<div class="box box-practico"><p><strong>Truco para el aura.</strong> Si durante un síntoma visual te tapas un ojo y luego el otro y el síntoma sigue igual, se origina en la corteza (como el aura). Si desaparece al tapar un ojo concreto, el problema está en ese ojo y hay que consultar pronto.</p></div>';
}

// ---------------------------------------------------------------- 4. Sentidos
function vx_sentidos(): void {
    $S = [
        ['Vista', 'eye', '#2F7F86', 'Conos (5-6 millones) y bastones (90-120 millones) por ojo', 'Ojo → tálamo → corteza occipital', 'Vemos con nitidez solo con la fóvea, del tamaño de una uña con el brazo extendido; los ojos saltan 3-4 veces por segundo.', 'Fotofobia y aura visual', 6],
        ['Oído', 'waves', '#3E6FA8', '3.500 células ciliadas internas y 12.000 externas por oído', 'Cóclea → tronco → tálamo → corteza temporal', 'Localizamos sonidos por diferencias de menos de una milésima de segundo entre los dos oídos.', 'Fonofobia', 8],
        ['Equilibrio', 'compass', '#7B5EA7', 'Tres canales semicirculares y dos otolitos por oído', 'Oído interno → tronco y cerebelo', 'El reflejo vestíbulo-ocular estabiliza la imagen cuando mueves la cabeza.', 'Migraña vestibular y mareo en movimiento', 8],
        ['Tacto y dolor', 'hand', '#C4553D', 'Mecanorreceptores, termorreceptores y nociceptores de la piel', 'Médula → tálamo → corteza parietal', 'Las yemas de los dedos distinguen dos puntos a 2-3 mm; la espalda necesita varios centímetros.', 'Alodinia: molesta el roce del pelo', 9],
        ['Olfato', 'leaf', '#3C8D5A', 'Unos 400 tipos de receptores olfativos', 'Nariz → bulbo → corteza olfativa y amígdala, sin pasar antes por el tálamo', 'Las neuronas olfativas se renuevan cada pocas semanas.', 'Osmofobia y olores como desencadenante', 10],
        ['Gusto', 'apple', '#C98A1E', 'Papilas con receptores para dulce, salado, ácido, amargo y umami', 'Boca → tronco → tálamo → ínsula', 'La mayor parte del «sabor» es olfato retronasal.', 'Antojos en el pródromo', 10],
    ];
    echo '<div class="senses">';
    foreach ($S as [$n, $ic, $c, $rec, $route, $cur, $mig, $cap]) {
        $it = find_cap($cap);
        echo '<article style="--tc:' . $c . '"><header><span class="vx-ico" style="--pc:' . $c . '">' . icon($ic, 26) . '</span><h3>' . h($n) . '</h3></header>';
        echo '<dl><dt>Receptores</dt><dd>' . h($rec) . '</dd><dt>Ruta</dt><dd>' . h($route) . '</dd><dt>Curiosidad</dt><dd>' . h($cur) . '</dd><dt>Puente con la migraña</dt><dd>' . h($mig) . '</dd></dl>';
        if ($it) echo '<a class="more" href="' . h(item_url($it)) . '">' . icon('book', 15) . ' Capítulo ' . $cap . '</a>';
        echo '</article>';
    }
    echo '</div>';
    echo '<div class="box box-ciencia"><p><strong>La percepción es una construcción.</strong> Ningún sentido es una copia fiel del mundo: el cerebro combina lo que llega de los receptores con lo que espera encontrar. Por eso existen las ilusiones, el dolor fantasma o los acúfenos.</p></div>';
}

// ---------------------------------------------------------------- 5. Cifras
function vx_cifras(): void {
    $S = [
        ['86.000 millones', 'de neuronas, y un número parecido de células de glía', 'Azevedo 2009', '#3E6FA8'],
        ['20 %', 'de la energía del cuerpo en reposo, con solo el 2 % del peso: unos 20 vatios', '', '#C4553D'],
        ['10¹⁴', 'sinapsis, unos cien billones de conexiones', '', '#7B5EA7'],
        ['150.000-180.000 km', 'de axones mielinizados: varias vueltas a la Tierra', 'Marner 2003', '#2F7F86'],
        ['750 ml/min', 'de sangre, cerca del 15 % de lo que bombea el corazón', '', '#C98A1E'],
        ['2-4 mm', 'de grosor de la corteza; desplegada mediría unos 0,2 m²', '', '#3C8D5A'],
    ];
    echo '<div class="stats">';
    foreach ($S as [$n, $t, $src, $c]) echo '<div class="stat" style="--tc:' . $c . '"><b>' . h($n) . '</b><span>' . h($t) . '</span>' . ($src ? '<small>' . h($src) . '</small>' : '') . '</div>';
    echo '</div>';
    echo '<figure class="vx-figure"><h3 class="fig-t">¿Dónde están las neuronas?</h3><div class="sexbars"><div><span>Cerebelo</span><div class="bar"><i style="width:80%;background:#2F7F86"></i></div><b>69.000 M</b></div><div><span>Corteza</span><div class="bar"><i style="width:19%;background:#3E6FA8"></i></div><b>16.000 M</b></div><div><span>Resto</span><div class="bar"><i style="width:1.5%;background:#C98A1E"></i></div><b>&lt;1.000 M</b></div></div><figcaption>Reparto aproximado de las 86.000 millones de neuronas (Azevedo y cols., 2009). El cerebelo, con el 10 % del volumen, contiene alrededor del 80 %.</figcaption></figure>';
    echo '<div class="box box-chisme"><p><strong>Chisme: «solo usamos el 10 % del cerebro».</strong> Todo el cerebro muestra actividad a lo largo del día, las lesiones en casi cualquier zona producen síntomas, y un órgano que gasta el 20 % de la energía no se habría mantenido si el 90 % no sirviera para nada.</p></div>';
}
