# BMW Data Stream (BMWCarData)

Aktuelle Version: 1.0 (Build 19)

Fahrzeugdaten von BMW (und MINI) **live** in Symcon – direkt über die offizielle Schnittstelle **BMW CarData Streaming**.
Kein Smartcar, kein Zusatzdienst, keine Kosten.

## Was das Modul kann

- **Anmeldung bei BMW** direkt aus dem Instanz-Formular (Code im Browser bestätigen – fertig). Tokens werden automatisch erneuert.
- **Live-Daten per Stream:** Sobald sich im Auto ein Wert ändert, schickt BMW ihn an Symcon.
- **Automatischer Abruf über die API** für Werte, die BMW nicht oder selten über den Stream schickt (z. B. Kilometerstand): nach Fahrtende, bei Ladebeginn/-ende und alle 2 Stunden – mit Rücksicht auf das Tageslimit von 50 Abrufen.
- **Variablen automatisch:** Jeder Wert, den BMW schickt, wird eine Variable – mit deutschem Namen, übersetzten Textwerten, Einheiten und passenden Ja/Nein-Beschriftungen, einsortiert in Themen-Ordner (Batterie & Laden, Reichweite, Türen, Reifen …).
- **Werte auswählen:** Jede Variable einzeln an- und abwählbar. Archivierte Variablen werden dabei nie gelöscht.
- **Verbindung überwacht:** Variable „Verbindung“ mit Klartext, nach jeder Störung eine Erledigt-Meldung im Log, wachsende Wartezeit, wenn BMW die Anmeldung ablehnt.

Nur lesend – BMW CarData erlaubt keine Befehle an das Fahrzeug.

## Voraussetzungen

- Symcon ab 8.0
- BMW ID, mit der das Fahrzeug in der My-BMW-App verknüpft ist (Hauptnutzer)
- Fahrzeug mit BMW CarData (in Deutschland/EU verfügbar)

## Einschränkungen

- **Ein Fahrzeug pro BMW ID.** BMW erlaubt je BMW ID nur eine Stream-Verbindung. Mehrere Fahrzeuge in einem Konto werden (noch) nicht unterstützt.
- **Nicht gleichzeitig mit einem anderen CarData-Stream** auf derselben BMW ID betreiben (anderes Symcon-Modul, Home Assistant, evcc …). BMW trennt sonst beide Verbindungen immer wieder.
- Getestet mit einem BMW iX1. Andere Fahrzeuge senden teils andere Werte – Rückmeldungen sind willkommen.

## Installation

Über den **Module Store** in der Verwaltungskonsole: nach **„BMW Data Stream“** suchen und installieren (Beta-Kanal). Nicht zu verwechseln mit dem Modul „BMW CarData“ eines anderen Entwicklers – beide nicht gleichzeitig mit derselben BMW ID betreiben.

## Einrichtung

### 1. Im BMW-Portal: Client ID erzeugen

Die Client ID gibt es nicht in der My-BMW-App, sondern nur auf der Webseite.

1. Im Browser (am PC) direkt diese Seite öffnen:
   **https://www.bmw.de/de-de/mybmw/vehicle-overview**
   Alternativ: bmw.de → oben rechts das Personen-Symbol (Profil) → **Fahrzeugübersicht**.
2. Mit der **BMW ID** anmelden (dieselbe E-Mail/dasselbe Passwort wie in der My-BMW-App).
3. In der Fahrzeugübersicht das Fahrzeug anklicken und nach unten scrollen bis zum Bereich **BMW CarData**.
4. Im Abschnitt **„Technischer Zugriff auf BMW CarData“** auf **„CarData Client erstellen“** klicken.
5. Es erscheint die **Client ID** (lange Zeichenkette mit Bindestrichen, z. B. `1a2b3c4d-…`) → kopieren.
6. Darunter zwei blaue Schalter:
   - **„Zugriff auf die CarData API beantragen“** einschalten → **ca. 30 Sekunden warten**
   - **„CarData Stream“** einschalten → wieder kurz warten
   Kommt eine Fehlermeldung: Seite neu laden und den Schalter erneut setzen (bei BMW hakt das oft, manchmal mehrfach).
