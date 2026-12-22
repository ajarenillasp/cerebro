<?php
// Pruebas de orientación. Todo se calcula en el navegador: el servidor no recibe ninguna respuesta.
declare(strict_types=1);

const PR_DIAS = ['Ningún día', 'Varios días', 'Más de la mitad de los días', 'Casi todos los días'];

const PRUEBAS = [
    'general' => [
        'titulo' => 'Test general de orientación', 'icono' => 'compass', 'color' => '#2F7F86', 'min' => 4, 'caps' => [45, 40],
        'desc' => 'Recorre diez áreas y te dice cuáles destacan, si parece una forma de ser o algo que conviene consultar, y qué prueba hacer después.',
        'tipo' => 'Propio y orientativo. No es un test validado.',
        'intro' => 'Piensa en cómo han sido los últimos seis meses, no en el peor día.',
        'op' => ['Casi nunca', 'A veces', 'A menudo', 'Casi siempre'],
        'items' => [
            'Me cuesta mantener la atención o terminar lo que empiezo, aunque me lo proponga.',
            'No consigo dejar de preocuparme.',
            'El ruido, la luz, los olores o la gente me saturan antes que a los demás.',
            'Me siento triste, vacío o sin esperanza.',
            'Me cuesta entender qué esperan los demás de mí, o captar bromas e indirectas.',
            'Duermo mal o menos de lo que necesito.',
            'Tengo pensamientos desagradables que se repiten y no puedo quitarme de la cabeza.',
            'Leo despacio o con errores, o me cuesta mucho la ortografía.',
            'Recuerdos o pesadillas de algo muy grave que viví vuelven sin querer.',
            'Paso días con mucha más energía de lo normal y casi sin necesidad de dormir.',
            'Actúo o hablo sin pensar, o me resulta muy difícil estar quieto.',
            'Estoy en tensión, como si fuera a pasar algo malo.',
            'Las emociones, mías o de otros, me afectan con mucha intensidad, también las buenas.',
            'He perdido el interés por cosas que antes disfrutaba.',
            'Los cambios de planes me alteran mucho, o tengo intereses que lo ocupan casi todo.',
            'Tengo mucho sueño de día, o me han dicho que ronco fuerte o dejo de respirar dormido.',
            'Necesito comprobar, limpiar, ordenar o repetir cosas para quedarme tranquilo.',
            'Me pierdo con las cuentas, las horas, los cambios de dinero o las cantidades.',
            'Evito lugares o situaciones que me recuerdan algo grave, o me sobresalto con facilidad.',
            'En rachas de euforia gasto, me arriesgo o hago planes de los que luego me arrepiento.',
        ],
        'extra' => [
            ['impacto', 'En conjunto, ¿cuánto te hacen sufrir o te dificultan estas cosas la vida diaria?', ['Nada', 'Un poco', 'Bastante', 'Mucho']],
            ['inicio', '¿Desde cuándo te pasa lo que más has marcado?', ['Desde la infancia', 'Desde hace años, de adulto', 'Desde hace unos meses', 'Desde hace unas semanas', 'No he marcado nada importante']],
            ['ambitos', '¿Dónde se nota?', ['En ningún sitio en especial', 'En un solo ámbito (por ejemplo, el trabajo)', 'En dos o más ámbitos (casa, trabajo, relaciones…)']],
            ['otras', '¿Hay ahora algo que pueda explicarlo: un duelo, mucho estrés, una enfermedad, un cambio de medicación, alcohol u otras drogas?', ['No', 'Sí']],
        ],
        'cita' => 'Elaborado por la guía a partir de las áreas descritas en los capítulos 40 a 45. No tiene baremos ni estudios de precisión: solo ayuda a ordenar lo que notas.',
    ],
    'tdah' => [
        'titulo' => 'TDAH en adultos (ASRS v1.1)', 'icono' => 'clock', 'color' => '#C98A1E', 'min' => 2, 'caps' => [43, 41],
        'desc' => 'El cuestionario de cribado de la Organización Mundial de la Salud. Seis preguntas, desde los 18 años.',
        'tipo' => 'Publicado y validado. Da muchos falsos positivos.',
        'intro' => 'Marca la casilla que mejor describa la forma en que te has sentido y comportado durante los últimos 6 meses. Las casillas sombreadas son las que cuentan para el resultado.',
        'op' => ['Nunca', 'Raramente', 'A veces', 'A menudo', 'Muy a menudo'], 'sombra' => [2, 2, 2, 3, 3, 3],
        'items' => [
            '¿Con qué frecuencia tiene dificultades para completar los detalles finales de un proyecto, una vez que ha completado las partes difíciles?',
            '¿Con qué frecuencia le cuesta ordenar las cosas cuando tiene que realizar una tarea que requiere organización?',
            '¿Con qué frecuencia tiene problemas para recordar citas u obligaciones?',
            'Cuando tiene una tarea que requiere pensar mucho, ¿con qué frecuencia evita o demora empezarla?',
            '¿Con qué frecuencia se siente inquieto o juega con las manos o los pies cuando tiene que estar sentado por mucho tiempo?',
            '¿Con qué frecuencia se siente hiperactivo y necesita hacer cosas, como si un motor lo estuviese empujando?',
        ],
        'cita' => 'Adult ADHD Self-Report Scale (ASRS) v1.1, cribado de 6 preguntas. Copyright © New York University and President and Fellows of Harvard College. All rights reserved. Kessler RC, et al. Psychol Med 2005;35:245-256. Traducción oficial al español (Argentina) realizada para la entrevista CIDI de la OMS.',
    ],
    'autismo' => [
        'titulo' => 'Rasgos autistas (AQ-10)', 'icono' => 'users', 'color' => '#7B5EA7', 'min' => 2, 'caps' => [44, 23],
        'desc' => 'El cuestionario breve de la Universidad de Cambridge. Diez preguntas, desde los 16 años y sin discapacidad intelectual.',
        'tipo' => 'Publicado y validado. Un resultado bajo no descarta el autismo.',
        'intro' => 'Marca una sola opción por pregunta.',
        'op' => ['Definitivamente de acuerdo', 'Ligeramente de acuerdo', 'Ligeramente en desacuerdo', 'Definitivamente en desacuerdo'],
        'acuerdo' => [1, 7, 8, 10],
        'items' => [
            'Con frecuencia percibo pequeños sonidos cuando los demás no lo hacen',
            'Usualmente me concentro en toda la película en lugar de pequeños detalles',
            'Se me facilita hacer más de una cosa a la vez',
            'Si hay una interrupción, puedo volver inmediatamente a donde estaba',
            'Se me facilita “leer entre líneas” cuando alguien me habla',
            'Puedo decir cuando alguien me está escuchando o cuando se está aburriendo',
            'Cuando estoy leyendo una historia, se me dificulta identificar las intenciones de los personajes',
            'Me gusta coleccionar información acerca de categorías de cosas (ejemplo: tipos de autos, de aves, de trenes, tipos de plantas, etc.)',
            'Se me facilita saber lo que alguien está pensando o sintiendo simplemente mirándole a la cara',
            'Se me dificulta distinguir las intenciones de la gente',
        ],
        'cita' => 'AQ-10 (adultos). Autism Research Centre, Universidad de Cambridge. Allison C, Auyeung B, Baron-Cohen S. J Am Acad Child Adolesc Psychiatry 2012;51:202-212. Se reproduce sin cambios la versión en español que distribuye el centro, para uso educativo sin ánimo de lucro.',
    ],
    'sensibilidad' => [
        'titulo' => 'Alta sensibilidad (PAS)', 'icono' => 'leaf', 'color' => '#3C8D5A', 'min' => 2, 'caps' => [42],
        'desc' => 'La escala HSCS-A, de doce preguntas, validada con adultos de España. Mide un rasgo de la personalidad, no un trastorno.',
        'tipo' => 'Publicado y validado en España (372 personas). No tiene un punto de corte: compara tu puntuación con la de los participantes.',
        'intro' => 'Marca de 1 a 7 hasta qué punto es cierta cada frase en tu caso: 1 es «nada cierta» y 7, «totalmente cierta».',
        'op' => ['1', '2', '3', '4', '5', '6', '7'],
        'items' => [
            'Se da cuenta cuando ha habido pequeños cambios en su entorno.',
            'Los ruidos fuertes le hacen sentir incómodo/a.',
            'Le encantan los olores agradables.',
            'Se pone nervioso/a cuando tiene muchas cosas que hacer en poco tiempo.',
            'Hay música que puede hacerle sentir muy feliz.',
            'Le molesta cuando la gente intenta que haga demasiadas cosas a la vez.',
            'No le gusta ver programas de televisión en los que hay mucha violencia.',
            'Le resulta desagradable tener que hacer muchas cosas a la vez.',
            'No le gusta que haya cambios en su vida.',
            'Le encantan los sabores agradables.',
            'No le gustan los ruidos fuertes.',
            'Cuando alguien le observa, se pone nervioso/a y hace las cosas peor.',
        ],
        'cita' => 'Highly Sensitive Child Scale for use with adults (HSCS-A), versión española. Costa-López B, Ruiz-Robledillo N, Albaladejo-Blázquez N, Baryła-Matejczuk M, Ferrer-Cascales R, Pluess M. Current Issues in Personality Psychology 2026;14(1):55. doi:10.5114/cipp/213517. Ítems reproducidos sin cambios con licencia Creative Commons Atribución-NoComercial-CompartirIgual 4.0 (CC BY-NC-SA 4.0).',
    ],
    'ansiedad' => [
        'titulo' => 'Ansiedad (GAD-7)', 'icono' => 'waves', 'color' => '#3E6FA8', 'min' => 1, 'caps' => [40, 15],
        'desc' => 'Mide la ansiedad de las dos últimas semanas con siete preguntas. Es el que más se usa en atención primaria.',
        'tipo' => 'Publicado y validado, también en España.',
        'intro' => 'Durante las dos últimas semanas, ¿con qué frecuencia te han molestado estos problemas?',
        'op' => PR_DIAS,
        'items' => [
            'Sensación de nerviosismo, de ansiedad o de tener los nervios de punta',
            'Incapacidad para eludir o controlar la preocupación',
            'Preocupación excesiva por cosas diferentes',
            'Dificultad para relajarse',
            'Una intranquilidad de tal grado que no puedes estarte quieto',
            'Facilidad para enfadarte o irritabilidad',
            'Sensación de miedo, como si pudiera ocurrir algo terrible',
        ],
        'cita' => 'GAD-7. Spitzer RL, Kroenke K, Williams JBW, Löwe B. Arch Intern Med 2006;166:1092-1097. Elaborado con una subvención educativa de Pfizer Inc.; no se requiere permiso para reproducirlo, traducirlo, presentarlo o distribuirlo. Ítems según la adaptación española de García-Campayo J, et al. (2010).',
    ],
    'animo' => [
        'titulo' => 'Estado de ánimo (PHQ-9)', 'icono' => 'heart', 'color' => '#C4553D', 'min' => 2, 'caps' => [40],
        'desc' => 'Mide los síntomas de depresión de las dos últimas semanas con nueve preguntas.',
        'tipo' => 'Publicado y validado, también en España.',
        'intro' => 'Durante las dos últimas semanas, ¿con qué frecuencia te han molestado estos problemas?',
        'op' => PR_DIAS,
        'items' => [
            'Poco interés o placer en hacer las cosas',
            'Sentirte decaído, deprimido o sin esperanza',
            'Dificultad para dormirte o seguir dormido, o dormir demasiado',
            'Sentirte cansado o con poca energía',
            'Poco apetito o comer en exceso',
            'Sentirte mal contigo mismo, que eres un fracaso o que has fallado a tu familia o a ti mismo',
            'Dificultad para concentrarte en cosas como leer el periódico o ver la televisión',
            'Moverte o hablar tan despacio que otros lo hayan notado; o lo contrario, estar tan inquieto que te mueves mucho más de lo normal',
            'Pensamientos de que estarías mejor muerto o de hacerte daño de alguna manera',
        ],
        'cita' => 'PHQ-9. Kroenke K, Spitzer RL, Williams JBW. J Gen Intern Med 2001;16:606-613. Elaborado con una subvención educativa de Pfizer Inc.; no se requiere permiso para reproducirlo, traducirlo, presentarlo o distribuirlo. Texto en español adaptado al uso de España.',
    ],
];

