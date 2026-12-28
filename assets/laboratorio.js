// Laboratorio y hoja para la consulta. Todo ocurre en el navegador; no se guarda ni se envía nada.
(function () {
  var $ = function (i) { return document.getElementById(i); };
  var linea = $('lab-ver-linea');
  if (linea) linea.addEventListener('click', function () {
    var on = $('lab-linea').getAttribute('visibility') === 'hidden';
    $('lab-linea').setAttribute('visibility', on ? 'visible' : 'hidden');
    // Con la línea, el círculo pasa a ser un hueco: es lo que el cerebro rellena.
    $('lab-punto').setAttribute('fill', on ? 'var(--paper)' : '#3E6FA8');
    linea.textContent = on ? 'Quitar la línea' : 'Poner la línea'; linea.setAttribute('aria-pressed', on);
  });

  var hoja = $('consulta');
  if (hoja) {
    var campos = [].slice.call(hoja.querySelectorAll('.hoja-c'));
    var pasar = function () { campos.forEach(function (c) { var v = c.querySelector('textarea').value.trim(); c.querySelector('.hoja-p').textContent = v; c.classList.toggle('vacio', !v); }); };
    window.addEventListener('beforeprint', pasar);
    $('c-print').addEventListener('click', function () { pasar(); window.print(); });
    $('c-copy').addEventListener('click', function () {
      var t = campos.map(function (c) { var v = c.querySelector('textarea').value.trim(); return v ? c.querySelector('label').textContent + '\n' + v : ''; }).filter(Boolean).join('\n\n');
      if (!t) { $('c-aviso').textContent = 'Todavía no has escrito nada.'; return; }
      if (!navigator.clipboard) { $('c-aviso').textContent = 'Tu navegador no permite copiar. Usa el botón de imprimir.'; return; }
      navigator.clipboard.writeText(t).then(function () { $('c-aviso').textContent = 'Texto copiado.'; }, function () { $('c-aviso').textContent = 'No se ha podido copiar. Usa el botón de imprimir.'; });
    });
    $('c-borrar').addEventListener('click', function () { hoja.reset(); pasar(); $('c-aviso').textContent = 'Hoja borrada.'; });
    return;
  }

  var lab = $('lab'), res = $('lab-res'); if (!lab) return;
  var now = function () { return performance.now(); };
  var rnd = function (n) { return Math.floor(Math.random() * n); };
  var media = function (a) { return a.length ? a.reduce(function (x, y) { return x + y; }, 0) / a.length : 0; };
  var mediana = function (a) { var b = a.slice().sort(function (x, y) { return x - y; }), m = b.length >> 1; return b.length % 2 ? b[m] : (b[m - 1] + b[m]) / 2; };
  var baraja = function (a) { for (var i = a.length - 1; i > 0; i--) { var j = rnd(i + 1), t = a[i]; a[i] = a[j]; a[j] = t; } return a; };
  var ms = function (n) { return Math.round(n) + ' milésimas'; };
  function fin(h) {
    res.innerHTML = h + '<p><button class="btn" type="button" id="lab-otra">Repetir</button></p>'; res.hidden = false; res.focus({ preventScroll: true }); res.scrollIntoView({ block: 'nearest' });
    $('lab-otra').addEventListener('click', function () { res.hidden = true; inicio(); lab.scrollIntoView({ block: 'center' }); });
  }
  function boton(t, f) { lab.innerHTML = '<button class="btn btn-ai lab-go" type="button">' + t + '</button>'; lab.firstChild.addEventListener('click', f); }
  // Panel grande: responde al tocar, sin esperar al clic, y también con espacio o Intro.
  function panel(f) {
    lab.innerHTML = '<div class="lab-panel" role="button" tabindex="0"></div>'; var p = lab.firstChild;
    p.addEventListener('pointerdown', function (e) { e.preventDefault(); f(); });
    p.addEventListener('keydown', function (e) { if ((e.key === ' ' || e.key === 'Enter') && !e.repeat) { e.preventDefault(); f(); } });
    p.focus({ preventScroll: true }); return p;
  }

  var J = {
    reaccion: function () {
      var t = [], est = 'listo', ini, tm, p = panel(function () {
        if (est === 'listo') { est = 'espera'; p.className = 'lab-panel espera'; p.textContent = 'Espera…'; tm = setTimeout(function () { p.className = 'lab-panel ya'; p.textContent = '¡Ahora!'; requestAnimationFrame(function () { ini = now(); est = 'ya'; }); }, 1500 + rnd(2500)); }
        else if (est === 'espera') { clearTimeout(tm); est = 'listo'; p.className = 'lab-panel'; p.textContent = 'Te has adelantado. Pulsa para repetir'; }
        else if (est === 'ya') {
          t.push(now() - ini); est = 'listo'; p.className = 'lab-panel';
          if (t.length < 5) p.textContent = ms(t[t.length - 1]) + '. Pulsa para el siguiente (' + t.length + ' de 5)';
          else { lab.innerHTML = ''; fin('<h2>' + ms(mediana(t)) + '</h2><p>Es tu valor central de cinco intentos: ' + t.map(function (x) { return Math.round(x); }).join(', ') + '. El más rápido, ' + ms(Math.min.apply(null, t)) + '.</p>'); }
        }
      }); p.textContent = 'Pulsa para empezar';
    },
    stroop: function () { boton('Empezar', function () {
      var C = [['ROJO', '#C22F2F'], ['AZUL', '#2B62C4'], ['VERDE', '#2C8A45'], ['MORADO', '#8A3FB0']], q = [], n = 0, err = 0, T = { s: [], n: [] }, ini;
      for (var i = 0; i < 20; i++) { var c = i % 4, w = c; if (i >= 10) w = (c + 1 + rnd(3)) % 4; q.push([w, c]); }
      baraja(q);
      lab.innerHTML = '<p class="lab-pal" aria-live="assertive"></p><div class="lab-col">' + C.map(function (c, i) { return '<button type="button" data-c="' + i + '"><i style="background:' + c[1] + '"></i>' + c[0].toLowerCase() + '</button>'; }).join('') + '</div><p class="muted small lab-n"></p>';
      var pal = lab.querySelector('.lab-pal'), cnt = lab.querySelector('.lab-n');
      function sig() { pal.textContent = C[q[n][0]][0]; pal.style.color = C[q[n][1]][1]; cnt.textContent = (n + 1) + ' de 20'; ini = now(); }
      lab.querySelector('.lab-col').addEventListener('click', function (e) {
        var b = e.target.closest('button'); if (!b) return;
        if (+b.dataset.c === q[n][1]) T[q[n][0] === q[n][1] ? 's' : 'n'].push(now() - ini); else err++;
        if (++n < 20) return sig();
        lab.innerHTML = '';
        if (T.s.length < 4 || T.n.length < 4) return fin('<h2>Demasiados fallos para comparar</h2><p>Recuerda: cuenta el color de la tinta, no la palabra.</p>');
        var a = mediana(T.s), z = mediana(T.n), d = z - a;
        fin('<h2>' + (d > 0 ? ms(d) + ' más lento con las palabras engañosas' : 'Esta vez no has tenido efecto Stroop') + '</h2><p>Cuando palabra y tinta coincidían: ' + ms(a) + '. Cuando no: ' + ms(z) + '. Fallos: ' + err + ' de 20.</p>' + (d > 0 ? '' : '<p>Con solo veinte palabras puede pasar por azar. Repítelo.</p>'));
      }); sig();
    }); },
    memoria: function () { boton('Empezar', function () {
      var L = 3, fallos = 0, mejor = 0;
      function ronda() {
        var s = []; while (s.length < L) { var d = rnd(10); if (d !== s[s.length - 1]) s.push(d); }
        lab.innerHTML = '<p class="lab-num" aria-live="assertive"></p><p class="muted small">' + L + ' cifras</p>'; var o = lab.firstChild, i = 0;
        (function paso() { if (i < s.length) { o.textContent = s[i++]; setTimeout(function () { o.textContent = ''; setTimeout(paso, 200); }, 800); } else pedir(s); })();
      }
      function pedir(s) {
        var r = [];
        lab.innerHTML = '<p class="lab-num" aria-live="polite">&nbsp;</p><div class="lab-tec">' + [1, 2, 3, 4, 5, 6, 7, 8, 9, 'Borrar', 0].map(function (k) { return '<button type="button" data-k="' + k + '">' + k + '</button>'; }).join('') + '</div>';
        lab.querySelector('.lab-tec').addEventListener('click', function (e) {
          var b = e.target.closest('button'); if (!b || r.length === s.length) return;
          if (b.dataset.k === 'Borrar') r.pop(); else r.push(+b.dataset.k);
          lab.firstChild.textContent = r.join(' ') || '\u00a0';
          if (r.length < s.length) return;
          var ok = r.join('') === s.join('');
          if (ok) { mejor = L; L++; fallos = 0; } else fallos++;
          if (fallos === 2 || L > 14) { lab.innerHTML = ''; return fin('<h2>' + (mejor ? mejor + ' cifras' : 'Menos de tres cifras esta vez') + '</h2><p>' + (mejor >= 9 ? 'Es una marca alta. Seguramente has agrupado los números sin darte cuenta.' : mejor >= 5 ? 'Es lo habitual: la mayoría de la gente queda entre cinco y ocho.' : 'Puede ser cansancio, prisa o distracción. Prueba otra vez en un sitio tranquilo.') + '</p><p><strong>Truco:</strong> agrupa las cifras de dos en dos o de tres en tres, como un teléfono.</p>'); }
          setTimeout(function () { boton((ok ? 'Bien. Siguiente: ' : 'No era: ' + s.join(' ') + '. Otro intento con ') + L + ' cifras', ronda); }, 250);
        });
      }
      ronda();
    }); },
    freno: function () { boton('Empezar', function () {
      var q = [], n = -1, dado, ini, ta = [], falsas = 0, omit = 0, i;
      for (i = 0; i < 40; i++) q.push(i < 10 ? 0 : 1); do baraja(q); while (!q[0] || !q[1] || !q[2]);
      var p = panel(function () { if (n < 0 || dado || n >= 40) return; dado = true; if (q[n]) ta.push(now() - ini); else { falsas++; p.classList.add('mal'); } });
      function sig() {
        if (n >= 0 && q[n] && !dado) omit++;
        p.className = 'lab-panel fig'; p.innerHTML = '';
        if (++n >= 40) { lab.innerHTML = ''; return fin('<h2>Has frenado ' + (10 - falsas) + ' de 10 veces</h2><p>' + (falsas <= 2 ? 'Buen freno.' : falsas <= 6 ? 'Te has colado algunas veces. Es lo habitual cuando el dedo coge ritmo.' : 'El dedo iba por delante. Prueba a ir un poco más despacio.') + ' Respondiste a los círculos en ' + ms(ta.length ? mediana(ta) : 0) + (omit ? ' y se te pasaron ' + omit : '') + '.</p>'); }
        setTimeout(function () { p.innerHTML = '<i class="' + (q[n] ? 'cir' : 'cua') + '"></i>'; dado = false; ini = now(); setTimeout(function () { p.innerHTML = ''; setTimeout(sig, 550); }, 450); }, 150);
      }
      dado = true; p.textContent = 'Prepárate…'; setTimeout(sig, 1200);
    }); },
    busqueda: function () { boton('Empezar', function () {
      var q = [], n = 0, T = { c8: [], c32: [], t8: [], t32: [] }, ini;
      ['c', 't'].forEach(function (k) { baraja([8, 32, 8, 32, 8, 32]).forEach(function (z) { q.push([k, z]); }); });
      function sig() {
        if (n >= q.length) { lab.innerHTML = ''; var m = function (k) { return media(T[k]) / 1000; }, f = function (x) { return x.toFixed(1).replace('.', ',') + ' s'; };
          return fin('<h2>Así ha buscado tu atención</h2><div class="lab-tabla"><table><thead><tr><th></th><th>8 figuras</th><th>32 figuras</th></tr></thead><tbody><tr><th>Color distinto</th><td>' + f(m('c8')) + '</td><td>' + f(m('c32')) + '</td></tr><tr><th>T entre las L</th><td>' + f(m('t8')) + '</td><td>' + f(m('t32')) + '</td></tr></tbody></table></div><p>' + (m('t32') - m('t8') > m('c32') - m('c8') ? 'Al añadir figuras, la T se ha hecho más difícil y el color apenas ha cambiado. Es el resultado clásico.' : 'Esta vez no se ve el resultado clásico. Con tan pocos paneles puede pasar por azar.') + '</p>'); }
        var k = q[n][0], z = q[n][1], pos = baraja(Array.apply(null, { length: 48 }).map(function (_, i) { return i; })).slice(0, z), g = '';
        for (var i = 0; i < 48; i++) { var o = pos.indexOf(i); g += o < 0 ? '<span></span>' : '<button type="button" tabindex="-1" aria-label="figura" ' + (o === 0 ? 'data-si="1" ' : '') + 'style="transform:rotate(' + rnd(4) * 90 + 'deg)' + (k === 'c' && o === 0 ? ';color:#E07B1A' : '') + '">' + (k === 't' && o === 0 ? 'T' : 'L') + '</button>'; }
        lab.innerHTML = '<p class="lab-ord">' + (k === 'c' ? 'Pulsa la figura naranja' : 'Pulsa la T') + ' <span class="muted small">' + (n + 1) + ' de 12</span></p><div class="lab-rej">' + g + '</div>'; ini = now();
        lab.querySelector('.lab-rej').addEventListener('click', function (e) { var b = e.target.closest('button'); if (!b) return; if (!b.dataset.si) { b.style.opacity = .3; return; } T[k + z].push(now() - ini); n++; sig(); });
      } sig();
    }); }
  };
  function inicio() { J[lab.dataset.lab](); }
  inicio();
})();