7. Weiter unten im Abschnitt **„CARDATA STREAMING“** auf **„Datenstream konfigurieren“** klicken. Dort alle Werte (Attribute) anhaken, die in Symcon ankommen sollen, und speichern. Erst danach richtet BMW den Stream ein – ohne diesen Schritt kommen keine Live-Daten.
   Später kannst du hier jederzeit Werte hinzufügen oder entfernen; neue Werte legt das Modul automatisch als Variable an.

   **Tipp: Einfach alles anhaken.** BMW zeigt rund 245 Werte für alle Antriebsarten. Was dein Fahrzeug nicht hat (z. B. Tank beim Elektroauto), schickt BMW nie – das Modul legt nur Variablen für Werte an, die wirklich ankommen. Damit du nicht jeden Haken einzeln setzen musst: auf der Seite „Datenstream konfigurieren“ **F12** drücken → Reiter **Konsole** → folgendes einfügen → Enter → danach auf der Seite **speichern**:

   ```js
   (async () => {
     for (let i = 0; i < 40; i++) {
       const b = [...document.querySelectorAll('button, a')].find(x => /mehr laden|mehr anzeigen|load more/i.test(x.textContent));
       if (!b) break;
       b.click();
       await new Promise(r => setTimeout(r, 800));
     }
     let n = 0;
     document.querySelectorAll('input[type=checkbox]').forEach(c => { if (!c.checked && !c.disabled) { c.click(); n++; } });
     console.log(n + ' Häkchen gesetzt');
   })();
   ```
   Chrome verlangt beim ersten Einfügen evtl. die Eingabe `allow pasting`. Meldet die Konsole „0 Häkchen gesetzt“, hat BMW die Seite geändert – dann bitte von Hand anhaken.

**Kein Bereich „BMW CarData“ zu sehen?**
- Das Fahrzeug muss in deiner BMW ID als **Hauptnutzer** hinterlegt sein (in der My-BMW-App: Fahrzeug hinzugefügt und bestätigt). Als Zweitnutzer gibt es keinen CarData-Zugang.
- Unbedingt die **deutsche** Seite (bmw.de) verwenden – das Fahrzeug muss im selben Land registriert sein.
- Am PC im Browser öffnen, nicht in der App.

### 2. In Symcon

1. Instanz **BMW Data Stream** hinzufügen. Der benötigte Client Socket wird automatisch angelegt und eingerichtet.
2. **Client ID** eintragen → Änderungen übernehmen.
3. **Bei BMW anmelden** klicken. Es erscheinen ein Code und ein Link.
4. Link im Browser öffnen, mit der BMW ID anmelden und den Code bestätigen.
5. Die Instanz meldet sich innerhalb weniger Sekunden selbst, holt die VIN aus dem BMW-Konto und verbindet den Stream. Das Feld „VIN“ bleibt dabei leer (= automatisch); die erkannte VIN steht darunter. Wer mehrere Fahrzeuge im Konto hat, trägt die gewünschte VIN selbst ein.

   > **Hinweis:** Direkt nach der Anmeldung kann oben kurz *„Die Konfiguration einer übergeordneten Instanz ist fehlerhaft“* stehen. Das ist der Client Socket, der gerade die Verbindung zu BMW aufbaut. Formular schließen und nach ein paar Sekunden neu öffnen – ist die Meldung weg und steht die Variable **„Verbindung“** auf „Verbunden“, ist alles in Ordnung.
   > Bleibt die Meldung: auf „Konfigurieren“ klicken und im Client Socket prüfen, ob Host `customer.streaming-cardata.bmwgroup.com`, Port `9000` und SSL eingeschaltet sind.
6. Optional unter „Weitere Aktionen“: **Aktuelle Werte jetzt abrufen**, damit die wichtigsten Werte sofort da sind.

Danach erscheinen die Variablen nach und nach – immer dann, wenn das Auto einen Wert sendet (vor allem beim Fahren, Laden, Ab- und Aufschließen).

