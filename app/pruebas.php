<?php
// Pruebas de orientación. Todo se calcula en el navegador: el servidor no recibe ninguna respuesta.
declare(strict_types=1);

const PR_DIAS = ['Ningún día', 'Varios días', 'Más de la mitad de los días', 'Casi todos los días'];

const PRUEBAS = [
    'general' => [
        'grupo' => 'inicio', 'titulo' => 'Test general de orientación', 'icono' => 'compass', 'color' => '#2F7F86', 'min' => 6, 'caps' => [45, 40],
        'desc' => 'Recorre trece áreas y te dice cuáles destacan, si parece una forma de ser o algo que conviene consultar, y qué prueba hacer después.',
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
            'He intentado beber, consumir, jugar o apostar menos, y no lo he conseguido.',
            'La comida o mi cuerpo ocupan gran parte de mis pensamientos.',
            'Mis relaciones son muy intensas e inestables, o me aterra que me abandonen.',
            'El alcohol, otra sustancia o el juego me han traído problemas.',
            'Siento que he perdido el control sobre cómo como.',
            'No sé bien quién soy, o me siento vacío.',
        ],
        'extra' => [
            ['impacto', 'En conjunto, ¿cuánto te hacen sufrir o te dificultan estas cosas la vida diaria?', ['Nada', 'Un poco', 'Bastante', 'Mucho']],
            ['inicio', '¿Desde cuándo te pasa lo que más has marcado?', ['Desde la infancia', 'Desde hace años, de adulto', 'Desde hace unos meses', 'Desde hace unas semanas', 'No he marcado nada importante']],
            ['ambitos', '¿Dónde se nota?', ['En ningún sitio en especial', 'En un solo ámbito (por ejemplo, el trabajo)', 'En dos o más ámbitos (casa, trabajo, relaciones…)']],
            ['otras', '¿Hay ahora algo que pueda explicarlo: un duelo, mucho estrés, una enfermedad, un cambio de medicación, alcohol u otras drogas?', ['No', 'Sí']],
        ],
        'cita' => 'Elaborado por la guía a partir de las áreas descritas en los capítulos 40 a 71. No tiene baremos ni estudios de precisión: solo ayuda a ordenar lo que notas.',
    ],
    'tdah' => [
        'grupo' => 'trastornos', 'titulo' => 'TDAH en adultos (ASRS v1.1)', 'icono' => 'clock', 'color' => '#C98A1E', 'min' => 2, 'caps' => [43, 41],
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
        'grupo' => 'trastornos', 'titulo' => 'Rasgos autistas (AQ-10)', 'icono' => 'users', 'color' => '#7B5EA7', 'min' => 2, 'caps' => [44, 23],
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
        'grupo' => 'rasgos', 'titulo' => 'Alta sensibilidad (PAS)', 'icono' => 'leaf', 'color' => '#3C8D5A', 'min' => 2, 'caps' => [42],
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
        'grupo' => 'trastornos', 'titulo' => 'Ansiedad (GAD-7)', 'icono' => 'waves', 'color' => '#3E6FA8', 'min' => 1, 'caps' => [56, 40],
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
        'grupo' => 'trastornos', 'titulo' => 'Estado de ánimo (PHQ-9)', 'icono' => 'heart', 'color' => '#C4553D', 'min' => 2, 'caps' => [57, 40],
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
    'personalidad' => [
        'grupo' => 'rasgos', 'titulo' => 'Los cinco grandes rasgos (Mini-IPIP)', 'icono' => 'users', 'color' => '#5B6FB5', 'min' => 3, 'caps' => [53, 54],
        'desc' => 'Veinte frases para conocer tu perfil de personalidad: extraversión, amabilidad, responsabilidad, neuroticismo y apertura.',
        'tipo' => 'Publicado y validado en español. Describe una forma de ser; no hay resultados buenos ni malos.',
        'intro' => 'Señala la respuesta que mejor describa tu comportamiento en general. No hay respuestas correctas o incorrectas.',
        'op' => ['Nada de acuerdo', 'Algo de acuerdo', 'Medio acuerdo', 'Mucho acuerdo', 'Total acuerdo'],
        'items' => [
            'Soy el alma de la fiesta', 'Soy sensible hacia las emociones de otros', 'Realizo mis tareas inmediatamente', 'Tengo frecuentes cambios de ánimo', 'Tengo mucha imaginación',
            'No hablo mucho', 'No me interesan los problemas de otras personas', 'A menudo olvido poner las cosas en su lugar', 'Estoy relajado la mayor parte del tiempo', 'No estoy interesado en las ideas abstractas',
            'En las fiestas hablo con muchas personas', 'Siento las emociones de los otros', 'Me gusta el orden', 'Me molesto fácilmente', 'Tengo dificultad para entender ideas abstractas',
            'Prefiero pasar desapercibido', 'En realidad no estoy interesado en los demás', 'Soy desordenado', 'Rara vez me siento triste', 'No tengo buena imaginación',
        ],
        'cita' => 'Mini-IPIP, versión española. Martínez-Molina A, Arias VB. PeerJ 2018;6:e5542. doi:10.7717/peerj.5542. Licencia Creative Commons Atribución 4.0 (CC BY 4.0). Escala original: Donnellan MB, et al. (2006), a partir del International Personality Item Pool, de dominio público.',
    ],
    'autoestima' => [
        'grupo' => 'rasgos', 'titulo' => 'Autoestima (Rosenberg)', 'icono' => 'sun', 'color' => '#B38A2E', 'min' => 1, 'caps' => [54],
        'desc' => 'La escala de autoestima más usada en el mundo. Diez frases.',
        'tipo' => 'Publicado y validado en español. No tiene un punto de corte clínico.',
        'intro' => 'Lee las frases y señala el nivel de acuerdo o desacuerdo que tienes con cada una.',
        'op' => ['Muy en desacuerdo', 'En desacuerdo', 'De acuerdo', 'Muy de acuerdo'],
        'items' => [
            'Me siento una persona tan valiosa como las otras', 'Generalmente me inclino a pensar que soy un fracaso', 'Creo que tengo algunas cualidades buenas', 'Soy capaz de hacer las cosas tan bien como los demás',
            'Creo que no tengo mucho de lo que estar orgulloso', 'Tengo una actitud positiva hacia mí mismo', 'En general me siento satisfecho conmigo mismo', 'Me gustaría tener más respeto por mí mismo',
            'Realmente me siento inútil en algunas ocasiones', 'A veces pienso que no sirvo para nada',
        ],
        'cita' => 'Escala de autoestima de Rosenberg (1965). Traducción de Atienza FL, Balaguer I, Moreno Y (2000), publicada en acceso libre por la Universitat de València (uv.es/uipd).',
    ],
    'alexitimia' => [
        'grupo' => 'rasgos', 'titulo' => 'Alexitimia (PAQ)', 'icono' => 'chat', 'color' => '#7B5EA7', 'min' => 4, 'caps' => [54, 44],
        'desc' => 'Mide cuánto cuesta reconocer y expresar las propias emociones. Veinticuatro frases.',
        'tipo' => 'Publicado y validado en España. Es un rasgo, no un trastorno, y no tiene punto de corte.',
        'intro' => 'Marca de 1 a 7 tu acuerdo con cada frase: 1 es «totalmente en desacuerdo», 4 «ni de acuerdo ni en desacuerdo» y 7, «totalmente de acuerdo».',
        'op' => ['1', '2', '3', '4', '5', '6', '7'],
        'items' => [
            'Cuando me siento mal (sintiendo una emoción desagradable), no consigo encontrar las palabras adecuadas para describir mis sentimientos.',
            'Cuando me siento mal, no consigo decir si estoy triste, enfadado o asustado.',
            'Tiendo a ignorar cómo me siento.',
            'Cuando me siento bien (sintiendo una emoción agradable), no consigo encontrar las palabras adecuadas para describir mis sentimientos.',
            'Cuando me siento bien, no puedo decir si estoy feliz, entusiasmado o divirtiéndome.',
            'Prefiero dejar que mis sentimientos estén en un segundo plano, en vez de centrarme en ellos.',
            'Cuando me siento mal, no consigo hablar con mucha profundidad o dar muchos detalles sobre estos sentimientos.',
            'Cuando me siento mal, no consigo darle sentido a estos sentimientos.',
            'No le presto atención a mis emociones.',
            'Cuando me siento bien, no consigo hablar con mucha profundidad o dar muchos detalles sobre estos sentimientos.',
            'Cuando me siento bien, no consigo darle sentido a estos sentimientos.',
            'Habitualmente, intento evitar pensar sobre lo que estoy sintiendo.',
            'Cuando algo malo ocurre, me resulta difícil explicar cómo me siento.',
            'Cuando me siento mal, me resulta difícil saber qué emoción estoy sintiendo.',
            'Prefiero centrarme en las cosas que realmente puedo ver o tocar, más que en mis emociones.',
            'Cuando algo bueno ocurre, me resulta difícil explicar cómo me siento.',
            'Cuando me siento bien, me resulta difícil saber qué emoción estoy sintiendo.',
            'No intento estar “en contacto” con mis emociones.',
            'Cuando me siento mal, no sé qué decir cuando intento describir cómo me siento.',
            'Cuando me siento mal, me desconciertan estos sentimientos.',
            'Para mí no es importante saber lo que estoy sintiendo.',
            'Cuando me siento bien, no sé qué decir cuando intento describir cómo me siento.',
            'Cuando me siento bien, me desconciertan estos sentimientos.',
            'Me resulta raro pensar en mis emociones.',
        ],
        'cita' => 'Perth Alexithymia Questionnaire (PAQ), adaptación española. Kiskimska ND, Martínez-Sánchez F. Mediterranean Journal of Clinical Psychology 2023;11(2). doi:10.13129/2282-1619/mjcp-3717. Licencia Creative Commons Atribución 4.0 (CC BY 4.0). Comparación con la muestra de Becerra R, et al. Front Psychiatry 2021;12:710398.',
    ],
    'trauma' => [
        'grupo' => 'trastornos', 'titulo' => 'Estrés postraumático (PC-PTSD-5)', 'icono' => 'shield', 'color' => '#A0522D', 'min' => 1, 'caps' => [58],
        'desc' => 'Cribado de cinco preguntas para quien ha vivido algo muy grave. Si recordarlo te remueve, hazlo acompañado o déjalo para otro momento.',
        'tipo' => 'Publicado y validado en inglés. La traducción es la oficial, pero no se ha validado en español.',
        'intro' => 'A veces, a las personas les suceden cosas que son inusual o especialmente atemorizantes, horribles o traumáticas. Por ejemplo: un accidente o incendio grave; una agresión física o sexual, o abuso; un terremoto o inundación; una guerra; ver a alguien ser asesinado/a o seriamente herido/a; perder a un ser querido debido a un homicidio o un suicidio.',
        'op' => ['No', 'Sí'],
        'items' => [
            '¿Alguna vez ha experimentado este tipo de evento? (Si responde que no, la prueba termina aquí.)',
            'En el mes pasado, ¿usted ha tenido pesadillas sobre el/los evento(s) o ha pensado en el/los evento(s) cuando no quería?',
            'En el mes pasado, ¿usted ha tratado mucho de no pensar en el/los evento(s) o hizo todo lo posible por evitar situaciones que le recuerdan de el/los evento(s)?',
            'En el mes pasado, ¿usted ha estado constantemente en guardia, vigilante, o se ha sobresaltado con facilidad?',
            'En el mes pasado, ¿usted ha sentido insensibilidad emocional o desconexión de las personas, actividades o de su entorno?',
            'En el mes pasado, ¿usted ha tenido sentimientos de culpa o ha sido incapaz de dejar de culparse a sí mismo o a los demás por el(los) evento(s) o cualquier problema que el(los) evento(s) haya(n) causado?',
        ],
        'cita' => 'Primary Care PTSD Screen for DSM-5 (PC-PTSD-5), versión en español de 2022. Prins A, Bovin MJ, Kimerling R, Kaloupek DG, Marx BP, Pless Kaiser A, Schnurr PP (2015). National Center for PTSD, ptsd.va.gov. La traducción ha sido revisada por el centro, pero no está validada en estudios publicados.',
    ],
    'alcohol' => [
        'grupo' => 'trastornos', 'titulo' => 'Consumo de alcohol (AUDIT)', 'icono' => 'drop', 'color' => '#8A5A2B', 'min' => 3, 'caps' => [60, 14],
        'desc' => 'El cuestionario de la Organización Mundial de la Salud para saber si tu consumo es de riesgo. Diez preguntas.',
        'tipo' => 'Publicado y validado, también en España.',
        'intro' => 'Responde pensando en el último año. Una consumición equivale a unos 10 gramos de alcohol: una caña, una copa pequeña de vino o medio combinado.',
        'op' => ['Nunca', 'Menos de una vez al mes', 'Mensualmente', 'Semanalmente', 'A diario o casi a diario'],
        'opsi' => [
            0 => ['Nunca', 'Una o menos veces al mes', 'De 2 a 4 veces al mes', 'De 2 a 3 veces a la semana', '4 o más veces a la semana'],
            1 => ['1 o 2', '3 o 4', '5 o 6', 'De 7 a 9', '10 o más'],
            8 => [0 => 'No', 2 => 'Sí, pero no en el curso del último año', 4 => 'Sí, el último año'],
            9 => [0 => 'No', 2 => 'Sí, pero no en el curso del último año', 4 => 'Sí, el último año'],
        ],
        'items' => [
            '¿Con qué frecuencia consume alguna bebida alcohólica?',
            '¿Cuántas consumiciones de bebidas alcohólicas suele realizar en un día de consumo normal? (Si no bebe, marque «1 o 2».)',
            '¿Con qué frecuencia toma 6 o más bebidas alcohólicas en un solo día?',
            '¿Con qué frecuencia en el curso del último año ha sido incapaz de parar de beber una vez había empezado?',
            '¿Con qué frecuencia en el curso del último año no pudo hacer lo que se esperaba de usted porque había bebido?',
            '¿Con qué frecuencia en el curso del último año ha necesitado beber en ayunas para recuperarse después de haber bebido mucho el día anterior?',
            '¿Con qué frecuencia en el curso del último año ha tenido remordimientos o sentimientos de culpa después de haber bebido?',
            '¿Con qué frecuencia en el curso del último año no ha podido recordar lo que sucedió la noche anterior porque había estado bebiendo?',
            '¿Usted o alguna otra persona ha resultado herido porque usted había bebido?',
            '¿Algún familiar, amigo, médico o profesional sanitario ha mostrado preocupación por un consumo de bebidas alcohólicas o le ha sugerido que deje de beber?',
        ],
        'cita' => 'AUDIT, Test de Identificación de Trastornos por Consumo de Alcohol. Babor TF, Higgins-Biddle JC, Saunders JB, Monteiro MG. Organización Mundial de la Salud, 2001. Traducción de la Generalitat Valenciana. La OMS permite reproducirlo sin fines comerciales. Corte de 6 puntos en mujeres: Pérula-de Torres LA, et al. Med Clin (Barc) 2005.',
    ],
    'cuerpo' => [
        'grupo' => 'trastornos', 'titulo' => 'Síntomas físicos (PHQ-15)', 'icono' => 'stethoscope', 'color' => '#2F7F86', 'min' => 2, 'caps' => [62],
        'desc' => 'Mide cuánto te han molestado quince síntomas físicos en las cuatro últimas semanas.',
        'tipo' => 'Publicado y validado, también en España. No indica la causa de los síntomas.',
        'intro' => 'Durante las 4 últimas semanas, ¿hasta qué punto le han molestado cada uno de los siguientes problemas?',
        'op' => ['Nada', 'Un poco', 'Mucho'], 'opsi' => [3 => [0 => 'Nada', 1 => 'Un poco', 2 => 'Mucho', 9 => 'No me corresponde']],
        'items' => [
            'Dolor de estómago', 'Dolor de espalda', 'Dolor en sus brazos, piernas o articulaciones (rodillas, caderas, etc.)', 'Dolores menstruales u otras molestias asociadas a la menstruación (solo mujeres)',
            'Dolores de cabeza', 'Dolor torácico (zona del pecho)', 'Mareos', 'Desmayos', 'Palpitaciones o sentir el corazón acelerado', 'Falta de respiración', 'Dolor o problemas durante sus relaciones sexuales',
            'Estreñimiento, ir suelto de vientre o diarrea', 'Náuseas, gases o indigestión', 'Sentirse cansado o con pocas energías', 'Problemas de sueño',
        ],
        'cita' => 'PHQ-15. Kroenke K, Spitzer RL, Williams JBW. Psychosom Med 2002;64:258-266. Versión española: Ros Montalbán S, et al. Actas Esp Psiquiatr 2010;38:345-357. La familia de cuestionarios PHQ se elaboró con una subvención educativa de Pfizer Inc. y puede reproducirse sin permiso.',
    ],
    'bienestar' => [
        'grupo' => 'bienestar', 'titulo' => 'Bienestar (WHO-5)', 'icono' => 'leaf', 'color' => '#3C8D5A', 'min' => 1, 'caps' => [57, 46],
        'desc' => 'Cinco frases de la Organización Mundial de la Salud sobre cómo te has sentido. Útil para repetirla cada cierto tiempo.',
        'tipo' => 'Publicado y validado en muchos países.',
        'intro' => 'Indica cómo te has sentido durante las dos últimas semanas.',
        'op' => ['Nunca', 'De vez en cuando', 'Menos de la mitad del tiempo', 'Más de la mitad del tiempo', 'La mayor parte del tiempo', 'Todo el tiempo'],
        'items' => ['Me he sentido alegre y de buen humor', 'Me he sentido tranquilo y relajado', 'Me he sentido activo y enérgico', 'Me he despertado fresco y descansado', 'Mi vida cotidiana ha estado llena de cosas que me interesan'],
        'cita' => 'World Health Organization-Five Well-Being Index (WHO-5). Ginebra: OMS, 2024. Licencia CC BY-NC-SA 3.0 IGO. Traducción al español del Psychiatric Centre North Zealand, con erratas corregidas; la OMS no es responsable de su contenido ni de su exactitud. La versión inglesa es la auténtica.',
    ],
    'juego' => [
        'grupo' => 'trastornos', 'titulo' => 'Juego de apuestas (PGSI)', 'icono' => 'compass', 'color' => '#A0522D', 'min' => 2, 'caps' => [60],
        'desc' => 'Mide si apostar te está causando problemas: apuestas deportivas, tragaperras, casino, loterías o juego en línea. Nueve preguntas.',
        'tipo' => 'Publicado y validado en España con 659 personas que apuestan en deportes.',
        'intro' => 'Piensa en los últimos 12 meses…',
        'op' => ['Nunca', 'Algunas veces', 'La mayoría de las veces', 'Casi siempre'],
        'items' => [
            '¿Has apostado más de lo que realmente podías permitirte perder?',
            'Teniendo en cuenta los últimos 12 meses, ¿has necesitado jugar cantidades de dinero cada vez mayores para conseguir la misma sensación de excitación?',
            'Cuando juegas dinero, ¿vuelves otro día para intentar recuperar el dinero perdido?',
            '¿Has pedido dinero o vendido algo para conseguir dinero para jugar?',
            '¿Crees que tienes o has tenido alguna vez problemas con el juego?',
            '¿El juego te ha ocasionado algún problema de salud, incluido estrés o ansiedad?',
            '¿Te ha criticado la gente por jugar dinero o te ha dicho que tienes un problema con el juego, independientemente de que tú pensaras que era cierto o no?',
            '¿El juego te ha ocasionado algún problema económico en ti o en tu casa?',
            '¿Te has sentido alguna vez culpable por jugar o por lo que ocurre cuando juegas?',
        ],
        'cita' => 'Problem Gambling Severity Index (Ferris J, Wynne H, 2001). Validación española: Lopez-Gonzalez H, Estévez A, Griffiths MD. J Behav Addict 2018;7:814-820. doi:10.1556/2006.7.2018.84. Licencia Creative Commons Atribución-NoComercial 4.0 (CC BY-NC 4.0). Solo se ha corregido una errata («cuanta» por «cuenta»).',
    ],
    'tabaco' => [
        'grupo' => 'trastornos', 'titulo' => 'Dependencia del tabaco (Fagerström)', 'icono' => 'wind', 'color' => '#5F6B7A', 'min' => 1, 'caps' => [60],
        'desc' => 'Mide cuánto depende tu cuerpo de la nicotina. Seis preguntas, para quien fuma cigarrillos a diario.',
        'tipo' => 'Publicado y validado. Es el que se usa en las consultas de tabaquismo.',
        'intro' => 'Responde según lo que fumas ahora.',
        'op' => ['No', 'Sí'],
        'opsi' => [0 => [3 => '5 minutos o menos', 2 => 'De 6 a 30 minutos', 1 => 'De 31 a 60 minutos', 0 => 'Más de 60 minutos'], 2 => [1 => 'El primero de la mañana', 0 => 'Cualquier otro'], 3 => [0 => '10 o menos', 1 => 'De 11 a 20', 2 => 'De 21 a 30', 3 => '31 o más']],
        'items' => [
            '¿Cuánto tiempo tarda en fumar su primer cigarrillo después de despertarse?',
            '¿Encuentra dificultad para no fumar en los sitios en que está prohibido (cine…)?',
            '¿A qué cigarrillo le costaría más renunciar?',
            '¿Cuántos cigarrillos fuma cada día?',
            '¿Fuma más durante las primeras horas tras levantarse que durante el resto del día?',
            '¿Fuma aunque esté tan enfermo que tenga que guardar cama la mayor parte del día?',
        ],
        'cita' => 'Test de Fagerström de dependencia de la nicotina (FTND). Heatherton TF, Kozlowski LT, Frecker RC, Fagerström KO. Br J Addict 1991;86:1119-1127. Texto en español según las versiones que difunden la Universidad Complutense de Madrid y la Junta de Castilla y León.',
    ],
    'movil' => [
        'grupo' => 'bienestar', 'titulo' => 'Uso del móvil (SAS-SV)', 'icono' => 'chat', 'color' => '#7B5EA7', 'min' => 2, 'caps' => [60, 49],
        'desc' => 'Diez frases para ver si el teléfono te está quitando tiempo, descanso o concentración.',
        'tipo' => 'Publicado y adaptado en España con 281 adultos. La «adicción al móvil» no es un diagnóstico oficial.',
        'intro' => 'Marca de 1 a 6 tu acuerdo con cada frase: 1 es «totalmente en desacuerdo» y 6, «totalmente de acuerdo».',
        'op' => ['1', '2', '3', '4', '5', '6'],
        'items' => [
            'Debido al uso del smartphone he perdido tareas/actividades/trabajos/etc. previamente planificados',
            'Debido al uso del smartphone he tenido problemas de concentración (en clase, en el trabajo, etc.), mientras hacía mis tareas (deberes, etc.) o mientras trabajaba',
            'Debido al uso del smartphone he sentido dolor en alguna de mis muñecas o detrás del cuello (por ejemplo, en la nuca), etc.',
            'No puedo estar sin mi smartphone', 'Me siento impaciente e inquieto cuando no tengo mi smartphone', 'Tengo mi smartphone en mente incluso cuando no lo uso',
            'No dejaré de usar mi smartphone incluso si mi vida cotidiana está realmente afectada por éste',
            'Estoy comprobando constantemente mi smartphone para no perderme conversaciones con otras personas en las redes sociales (como Twitter, Facebook, etc.)',
            'Uso mi smartphone más de lo que había previsto inicialmente', 'La gente de mi alrededor me dice que uso demasiado mi smartphone',
        ],
        'cita' => 'Smartphone Addiction Scale, versión corta (SAS-SV). Adaptación española: Lopez-Fernandez O. Addict Behav 2017;64:275-280. Ítems tomados de García-Manglano J, et al. Int J Environ Res Public Health 2022;19:358. doi:10.3390/ijerph19010358. Licencia Creative Commons Atribución 4.0 (CC BY 4.0).',
    ],
    'desgaste' => [
        'grupo' => 'bienestar', 'titulo' => 'Desgaste laboral (CBI)', 'icono' => 'clock', 'color' => '#C4553D', 'min' => 3, 'caps' => [71],
        'desc' => 'Mide el agotamiento, en general y por el trabajo. Trece preguntas, para quien trabaja.',
        'tipo' => 'Publicado y validado en España con trabajadores de enseñanza, sanidad, servicios sociales e industria.',
        'intro' => 'Señala con qué frecuencia te ocurre.',
        'op' => ['Nunca', 'Solo alguna vez', 'Algunas veces', 'Muchas veces', 'Siempre'],
        'items' => [
            '¿Con qué frecuencia te sientes cansado?', '¿Con qué frecuencia estás físicamente agotado?', '¿Con qué frecuencia estás psicológicamente agotado?', '¿Con qué frecuencia piensas «no puedo más»?', '¿Con qué frecuencia te sientes agotado?', '¿Con qué frecuencia te sientes débil y susceptible de enfermar?',
            '¿Tu trabajo es emocionalmente agotador?', '¿Te sientes quemado por tu trabajo?', '¿Te sientes frustrado por tu trabajo?', '¿Te sientes agotado al final de tu jornada laboral?', '¿Por la mañana te agota pensar en otro día de trabajo?', '¿Sientes que cada hora de trabajo es agotadora?', '¿Tienes suficiente energía para la familia y los amigos durante el tiempo libre?',
        ],
        'cita' => 'Copenhagen Burnout Inventory (CBI), escalas personal y de trabajo. Kristensen TS, et al. (2005); de dominio público. Versión española: Molinero Ruiz E, Basart Gómez-Quintero H, Moncada Lluis S. Rev Esp Salud Publica 2013;87:165-179. No se incluye la tercera escala, sobre el trato con clientes.',
    ],
];

