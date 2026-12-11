# Changelog

## Version 1.0

### Build 21 (11.12.2026)

#### Behoben
- Beim Löschen einer Instanz schrieb Symcon eine lange Fehlermeldung („Instanz … existiert nicht“, „Uncaught TypeError: json_decode()“): Die Trennung vom Client Socket (FM_DISCONNECT) kam noch an, als die Instanz schon weg war. Solche Meldungen werden jetzt ignoriert.

### Build 20 (11.12.2026)

#### Behoben
- Ja/Nein-Darstellungen ohne die Schlüssel `ContentColorActive`/`ContentColorValue` (in Build 16 ergänzt). Neuere Symcon-Versionen kennen sie in der Wertanzeige nicht und brechen „Übernehmen“ mit „unbekannte Unterparameter“ ab.

#### Geändert
- Auch **Modul und Bibliothek heißen jetzt „BMW Data Stream“** (Spalte „Typ“ in der Objektliste, Modulverwaltung). Bisher stand dort noch „BMWCarData“ – zum Verwechseln ähnlich mit dem Modul „BMW CarData“ eines anderen Entwicklers. Der Modulordner heißt `BMWDataStream`.
- Bestehende Instanzen laufen unverändert weiter (Symcon erkennt das Modul an seiner ID). Präfix `BMWCD_`, Variablen, Archiv und Einstellungen bleiben gleich; nur das GitHub-Repo heißt weiter BMWCarData.

### Build 19 (10.12.2026)

#### Geändert
- Neuer Name **„BMW Data Stream“** – im Module Store, im Dialog „Instanz hinzufügen“ und am Anfang der Log-Meldungen („BMW Data Stream: …“). So ist das Modul klar vom Modul „BMW CarData“ eines anderen Entwicklers zu unterscheiden. Bestehende Instanzen behalten ihren Namen; Bibliothek und Befehle (BMWCD_…) bleiben gleich.

### Build 18 (10.12.2026)

#### Geändert
- Hinweis unter dem Schalter „Zeitpunkt der Messung“: Die Zeitpunkt-Variablen entstehen erst mit dem nächsten Wert von BMW (sofort per „Aktuelle Werte jetzt abrufen“), berechnete Werte bekommen keinen Zeitpunkt.
- Überblickszeile: „Auto zuletzt live“ statt „Stream zuletzt“.

#### Dokumentation
- README überarbeitet und gegliedert (Stream und API, Zeitpunkt der Messung, Werte auswählen, Anzeige, Anmeldung und Verbindung), neue Abschnitte „Fehlersuche“ und „Datenschutz“.

### Build 17 (10.12.2026)

#### Geändert
- **Zeitpunkt der Messung nur noch, wo er Sinn hat:** Werte, die BMW selbst berechnet (z. B. „Ladestand (Prognose)“), stempelt BMW mit der Uhrzeit der Abfrage. Das Modul erkennt das beim API-Abruf und legt für diese Werte keine „(Zeitpunkt)“-Variable mehr an; vorhandene werden entfernt.
- Häkchen „Zeitpunkt anlegen“ aus → alle Zeitpunkt-Variablen werden entfernt (vorher blieben sie stehen). Archivierte bleiben erhalten.
- „Letzte Daten“ heißt jetzt **„Zuletzt live vom Auto“** (nur, wenn du den Namen nicht selbst geändert hast).

#### Behoben
- Seltene Warnung „Ident darf nicht leer sein“ beim Statuswechsel des Client Socket während eines Modul-Updates.

### Build 16 (10.12.2026)

Vorbereitung für den Module Store.

