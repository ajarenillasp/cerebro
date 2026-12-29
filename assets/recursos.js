// Filtro de preguntas y cifras, y calculadora de valor predictivo.
(function () {
  var $ = function (i) { return document.getElementById(i); };
  var norm = function (s) { return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''); };
  document.querySelectorAll('.pq-filtro').forEach(function (e) { e.hidden = false; });
  var q = $('pq-q');
  if (q) {
    var ds = [].slice.call(document.querySelectorAll('.pq')), bs = [].slice.call(document.querySelectorAll('.pq-filtro button')), niv = '';
    ds.forEach(function (d) { d._t = norm(d.textContent); });
    var f = function () {
      var w = norm(q.value).split(/\s+/).filter(Boolean), n = 0;
      ds.forEach(function (d) { var ok = (!niv || d.dataset.n === niv) && w.every(function (x) { return d._t.indexOf(x) >= 0; }); d.hidden = !ok; if (ok) n++; });
      document.querySelectorAll('.pq-g').forEach(function (g) { g.hidden = !g.querySelector('.pq:not([hidden])'); });
      $('pq-n').textContent = n + (n === 1 ? ' pregunta' : ' preguntas'); $('pq-0').hidden = n > 0;
    };
    q.addEventListener('input', f);
    bs.forEach(function (b) { b.addEventListener('click', function () { niv = b.dataset.n; bs.forEach(function (x) { x.setAttribute('aria-pressed', x === b); }); f(); }); }); f();
  }
  var dt = $('dt-q');
  if (dt) dt.addEventListener('input', function () { var w = norm(dt.value).split(/\s+/).filter(Boolean); document.querySelectorAll('.dt tbody tr').forEach(function (r) { var t = norm(r.textContent); r.hidden = !w.every(function (x) { return t.indexOf(x) >= 0; }); }); });
  if ($('calc')) {
    var ids = ['s', 'e', 'f'], pct = function (x) { return (x * 100).toFixed(x > 0 && x < .1 || x > .99 && x < 1 ? 1 : 0).replace('.', ',') + ' %'; };
    var go = function () {
      var v = ids.map(function (i) { return parseFloat($('k-' + i).value) / 100; }), r = $('k-res');
      if (v.some(function (x) { return !(x > 0 && x < 1); })) { r.hidden = false; r.innerHTML = '<p>Escribe valores entre 0,1 y 99,9.</p>'; return; }
      var N = 1000, c = N * v[2], vp = c * v[0], fn = c - vp, fp = (N - c) * (1 - v[1]), vn = N - c - fp, ppv = vp / (vp + fp), npv = vn / (vn + fn), lp = v[0] / (1 - v[1]), ln = (1 - v[0]) / v[1], num = function (x) { return x.toFixed(x < 1 ? 2 : 1).replace('.', ','); };
      var a = Math.round(vp), b = Math.round(fp), d = Math.round(fn), g = N - a - b - d;
      var w = function (n, k) { return '<i class="' + k + '" style="flex:' + n + '"></i>'; };
      r.hidden = false;
      r.innerHTML = '<h2>Si da positivo: ' + pct(ppv) + '</h2><p>De cada 100 positivos, unos ' + Math.round(ppv * 100) + ' tienen el problema. Si da negativo, la probabilidad de no tenerlo es del <strong>' + pct(npv) + '</strong>.</p>'
        + '<p><strong>En 1.000 personas</strong></p><div class="calc-b" role="img" aria-label="' + a + ' positivos verdaderos, ' + b + ' falsos positivos, ' + d + ' falsos negativos y ' + g + ' negativos verdaderos">' + w(a, 'a') + w(b, 'b') + w(d, 'd') + w(g, 'g') + '</div>'
        + '<ul class="calc-l"><li><i class="a"></i>' + a + ' tienen el problema y dan positivo</li><li><i class="b"></i>' + b + ' no lo tienen y dan positivo (falsa alarma)</li><li><i class="d"></i>' + d + ' lo tienen y dan negativo (se escapan)</li><li><i class="g"></i>' + g + ' no lo tienen y dan negativo</li></ul>'
        + '<p class="muted small">LR+ ' + num(lp) + ' · LR− ' + num(ln) + '</p>';
    };
    ids.forEach(function (i) { var n = $('k-' + i), r = $('k-' + i + '-r'); n.addEventListener('input', function () { r.value = n.value; $('k-p').value = ''; go(); }); r.addEventListener('input', function () { n.value = r.value; $('k-p').value = ''; go(); }); });
    $('k-p').addEventListener('change', function () { if (!this.value) return; this.value.split(',').forEach(function (x, k) { $('k-' + ids[k]).value = x; $('k-' + ids[k] + '-r').value = x; }); go(); });
    $('calc').addEventListener('submit', function (e) { e.preventDefault(); }); go();
  }
})();
