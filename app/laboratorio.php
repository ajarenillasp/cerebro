<?php
// Laboratorio: experimentos clásicos de atención, memoria y visión, y hoja para la consulta. Todo ocurre en el navegador.
declare(strict_types=1);

const LABS = [
    'reaccion' => ['titulo' => 'Tiempo de reacción', 'icono' => 'clock', 'color' => '#C4553D', 'min' => 1, 'caps' => [11, 16],
        'desc' => '¿Cuánto tardas en ver algo y mover el dedo?',
        'como' => 'Pulsa el panel para empezar. Se pondrá oscuro: espera. En cuanto cambie a verde, púlsalo lo más rápido que puedas. Son cinco intentos. Si te adelantas, ese intento se repite.',
        'que' => 'La luz llega a la retina, la corteza visual la detecta, la corteza motora prepara la orden y el músculo se contrae. En un estudio con 1.469 personas y equipos de precisión, todo eso llevó de media **231 milésimas de segundo**, y aumentó alrededor de media milésima por cada año de edad (Woods y cols., 2015).',
        'ojo' => 'Las pantallas y los móviles añaden retraso propio, a menudo varias decenas de milésimas. Compárate contigo mismo en el mismo aparato, no con el estudio. Dormir mal y el alcohol te hacen más lento: por eso no se conduce así.'],
    'stroop' => ['titulo' => 'El efecto Stroop', 'icono' => 'eye', 'color' => '#7B5EA7', 'min' => 2, 'caps' => [20, 16],
        'desc' => 'Tu cerebro lee aunque no quieras. Compruébalo.',
        'como' => 'Verás una palabra escrita en un color. Pulsa el botón del **color de la tinta**, sin hacer caso a lo que dice la palabra. Son veinte palabras.',
        'que' => 'Leer es tan automático que no puedes apagarlo. Cuando la palabra dice «ROJO» y la tinta es azul, las dos respuestas compiten y la corteza prefrontal tiene que frenar la lectura. Eso cuesta tiempo. Es uno de los efectos más estudiados de la psicología, con cientos de experimentos (MacLeod, 1991).',
        'ojo' => 'Si distingues mal los colores, este experimento no te servirá. Tener un efecto grande o pequeño aquí no indica ningún trastorno.'],
    'memoria' => ['titulo' => 'Memoria de números', 'icono' => 'brain', 'color' => '#3E6FA8', 'min' => 3, 'caps' => [17, 20],
        'desc' => '¿Cuántas cifras puedes retener de un vistazo?',
        'como' => 'Aparecerán cifras, una por segundo. Cuando terminen, márcalas en el mismo orden. Cada acierto añade una cifra. Termina con dos fallos seguidos en la misma longitud.',
        'que' => 'Se suele decir que retenemos unas siete cosas. La cifra más fina es de **tres a cinco bloques**, unos cuatro (Cowan, 2001). Llegamos a seis o siete números porque los repetimos por dentro y los agrupamos: «1-9-9-2» deja de ser cuatro cifras y pasa a ser un año.',
        'ojo' => 'Depende del sueño, los nervios y las distracciones. Un mal resultado no significa que tengas un problema de memoria. Y practicar te hará mejor en esto, no más inteligente (capítulo 48).'],
    'freno' => ['titulo' => 'El freno', 'icono' => 'traffic', 'color' => '#B38A2E', 'min' => 1, 'caps' => [20, 43],
        'desc' => 'Responder es fácil. Lo difícil es no hacerlo.',
        'como' => 'Pulsa el panel cada vez que veas un **círculo**. Si aparece un **cuadrado**, no lo pulses. Van deprisa: cuarenta figuras en menos de un minuto.',
        'que' => 'Como casi siempre salen círculos, el dedo se acelera solo. Ante el cuadrado, el cerebro tiene que cancelar un movimiento que ya había empezado. En ello participan la corteza prefrontal y los ganglios basales, el sistema de freno del capítulo 11.',
        'ojo' => 'No es una prueba de TDAH, aunque en las consultas se usan tareas parecidas junto a muchos otros datos. Fallar algunos cuadrados es lo normal.'],
    'busqueda' => ['titulo' => 'Encuentra al distinto', 'icono' => 'search', 'color' => '#2F7F86', 'min' => 2, 'caps' => [7, 16],
        'desc' => 'Unas cosas saltan a la vista. Otras hay que buscarlas.',
        'como' => 'Primero, encuentra y pulsa la **única figura naranja**. Después, la **única T** entre muchas L. Son doce paneles.',
        'que' => 'Un color distinto salta a la vista: el cerebro procesa todo el panel a la vez y da igual cuántas figuras haya. Para distinguir una T de una L hay que unir rasgos, y la atención tiene que ir casi de una en una: cuantas más hay, más se tarda.',
        'ojo' => 'Es la razón por la que las señales de peligro tienen un color único, y por la que cuesta tanto encontrar las llaves en un cajón lleno.'],
    'ciego' => ['titulo' => 'Tu punto ciego', 'icono' => 'eye', 'color' => '#3C8D5A', 'min' => 1, 'caps' => [6, 24, 51],
        'desc' => 'Hay un agujero en tu visión y nunca lo has notado.',
        'como' => 'Tápate el **ojo izquierdo**. Con el derecho, mira fijamente la **cruz**. Acerca y aleja despacio la pantalla, entre 15 y 40 centímetros, sin dejar de mirar la cruz. En un momento, el círculo **desaparecerá**.',
        'que' => 'Donde el nervio óptico sale del ojo no hay receptores de luz. Es un agujero en la visión de cada ojo. No lo ves porque el cerebro lo rellena con lo que hay alrededor. Activa la línea y repítelo: el hueco se rellenará y la línea parecerá entera.',
        'ojo' => 'Todos tenemos este punto ciego. Pero una mancha oscura **nueva** en la visión, con cualquier ojo, no es normal: consúltala con urgencia.'],
];