function pr_aviso(): string {
    return '<div class="box box-alerta"><p><strong>Una prueba orienta, no diagnostica.</strong> Ningún resultado de esta página confirma ni descarta un trastorno: eso solo puede hacerlo un profesional que te conozca. Tus respuestas se quedan en este dispositivo; no se envían ni se guardan.</p></div>';
}
function pr_crisis(): string {
    return '<p class="pr-crisis">' . icon('heart', 18) . ' <span>Si estás pensando en morir o en hacerte daño, llama ahora al <a href="tel:024">024</a> (gratuito, 24 horas) o al <a href="tel:112">112</a>.</span></p>';
}

function page_pruebas_index(): void {
    layout_start('Pruebas de orientación', 'Test general de orientación y cuestionarios de TDAH, autismo, alta sensibilidad, ansiedad y depresión, con sus límites explicados.');
    echo '<div class="page wide"><h1>Pruebas de orientación</h1><p class="lead">¿Es una forma de ser o algo que conviene consultar? Empieza por el test general: te dirá qué áreas destacan y qué prueba hacer después.</p>' . pr_aviso() . '<div class="vx-grid">';
    foreach (PRUEBAS as $slug => $p)
        echo '<a class="vx-card' . ($slug === 'general' ? ' pr-first' : '') . '" href="' . h(url('pruebas/' . $slug)) . '" style="--pc:' . $p['color'] . '"><span class="vx-ico">' . icon($p['icono'], 28) . '</span><strong>' . h($p['titulo']) . '</strong><span>' . h($p['desc']) . ' ' . $p['min'] . ' min.</span></a>';
    echo '</div><h2 class="vx-h2">La alta sensibilidad no es un trastorno</h2><p>Es un rasgo de la personalidad: la prueba dice cuánto de sensible eres en comparación con otras personas, no si te pasa algo. El <a href="' . h(url('capitulo/42')) . '">capítulo 42</a> explica cómo distinguirla del autismo, el TDAH, la ansiedad o la migraña.</p>';
    echo '<h2 class="vx-h2">¿Y los niños?</h2><p>Estas pruebas son para adultos. En los niños cuentan lo que observan la familia y el colegio y la comparación con otros de su edad: mira las señales en los capítulos <a href="' . h(url('capitulo/43')) . '">43 (TDAH)</a> y <a href="' . h(url('capitulo/44')) . '">44 (autismo)</a>, y consulta con el pediatra.</p>' . pr_crisis() . '</div>';
    layout_end();
}