## Gut zu wissen

### Stream und API

- BMW schickt über den Stream nur **Änderungen**, und das je nach Fahrzeug sehr unterschiedlich: Position, Reichweite oder Türen kommen oft live, andere Werte (z. B. Kilometerstand, Ladestand) teils nur selten oder gar nicht. Ein parkendes Auto schläft und sendet gar nichts. Deshalb holt das Modul zusätzlich **automatisch über die API** alle angezeigten Werte (Bereich „Abruf über die API“):
  - nach **Fahrtende** (Fahrzeug steht / Zündung aus), höchstens alle 10 Minuten,
  - bei **Ladebeginn und Ladeende**,
  - und **regelmäßig** alle 2 Stunden (einstellbar, 0 = aus).
- Jeder Abruf kostet 1 der **50 API-Abrufe pro Tag**; 10 bleiben immer als Reserve für „Aktuelle Werte jetzt abrufen“. Der Stream zählt nicht dazu. Der Zähler beginnt um Mitternacht neu. Nutzen andere Programme dieselbe BMW ID für API-Abrufe, zählt BMW diese mit – meldet BMW „Limit erreicht“, setzt das Modul den Zähler auf 0.
- Die API liefert immer den **letzten Stand, den das Auto an BMW geschickt hat** – schläft das Auto, ist das kein neuerer Stand als beim letzten Stream-Wert.
- **„Zuletzt live vom Auto“** zeigt, wann das Auto zuletzt etwas über den Stream geschickt hat – also wann es zuletzt wach war (Fahren, Laden, Aufschließen). Werte, die das Modul danach über die API holt, ändern diese Zeit nicht.
- In der Liste „Werte auswählen“ zeigt die Spalte **„Zuletzt vom Stream“**, wann BMW einen Wert zuletzt live geschickt hat. So siehst du, welche Werte dein Auto streamt und welche nur über die API kommen.
- Im Objektbaum zeigt Symcon bei jeder Variable, wann sie sich zuletzt **geändert** hat. Kommt derselbe Wert erneut, schreibt das Modul ihn nicht neu – dort bleibt das alte Datum stehen.

### Zeitpunkt der Messung

- Unter „Anzeige“ (Standard aus) legt das Modul zu jedem gemessenen Wert eine Variable „(Zeitpunkt)“ an. Sie zeigt, **von wann der Wert im Auto ist** – z. B. „Ladestand Hochvoltbatterie (Zeitpunkt)“ = 17:44, auch wenn der Wert erst um 19:30 über die API kam.
- Die Zeitpunkt-Variablen entstehen erst, wenn der jeweilige Wert wieder von BMW kommt (Stream oder API-Abruf). Sofort geht es mit „Aktuelle Werte jetzt abrufen“.
- Werte, die BMW selbst berechnet (z. B. „Ladestand (Prognose)“), stempelt BMW nur mit der Uhrzeit der Abfrage. Das Modul erkennt das und legt für sie **keinen** Zeitpunkt an (eine kurz nach dem Einschalten entstandene verschwindet beim nächsten Abruf wieder).
- Häkchen aus = alle Zeitpunkt-Variablen werden entfernt (archivierte bleiben).

### Werte auswählen

- Werte, die du nicht sehen willst, wählst du unter **„Werte auswählen“** ab: Häkchen raus und **„Änderungen übernehmen“** – die Variable verschwindet und kommt auch nicht wieder. Am BMW-Datenstream musst du nichts ändern.
- Neue Werte erscheinen immer erst einmal und stehen sofort in der Liste.
- Häkchen wieder rein und übernehmen: Die Variable ist **sofort** wieder da, mit dem zuletzt bekannten Wert (das Modul merkt sich die Werte ausgeblendeter Daten weiter, ganz ohne API-Abruf). Kennt das Modul noch keinen Wert, holt es ihn einmal über die API nach (3 Abrufe, höchstens einmal am Tag je Wert).
- „Alle anhaken“ / „Alle Häkchen entfernen“ setzen die Häkchen der ganzen Liste (wirksam nach „Änderungen übernehmen“).
- **Archivierte Variablen werden nie gelöscht:** Ohne Häkchen bleiben sie bestehen und werden weiter aktualisiert (Spalte „Archiv“: „archiviert – bleibt erhalten“). Wer sie wirklich entfernen will, schaltet zuerst die Archivierung aus und übernimmt dann.
- Möchtest du gar keine neuen Variablen mehr bekommen, nimm unter „Anzeige“ das Häkchen „Neue Werte von BMW automatisch als Variable anlegen“ raus.