function lab_md(string $s): string {
    $s = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', h($s));
    return preg_replace_callback('/capítulo (\d+)/u', fn($m) => '<a href="' . h(url('capitulo/' . $m[1])) . '">' . $m[0] . '</a>', $s);
}

function page_lab_index(): void {
    layout_start('Laboratorio', 'Seis experimentos clásicos para probar tu atención, tu memoria, tus reflejos y tu visión.');
    echo '<div class="page wide"><h1>Laboratorio</h1><p class="lead">Seis experimentos clásicos para ver tu propio cerebro en acción. Son para aprender y divertirse: no miden la inteligencia ni detectan enfermedades.</p><div class="vx-grid">';
    foreach (LABS as $slug => $l) echo '<a class="vx-card" href="' . h(url('laboratorio/' . $slug)) . '" style="--pc:' . $l['color'] . '"><span class="vx-ico">' . icon($l['icono'], 28) . '</span><strong>' . h($l['titulo']) . '</strong><span>' . h($l['desc']) . ' ' . $l['min'] . ' min.</span></a>';
    echo '</div><p class="muted small">Tus resultados no se guardan ni se envían.</p></div>';
    layout_end();
}

function page_lab(string $slug): void {
    $l = LABS[$slug] ?? null;
    if (!$l) { page_404(); return; }
    layout_start($l['titulo'], $l['desc']);
    echo '<div class="page" style="--pc:' . $l['color'] . '"><nav class="crumbs">' . icon('flask', 18) . '<a href="' . h(url('laboratorio')) . '">Laboratorio</a></nav><h1>' . h($l['titulo']) . '</h1><p class="lead">' . h($l['desc']) . '</p><p>' . lab_md($l['como']) . '</p>';
    echo '<noscript><p><strong>Este experimento necesita JavaScript.</strong></p></noscript>';
    if ($slug === 'ciego') echo '<div class="lab-ciego"><svg viewBox="0 0 360 150" role="img" aria-label="Una cruz a la izquierda y un círculo a la derecha"><line id="lab-linea" x1="190" y1="75" x2="358" y2="75" stroke="#C4553D" stroke-width="7" visibility="hidden"/><path d="M18 75h28M32 61v28" stroke="currentColor" stroke-width="5" stroke-linecap="round"/><circle id="lab-punto" cx="290" cy="75" r="13" fill="#3E6FA8"/></svg><button class="btn" type="button" id="lab-ver-linea" aria-pressed="false">Poner la línea</button></div>';
    else echo '<div id="lab" class="lab" data-lab="' . $slug . '"></div><section id="lab-res" class="pr-res" tabindex="-1" aria-live="polite" hidden></section>';
    echo '<h2>Qué ha pasado en tu cerebro</h2><p>' . lab_md($l['que']) . '</p><h2>Cómo interpretarlo</h2><p>' . lab_md($l['ojo']) . '</p>';
    echo '<div class="downloads"><a class="btn" href="' . h(url('laboratorio')) . '">' . icon('flask', 20) . ' Ver todos los experimentos</a></div>' . vx_sources($l['caps']) . '</div>';
    layout_end(['laboratorio' => true]);
}