#### Geändert
- **Werte auswählen:** Das Modul schreibt die Liste nicht mehr selbst in die Einstellungen. Sie wird beim Öffnen aus allen bekannten Werten aufgebaut, die gespeicherten Häkchen werden über den BMW-Schlüssel zugeordnet. Neue Werte erscheinen sofort in der Liste (vorher erst nach einigen Sekunden) und gelten als angezeigt.
- **VIN:** Die automatisch ermittelte VIN wird intern gemerkt und unter dem Feld angezeigt. Das Feld „VIN“ ändert das Modul nicht mehr (leer = automatisch).
- **Darstellungen:** Variablen bekommen ihre Darstellung nur noch auf Modul-Ebene und nur, wenn sie sich ändert (z. B. Deutsch an/aus, kPa → bar). Eigene Darstellungen bleiben erhalten. Beim ersten Übernehmen nach dem Update werden die Darstellungen einmal neu gesetzt; Variablen behalten ID, Archiv und Verknüpfungen.
- Zahlenwerte, die einmal Nachkommastellen hatten, behalten sie in der Anzeige.
- Ja/Nein-Darstellungen mit vollständigen Farbangaben (für die Symcon-App).
- Beschriftung „Anmelde-Link“ gekürzt (Symcon 9.1).

#### Neu
- **Archiv-Schutz in „Werte auswählen“:** Eine archivierte Variable wird ohne Häkchen nicht mehr gelöscht (vorher gingen damit die aufgezeichneten Daten verloren). Sie bleibt und wird weiter aktualisiert; die neue Spalte „Archiv“ zeigt „archiviert – bleibt erhalten“. Zum Entfernen erst die Archivierung ausschalten.
- **Wartezeit nach Fehlschlägen:** Lehnt BMW die Anmeldung am Stream ab oder antwortet nicht, wartet das Modul zunehmend länger (30 s, 1 min, 2 min, dann alle 5 min).

#### Dokumentation
- README: Einschränkungen (ein Fahrzeug pro BMW ID, kein zweiter CarData-Stream auf demselben Konto), Installation über den Module Store.

### Build 15 (10.12.2026)

#### Geändert
- „Anmeldung bei BMW erfolgreich“ erscheint jetzt lila als Benachrichtigung im Statusprotokoll (vorher nur in der Logdatei).

### Build 14 (08.12.2026)

#### Behoben
- Die Erledigt-Meldung („Stream wieder verbunden …“) stand nur in der Logdatei, nicht im Meldungsfenster der Konsole – normale Meldungen zeigt das Fenster nicht an. Sie erscheint jetzt lila als Benachrichtigung, wie „Verbindung hergestellt“ von Connect Control.

### Build 13 (07.12.2026)

#### Behoben
- Nach dem Wiederverbinden stand im Log „Kann Daten nicht zur Instanz weiterleiten – Unsupported message type“, und der Stream wurde danach nicht abonniert (keine neuen Daten bis zur nächsten Neuverbindung). Ursache: Symcon erlaubt Modulen keine grünen Erfolgsmeldungen (KL_SUCCESS). Die Erledigt-Meldungen erscheinen jetzt als normale Meldung, und das Abonnieren läuft vor der Meldung.

### Build 12 (06.12.2026)

#### Behoben
- Nach einem Modul-Update dauerte es lange, bis der Stream wieder verbunden war: Das Modul kannte den Zustand der laufenden Verbindung nicht mehr und meldete sich darauf erneut an, worauf BMW die Verbindung trennte. Jetzt wird der Socket in diesem Fall sauber neu geöffnet und die Anmeldung folgt sofort.

### Build 11 (06.12.2026)

#### Neu
- **Grüne Meldung, wenn wieder alles läuft:** Nach einem Verbindungsabbruch (z. B. der nächtlichen Zwangstrennung des Providers, „Fehler beim Lesen …“ im Client Socket) schreibt das Modul „BMW CarData: Stream wieder verbunden – alles läuft wieder (unterbrochen seit …, … Min.)“. Ebenso nach einer abgelehnten Stream-Verbindung und nach Anmeldeproblemen („Anmeldung bei BMW wieder gültig“). Offene Störungen werden gespeichert – die grüne Meldung kommt auch nach einem Neustart.
- Dauert eine Unterbrechung **länger als 10 Minuten**, meldet das Modul das einmal orange und setzt den Instanzstatus „Verbindung zum BMW-Stream unterbrochen“ (205). Kurze Aussetzer bleiben leise.
- Variable **„Verbindung“** mit Klartext: Verbunden / Verbindet … / Unterbrochen / Anmeldung nötig. Die Überblickszeile zeigt „Stream unterbrochen seit …“.
- **Versionszeile** ganz unten im Formular.

