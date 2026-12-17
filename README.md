# anb-reiff.de – neue Website

WordPress-Block-Theme **ANB Reiff** für die neue Website der ANB Reiff Verlagsgesellschaft & Cie. GmbH.
Design-Entwurf: Startseite, Kommunen, Unternehmen, Vereine, Privatpersonen und BadenOnline.

## Inhalt

```
wp-content/themes/anb-reiff/
├── theme.json            Farben (Reiff-Blau), Schrift, Abstände
├── functions.php         Grundfunktionen, Shortcodes [anb_suche] und [anb_icon]
├── inc/amtsblaetter.php  Inhaltstyp "Amtsblätter", Anzeigenberatung je Gebiet, [anb_amtsblatt_finder]
├── inc/einrichtung.php   Legt die neuen Seiten einmalig als Entwurf an, Weiterleitungen alter Adressen
├── data/amtsblaetter.json Startdaten: 45 Orte mit Erscheinungstag und Gebiet
├── patterns/             Bausteine und komplette Seiten (im Editor unter "ANB Bausteine" / "ANB Seiten")
├── templates/, parts/    Seitenvorlagen, Kopf- und Fußbereich
└── assets/               CSS, Finder-Script, Logo, lokal eingebundene Schrift (DSGVO: keine Google-Server)
```

## Installation

1. Ordner `wp-content/themes/anb-reiff` auf den Server kopieren (WordPress ab 6.5, PHP ab 8.0).
2. Unter *Design → Themes* „ANB Reiff“ aktivieren. Dabei werden die Amtsblätter einmalig importiert.
3. Einmal das Dashboard öffnen: Die Seiten *Startseite (startseite-neu), Kommunen, Unternehmen, Vereine,
   Privatpersonen, BadenOnline* werden als **Entwurf** angelegt. Bestehende Seiten werden nicht verändert.
4. Seiten prüfen, veröffentlichen und unter *Einstellungen → Lesen* „Startseite“ als Homepage wählen.

Bestehende Seiten (Privatanzeigen, Bestellung, Leserservice, Abo kündigen, FAQ, Impressum, Datenschutz)
bleiben mit ihren Formularen erhalten und werden aus der neuen Navigation verlinkt.

## Pflege

- **Amtsblätter:** Menü *Amtsblätter*: Ort, Erscheinungstag, Gebiet und optional eigener E-Paper-Link.
- **Anzeigenberatung:** *Amtsblätter → Anzeigenberatung*: Name und Telefon je Gebiet.
- **Texte und Bilder:** direkt im Block-Editor. Bildplatzhalter („Bild: …“) durch einen Bild-Block ersetzen.

> Die Zuordnung Ort → Gebiet in `data/amtsblaetter.json` ist aus der Lage der Orte abgeleitet und muss
> vom Verlag geprüft werden.