const PR_GRUPOS = [
    'inicio' => ['Empieza por aquí', ''],
    'rasgos' => ['Personalidad y rasgos', 'Describen una forma de ser. Ninguno es una enfermedad.'],
    'trastornos' => ['Cribado de trastornos', 'Indican si conviene consultar. No diagnostican.'],
    'bienestar' => ['Bienestar y vida diaria', 'Para ver cómo estás y cómo evolucionas.'],
];

function pr_aviso(): string {
    return '<div class="box box-alerta"><p><strong>Una prueba orienta, no diagnostica.</strong> Ningún resultado de esta página confirma ni descarta un trastorno: eso solo puede hacerlo un profesional que te conozca. Tus respuestas se quedan en este dispositivo; no se envían ni se guardan.</p></div>';
}
function pr_crisis(): string {
    return '<p class="pr-crisis">' . icon('heart', 18) . ' <span>Si estás pensando en morir o en hacerte daño, llama ahora al <a href="tel:024">024</a> (gratuito, 24 horas) o al <a href="tel:112">112</a>.</span></p>';
}

function page_pruebas_index(): void {
    layout_start('Pruebas de orientación', 'Test general de orientación y cuestionarios de personalidad, autoestima, TDAH, autismo, ansiedad, depresión, trauma, alcohol, juego, tabaco, móvil y desgaste laboral, con sus límites explicados.');
    echo '<div class="page wide"><h1>Pruebas de orientación</h1><p class="lead">¿Es una forma de ser o algo que conviene consultar? Empieza por el test general: te dirá qué áreas destacan y qué prueba hacer después.</p>' . pr_aviso();
    foreach (PR_GRUPOS as $g => [$gt, $gd]) {
        echo '<h2 class="vx-h2">' . h($gt) . '</h2>' . ($gd ? '<p class="muted">' . h($gd) . '</p>' : '') . '<div class="vx-grid">';
        foreach (PRUEBAS as $slug => $p) if ($p['grupo'] === $g)
            echo '<a class="vx-card' . ($slug === 'general' ? ' pr-first' : '') . '" href="' . h(url('pruebas/' . $slug)) . '" style="--pc:' . $p['color'] . '"><span class="vx-ico">' . icon($p['icono'], 28) . '</span><strong>' . h($p['titulo']) . '</strong><span>' . h($p['desc']) . ' ' . $p['min'] . ' min.</span></a>';
        echo '</div>';
    }
    echo '<h2 class="vx-h2">Y además</h2><div class="vx-grid"><a class="vx-card" href="' . h(url('laboratorio')) . '" style="--pc:#2F7F86"><span class="vx-ico">' . icon('flask', 28) . '</span><strong>Laboratorio</strong><span>Seis experimentos clásicos para probar tu atención, tu memoria y tus reflejos.</span></a><a class="vx-card" href="' . h(url('consulta')) . '" style="--pc:#3E6FA8"><span class="vx-ico">' . icon('stethoscope', 28) . '</span><strong>Hoja para la consulta</strong><span>Ordena lo que te pasa e imprímelo para tu médico o psicólogo.</span></a></div>';
    echo '<h2 class="vx-h2">Trastornos sin prueba en esta guía</h2><p>Del trastorno obsesivo-compulsivo, el bipolar, los de la personalidad, los de la conducta alimentaria y la psicosis no hay cuestionario aquí: o tienen derechos reservados, o fallan mucho, o pueden hacer daño a quien los rellena a solas. Sus señales y qué hacer están en los capítulos <a href="' . h(url('capitulo/55')) . '">55</a>, <a href="' . h(url('capitulo/56')) . '">56</a>, <a href="' . h(url('capitulo/57')) . '">57</a>, <a href="' . h(url('capitulo/59')) . '">59</a> y <a href="' . h(url('capitulo/61')) . '">61</a>.</p>';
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
    echo '<form id="prueba" data-prueba="' . $slug . '" data-base="' . h(url('')) . '" data-acuerdo="' . implode(',', $p['acuerdo'] ?? []) . '" data-sombra="' . implode(',', $p['sombra'] ?? []) . '"' . (count($p['op']) >= 6 && $p['op'][0] === '1' ? ' class="siete"' : '') . ' autocomplete="off" novalidate><p class="pr-intro">' . h($p['intro']) . '</p>';
    foreach ($p['items'] as $i => $t) pr_pregunta('q' . $i, $i + 1, $t, $p['opsi'][$i] ?? $p['op'], $p['sombra'][$i] ?? null);
    foreach ($p['extra'] ?? [] as $k => [$id, $t, $ops]) pr_pregunta($id, count($p['items']) + $k + 1, $t, $ops);
    if ($slug === 'animo') echo '<div id="pr-riesgo" role="alert" hidden><div class="box box-alerta"><p><strong>Lo que has marcado en la última pregunta es importante.</strong> No tienes que pasar por esto a solas. Llama ahora al <a href="tel:024">024</a>, gratuito y disponible las 24 horas, y díselo a alguien de confianza. Si estás en peligro, llama al <a href="tel:112">112</a>.</p></div></div>';
    echo '<p id="pr-falta" class="pr-falta" role="alert"></p><button class="btn btn-ai" type="submit">Ver el resultado</button></form>';
    echo '<section id="pr-res" class="pr-res" tabindex="-1" aria-live="polite" hidden></section>';
    echo '<div id="pr-acc" class="downloads no-print" hidden><button class="btn" type="button" id="pr-print">' . icon('print', 20) . ' Imprimir para llevarlo a la consulta</button><button class="btn" type="button" id="pr-otra">Borrar y repetir</button><a class="btn" href="' . h(url('pruebas')) . '">' . icon('list', 20) . ' Ver todas las pruebas</a></div>';
    echo pr_crisis() . vx_sources($p['caps']) . '<p class="muted small">' . h($p['cita']) . '</p></div>';
    layout_end(['pruebas' => true]);
}