### Anzeige

- **Namen und Werte auf Deutsch** (Standard an): Alle rund 290 Werte aus dem BMW-Katalog haben einen verständlichen deutschen Namen, Textwerte werden übersetzt (z. B. `NOCHARGING` → „Lädt nicht“, `PRICE_OPTIMIZED` → „Preisoptimiert“), Ja/Nein-Werte bekommen passende Beschriftungen („Offen/Geschlossen“, „Eingesteckt/Nicht eingesteckt“, „Fährt/Steht“ …), Datumswerte erscheinen als „05.10.2026 09:59“, der Reifendruck in **bar** statt kPa. Häkchen aus = Rohdaten von BMW, praktisch für eigene Skripte. Von dir umbenannte Variablen behalten ihren Namen.
- **Themen-Ordner** (Standard an): Die Variablen landen in Dummy-Instanzen unter der BMW-Instanz. Die Ordner entstehen automatisch, leere verschwinden wieder. Ausgeschaltet wandern die Variablen zurück direkt unter die Instanz – ID, Archiv und Verknüpfungen bleiben erhalten. Die Ordner kannst du umbenennen oder verschieben.
- **Automatisch sortieren** (Standard an): **Batterie & Laden → Reichweite & Verbrauch → Fahrzeug & Fahrten → Position → Türen, Fenster & Klappen → Klima → Reifen → Service & 12-V-Batterie → Fahrzeuginfo → Sonstiges**, innerhalb eines Themas die wichtigsten Werte oben, der Rest alphabetisch.
- **Darstellungen** setzt das Modul selbst (Einheit, Nachkommastellen, Ja/Nein-Texte). Eine eigene Darstellung, die du an einer Variable einstellst, hat Vorrang und bleibt erhalten.
- Das Formular zeigt oben eine **Überblickszeile** (Stream, Ladestand, Ladestatus, Auto zuletzt live, API-Abrufe). „Einrichtung“ ist nur aufgeklappt, solange du noch nicht angemeldet bist.

### Anmeldung und Verbindung

- Die Anmeldung bleibt gültig, solange Symcon die Tokens regelmäßig erneuert (alle 45 Minuten, dabei wird der Stream kurz und ohne Meldung neu verbunden). War Symcon länger aus (ca. 2 Wochen), einfach neu anmelden.
- Pro BMW ID ist nur **eine** Stream-Verbindung möglich (siehe Einschränkungen).
- BMW trennt den Stream gelegentlich von sich aus („Fehler beim Lesen: End of file“ bzw. „stream truncated“ im Log des Client Socket). Das Modul verbindet automatisch neu, meist innerhalb einer Minute.
- Lehnt BMW die Anmeldung am Stream mehrfach ab, wartet das Modul zunehmend länger bis zum nächsten Versuch (30 s, 1 min, 2 min, dann alle 5 min). Schnelle Wiederholungen können bei BMW sonst zu einer Sperre führen.

## Instanz-Status

| Code | Bedeutung |
|---|---|
| 102 | Angemeldet |
| 104 | Client ID fehlt |
| 201 | Bitte bei BMW anmelden |
| 202 | Anmeldung abgelaufen – neu anmelden |
| 203 | BMW lehnt den Stream ab – „CarData Streaming“ im Portal aktiv? |
| 204 | Warte auf Bestätigung im Browser |
| 205 | Verbindung zum BMW-Stream seit über 10 Minuten unterbrochen – das Modul versucht es weiter |

## Meldungen im Symcon-Log

