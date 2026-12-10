<?php
// Infografías del libro del cerebro, con datos del propio libro.
declare(strict_types=1);

const VISUALS = [
    'mapa'     => ['Mapa del cerebro', 'Los lóbulos y las estructuras principales, qué hacen y qué pasa si se lesionan. Toca cada zona.', 'brain', '#3E6FA8', [1, 4]],
    'neurona'  => ['La neurona y la sinapsis', 'Las partes de una neurona y los cinco pasos de una sinapsis, con los principales mensajeros.', 'flask', '#7B5EA7', [2, 3]],
    'vision'   => ['Del ojo a la corteza', 'El camino de la visión, por qué cada hemisferio ve la mitad del mundo y qué se pierde según dónde esté la lesión.', 'eye', '#2F7F86', [6, 7]],
    'sentidos' => ['Los sentidos comparados', 'Receptores, rutas y curiosidades de cada sentido, y su relación con la migraña.', 'waves', '#C98A1E', [6, 7, 8, 9, 10]],
    'cifras'   => ['El cerebro en cifras', 'Neuronas, energía, cables y conexiones: los números que dan la escala del cerebro.', 'users', '#C4553D', [1, 2, 4]],
    'autonomo' => ['El cerebro vegetativo', 'Qué hacen el simpático y el parasimpático en cada órgano, el nervio vago y por qué no tenemos un cerebro reptiliano.', 'heart', '#3C8D5A', [12, 15]],
    'sueno'    => ['Una noche de sueño', 'Las fases y los ciclos de una noche, los dos relojes del sueño y cuánto dormir a cada edad.', 'moon', '#3E6FA8', [31]],
    'cefaleas' => ['Mapa de las cefaleas', 'Los tipos de dolor de cabeza, cómo distinguir los más frecuentes y cuándo es una urgencia.', 'alert', '#C4553D', [33, 34, 35]],
    'estudiar' => ['Estudiar con la ciencia', 'Qué técnicas de estudio funcionan, cómo vencer la curva del olvido y un calendario de repasos.', 'book', '#3E6FA8', [28, 29, 27, 30]],
    'potencial'=> ['El potencial del cerebro', 'Qué aumenta de verdad tus capacidades, qué tiene un efecto limitado y qué no está demostrado.', 'brain', '#7B5EA7', [44, 43, 22]],
    'cuidar'   => ['Cómo proteger el cerebro', 'Los 14 factores modificables del riesgo de demencia y los hábitos con más evidencia.', 'shield', '#3C8D5A', [32, 36, 42]],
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


// ---------------------------------------------------------------- 6. Autónomo
function vx_autonomo(): void {
    $O = [
        ['Pupila', 'eye', 'Se dilata', 'Se contrae'],
        ['Saliva', 'drop', 'Escasa y espesa (boca seca)', 'Abundante'],
        ['Corazón', 'heart', 'Más rápido y con más fuerza', 'Más lento'],
        ['Bronquios', 'wind', 'Se abren', 'Se cierran un poco'],
        ['Estómago e intestino', 'apple', 'Digestión frenada', 'Digestión activa'],
        ['Hígado', 'flask', 'Libera glucosa', 'Almacena glucosa'],
        ['Glándula suprarrenal', 'alert', 'Libera adrenalina', '—'],
        ['Vejiga', 'drop', 'Retiene la orina', 'Favorece la micción'],
        ['Piel', 'hand', 'Sudor; vasos cerrados (palidez)', '—'],
    ];
    echo '<div class="ans"><div class="ans-col sym"><h2>' . icon('run', 22) . ' Simpático</h2><p>Esfuerzo, alarma, estrés. Mensajeros: noradrenalina y adrenalina.</p></div><div class="ans-col organs"><h2>Órgano</h2></div><div class="ans-col para"><h2>' . icon('moon', 22) . ' Parasimpático</h2><p>Reposo, digestión, recuperación. Mensajero: acetilcolina, sobre todo por el nervio vago.</p></div>';
    foreach ($O as [$o, $ic, $sy, $pa]) echo '<div class="ans-cell sym">' . h($sy) . '</div><div class="ans-cell organ">' . icon($ic, 18) . ' ' . h($o) . '</div><div class="ans-cell para">' . h($pa) . '</div>';
    echo '</div>';
    echo '<div class="deep" style="margin-top:20px"><div><strong>Quién lo dirige</strong><span>El hipotálamo, núcleos del tronco del encéfalo y zonas de la corteza como la ínsula y el cíngulo: por eso los pensamientos y las emociones cambian el pulso y la digestión.</span></div><div><strong>El nervio vago</strong><span>Recorre el cuello, el tórax y el abdomen. Alrededor del 80 % de sus fibras informan al cerebro del estado de los órganos.</span></div><div><strong>El sistema entérico</strong><span>Entre 200 y 600 millones de neuronas en el intestino. Coordina la digestión y conversa con el cerebro; no «piensa».</span></div><div><strong>Respirar despacio</strong><span>Unas seis respiraciones por minuto (inspirar en 4 segundos y espirar en 6) aumentan la variabilidad cardiaca y reducen la activación simpática. Evidencia: B.</span></div></div>';
    echo '<h2 class="vx-h2">¿Tres cerebros en uno?</h2><div class="triune"><div class="myth"><span class="badge badge-ev ev-chisme">Chisme</span><strong>El modelo del cerebro triuno</strong><ol><li>«Cerebro reptiliano»: instintos</li><li>«Cerebro límbico»: emociones</li><li>«Neocorteza»: razón</li></ol><p>Propuesto por Paul MacLean en los años sesenta y popularizado por Carl Sagan en 1977.</p></div><div class="fact"><span class="badge badge-ev ev-a">Lo que se sabe</span><strong>Un cerebro de redes</strong><ul><li>No descendemos de los reptiles: compartimos con ellos un antepasado.</li><li>Todos los vertebrados tienen las mismas grandes divisiones cerebrales, con distinto tamaño y organización.</li><li>Emoción y razón usan redes que trabajan juntas.</li></ul><p>Cesario, Johnson y Eisthen (2020): «Tu cerebro no es una cebolla con un pequeño reptil dentro».</p></div></div>';
}

// ---------------------------------------------------------------- 7. Sueño
function vx_sueno(): void {
    // Hipnograma de una noche típica: [horas, fase] con fases 0=vigilia, 1=REM, 2=N1, 3=N2, 4=N3
    $seq = [[0, 0], [0.15, 2], [0.3, 3], [0.6, 4], [1.2, 3], [1.4, 1], [1.55, 3], [1.8, 4], [2.6, 3], [2.95, 1], [3.25, 3], [3.6, 4], [3.9, 3], [4.3, 1], [4.75, 3], [5.6, 1], [6.15, 3], [6.5, 2], [6.6, 3], [7.0, 1], [7.7, 0], [8, 0]];
    $W = 900; $H = 260; $x = fn($t) => 100 + $t / 8 * ($W - 120); $y = fn($f) => 30 + $f * 48;
    $pts = []; $prev = null;
    foreach ($seq as [$t, $f]) { if ($prev !== null) $pts[] = round($x($t), 1) . ',' . $y($prev); $pts[] = round($x($t), 1) . ',' . $y($f); $prev = $f; }
    echo '<figure class="vx-figure"><h3 class="fig-t">Una noche típica en un adulto joven</h3><svg viewBox="0 0 ' . $W . ' ' . ($H + 30) . '" role="img" aria-label="Hipnograma: cinco ciclos de unos 90 minutos; el sueño profundo predomina al principio de la noche y el REM al final">';
    foreach (['Vigilia', 'REM', 'N1', 'N2', 'N3 profundo'] as $i => $l) echo '<text x="92" y="' . ($y($i) + 5) . '" text-anchor="end" class="vx-axis small">' . $l . '</text><line x1="100" x2="' . ($W - 20) . '" y1="' . $y($i) . '" y2="' . $y($i) . '" class="grid"/>';
    for ($t = 0; $t <= 8; $t++) echo '<text x="' . $x($t) . '" y="' . ($H + 22) . '" text-anchor="middle" class="vx-axis small">' . $t . ' h</text>';
    foreach ($seq as $i => [$t, $f]) if ($f === 1 && isset($seq[$i + 1])) echo '<rect x="' . $x($t) . '" y="' . ($y(1) - 8) . '" width="' . ($x($seq[$i + 1][0]) - $x($t)) . '" height="16" rx="4" fill="#7B5EA7" opacity=".35"/>';
    foreach ($seq as $i => [$t, $f]) if ($f === 4 && isset($seq[$i + 1])) echo '<rect x="' . $x($t) . '" y="' . ($y(4) - 8) . '" width="' . ($x($seq[$i + 1][0]) - $x($t)) . '" height="16" rx="4" fill="#3E6FA8" opacity=".35"/>';
    echo '<polyline points="' . implode(' ', $pts) . '" fill="none" stroke="var(--ink)" stroke-width="2.5" stroke-linejoin="round"/>';
    echo '</svg><figcaption>Esquema orientativo. Unos 4-6 ciclos de unos 90 minutos. El sueño profundo (azul) predomina en la primera mitad de la noche y el REM (violeta), en la segunda: recortar la mañana quita sobre todo sueño REM.</figcaption></figure>';
    echo '<h2 class="vx-h2">Dos relojes</h2><div class="streams"><div style="--tc:#C98A1E"><strong>Presión del sueño</strong><span>La adenosina se acumula mientras estás despierto y se elimina al dormir. La cafeína bloquea sus receptores durante horas.</span><small>Consejo: nada de cafeína en las 6-8 horas antes de acostarte.</small></div><div style="--tc:#3E6FA8"><strong>Reloj circadiano</strong><span>El núcleo supraquiasmático marca un ritmo de unas 24 horas, ajustado por la luz de la mañana. Por la noche ordena producir melatonina.</span><small>Consejo: luz natural al despertar y luz tenue por la noche.</small></div></div>';
    echo '<h2 class="vx-h2">Cuánto dormir</h2><figure class="vx-figure"><div class="sexbars">';
    foreach ([['Niños (6-12 años)', 9, 12], ['Adolescentes (13-18)', 8, 10], ['Adultos', 7, 9], ['Mayores de 65', 7, 8]] as [$l, $a, $b]) echo '<div><span>' . h($l) . '</span><div class="bar range"><i style="margin-left:' . (($a - 5) / 9 * 100) . '%;width:' . (($b - $a) / 9 * 100) . '%;background:#3E6FA8"></i></div><b>' . $a . '-' . $b . ' h</b></div>';
    echo '</div><figcaption>Horas recomendadas (Academia Americana de Medicina del Sueño y Fundación Nacional del Sueño de EE. UU.).</figcaption></figure>';
}

// ---------------------------------------------------------------- 8. Cefaleas
function vx_cefaleas(): void {
    echo '<div class="cef-groups"><div style="--tc:#3E6FA8"><strong>Cefaleas primarias</strong><span>El dolor es la enfermedad. Más del 90 % de las consultas.</span><small>Migraña, tensional, en racimos…</small></div><div style="--tc:#C4553D"><strong>Cefaleas secundarias</strong><span>El dolor es síntoma de otra causa.</span><small>Infección, abuso de medicación, hemorragia, arteritis…</small></div><div style="--tc:#7B5EA7"><strong>Neuralgias</strong><span>Dolor en el territorio de un nervio.</span><small>Trigémino, occipital, postherpética</small></div></div>';
    $T = [
        ['Cefalea tensional', '#2F7F86', ['Ambos lados, como una cinta', 'Opresiva, leve o moderada', 'De 30 minutos a días', 'No empeora al moverse', 'Pocos síntomas acompañantes'], 'Analgésico simple; amitriptilina y ejercicio si es frecuente'],
        ['Migraña', '#7B5EA7', ['A menudo un lado', 'Pulsátil, moderada o intensa', '4-72 horas', 'Empeora al moverse', 'Náuseas, molestan la luz y el ruido'], 'AINE, triptanes, gepantes; preventivos si hay 4 o más días al mes'],
        ['Cefalea en racimos', '#C4553D', ['Siempre un lado, alrededor del ojo', 'Taladrante, insoportable', '15-180 minutos, varias veces al día', 'Inquietud: no puede estarse quieto', 'Ojo rojo, lagrimeo, mucosidad, párpado caído'], 'Oxígeno al 100 % y sumatriptán subcutáneo; verapamilo'],
    ];
    echo '<div class="cef-cols">';
    foreach ($T as [$n, $c, $f, $tx]) { echo '<article style="--tc:' . $c . '"><h3>' . h($n) . '</h3><ul>'; foreach ($f as $x) echo '<li>' . h($x) . '</li>'; echo '</ul><p>' . icon('pill', 15) . ' ' . h($tx) . '</p></article>'; }
    echo '</div>';
    echo '<h2 class="vx-h2">El semáforo de la cefalea</h2><div class="sem3"><div style="--sc:#C4553D"><h3>' . icon('alert', 20) . ' 112 o urgencias</h3><ul><li>Dolor «en trueno»: máximo en menos de un minuto</li><li>Fiebre con rigidez de nuca o manchas</li><li>Debilidad, habla, visión, confusión, convulsión</li><li>Tras un golpe, sobre todo con anticoagulantes</li></ul></div><div style="--sc:#D9822B"><h3>' . icon('stethoscope', 20) . ' Consulta pronto</h3><ul><li>Primera cefalea o cambio de patrón después de los 50</li><li>Empeora progresivamente durante semanas</li><li>Cambia mucho con la postura, la tos o el esfuerzo</li><li>Embarazo, posparto, cáncer, defensas bajas</li><li>Analgésicos más de 10-15 días al mes</li></ul></div><div style="--sc:#3C8D5A"><h3>' . icon('shield', 20) . ' Probablemente benigna</h3><ul><li>Patrón conocido desde hace años</li><li>Exploración normal</li><li>Sin señales de alarma</li><li>Responde a su tratamiento habitual</li></ul></div></div>';
    echo '<div class="box box-practico"><p><strong>Las pruebas de imagen no son necesarias en la mayoría de las cefaleas.</strong> Se piden cuando hay señales de alarma o dudas. Para la migraña, la guía hermana <a href="https://migrana.smasp.org">migrana.smasp.org</a> lo explica todo.</p></div>';
}

// ---------------------------------------------------------------- 9. Cuidar
function vx_cuidar(): void {
    $F = [['Pérdida de audición', 7, 'Edad adulta'], ['Colesterol LDL alto', 7, 'Edad adulta'], ['Menos educación', 5, 'Juventud'], ['Aislamiento social', 5, 'Vejez'], ['Depresión', 3, 'Edad adulta'], ['Traumatismos craneales', 3, 'Edad adulta'], ['Contaminación del aire', 3, 'Vejez'], ['Inactividad física', 2, 'Edad adulta'], ['Diabetes', 2, 'Edad adulta'], ['Tabaco', 2, 'Edad adulta'], ['Hipertensión', 2, 'Edad adulta'], ['Pérdida de visión', 2, 'Vejez'], ['Obesidad', 1, 'Edad adulta'], ['Alcohol en exceso', 1, 'Edad adulta']];
    $col = ['Juventud' => '#3E6FA8', 'Edad adulta' => '#7B5EA7', 'Vejez' => '#C98A1E'];
    echo '<figure class="vx-figure"><h3 class="fig-t">14 factores modificables: alrededor del 45 % de las demencias</h3><div class="lancet">';
    foreach ($F as [$n, $v, $e]) echo '<div><span>' . h($n) . '</span><div class="bar"><i style="width:' . ($v / 7 * 100) . '%;background:' . $col[$e] . '"></i></div><b>' . $v . ' %</b></div>';
    echo '</div><div class="dy-legend">'; foreach ($col as $k => $c) echo '<span><i style="background:' . $c . '"></i>' . $k . '</span>'; echo '</div><figcaption>Fracción de los casos de demencia en el mundo atribuible a cada factor, según la Comisión <i>Lancet</i> de 2024. Las cifras se redondean y no se suman de forma exacta porque los factores se solapan.</figcaption></figure>';
    echo '<h2 class="vx-h2">Ocho hábitos con evidencia</h2><div class="nt-grid">';
    foreach ([['Ejercicio', 'run', '150-300 min semanales y fuerza 2 días', 'A', '#C4553D'], ['Sueño', 'moon', '7-9 horas con horario regular', 'A-B', '#3E6FA8'], ['Tensión arterial', 'heart', 'Medirla y tratarla', 'A', '#C4553D'], ['No fumar', 'wind', 'A cualquier edad', 'A', '#5F6B7A'], ['Alcohol', 'drop', 'Cuanto menos, mejor', 'B', '#C98A1E'], ['Dieta mediterránea', 'leaf', 'Verdura, legumbres, aceite de oliva', 'B', '#3C8D5A'], ['Vínculos y retos', 'users', 'Relaciones y aprender cosas nuevas', 'B-C', '#7B5EA7'], ['Oído y vista', 'eye', 'Audífonos y gafas si hacen falta', 'B', '#2F7F86']] as [$n, $ic, $d, $ev, $c]) echo '<div style="--tc:' . $c . '"><header><strong>' . icon($ic, 16) . ' ' . h($n) . '</strong><span>Evidencia ' . h($ev) . '</span></header><p>' . h($d) . '</p></div>';
    echo '</div>';
}


// ---------------------------------------------------------------- 10. Estudiar
function vx_estudiar(): void {
    $T = [['Práctica espaciada', 0.85, 3], ['Ponerse a prueba', 0.74, 3], ['Preguntarse por qué', 0.56, 2], ['Imágenes mentales del texto', 0.56, 1], ['Autoexplicación', 0.54, 2], ['Palabras clave', 0.50, 1], ['Releer', 0.47, 1], ['Práctica intercalada', 0.47, 2], ['Subrayar', 0.44, 1], ['Resumir', 0.44, 1]];
    $C = [3 => ['#3C8D5A', 'alta'], 2 => ['#C98A1E', 'moderada'], 1 => ['#9AA3AE', 'baja']];
    echo '<figure class="vx-figure"><h3 class="fig-t">Cuánto ayudan diez técnicas de estudio</h3><div class="lancet">';
    foreach ($T as [$n, $v, $u]) echo '<div><span>' . h($n) . '</span><div class="bar"><i style="width:' . round($v / 0.9 * 100) . '%;background:' . $C[$u][0] . '"></i></div><b>' . number_format($v, 2, ',', '') . '</b></div>';
    echo '</div><div class="dy-legend">'; foreach ($C as [$c, $l]) echo '<span><i style="background:' . $c . '"></i>Utilidad ' . $l . '</span>'; echo '</div>';
    echo '<figcaption>Tamaño del efecto medio de cada técnica frente a grupos de comparación (metaanálisis de Donoghue y Hattie, 2021: 242 estudios y más de 169.000 participantes). El color indica la utilidad general que les dio la revisión de Dunlosky y colaboradores (2013), que tiene en cuenta además en cuántas situaciones funcionan. Todas ayudan algo; espaciar y ponerse a prueba son las que más rinden. La mayoría de los estudios medían recuerdo de datos: para la comprensión profunda, los efectos son menores.</figcaption></figure>';
    // Curva del olvido: sin repaso y con repasos espaciados
    $W = 900; $H = 280; $x = fn($d) => 80 + $d / 30 * ($W - 110); $y = fn($r) => 30 + (1 - $r) * ($H - 60);
    $sin = []; for ($d = 0; $d <= 30; $d += 0.25) $sin[] = round($x($d), 1) . ',' . round($y(0.25 + 0.75 * exp(-$d / 1.6)), 1);
    $rev = [0, 1, 3, 7, 21]; $con = []; $str = 1.6;
    foreach ($rev as $i => $r0) { $r1 = $rev[$i + 1] ?? 30; for ($d = $r0; $d <= $r1; $d += 0.25) $con[] = round($x($d), 1) . ',' . round($y(0.35 + 0.65 * exp(-($d - $r0) / $str)), 1); $str *= 2.6; }
    echo '<figure class="vx-figure"><h3 class="fig-t">La curva del olvido y el efecto de repasar</h3><svg viewBox="0 0 ' . $W . ' ' . ($H + 30) . '" role="img" aria-label="Sin repaso, el recuerdo cae deprisa en los primeros días; con repasos espaciados a 1, 3, 7 y 21 días, cada caída es más lenta">';
    foreach ([1, 0.75, 0.5, 0.25] as $r) echo '<line x1="80" x2="' . ($W - 30) . '" y1="' . $y($r) . '" y2="' . $y($r) . '" class="grid"/><text x="70" y="' . ($y($r) + 5) . '" text-anchor="end" class="vx-axis small">' . ($r * 100) . ' %</text>';
    foreach ([0, 3, 7, 14, 21, 30] as $d) echo '<text x="' . $x($d) . '" y="' . ($H + 22) . '" text-anchor="middle" class="vx-axis small">día ' . $d . '</text>';
    foreach (array_slice($rev, 1) as $d) echo '<line x1="' . $x($d) . '" x2="' . $x($d) . '" y1="' . $y(1) . '" y2="' . $y(0) . '" stroke="#3C8D5A" stroke-dasharray="4 4" opacity=".5"/>';
    echo '<polyline points="' . implode(' ', $sin) . '" fill="none" stroke="#C4553D" stroke-width="3"/><polyline points="' . implode(' ', $con) . '" fill="none" stroke="#3C8D5A" stroke-width="3"/>';
    echo '<text x="' . ($x(24)) . '" y="' . ($y(0.25) + 22) . '" class="vx-axis" fill="#C4553D">Sin repaso</text><text x="' . ($x(8.5)) . '" y="' . ($y(0.7)) . '" class="vx-axis" fill="#3C8D5A">Con repasos espaciados (días 1, 3, 7 y 21)</text>';
    echo '</svg><figcaption>Esquema orientativo basado en Ebbinghaus (1885) y estudios posteriores. Cada repaso, si es una prueba de recuperación y no una relectura, hace que el olvido siguiente sea más lento.</figcaption></figure>';
    echo '<h2 class="vx-h2">Un calendario de repasos</h2><div class="steps-cal">';
    foreach ([['Día 0', 'Estudia y haz la hoja en blanco'], ['Día 1', 'Primer repaso con preguntas'], ['Día 3', 'Segundo repaso'], ['Día 7', 'Tercer repaso, mezclando temas'], ['Día 21', 'Examen de prueba'], ['Examen', 'Repaso breve y a dormir']] as [$d, $t]) echo '<div><strong>' . h($d) . '</strong><span>' . h($t) . '</span></div>';
    echo '</div>';
    echo '<h2 class="vx-h2">Las cuatro reglas</h2><div class="nt-grid">';
    foreach ([['Ponte a prueba', 'search', 'Recordar sin mirar enseña más que releer', 'A', '#3C8D5A'], ['Espacia', 'calendar', 'Varias sesiones cortas en días distintos', 'A', '#3E6FA8'], ['Mezcla', 'list', 'Problemas de tipos distintos en la misma sesión', 'B', '#C98A1E'], ['Duerme', 'moon', 'El sueño fija lo aprendido; sin trasnochar el día antes', 'A-B', '#7B5EA7']] as [$n, $ic, $d, $ev, $c]) echo '<div style="--tc:' . $c . '"><header><strong>' . icon($ic, 16) . ' ' . h($n) . '</strong><span>Evidencia ' . h($ev) . '</span></header><p>' . h($d) . '</p></div>';
    echo '</div>';
}

// ---------------------------------------------------------------- 11. Potencial
function vx_potencial(): void {
    echo '<div class="sem3"><div style="--sc:#3C8D5A"><h3>' . icon('shield', 20) . ' Funciona</h3><ul><li>Aprender a fondo: el conocimiento organizado</li><li>Práctica deliberada con retroalimentación</li><li>Educación: cada año suma puntos de CI</li><li>Dormir 7-9 horas</li><li>Ejercicio físico regular</li><li>Cuidar tensión, oído y vista</li></ul></div><div style="--sc:#C98A1E"><h3>' . icon('traffic', 20) . ' Efecto limitado o concreto</h3><ul><li>Cafeína: más alerta, no más inteligencia</li><li>Videojuegos de acción: atención visual</li><li>Meditación: estrés y ánimo; algo de atención</li><li>Entrenamiento de velocidad en mayores: prometedor</li><li>Estimulantes en sanos: poco y con riesgos</li></ul></div><div style="--sc:#C4553D"><h3>' . icon('alert', 20) . ' No demostrado</h3><ul><li>Juegos cerebrales para la inteligencia</li><li>Suplementos «nootrópicos»</li><li>El efecto Mozart</li><li>Estimulación eléctrica doméstica</li><li>Microdosis de psicodélicos</li><li>La lectura rápida</li></ul></div></div>';
    echo '<h2 class="vx-h2">Se mejora en lo que se practica</h2><div class="streams"><div style="--tc:#3C8D5A"><strong>Transferencia cercana</strong><span>Practicar un juego de memoria mejora en ese juego y en tareas muy parecidas.</span><small>Lo habitual y bien demostrado</small></div><div style="--tc:#C4553D"><strong>Transferencia lejana</strong><span>Que ese juego mejore la inteligencia, las notas o el trabajo apenas ocurre.</span><small>Para mejorar en algo, practica eso</small></div></div>';
    echo '<figure class="vx-figure"><h3 class="fig-t">¿Cuánto explica la práctica deliberada?</h3><div class="lancet">';
    foreach ([['Juegos (ajedrez…)', 26], ['Música', 21], ['Deporte', 18], ['Estudios', 4], ['Profesiones', 1]] as [$n, $v]) echo '<div><span>' . h($n) . '</span><div class="bar"><i style="width:' . ($v / 30 * 100) . '%;background:#7B5EA7"></i></div><b>' . ($v === 1 ? '&lt;1' : $v) . ' %</b></div>';
    echo '</div><figcaption>Porcentaje de las diferencias de rendimiento explicado por la cantidad de práctica deliberada (metaanálisis de Macnamara y colaboradores, 2014). La práctica es imprescindible, pero no lo explica todo: influyen la capacidad, la edad de inicio, la motivación, la enseñanza y la suerte.</figcaption></figure>';
    echo '<div class="box box-practico"><p><strong>No hay un 90 % del cerebro dormido.</strong> El potencial está en la plasticidad: en lo que aprendes y practicas, y en las condiciones que le das al cerebro para cambiar.</p></div>';
}