const CONSULTA = [
    ['motivo', '¿Qué es lo que más te preocupa?', 'En una frase. Por ejemplo: «Desde marzo duermo mal y estoy agotado».', 2],
    ['cuando', '¿Desde cuándo y cada cuánto te pasa?', '¿Empezó de golpe o poco a poco? ¿Va a más?', 2],
    ['cambia', '¿Qué lo empeora y qué lo alivia?', 'Horas del día, comidas, esfuerzo, estrés, pantallas…', 2],
    ['vida', '¿Qué has dejado de hacer por ello?', 'Trabajo, estudios, deporte, amigos, conducir…', 2],
    ['med', '¿Qué medicamentos y suplementos tomas?', 'Con la dosis. Incluye los que tomas sin receta y los que probaste y no funcionaron.', 3],
    ['ant', 'Enfermedades, alergias y casos parecidos en la familia', '', 2],
    ['hab', 'Sueño, alcohol, tabaco y otras sustancias', 'Con sinceridad: ayuda a acertar y es confidencial.', 2],
    ['pru', 'Resultados de pruebas de esta guía o de otras', 'Por ejemplo: «GAD-7: 12 de 21, el 5 de enero».', 2],
    ['preg', 'Tus preguntas', '¿Qué cree que tengo? ¿Qué opciones hay? ¿Qué me haría volver antes?', 3],
];

function page_consulta(): void {
    layout_start('Hoja para la consulta', 'Ordena lo que te pasa e imprímelo para llevarlo a tu médico o psicólogo. Nada se guarda ni se envía.');
    echo '<div class="page" style="--pc:#3E6FA8"><h1>Hoja para la consulta</h1><p class="lead no-print">Ordena lo que te pasa y llévalo escrito a tu médico o psicólogo. Rellena solo lo que te sirva.</p>';
    echo '<div class="box box-alerta no-print"><p><strong>Si es urgente, no rellenes esto.</strong> Llama al <a href="tel:112">112</a> si hay debilidad o confusión repentinas, dificultad para hablar o respirar, dolor fuerte en el pecho o el peor dolor de cabeza de tu vida. Si piensas en morir, llama al <a href="tel:024">024</a>.</p></div>';
    echo '<form id="consulta" class="hoja" autocomplete="off">';
    foreach (CONSULTA as [$id, $t, $ay, $f]) echo '<div class="hoja-c"><label for="c-' . $id . '">' . h($t) . '</label>' . ($ay ? '<small id="a-' . $id . '" class="no-print">' . h($ay) . '</small>' : '') . '<textarea id="c-' . $id . '" rows="' . $f . '"' . ($ay ? ' aria-describedby="a-' . $id . '"' : '') . '></textarea><div class="hoja-p"></div></div>';
    echo '</form><div class="downloads no-print"><button class="btn btn-ai" type="button" id="c-print">' . icon('print', 20) . ' Imprimir o guardar en PDF</button><button class="btn" type="button" id="c-copy">Copiar el texto</button><button class="btn" type="button" id="c-borrar">Borrar todo</button></div><p id="c-aviso" class="no-print" role="status"></p><p class="muted small no-print">Lo que escribes se queda en esta página y se pierde al cerrarla. No se envía ni se guarda.</p><div class="no-print">' . vx_sources([72, 45]) . '</div></div>';
    layout_end(['laboratorio' => true]);
}
