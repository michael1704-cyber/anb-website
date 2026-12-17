/* Amtsblatt-Finder: zeigt zum gewählten Ort Erscheinungstag, Gebiet und Anzeigenberatung. */
document.querySelectorAll('[data-anb-finder]').forEach(function (root) {
  var daten = JSON.parse(root.querySelector('script[type="application/json"]').textContent);
  var select = root.querySelector('select');
  var out = root.querySelector('[data-anb-ergebnis]');
  function setze(feld, wert) { var el = out.querySelector('[data-feld="' + feld + '"]'); if (el) el.textContent = wert || '–'; }
  function zeige(i) {
    var o = daten.orte[i]; if (!o) return;
    var b = daten.gebiete[o.gebiet] || {};
    setze('name', o.name); setze('tag', o.tag); setze('gebiet', b.name); setze('berater', b.berater); setze('telefon', b.telefon);
    var epaper = out.querySelector('[data-link="epaper"]'); if (epaper) epaper.href = o.epaper || daten.epaper;
    var tel = out.querySelector('[data-link="telefon"]'); if (tel && b.telefon) tel.href = 'tel:' + b.telefon.replace(/[^0-9+]/g, '');
  }
  select.addEventListener('change', function () { zeige(select.value); });
  zeige(select.value);
});