#### Geändert
- „Verbindung“ ersetzt die Ja/Nein-Variable „Stream verbunden“ (wird entfernt).
- Meldungen des Moduls beginnen mit „BMW CarData:“.
- Autor: Peter Chrisben.

### Build 10 (06.10.2026)

#### Neu
- **Automatischer API-Abruf**, weil BMW manche Werte (z. B. Kilometerstand) nicht oder selten über den Stream schickt: nach Fahrtende (höchstens alle 10 min), bei Ladebeginn/-ende und regelmäßig alle 2 Stunden (einstellbar). 10 Abrufe bleiben als Reserve.
- Der API-Abruf holt jetzt **alle angezeigten Werte** (vorher eine feste Auswahl von 38). Ändert sich die Auswahl, wird der Container bei BMW automatisch ersetzt.
- Variable **„Letzter API-Abruf“**; Überblickszeile zeigt „Stream zuletzt“ und „API zuletzt“ getrennt.
- Spalte **„Zuletzt vom Stream“** in „Werte auswählen“.

#### Geändert
- „Letzte Daten“ zählt nur noch Werte aus dem Stream (API-Abrufe stehen in „Letzter API-Abruf“).

### Build 9 (06.10.2026)

#### Behoben
- Wieder angehakte Werte ohne gemerkten Wert (z. B. in Build 7 gelöscht, wie „Reifendruck hinten links“ oder „Fahrtrichtung“) blieben leer, bis BMW zufällig einen neuen Wert schickte. Jetzt werden sie beim Übernehmen einmal über die API nachgeladen (temporärer Container, 3 Abrufe, höchstens einmal am Tag je Wert).
- „Fehler beim Lesen: End of file“ bei jeder Token-Erneuerung (alle 45 min): Das Modul hat vor dem Neuverbinden eine MQTT-Abmeldung gesendet, BMW hat daraufhin sofort geschlossen. Jetzt wird der Socket direkt neu geöffnet.
- Bei „Änderungen übernehmen“ wurden die Darstellungen aller Zahlenwerte jedes Mal neu gesetzt (viele Debug-Zeilen „Darstellung …“). Jetzt nur noch, wenn sich wirklich etwas ändert.

### Build 8 (06.10.2026)

#### Geändert
- **Werte auswählen** wieder mit „Änderungen übernehmen“ (orange Leiste), wie gewünscht – jetzt aber zuverlässig: Die gespeicherte Liste wird immer vollständig und in fester Reihenfolge (Thema, wichtige Werte zuerst, Schlüssel) mit der Anzeige gehalten; neue Werte von BMW werden automatisch ergänzt, die Häkchen bleiben erhalten.
- Wieder angehakte Werte sind nach dem Übernehmen **sofort** da – mit dem zuletzt bekannten Wert. Ausgeblendete Werte werden im Hintergrund weiter mitgeschrieben (ohne Variable, ohne API-Abruf).
- Auswahl aus Build 7 wird übernommen.

### Build 7 (06.10.2026)

#### Behoben
- **Werte auswählen:** Abgewählte Werte wurden nicht ausgeblendet. Ursache: Die Liste hing an einer Eigenschaft; Symcon ordnet dabei gespeicherte Häkchen und angezeigte Namen nach Zeilennummer zu – sobald neue Werte dazukamen, passten Name und Häkchen nicht mehr zusammen. Die Liste speichert jetzt selbst: Häkchen raus wirkt **sofort** (ohne „Änderungen übernehmen“), die bisherige Auswahl wird übernommen.

#### Geändert
- **Formular aufgeräumt** (nach dem Muster von RobonectLOX): Überblickszeile oben (Stream, Ladestand, Ladestatus, letzte Daten, API-Abrufe). „Einrichtung“ mit Client ID und Anmeldung nur aufgeklappt, solange nicht angemeldet. „Werte auswählen“ mit Anzahl im Titel und größerer Liste. „Anzeige“ und „Verbindung“ zugeklappt; Abmelden und „Alle ausblenden“ mit Sicherheitsabfrage.

### Build 6 (05.10.2026)

