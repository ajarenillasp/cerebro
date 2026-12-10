// Infografías: zonas clicables que resaltan su tarjeta.
(function () {
  function activate(g) {
    var id = g.getAttribute('data-card');
    document.querySelectorAll('.hs').forEach(function (x) { x.classList.toggle('on', x.getAttribute('data-card') === id); });
    document.querySelectorAll('.card').forEach(function (x) { x.classList.toggle('on', x.id === 'card-' + id); });
    var card = document.getElementById('card-' + id);
    if (card) card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
  document.querySelectorAll('.hs').forEach(function (g) {
    g.addEventListener('click', function () { activate(g); });
    g.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); activate(g); } });
  });
})();
