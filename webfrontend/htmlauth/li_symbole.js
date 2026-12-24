/* Reiter Symbole: suchen, ansehen, einzeln herunterladen.
   Die Dateien kommen vom LoxBerry; das PNG entsteht im Browser. */
(function () {
	'use strict';
	var box = document.getElementById('li-galerie');
	if (!box) return;
	var daten = JSON.parse(box.dataset.symbole), text = JSON.parse(box.dataset.texte);
	function el(n) { return document.getElementById('li-g-' + n); }
	var satz = 'loxone', art = 'filled', wahl = null, farbe = '#ffffff', kacheln = [], lauf = 0;

	/* Loxone benennt die Symbole englisch. Links die deutsche Eingabe, rechts die
	   Anfaenge der Namensteile, die dazu passen. */
	var WOERTER = {
		abwesend: 'away', akku: 'battery', alarm: 'alarm shield', anwesenheit: 'presence person', arbeitszimmer: 'office computer',
		aufzug: 'elevator', aus: 'onnoff toggle switch', ausgang: 'door-exit', auto: 'car electric-car eco-car', automatik: 'automatic',
		backofen: 'oven', bad: 'bathtub shower toilet', badewanne: 'bathtub', balkon: 'balcony', batterie: 'battery', baum: 'tree christmas-tree',
		beamer: 'projector', benutzer: 'person user', beschattung: 'shading blinds awning', besprechung: 'meeting', bett: 'bed', bewaesserung: 'sprinkler water',
		bier: 'beer barrel', blitz: 'flash thunderstorm', blume: 'flower plant', brand: 'fire flame', brief: 'mailbox email', buegeleisen: 'iron',
		buero: 'office computer', computer: 'computer', couch: 'sofa', dachboden: 'attic', dachfenster: 'skylight', diagramm: 'graph', drucker: 'photocopy print',
		dunkler: 'brightness-decrease', dusche: 'shower', einstellung: 'cog setting', energie: 'energy', fahrrad: 'cycling', fenster: 'window skylight',
		fernbedienung: 'remote', fernseher: 'tv television', feuer: 'fire flame', feuerloescher: 'fire-extinguisher', feuchte: 'humidity water-drop',
		fisch: 'goldfish', flur: 'hallway', frost: 'frost snowflake', garage: 'garage', garten: 'tools-gardening plant tree sprinkler flower', gefahr: 'warning report',
		geburtstag: 'birthday party', gewitter: 'thunderstorm storm', giessen: 'sprinkler water-hose', glocke: 'bell', gluehbirne: 'lightbulb', grill: 'grill barbecue',
		haus: 'house home', heizung: 'radiator heat air-heater', heizkoerper: 'radiator', heller: 'brightness-increase', herd: 'stove gas-burner cooker', hilfe: 'information',
		hund: 'dog', jalousie: 'blinds shading', kabel: 'plug', kaffee: 'coffee espresso', kakteen: 'cactus', kalt: 'cold snowflake', kamera: 'camera video-camera',
		kamin: 'fireplace', katze: 'cat', keller: 'cellar', kerze: 'flame', kind: 'baby teddy letter-blocks', kinderzimmer: 'baby teddy letter-blocks', klima: 'air-conditioner',
		klingel: 'bell', kochen: 'chef cooker stove', kuehlschrank: 'refrigerator', kueche: 'chef knife oven stove refrigerator cooker', laden: 'charge recharge plug',
		lampe: 'lamp light lightbulb chandeliers ceiling-lights', lautsprecher: 'speakers', lautstaerke: 'volume', leinwand: 'projector-screen', leuchte: 'lamp light lightbulb ceiling-lights',
		licht: 'light lightbulb lamp ceiling-lights chandeliers brightness', lueftung: 'fan electric-fan wind-fan', luefter: 'fan electric-fan wind-fan', markise: 'awning', medien: 'control play',
		messer: 'knife', mond: 'moon night', motorrad: 'motorbike', muell: 'bin', musik: 'music speakers playlist', nacht: 'night moon', netzwerk: 'wifi server globe',
		ofen: 'oven fireplace', park: 'park tree', pause: 'pause', pfanne: 'frying', pfeil: 'arrow', pflanze: 'plant', photovoltaik: 'solar', post: 'mailbox', pumpe: 'pump',
		rauch: 'fire', regal: 'cabinet', rollladen: 'blinds shading', rollo: 'blinds shading', sauna: 'sauna', schalter: 'switch toggle button-switch', schild: 'shield sign',
		schlafen: 'sleep bed night', schlafzimmer: 'bed sleep', schloss: 'lock', schluessel: 'key', schnee: 'snow', schrank: 'cabinet drawer', schuh: 'shoe', schutz: 'shield',
		sessel: 'chair sofa', sicherheit: 'shield lock', solar: 'solar', sonne: 'sun', sonnenaufgang: 'sunrise', sonnenuntergang: 'sunset', spiel: 'game', spots: 'ceiling-lights',
		sport: 'ball fitness dumbbell', steckdose: 'electricity-outlet plug', stern: 'star', strom: 'electric power energy plug', stuhl: 'chair', sturm: 'hurricane storm wind',
		tasse: 'coffee', telefon: 'phone', temperatur: 'temperature thermometer celsius', terrasse: 'porch chairs-umbrella', tier: 'pet dog', timer: 'timer hourglass', tisch: 'table',
		toilette: 'toilet', tor: 'gate garage', treppe: 'staircase stairwell', tuer: 'door folding-door', uhr: 'clock timer', urlaub: 'beach luggage away', ventil: 'valve',
		ventilator: 'fan electric-fan', verbrauch: 'meter gauge graph', vorhang: 'curtain', wald: 'forest', wandern: 'dog-walk', wand: 'wall', warm: 'hot heat', waermepumpe: 'heat-pump', warnung: 'warning report',
		waschbecken: 'sink', waschmaschine: 'washing', wasser: 'water drop', wasserhahn: 'water-faucet', wecker: 'alarm-clock', weihnachten: 'christmas', wein: 'wine',
		werkstatt: 'tools wrench', werkzeug: 'tool wrench', wetter: 'weather sun day-cloud', wohnmobil: 'camper', wohnzimmer: 'sofa tv', zaehler: 'meter gauge', zahnrad: 'cog',
		zeit: 'clock timer time', zisterne: 'water-level storage', zu: 'closed close', auf: 'open opened', offen: 'open', geschlossen: 'closed', hoch: 'up', runter: 'down',
		regen: 'rain drop', nebel: 'fog', bewoelkt: 'cloudy overcast', wolke: 'cloud', schneeregen: 'sleet', wind: 'wind'
	};
	/* Die gemischten Symbole heissen deutsch */
	var ANDERS = { tonne: 'bin muell garbage waste', rasenroboter: 'mower lawn maehroboter garten', staubsaugerrobot: 'vacuum staubsauger robot saugroboter' };

	function glatt(s) {
		return s.toLowerCase().replace(/ä/g, 'ae').replace(/ö/g, 'oe').replace(/ü/g, 'ue').replace(/ß/g, 'ss').trim();
	}
	function begriffe(eingabe) {
		return glatt(eingabe).split(/[\s\-_]+/).filter(Boolean).map(function (w) {
			var dazu = [];
			if (w.length > 1) Object.keys(WOERTER).forEach(function (k) {
				if (k === w || (w.length > 2 && (k.indexOf(w) === 0 || (k.length > 3 && w.indexOf(k) === 0 && w.length - k.length < 3)))) dazu = dazu.concat(WOERTER[k].split(' '));
			});
			return { wort: w, dazu: dazu };
		});
	}
	function passt(name, liste) {
		var n = '-' + name.replace(/_/g, '-'), mehr = '';
		Object.keys(ANDERS).forEach(function (k) { if (name.indexOf(k) === 0) mehr = ' ' + ANDERS[k]; });
		return liste.every(function (b) {
			return (n + mehr).indexOf(b.wort) > -1 || b.dazu.some(function (d) { return n.indexOf('-' + d) > -1; });
		});
	}
	window.liSymbolsuche = function (eingabe, namen) {   // fuer den Test
		var b = begriffe(eingabe);
		return namen.filter(function (n) { return passt(n, b); });
	};

	function lesbar(name) { return name.replace(/\.svg$/, '').replace(/[-_]+/g, ' '); }
	function adresse(name) {
		return satz === 'loxone' ? 'files/loxone_icons/svg/' + art + '/' + encodeURIComponent(name) + '.svg?v=' + daten.stand
			: 'index.php?ajax=symbol&satz=' + satz + '&name=' + encodeURIComponent(name);
	}
	function namen() {
		var bit = art === 'filled' ? 1 : 2;
		return satz === 'loxone' ? Object.keys(daten.loxone).filter(function (n) { return daten.loxone[n] & bit; }) : daten[satz];
	}

	function zeichne() {
		var netz = el('netz'), b = begriffe(el('suche').value), alle = namen(), teil = document.createDocumentFragment();
		kacheln = alle.filter(function (n) { return passt(n, b); });
		kacheln.forEach(function (n) {
			var k = document.createElement('button'), bild = new Image(), schrift = document.createElement('span');
			k.type = 'button';
			k.className = 'li-kachel';
			k.setAttribute('data-role', 'none');
			k.setAttribute('aria-pressed', String(wahl === n));
			k.dataset.name = n;
			bild.loading = 'lazy';
			bild.alt = '';
			bild.width = bild.height = 36;
			bild.src = adresse(n);
			schrift.textContent = lesbar(n);
			if (satz !== 'gemischt') schrift.lang = 'en';
			k.append(bild, schrift);
			teil.appendChild(k);
		});
		netz.className = 'li-netz li-satz-' + satz;
		netz.replaceChildren(teil);
		el('zahl').textContent = kacheln.length === alle.length ? text.alle.replace('%d', alle.length) : text.treffer.replace('%d', kacheln.length).replace('%d', alle.length);
		el('nichts').hidden = kacheln.length > 0;
		el('art').hidden = satz !== 'loxone';
		box.querySelectorAll('[data-satz]').forEach(function (k) { k.setAttribute('aria-pressed', String(k.dataset.satz === satz)); });
		box.querySelectorAll('[data-art]').forEach(function (k) { k.setAttribute('aria-pressed', String(k.dataset.art === art)); });
		box.querySelectorAll('[data-zip]').forEach(function (k) { k.hidden = k.dataset.zip !== satz; });
	}

	/* Das Symbol in Wunschfarbe und -groesse. "bunt" laesst die Farben, wie sie sind. */
	function male(px, fertig) {
		var name = wahl, a = adresse(name), f = farbe;
		fetch(a, { credentials: 'same-origin' }).then(function (r) { if (!r.ok) throw r.status; return r.text(); }).then(function (t) {
			var s = new DOMParser().parseFromString(t, 'image/svg+xml').documentElement;
			if (s.nodeName !== 'svg') throw 0;
			var v = (s.getAttribute('viewBox') || '').split(/[\s,]+/).map(Number), b = v[2] || parseFloat(s.getAttribute('width')) || 1, h = v[3] || parseFloat(s.getAttribute('height')) || 1, m = px / Math.max(b, h);
			s.setAttribute('width', b * m);
			s.setAttribute('height', h * m);
			var url = URL.createObjectURL(new Blob([new XMLSerializer().serializeToString(s)], { type: 'image/svg+xml' })), bild = new Image();
			bild.onload = function () {
				var c = document.createElement('canvas'), g = c.getContext('2d');
				c.width = c.height = px;
				g.drawImage(bild, (px - b * m) / 2, (px - h * m) / 2, b * m, h * m);
				if (f !== 'bunt') { g.globalCompositeOperation = 'source-in'; g.fillStyle = f; g.fillRect(0, 0, px, px); }
				URL.revokeObjectURL(url);
				fertig(c, name);
			};
			bild.onerror = function () { URL.revokeObjectURL(url); fehler(); };
			bild.src = url;
		}).catch(fehler);
	}
	function fehler() { el('meldung').textContent = text.fehler; }

	function hell(f) {
		if (f === 'bunt') return false;
		var z = parseInt(f.slice(1), 16);
		return (z >> 16) * .299 + (z >> 8 & 255) * .587 + (z & 255) * .114 > 96;
	}
	function zeige() {
		var nr = ++lauf;   // eine noch laufende Zeichnung gilt ab hier nicht mehr
		el('wahl').hidden = !wahl;
		el('leer').hidden = !!wahl;
		box.querySelectorAll('.li-kachel').forEach(function (k) { k.setAttribute('aria-pressed', String(k.dataset.name === wahl)); });
		if (!wahl) { el('bild').replaceChildren(); el('glas').classList.remove('li-weiss'); return; }
		var bunt = satz === 'gemischt';
		el('bunt').hidden = !bunt;
		if (!bunt && farbe === 'bunt') farbe = '#ffffff';
		el('meldung').textContent = '';
		el('name').textContent = lesbar(wahl);
		el('name').lang = bunt ? '' : 'en';
		el('svg').href = adresse(wahl);
		el('svg').download = wahl + (satz === 'loxone' && art === 'outlined' ? '-outlined' : '') + '.svg';
		box.querySelectorAll('[data-farbe]').forEach(function (k) { k.setAttribute('aria-pressed', String(k.dataset.farbe === farbe)); });
		var eigene = !box.querySelector('[data-farbe="' + farbe + '"]');
		el('eigene').parentNode.classList.toggle('li-an', eigene);
		/* Touch Pure Flex gibt es in Schwarz und Weiss: dunkle Symbole auf weissem Glas */
		el('glas').classList.toggle('li-weiss', farbe === 'bunt' || !hell(farbe));
		male(320, function (c) {
			if (nr !== lauf) return;
			c.setAttribute('role', 'img');
			c.setAttribute('aria-label', lesbar(wahl));
			el('bild').replaceChildren(c);
		});
	}

	el('netz').addEventListener('click', function (e) {
		var k = e.target.closest('.li-kachel');
		if (!k) return;
		wahl = k.dataset.name;
		if (satz === 'gemischt') farbe = 'bunt';
		zeige();
	});
	el('netz').addEventListener('keydown', function (e) {   // mit den Pfeiltasten durch die Kacheln
		var alle = [].slice.call(this.children), i = alle.indexOf(document.activeElement);
		if (i < 0) return;
		var spalten = alle.filter(function (k) { return k.offsetTop === alle[0].offsetTop; }).length;
		var z = { ArrowRight: i + 1, ArrowLeft: i - 1, ArrowDown: i + spalten, ArrowUp: i - spalten, Home: 0, End: alle.length - 1 }[e.key];
		if (z === undefined || !alle[z]) return;
		e.preventDefault();
		alle[z].focus();
	});
	el('suche').addEventListener('input', zeichne);
	box.querySelectorAll('[data-satz]').forEach(function (k) {
		k.addEventListener('click', function () { if (satz === k.dataset.satz) return; satz = k.dataset.satz; wahl = null; zeichne(); zeige(); });
	});
	box.querySelectorAll('[data-art]').forEach(function (k) {
		k.addEventListener('click', function () { art = k.dataset.art; if (namen().indexOf(wahl) < 0) wahl = null; zeichne(); zeige(); });
	});
	box.querySelectorAll('[data-farbe]').forEach(function (k) {
		k.addEventListener('click', function () { farbe = k.dataset.farbe; zeige(); });
	});
	el('eigene').addEventListener('input', function () { farbe = this.value; zeige(); });
	el('zu').addEventListener('click', function () {
		var alt = box.querySelector('.li-kachel[aria-pressed=true]');
		wahl = null;
		zeige();
		if (alt) alt.focus();
	});
	el('png').addEventListener('click', function () {
		var px = +el('groesse').value, zusatz = satz === 'loxone' && art === 'outlined' ? '-outlined' : '';
		male(px, function (c, name) {
			c.toBlob(function (b) {
				if (!b) { fehler(); return; }
				var a = document.createElement('a');
				a.href = URL.createObjectURL(b);
				a.download = name + zusatz + '-' + px + '.png';
				document.body.appendChild(a);
				a.click();
				a.remove();
				setTimeout(function () { URL.revokeObjectURL(a.href); }, 5000);
			}, 'image/png');
		});
	});

	if (!Object.keys(daten.loxone).length) satz = daten.gemischt.length ? 'gemischt' : 'wetter';
	zeichne();
	zeige();
})();
