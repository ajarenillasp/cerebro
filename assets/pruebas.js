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
    return '<div class="pr-bar" role="img" aria-label="' + p + ' de ' + max + '"><i style="width:' + (100 * p / max) + '%"></i>' + (corte ? '<b style="left:' + (100 * corte / max) + '%"></b>' : '') + '</div>';
  }
  function cab(p, max, corte, t) {
    return '<p class="pr-num"><strong>' + p + '</strong> de ' + max + '</p>' + bar(p, max, corte) + (corte ? '<p class="muted small">La marca indica el punto de corte: ' + corte + '.</p>' : '') + '<h2>' + t + '</h2>';
  }

  var AREAS = [
    ['Atención e impulsividad', 0, 10, 'Compatible con un <strong>TDAH</strong>, pero también con dormir mal, ansiedad o exceso de tareas.', L('pruebas/tdah', 'Haz la prueba ASRS'), 'capitulo/43', 1],
    ['Relación social, rutinas e intereses', 4, 14, 'Puede apuntar a <strong>rasgos autistas</strong>, o a timidez o ansiedad social.', L('pruebas/autismo', 'Haz la prueba AQ-10'), 'capitulo/44', 1],
    ['Sensibilidad', 2, 12, 'Encaja con la <strong>alta sensibilidad</strong>, que es un rasgo y no un trastorno. Si la molestia aparece con el dolor de cabeza, piensa en la migraña.', L('pruebas/sensibilidad', 'Haz la prueba HSCS-A'), 'capitulo/42', 0],
    ['Ansiedad', 1, 11, 'Compatible con un problema de <strong>ansiedad</strong>.', L('pruebas/ansiedad', 'Haz la prueba GAD-7'), 'capitulo/40', 0],
    ['Estado de ánimo', 3, 13, 'Compatible con una <strong>depresión</strong> o con una mala racha.', L('pruebas/animo', 'Haz la prueba PHQ-9'), 'capitulo/40', 0],
    ['Obsesiones y rituales', 6, 16, 'Conviene valorar un <strong>trastorno obsesivo-compulsivo</strong> si te ocupa cerca de una hora al día o te angustia.', '', 'capitulo/45', 0],
    ['Lectura y números', 7, 17, 'Si viene de la infancia, puede ser <strong>dislexia</strong> o <strong>discalculia</strong>.', '', 'capitulo/41', 1],
    ['Huella de una experiencia grave', 8, 18, 'Conviene valorar un <strong>estrés postraumático</strong>. Tiene tratamientos eficaces.', '', 'capitulo/15', 0],
    ['Rachas de energía muy alta', 9, 19, 'Consúltalo aunque en esas rachas te sientas bien: hay que descartar un <strong>trastorno bipolar</strong>.', '', 'capitulo/40', 0],
    ['Sueño', 5, 15, 'Dormir mal imita o empeora casi todo lo demás. Si roncas y tienes sueño de día, pregunta por la <strong>apnea</strong>.', '', 'capitulo/31', 0]
  ];

  function general(v, x) {
    var a = AREAS.map(function (d) { return { d: d, s: v[d[1]] + v[d[2]] }; }).sort(function (p, q) { return q.s - p.s; });
    var alto = a.filter(function (z) { return z.s >= 4; }), clin = alto.filter(function (z) { return z.d[0] !== 'Sensibilidad'; });
    var sufre = x.impacto >= 2, h;
    // Estas áreas merecen consulta aunque la persona no se note limitada.
    var aviso = alto.some(function (z) { return z.d[0] === 'Rachas de energía muy alta' || z.d[0] === 'Estado de ánimo'; });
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
    h += '<details><summary>Ver las diez áreas</summary><ul class="pr-areas">' + a.map(function (z) { return '<li><strong>' + z.d[0] + '</strong>' + bar(z.s, 6, 4) + '</li>'; }).join('') + '</ul><p class="muted small">Cada área suma de 0 a 6 puntos y «destaca» desde 4. Este corte lo ha fijado la guía con criterio práctico; no procede de un estudio.</p></details>';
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
    if (!res.hidden) { res.hidden = acc.hidden = true; }
    var r = document.getElementById('pr-riesgo'); if (r) r.hidden = !(val('q8') > 0);
  });
  f.addEventListener('submit', function (e) {
    e.preventDefault();
    var qs = [].slice.call(f.querySelectorAll('.pr-q')), sin = qs.filter(function (q) { return !q.querySelector('input:checked'); });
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
  document.getElementById('pr-otra').addEventListener('click', function () { f.reset(); res.innerHTML = ''; res.hidden = acc.hidden = true; var r = document.getElementById('pr-riesgo'); if (r) r.hidden = true; f.scrollIntoView(); });
})();