Auf jede Warnung (gelb) oder Fehlermeldung (rot) folgt eine Erledigt-Meldung, sobald wieder alles läuft – auch nach einem Neustart von Symcon. Sie erscheint lila als Benachrichtigung – wie „Verbindung hergestellt“ von Connect Control (Symcon erlaubt Modulen keine grünen Erfolgsmeldungen).

| Meldung | Farbe | Erledigt-Meldung |
|---|---|---|
| Client Socket: „Fehler beim Lesen …“ (z. B. BMW trennt oder nächtliche Zwangstrennung des Providers; schreibt Symcon selbst) | gelb | „Stream wieder verbunden – alles läuft wieder (unterbrochen seit …, … Min.)“ |
| Verbindung zum BMW-Stream seit … unterbrochen (erst nach 10 Minuten) | gelb | dito |
| Stream lehnt die Verbindung ab | gelb | dito |
| Token-Erneuerung abgelehnt / Anmeldung fehlgeschlagen | rot / gelb | „Anmeldung bei BMW wieder gültig – alles läuft wieder“ |

Das geplante Neuverbinden alle 45 Minuten (neues Token) läuft ohne Meldung. Kurze Aussetzer ohne Fehlermeldung bleiben ebenfalls leise.

## PHP-Befehle

| Befehl | Wirkung |
|---|---|
| `BMWCD_FetchCurrentValues($id);` | Werte einmalig per API abrufen (zählt gegen 50/Tag) |
| `BMWCD_Reconnect($id);` | Stream neu verbinden |
| `BMWCD_RefreshTokens($id);` | Tokens sofort erneuern |
| `BMWCD_DetectVIN($id);` | VIN aus dem BMW-Konto ermitteln (wird verwendet, solange das Feld „VIN“ leer ist) |
| `BMWCD_StartLogin($id);` / `BMWCD_Logout($id);` | Anmelden / Abmelden |

## Fehlersuche

- Ganz unten im Instanz-Formular steht die **installierte Version** (z. B. „Modul 1.0 (Build 18) vom …“) – so siehst du, ob ein Update angekommen ist.
- Was die Instanz gerade tut, zeigt der **Debug** der Instanz (Socket, MQTT, Token, API, Störung). Für Verbindungsprobleme zusätzlich den Debug des Client Socket öffnen.
- Bei Fragen bitte Debug-Ausschnitt und Log-Zeilen mitschicken – vorher GCID und VIN unkenntlich machen.

## Datenschutz

Das Modul spricht nur mit BMW (Anmeldung, Stream, API). Client ID und Tokens liegen in der Instanz in deinem Symcon. Es werden keine Daten an Dritte geschickt.

## Technik

- Stream: MQTT 3.1.1 über TLS zu `customer.streaming-cardata.bmwgroup.com:9000`, Benutzer = GCID, Passwort = id_token, Topic `GCID/VIN`
- Anmeldung: OAuth 2.0 Device Code Flow mit PKCE (`customer.bmwgroup.com/gcdm/oauth/…`)
- API: `api-cardata.bmwgroup.com` (Container + telematicData)
- Das Modul öffnet und schließt seinen Client Socket selbst (bei der Anmeldung, beim Abmelden und zum Neuverbinden) und stellt dort Host, Port und SSL für BMW ein, falls sie nicht passen.
- Variablen bekommen ihre Darstellung vom Modul. Eigene Darstellungen, die du an einer Variable einstellst, bleiben erhalten.

## Danke

Die Liste der BMW-Datenpunkte und ihrer möglichen Werte stammt aus dem offiziellen BMW-CarData-Telematikkatalog, aufbereitet im Projekt [BavarianData](https://github.com/JustChr/BavarianData) (MIT-Lizenz, © Chris Krammer und Mitwirkende). Die deutschen Kurznamen und Übersetzungen sind für dieses Modul neu erstellt.

## Lizenz

CC BY-NC-SA 4.0 – Peter Chrisben

Kein offizielles BMW-Produkt. BMW und MINI sind Marken der BMW AG.