#### Behoben
- „Änderungen übernehmen“ hat bei laufendem Stream eine zweite MQTT-Anmeldung gesendet. BMW hat die Verbindung daraufhin getrennt („Fehler beim Lesen: End of file“ im Client Socket, Instanz kurz fehlerhaft). Die Verbindung bleibt jetzt bestehen; nur bei geänderter VIN wird neu verbunden.
- Neuverbindung (Token-Erneuerung, Verbindungsüberwachung) sendet nur noch eine Anmeldung, sobald der Socket offen ist.
- Reifendruck: vorhandene Variablen aus älteren Builds werden beim nächsten Wert von kPa auf bar umgestellt.

### Build 5 (05.10.2026)

#### Neu
- Themen-Ordner: Variablen werden in Dummy-Instanzen je Thema einsortiert (Batterie & Laden, Reichweite & Verbrauch, …); abschaltbar unter „Erweitert“, beim Umschalten bleiben IDs, Archiv und Verknüpfungen erhalten
- Reifendruck in bar statt kPa (bei „Namen und Werte auf Deutsch“)

### Build 4 (05.10.2026)

#### Neu
- Einstellung „Namen und Werte auf Deutsch anzeigen“ (Standard an)
- Deutsche Kurznamen für alle rund 290 Datenpunkte des BMW-Katalogs
- Übersetzung aller bekannten Textwerte (234 Werte, z. B. NOCHARGING → „Lädt nicht“), Datum/Uhrzeit lesbar formatiert
- Ja/Nein-Werte mit passenden Beschriftungen (Offen/Geschlossen, Eingesteckt/Nicht eingesteckt, Fährt/Steht, Ein/Aus …)
- Einheiten verständlich (° statt degrees, °C, Monate, Wochen …)
- Umschalten wirkt sofort auf vorhandene Variablen; vom Benutzer umbenannte Variablen behalten ihren Namen

### Build 3 (05.10.2026)

#### Neu
- Variablen werden automatisch nach Themen sortiert (Batterie & Laden, Reichweite & Verbrauch, Fahrzeug & Fahrten, Position, Türen/Fenster/Klappen, Klima, Reifen, Service, Fahrzeuginfo, Sonstiges); wichtigste Werte zuerst, Rest alphabetisch, Zeitpunkt direkt unter dem Wert
- Einstellung „Variablen automatisch nach Themen sortieren“ (Erweitert, Standard an)
- Neuer Bereich „Werte auswählen“: Liste aller empfangenen Werte (Thema, Name, aktueller Wert) mit Häkchen; abgewählte Werte werden gelöscht und ignoriert, ohne den BMW-Datenstream ändern zu müssen. Neue Werte sind standardmäßig sichtbar. Buttons „Alle anwählen/abwählen“

#### Dokumentation
- Tipp „alles anhaken“ inkl. Konsolen-Skript für die BMW-Seite „Datenstream konfigurieren“

### Build 2 (05.10.2026)

#### Neu
- Variable „API-Abrufe heute übrig“ (von 50) unter der Instanz; setzt sich um Mitternacht zurück
- Meldet BMW „Limit erreicht“ (HTTP 429), wird der Zähler auf 0 gesetzt

#### Dokumentation
- Erklärt, dass nur API-Abrufe zählen, nicht die Stream-Daten
- Hinweis zur kurzzeitigen Meldung „übergeordnete Instanz fehlerhaft“ nach der Anmeldung

### Build 1 (05.10.2026)

#### Neu
- Erste Version
- Anmeldung bei BMW CarData per Device Code Flow (PKCE) direkt aus dem Formular
- Live-Daten über BMW CarData Streaming (eigene MQTT-3.1.1-Umsetzung über Client Socket mit TLS)
- Automatische Token-Erneuerung (alle 45 Minuten) mit Neuverbindung des Streams
- Verbindungsüberwachung (Keep-Alive, Neuverbindung bei Ausfall)
- Automatisches Anlegen von Variablen für alle empfangenen Werte, deutsche Namen und Einheiten für die wichtigsten Datenpunkte
- Optionaler Zeitpunkt je Wert
- VIN wird nach der Anmeldung automatisch ermittelt
- Einmaliger Abruf aktueller Werte über die CarData-API mit Zähler für das Tageslimit (50)

#### Dokumentation
- Ausführliche Anleitung, wo man im BMW-Portal die Client ID bekommt (direkter Link, Schalter, „Datenstream konfigurieren“, Hauptnutzer)