function pr_pregunta(string $name, int $n, string $texto, array $ops, ?int $sombra = null): void {
    echo '<fieldset class="pr-q"><legend><b>' . $n . '.</b> ' . h($texto) . '</legend><div class="pr-ops">';
    foreach ($ops as $v => $o)
        echo '<label' . ($sombra !== null && $v >= $sombra ? ' class="sh"' : '') . '><input type="radio" name="' . h($name) . '" value="' . $v . '"><span>' . h($o) . '</span></label>';
    echo '</div></fieldset>';
}

function page_prueba(string $slug): void {
    $p = PRUEBAS[$slug] ?? null;
    if (!$p) { page_404(); return; }
    layout_start($p['titulo'], $p['desc']);
    echo '<div class="page" style="--pc:' . $p['color'] . '"><nav class="crumbs">' . icon('list', 18) . '<a href="' . h(url('pruebas')) . '">Pruebas de orientación</a></nav><h1>' . h($p['titulo']) . '</h1>';
    echo '<p class="lead">' . h($p['desc']) . '</p><p class="pr-tipo"><strong>Qué tipo de prueba es:</strong> ' . h($p['tipo']) . '</p>' . pr_aviso();
    echo '<noscript><p><strong>Esta prueba necesita JavaScript</strong> para calcular el resultado en tu dispositivo.</p></noscript>';
    echo '<form id="prueba" data-prueba="' . $slug . '" data-base="' . h(url('')) . '" data-acuerdo="' . implode(',', $p['acuerdo'] ?? []) . '" data-sombra="' . implode(',', $p['sombra'] ?? []) . '"' . (count($p['op']) === 7 ? ' class="siete"' : '') . ' autocomplete="off" novalidate><p class="pr-intro">' . h($p['intro']) . '</p>';
    foreach ($p['items'] as $i => $t) pr_pregunta('q' . $i, $i + 1, $t, $p['op'], $p['sombra'][$i] ?? null);
    foreach ($p['extra'] ?? [] as $k => [$id, $t, $ops]) pr_pregunta($id, count($p['items']) + $k + 1, $t, $ops);
    if ($slug === 'animo') echo '<div id="pr-riesgo" role="alert" hidden><div class="box box-alerta"><p><strong>Lo que has marcado en la última pregunta es importante.</strong> No tienes que pasar por esto a solas. Llama ahora al <a href="tel:024">024</a>, gratuito y disponible las 24 horas, y díselo a alguien de confianza. Si estás en peligro, llama al <a href="tel:112">112</a>.</p></div></div>';
    echo '<p id="pr-falta" class="pr-falta" role="alert"></p><button class="btn btn-ai" type="submit">Ver el resultado</button></form>';
    echo '<section id="pr-res" class="pr-res" tabindex="-1" aria-live="polite" hidden></section>';
    echo '<div id="pr-acc" class="downloads no-print" hidden><button class="btn" type="button" id="pr-print">' . icon('print', 20) . ' Imprimir para llevarlo a la consulta</button><button class="btn" type="button" id="pr-otra">Borrar y repetir</button><a class="btn" href="' . h(url('pruebas')) . '">' . icon('list', 20) . ' Ver todas las pruebas</a></div>';
    echo pr_crisis() . vx_sources($p['caps']) . '<p class="muted small">' . h($p['cita']) . '</p></div>';
    layout_end(['pruebas' => true]);
}
