// Pruebas de orientación: cálculo local. No se envía ni se guarda ninguna respuesta.
(function () {
  var f = document.getElementById('prueba'); if (!f) return;
  var res = document.getElementById('pr-res'), acc = document.getElementById('pr-acc'), falta = document.getElementById('pr-falta');
  var tipo = f.dataset.prueba, base = f.dataset.base;
  var nums = function (s) { return s ? s.split(',').map(Number) : []; };
  var L = function (r, t) { return '<a href="' + base + r + '">' + t + '</a>'; };
  function val(n) { var e = f.querySelector('input[name="' + n + '"]:checked'); return e ? +e.value : null; }
  function sum(a) { return a.reduce(function (x, y) { return x + y; }, 0); }
  function bar(p, max, corte) {
    return '<div class="pr-bar" role="img" aria-label="' + Math.round(p * 10) / 10 + ' de ' + max + '"><i style="width:' + (100 * p / max) + '%"></i>' + (corte ? '<b style="left:' + (100 * corte / max) + '%"></b>' : '') + '</div>';
  }
  function cab(p, max, corte, t) {
    return '<p class="pr-num"><strong>' + p + '</strong> de ' + max + '</p>' + bar(p, max, corte) + (corte ? '<p class="muted small">La marca indica el punto de corte: ' + corte + '.</p>' : '') + '<h2>' + t + '</h2>';
  }

  var AREAS = [
    ['Atención e impulsividad', 0, 10, 'Compatible con un <strong>TDAH</strong>, pero también con dormir mal, ansiedad o exceso de tareas.', L('pruebas/tdah', 'Haz la prueba ASRS'), 'capitulo/43', 1],
    ['Relación social, rutinas e intereses', 4, 14, 'Puede apuntar a <strong>rasgos autistas</strong>, o a timidez o ansiedad social.', L('pruebas/autismo', 'Haz la prueba AQ-10'), 'capitulo/44', 1],
    ['Sensibilidad', 2, 12, 'Encaja con la <strong>alta sensibilidad</strong>, que es un rasgo y no un trastorno. Si la molestia aparece con el dolor de cabeza, piensa en la migraña.', L('pruebas/sensibilidad', 'Haz la prueba HSCS-A'), 'capitulo/42', 0],
    ['Ansiedad', 1, 11, 'Compatible con un problema de <strong>ansiedad</strong>.', L('pruebas/ansiedad', 'Haz la prueba GAD-7'), 'capitulo/56', 0],
    ['Estado de ánimo', 3, 13, 'Compatible con una <strong>depresión</strong> o con una mala racha.', L('pruebas/animo', 'Haz la prueba PHQ-9'), 'capitulo/57', 0],
    ['Obsesiones y rituales', 6, 16, 'Conviene valorar un <strong>trastorno obsesivo-compulsivo</strong> si te ocupa cerca de una hora al día o te angustia.', '', 'capitulo/56', 0],
    ['Lectura y números', 7, 17, 'Si viene de la infancia, puede ser <strong>dislexia</strong> o <strong>discalculia</strong>.', '', 'capitulo/41', 1],
    ['Huella de una experiencia grave', 8, 18, 'Conviene valorar un <strong>estrés postraumático</strong>. Tiene tratamientos eficaces.', L('pruebas/trauma', 'Haz la prueba PC-PTSD-5'), 'capitulo/58', 0],
    ['Rachas de energía muy alta', 9, 19, 'Consúltalo aunque en esas rachas te sientas bien: hay que descartar un <strong>trastorno bipolar</strong>.', '', 'capitulo/57', 0],
    ['Sueño', 5, 15, 'Dormir mal imita o empeora casi todo lo demás. Si roncas y tienes sueño de día, pregunta por la <strong>apnea</strong>.', '', 'capitulo/70', 0],
    ['Alcohol, sustancias o juego', 20, 23, 'Puede haber un <strong>consumo de riesgo o una adicción</strong>. Cuanto antes se pide ayuda, más fácil es.', L('pruebas/alcohol', 'Prueba de alcohol') + ' · ' + L('pruebas/juego', 'de juego') + ' · ' + L('pruebas/tabaco', 'de tabaco'), 'capitulo/60', 0],
    ['Relación con la comida y el cuerpo', 21, 24, 'Conviene hablarlo con tu médico: puede ser un <strong>trastorno de la conducta alimentaria</strong>, y no hace falta estar peor para pedir ayuda.', '', 'capitulo/59', 0],
    ['Relaciones e identidad', 22, 25, 'Puede deberse a una mala época, a una <strong>depresión</strong>, a un trauma o a un <strong>trastorno de la personalidad</strong>. Solo se distingue conociendo tu historia.', '', 'capitulo/55', 0]
  ];

  function general(v, x) {
    var a = AREAS.map(function (d) { return { d: d, s: v[d[1]] + v[d[2]] }; }).sort(function (p, q) { return q.s - p.s; });
    var alto = a.filter(function (z) { return z.s >= 4; }), clin = alto.filter(function (z) { return z.d[0] !== 'Sensibilidad'; });
    var sufre = x.impacto >= 2, h;
    // Estas áreas merecen consulta aunque la persona no se note limitada.
    var aviso = alto.some(function (z) { return ['Rachas de energía muy alta', 'Estado de ánimo', 'Alcohol, sustancias o juego', 'Relación con la comida y el cuerpo', 'Huella de una experiencia grave'].indexOf(z.d[0]) >= 0; });
    if (!alto.length && !sufre) h = '<h2>No destaca ninguna área</h2><p>Lo que has contestado entra en lo que le ocurre a la mayoría de la gente, y no te está complicando la vida. No parece que haga falta más.</p>';
    else if (!alto.length) h = '<h2>No destaca ninguna área, pero lo estás pasando mal</h2><p>Eso pesa más que cualquier puntuación. Este test no abarca todo: cuéntaselo a tu médico de familia.</p>';
    else if (!sufre && aviso) h = '<h2>Conviene comentarlo con tu médico</h2><p>Aunque no notes que te limite, alguna de las áreas que destacan merece una consulta. Esto <strong>no significa que tengas un trastorno</strong>.</p>';
    else if (!sufre) h = '<h2>Destacan algunos rasgos, sin señales de que te limiten</h2><p>Con lo que has contestado, parecen más una <strong>forma de ser</strong> que un trastorno: para hablar de trastorno tienen que causar sufrimiento o dificultades claras. Si eso cambia, consulta.</p>';
    else if (!clin.length) h = '<h2>Destaca la sensibilidad, y te está costando</h2><p>La alta sensibilidad no es un trastorno, pero el malestar que notas merece atención. Coméntalo con tu médico de familia, sobre todo si hay ansiedad, agotamiento o dolor de cabeza.</p>';
    else h = '<h2>Conviene que lo valore un profesional</h2><p>Hay áreas que destacan y te están afectando. Esto <strong>no significa que tengas un trastorno</strong>: indica por dónde empezar a mirar.</p>';
    if (alto.length) {
      h += '<h3>Lo que más destaca</h3><ul class="pr-areas">';
      alto.forEach(function (z) { h += '<li><strong>' + z.d[0] + '</strong>' + bar(z.s, 6) + '<span>' + z.d[3] + ' ' + (z.d[4] ? z.d[4] + ' · ' : '') + L(z.d[5], 'Leer el ' + z.d[5].replace('capitulo/', 'capítulo ')) + '</span></li>'; });
      h += '</ul>';
      var n = '';
      if (alto.some(function (z) { return z.d[6]; }) && x.inicio !== 0) n += '<li>El TDAH, el autismo y las dificultades de lectura o cálculo empiezan en la infancia. Has indicado que no te pasa desde entonces, así que hay que buscar primero <strong>otra explicación</strong>.</li>';
      if (x.ambitos === 1) n += '<li>Solo lo notas en un ámbito. Puede que el problema esté en esa <strong>situación</strong> más que en ti.</li>';
      if (x.otras === 1) n += '<li>Has señalado una circunstancia que puede explicarlo en parte. Repite el test cuando se estabilice, pero <strong>no esperes a pedir ayuda</strong> si lo estás pasando mal.</li>';
      if (alto.some(function (z) { return z.d[0] === 'Sueño'; }) && alto.length > 1) n += '<li>Duermes mal: mejorar el <strong>sueño</strong> puede aliviar varias de las otras áreas.</li>';
      if (alto.length >= 5) n += '<li>Destacan muchas áreas a la vez. Lo más habitual es que haya <strong>un malestar de fondo</strong>, no muchos trastornos.</li>';
      if (n) h += '<h3>Para interpretarlo</h3><ul>' + n + '</ul>';
    }
    h += '<details><summary>Ver las trece áreas</summary><ul class="pr-areas">' + a.map(function (z) { return '<li><strong>' + z.d[0] + '</strong>' + bar(z.s, 6, 4) + '</li>'; }).join('') + '</ul><p class="muted small">Cada área suma de 0 a 6 puntos y «destaca» desde 4. Este corte lo ha fijado la guía con criterio práctico; no procede de un estudio.</p></details>';
    return h;
  }

  function resultado(v, x) {
    var p;
    if (tipo === 'general') return general(v, x);
    if (tipo === 'tdah') {
      var c = nums(f.dataset.sombra); p = v.filter(function (z, i) { return z >= c[i]; }).length;
      return p >= 4 ? cab(p, 6, 4, 'Resultado positivo: tus síntomas pueden ser compatibles con un TDAH') + '<p>Merece la pena comentarlo con tu médico, sobre todo si te pasa <strong>desde antes de los 12 años</strong>, en varios ámbitos, y te causa problemas. Ten en cuenta que en la población general, de cada 100 positivos, solo unos 11 o 12 tendrían TDAH: dormir mal, la ansiedad y el estrés dan resultados parecidos.</p>'
        : cab(p, 6, 4, 'Resultado negativo: un TDAH es poco probable') + '<p>Has marcado menos de cuatro respuestas sombreadas. Si aun así las dificultades de atención te complican la vida, consúltalo: puede haber otra causa.</p>';
    }
    if (tipo === 'autismo') {
      var ac = nums(f.dataset.acuerdo); p = v.filter(function (z, i) { return ac.indexOf(i + 1) >= 0 ? z <= 1 : z >= 2; }).length;
      return p >= 6 ? cab(p, 10, 6, 'Por encima del punto de corte: conviene plantearse una evaluación') + '<p>Tienes bastantes rasgos que son frecuentes en el autismo. No es un diagnóstico: la ansiedad también puede subir la puntuación. Importa si te pasa <strong>desde la infancia</strong> y si te supone dificultades o un gran esfuerzo.</p>'
        : cab(p, 10, 6, 'Por debajo del punto de corte') + '<p>Tienes pocos de los rasgos que mide este cuestionario. <strong>No descarta el autismo</strong>, sobre todo si llevas toda la vida esforzándote por encajar. En ese caso, consulta igualmente.</p>';
    }
    if (tipo === 'sensibilidad') {
      // Media de 1 a 7. Percentiles 25 y 75 de la muestra española (Costa-López y cols., 2026, tabla 1).
      var m = function (ns) { return sum(ns.map(function (n) { return v[n - 1] + 1; })) / ns.length; };
      var es = function (n) { return n.toFixed(1).replace('.', ','); };
      var zona = function (n, a, b) { return n > b ? 'más que la mayoría' : n < a ? 'menos que la mayoría' : 'como la mayoría'; };
      var t = m([1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]);
      t = Math.round(t * 10) / 10;
      var q = t > 6.1 ? ['Sensibilidad alta', 'Puntúas por encima de tres de cada cuatro participantes del estudio español. Encaja con lo que se llama <strong>persona altamente sensible</strong>.']
        : t < 4.8 ? ['Sensibilidad baja', 'Puntúas por debajo de tres de cada cuatro participantes. Los estímulos te afectan menos que a la mayoría.']
        : ['Sensibilidad media', 'Estás en la zona central, donde queda la mitad de los participantes.'];
      var sub = [['Agobio con las prisas y las demandas', [4, 6, 8, 9, 12], 4.2, 5.8], ['Molestia con ruido y violencia', [2, 7, 11], 4.3, 6.7], ['Disfrute de lo sutil y lo bello', [1, 3, 5, 10], 5.5, 6.5]];
      return '<p class="pr-num"><strong>' + es(t) + '</strong> de 7</p>' + bar(t, 7) + '<h2>' + q[0] + '</h2><p>' + q[1] + '</p><h3>Por aspectos</h3><ul class="pr-areas">'
        + sub.map(function (d) { var n = Math.round(m(d[1]) * 10) / 10; return '<li><strong>' + d[0] + ': ' + es(n) + '</strong>' + bar(n, 7) + '<span>' + zona(n, d[2], d[3]).replace(/^./, function (c) { return c.toUpperCase(); }) + '.</span></li>'; }).join('')
        + '</ul><p><strong>No es un trastorno ni un diagnóstico.</strong> Si el ruido, el cansancio o las emociones te hacen sufrir o te limitan, consulta: puede haber ansiedad, migraña, TDAH o autismo, solos o junto a la sensibilidad. ' + L('pruebas/general', 'El test general') + ' ayuda a orientarse.</p>'
        + '<p class="muted small">Tramos calculados por la guía con los percentiles 25 (4,8) y 75 (6,1) del estudio. La muestra era pequeña y no representativa: 372 personas, el 76 % mujeres.</p>';
    }
    var es1 = function (n) { return n.toFixed(1).replace('.', ','); };
    var med = function (ns, inv) { return sum(ns.map(function (n) { var z = v[n - 1] + 1; return inv && inv.indexOf(n) >= 0 ? 6 - z : z; })) / ns.length; };
    if (tipo === 'personalidad') {
      // Inversos según el Mini-IPIP. Medias calculadas con el apéndice A de Martínez-Molina y Arias (2018), n = 518.
      var inv = [6, 7, 8, 9, 10, 15, 16, 17, 18, 19, 20];
      var R = [['Extraversión', [1, 6, 11, 16], 2.96, 'Te cargas de energía con la gente y la actividad.', 'Prefieres la calma y los grupos pequeños. No es timidez.'],
        ['Amabilidad', [2, 7, 12, 17], 3.98, 'Te importan los demás y tiendes a cooperar. Vigila que sepas decir que no.', 'Eres más directo y competitivo. Puede costarte ponerte en el lugar del otro.'],
        ['Responsabilidad', [3, 8, 13, 18], 3.18, 'Eres ordenado y constante. Cuida que no se convierta en rigidez.', 'Eres flexible y espontáneo. Las agendas y los recordatorios te ayudarán.'],
        ['Neuroticismo', [4, 9, 14, 19], 2.71, 'Las emociones te afectan con fuerza y tardan en calmarse. No es un trastorno; si te hace sufrir, se puede trabajar.', 'Mantienes la calma con facilidad y te recuperas pronto.'],
        ['Apertura', [5, 10, 15, 20], 3.86, 'Te atraen las ideas, el arte y lo nuevo.', 'Prefieres lo práctico y lo conocido.']];
      return '<h2>Tu perfil</h2><ul class="pr-areas">' + R.map(function (r) {
        var n = med(r[1], inv), d = n - r[2], z = d >= 0.75 ? 'Más alto que la media. ' + r[3] : d <= -0.75 ? 'Más bajo que la media. ' + r[4] : 'Cerca de la media.';
        return '<li><strong>' + r[0] + ': ' + es1(n) + ' de 5</strong>' + bar(n, 5, r[2]) + '<span>' + z + '</span></li>';
      }).join('') + '</ul><p><strong>No hay perfiles buenos ni malos,</strong> y los rasgos cambian con el tiempo. ' + L('capitulo/53', 'Qué significa cada uno') + '.</p><p class="muted small">La marca indica la media del estudio (518 jóvenes hispanohablantes de Chile, de 18 a 34 años), que puede no representarte. «Más alto» o «más bajo» significa a 0,75 puntos o más de esa media; es un criterio de la guía.</p>';
    }
    if (tipo === 'autoestima') {
      p = v.reduce(function (a, z, i) { return a + ([2, 5, 8, 9, 10].indexOf(i + 1) >= 0 ? 4 - z : z + 1); }, 0);
      return '<p class="pr-num"><strong>' + p + '</strong> de 40</p>' + bar(p, 40) + (p < 25 ? '<h2>Autoestima baja</h2><p>Has marcado más valoraciones negativas que positivas sobre ti. Puede ser una época o acompañar a una depresión: prueba el ' + L('pruebas/animo', 'PHQ-9') + ' y consulta si dura o te limita.</p>'
        : p < 33 ? '<h2>Autoestima media</h2><p>Predomina una valoración positiva, con dudas. Es lo más habitual.</p>' : '<h2>Autoestima alta</h2><p>Tienes una valoración claramente positiva de ti.</p>')
        + '<p>' + L('capitulo/54', 'Qué ayuda a mejorarla') + '.</p><p class="muted small">La escala va de 10 a 40 y no tiene cortes oficiales. Estos tramos son orientativos y los ha fijado la guía: 25 es el punto medio.</p>';
    }
    if (tipo === 'alexitimia') {
      p = sum(v) + 24;
      var S = [['Reconocer lo que sientes', [2, 5, 8, 11, 14, 17, 20, 23], 2.98, 1.33], ['Ponerlo en palabras', [1, 4, 7, 10, 13, 16, 19, 22], 3.21, 1.37], ['Prestar atención a las emociones', [3, 6, 9, 12, 15, 18, 21, 24], 2.74, 1.47]];
      return '<p class="pr-num"><strong>' + p + '</strong> de 168</p>' + bar(p, 168) + (p > 100 ? '<h2>Te cuesta más que a la mayoría</h2><p>Reconocer o expresar emociones te resulta bastante más difícil que a las personas del estudio. No es frialdad ni un trastorno, y se puede entrenar. Merece consulta si afecta a tus relaciones o se suma a tristeza, ansiedad o síntomas físicos.</p>'
        : p < 42 ? '<h2>Te cuesta menos que a la mayoría</h2><p>Identificas y expresas tus emociones con facilidad.</p>' : '<h2>Dentro de lo habitual</h2><p>Estás en la zona en la que queda la mayoría de los participantes.</p>')
        + '<h3>Dificultad por aspectos</h3><ul class="pr-areas">' + S.map(function (r) { var n = med(r[1]); return '<li><strong>' + r[0] + ': ' + es1(n) + ' de 7</strong>' + bar(n, 7) + '<span>' + (n > r[2] + r[3] ? 'Más dificultad que la mayoría.' : n < r[2] - r[3] ? 'Menos dificultad que la mayoría.' : 'Como la mayoría.') + '</span></li>'; }).join('') + '</ul><p>' + L('capitulo/54', 'Cómo se entrena') + '.</p><p class="muted small">Comparación con 370 adultos hispanohablantes de Chile (media 71, desviación típica 30), porque el estudio español no publica las medias. Más dificultad que la mayoría: por encima de una desviación típica.</p>';
    }
    if (tipo === 'trauma') {
      if (v[0] === 0) return '<h2>No has vivido un hecho de este tipo</h2><p>La prueba solo sirve para quien ha pasado por una experiencia traumática. Si te encuentras mal por otro motivo, prueba el ' + L('pruebas/general', 'test general') + '.</p>';
      p = sum(v) - 1;
      return cab(p, 5, 4, p >= 4 ? 'Resultado positivo: conviene una evaluación' : p === 3 ? 'En el límite: conviene consultarlo' : 'Por debajo del punto de corte') + (p >= 3 ? '<p>Tus respuestas son compatibles con un <strong>estrés postraumático</strong>. No es un diagnóstico, pero sí un buen motivo para pedir ayuda: tiene tratamientos eficaces, aunque hayan pasado años.' + (p === 3 ? ' En mujeres, el corte de 4 deja sin detectar muchos casos, por lo que 3 ya merece atención.' : '') + '</p>' : '<p>Un estrés postraumático es menos probable. Si lo que viviste te sigue haciendo sufrir, consulta igualmente.</p>')
        + '<p>Si sufres violencia ahora: <a href="tel:016">016</a>, o <a href="tel:112">112</a> en una emergencia.</p>';
    }
    if (tipo === 'alcohol') {
      p = sum(v);
      var t = p >= 20 ? 'Posible dependencia' : p >= 16 ? 'Consumo perjudicial' : p >= 8 ? 'Consumo de riesgo' : p >= 6 ? 'En el límite: de riesgo si eres mujer' : 'Consumo de bajo riesgo';
      return cab(p, 40, 8, t) + (p >= 20 ? '<p>Conviene que te vea pronto un profesional: tu médico de familia o una unidad de conductas adictivas. Tiene tratamiento, y es confidencial.</p>' : p >= 16 ? '<p>El alcohol probablemente ya te está haciendo daño. Pide ayuda a tu médico para reducirlo o dejarlo.</p>' : p >= 8 ? '<p>Reducir ahora evita problemas después. Una conversación breve con tu médico o enfermera ayuda.</p>' : p >= 6 ? '<p>En mujeres, un estudio español encontró que 6 puntos ya identifican un consumo de riesgo. Es buen momento para reducir.</p>' : '<p>Aun así, cuanto menos, mejor: no hay una cantidad totalmente segura. En el embarazo, nada.</p>')
        + (p >= 20 || v[5] > 0 ? '<div class="box box-alerta"><p><strong>No dejes de beber de golpe por tu cuenta.</strong> Si tu cuerpo depende del alcohol, parar de forma brusca puede causar convulsiones y poner en peligro tu vida. Hazlo con ayuda médica. Con temblores intensos, confusión o convulsiones, llama al <a href="tel:112">112</a>.</p></div>' : '')
        + '<p class="muted small">Tramos de la OMS: 0-7 bajo riesgo, 8-15 de riesgo, 16-19 perjudicial, 20-40 posible dependencia.</p>';
    }
    if (tipo === 'cuerpo') {
      p = sum(v.map(function (z) { return z === 9 ? 0 : z; }));
      return cab(p, 30, 10, 'Molestias físicas ' + (p >= 15 ? 'altas' : p >= 10 ? 'medias' : p >= 5 ? 'leves' : 'mínimas')) + (p >= 10 ? '<p>Conviene que lo revise tu médico. La puntuación <strong>no dice la causa</strong>: puede ser una enfermedad física, ansiedad, depresión o varias cosas a la vez.</p>' : '<p>Son molestias frecuentes en la población. Consulta si alguna es nueva, empeora o te preocupa.</p>')
        + (v[5] > 0 || v[7] > 0 || v[9] > 0 ? '<div class="box box-alerta"><p><strong>Has marcado dolor en el pecho, desmayos o falta de aire.</strong> Coméntalo con tu médico aunque la puntuación sea baja. Si lo tienes ahora mismo y es intenso o repentino, llama al <a href="tel:112">112</a>.</p></div>' : '')
        + '<p class="muted small">Tramos: 0-4 mínimas, 5-9 leves, 10-14 medias, 15-30 altas.</p>';
    }
    if (tipo === 'bienestar') {
      p = sum(v) * 4;
      return cab(p, 100, 50, p <= 50 ? 'Bienestar bajo' : 'Bienestar aceptable o bueno') + (p <= 50 ? '<p>Conviene mirar si hay una depresión: haz el ' + L('pruebas/animo', 'PHQ-9') + ' y coméntalo con tu médico, sobre todo si dura más de dos semanas.</p>' : '<p>Puedes repetirla cada mes para ver cómo evolucionas.</p>') + '<p class="muted small">Va de 0 a 100; más es mejor. Un cambio de 10 puntos o más se considera relevante.</p>';
    }
    if (tipo === 'juego') {
      p = sum(v);
      return cab(p, 27, 8, p >= 8 ? 'Juego problemático' : p >= 3 ? 'Riesgo moderado' : p >= 1 ? 'Riesgo bajo' : 'Sin problemas con el juego')
        + (p >= 8 ? '<p>El juego te está causando daño. No es falta de voluntad: es una adicción conocida y <strong>tiene tratamiento</strong>, público y confidencial. Habla con tu médico o con una unidad de conductas adictivas.</p>' : p >= 3 ? '<p>Ya hay consecuencias. Es buen momento para parar o poner límites, y para comentarlo con tu médico.</p>' : p >= 1 ? '<p>Hay alguna señal. Pon límites de dinero y de tiempo antes de empezar, y no intentes recuperar lo perdido.</p>' : '<p>No has señalado ninguna consecuencia en el último año.</p>')
        + (p >= 3 ? '<ul><li>Puedes <strong>prohibirte el acceso</strong> a las webs y salas de juego: es un trámite gratuito.</li><li>Deja que alguien de confianza controle por un tiempo las cuentas y las tarjetas.</li><li>Las deudas agobian mucho y tienen salida. Si piensas en morir, llama ahora al <a href="tel:024">024</a>.</li></ul>' : '') + '<p>' + L('capitulo/60', 'Más sobre el juego') + '.</p>'
        + '<p class="muted small">Tramos: 0 sin problemas, 1-2 riesgo bajo, 3-7 riesgo moderado, 8 o más juego problemático.</p>';
    }
    if (tipo === 'tabaco') {
      p = sum(v);
      return '<p class="pr-num"><strong>' + p + '</strong> de 10</p>' + bar(p, 10) + '<h2>Dependencia ' + (p >= 7 ? 'alta' : p >= 4 ? 'media' : 'baja') + '</h2>'
        + (p >= 4 ? '<p>Tu cuerpo está acostumbrado a la nicotina, así que dejarlo «a pelo» cuesta más. La <strong>medicación y el apoyo profesional</strong> aumentan mucho las posibilidades de conseguirlo. Pídelos en tu centro de salud.</p>' : '<p>La dependencia física es baja. Pesan más el hábito y las situaciones: identifica cuándo fumas y prepara una alternativa. La ayuda profesional también te sirve.</p>')
        + '<p><strong>Una dependencia baja no significa poco daño:</strong> ningún consumo de tabaco es seguro. Si ya lo has intentado, cada intento acerca al definitivo.</p><p class="muted small">Tramos: 0-3 baja, 4-6 media, 7-10 alta.</p>';
    }
    if (tipo === 'movil') {
      p = sum(v) + 10;
      return cab(p, 60, 32, p >= 32 ? 'Uso probablemente excesivo' : 'Por debajo del punto de corte')
        + (p >= 32 ? '<p>El móvil puede estar quitándote sueño, concentración o tiempo con otras personas. Empieza por algo sencillo: fuera del dormitorio, notificaciones apagadas y un rato fijo al día sin él. Fíjate también en <strong>qué tapa</strong>: aburrimiento, soledad, ansiedad o tristeza.</p>' : '<p>No parece que tu uso sea problemático. Lo que cuenta es qué desplaza: sueño, estudio, trabajo, amigos.</p>')
        + '<p>' + L('capitulo/49', 'Cómo recuperar la concentración') + '.</p><p class="muted small">Va de 10 a 60. El corte de 32 es el de la adaptación española. Los propios investigadores advierten de que estas escalas exageran: en su estudio, el 23 % de los jóvenes quedaba por encima, y eso no significa que tengan una adicción.</p>';
    }
    if (tipo === 'desgaste') {
      var pt = v.map(function (z, i) { return (i === 12 ? 4 - z : z) * 25; }), pe = Math.round(sum(pt.slice(0, 6)) / 6), tr = Math.round(sum(pt.slice(6)) / 7);
      return '<h2>' + (tr >= 50 ? 'Desgaste alto por el trabajo' : pe >= 50 ? 'Agotamiento alto, no solo por el trabajo' : 'Sin desgaste alto') + '</h2><ul class="pr-areas"><li><strong>Agotamiento general: ' + pe + ' de 100</strong>' + bar(pe, 100, 50) + '</li><li><strong>Agotamiento por el trabajo: ' + tr + ' de 100</strong>' + bar(tr, 100, 50) + '</li></ul>'
        + (tr >= 50 ? '<p>El trabajo te está agotando. Cuidarte ayuda, pero lo que más cambia las cosas es <strong>modificar las condiciones</strong>: carga, horarios, apoyo. Coméntalo con tu médico y con prevención de riesgos laborales.</p>' : pe >= 50 ? '<p>Estás agotado, y el trabajo no parece la causa principal. Puede deberse a dormir mal, a cuidar de alguien, a una depresión o a una enfermedad física, como anemia o tiroides. <strong>Consulta con tu médico.</strong></p>' : '<p>Tu nivel de agotamiento no es alto. Repite la prueba si cambia tu situación.</p>')
        + (tr >= 50 || pe >= 50 ? '<p>Si además has perdido el interés por casi todo, haz el ' + L('pruebas/animo', 'PHQ-9') + ': puede haber una depresión.</p>' : '') + '<p>' + L('capitulo/71', 'Qué ayuda') + '.</p><p class="muted small">Cada escala va de 0 a 100. El corte de 50 es el más usado en investigación, no un límite clínico oficial.</p>';
    }
    p = sum(v);
    if (tipo === 'ansiedad') {
      var g = p >= 15 ? 'grave' : p >= 10 ? 'moderada' : p >= 5 ? 'leve' : 'mínima';
      return cab(p, 21, 10, 'Ansiedad ' + g) + (p >= 10 ? '<p>Desde 10 puntos conviene que lo valore un profesional. La ansiedad responde bien al tratamiento.</p>' : p >= 5 ? '<p>Hay síntomas, por debajo del nivel en el que suele recomendarse una evaluación. Repite la prueba en dos o tres semanas y consulta si sigue igual o te limita.</p>' : '<p>Está dentro de lo habitual.</p>') + '<p class="muted small">Tramos: 0-4 mínima, 5-9 leve, 10-14 moderada, 15-21 grave.</p>';
    }
    var d = p >= 20 ? 'graves' : p >= 15 ? 'moderadamente graves' : p >= 10 ? 'moderados' : p >= 5 ? 'leves' : 'mínimos';
    return cab(p, 27, 10, 'Síntomas depresivos ' + d) + (v[8] > 0 ? '<p><strong>Sea cual sea la puntuación, lo que has marcado en la última pregunta es motivo para pedir ayuda hoy.</strong> Llama al <a href="tel:024">024</a> o al <a href="tel:112">112</a> si hay peligro.</p>' : '')
      + (p >= 15 ? '<p>Pide cita con tu médico cuanto antes. La depresión tiene tratamientos eficaces.</p>' : p >= 10 ? '<p>Desde 10 puntos conviene que lo valore un profesional. La depresión tiene tratamientos eficaces.</p>' : p >= 5 ? '<p>Hay síntomas leves. Repite la prueba en dos semanas y consulta si sigue igual o empeora.</p>' : v[8] > 0 ? '' : '<p>Está dentro de lo habitual.</p>')
      + '<p class="muted small">Tramos: 0-4 mínimos, 5-9 leves, 10-14 moderados, 15-19 moderadamente graves, 20-27 graves.</p>';
  }

  f.addEventListener('change', function (e) {
    var q = e.target.closest('.pr-q'); if (q) q.classList.remove('falta');
    if (tipo === 'trauma') [].slice.call(f.querySelectorAll('.pr-q')).forEach(function (q, i) { if (i) q.hidden = val('q0') === 0; });
    if (!res.hidden) { res.hidden = acc.hidden = true; }
    var r = document.getElementById('pr-riesgo'); if (r) r.hidden = !(val('q8') > 0);
  });
  f.addEventListener('submit', function (e) {
    e.preventDefault();
    var qs = [].slice.call(f.querySelectorAll('.pr-q'));
    if (tipo === 'trauma' && val('q0') === 0) qs = qs.slice(0, 1);
    var sin = qs.filter(function (q) { return !q.querySelector('input:checked'); });
    qs.forEach(function (q) { q.classList.toggle('falta', sin.indexOf(q) >= 0); });
    if (sin.length) {
      falta.textContent = sin.length === 1 ? 'Falta una pregunta por contestar.' : 'Faltan ' + sin.length + ' preguntas por contestar.';
      sin[0].scrollIntoView({ block: 'center' }); sin[0].querySelector('input').focus({ preventScroll: true }); return;
    }
    falta.textContent = '';
    var v = [], x = {};
    qs.forEach(function (q) { var n = q.querySelector('input').name; if (/^q\d+$/.test(n)) v.push(val(n)); else x[n] = val(n); });
    res.innerHTML = '<p class="pr-fecha">Resultado orientativo, ' + new Date().toLocaleDateString('es-ES', { day: 'numeric', month: 'long', year: 'numeric' }) + '</p>' + resultado(v, x);
    res.hidden = acc.hidden = false; res.focus({ preventScroll: true }); res.scrollIntoView({ block: 'start' });
  });
  document.getElementById('pr-print').addEventListener('click', function () { window.print(); });
  document.getElementById('pr-otra').addEventListener('click', function () { f.reset(); res.innerHTML = ''; res.hidden = acc.hidden = true; var r = document.getElementById('pr-riesgo'); if (r) r.hidden = true; [].slice.call(f.querySelectorAll('.pr-q')).forEach(function (q) { q.hidden = false; }); f.scrollIntoView(); });
})();
