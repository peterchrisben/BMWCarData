# BMWCarData

Aktuelle Version: 1.0 (Build 1)

Fahrzeugdaten von BMW (und MINI) **live** in IP-Symcon – direkt über die offizielle Schnittstelle **BMW CarData Streaming**.
Kein Smartcar, kein Zusatzdienst, keine Kosten.

## Was das Modul kann

- Anmeldung bei BMW direkt aus dem Instanz-Formular (Code im Browser bestätigen – fertig)
- Live-Daten per Stream: Sobald sich im Auto ein Wert ändert, schickt BMW ihn an Symcon
- Alle Werte, die du im BMW-Portal für den Datenstrom auswählst, werden automatisch als Variablen angelegt (mit deutschen Namen für die wichtigsten Werte, z. B. Ladestand, Reichweite, Kilometerstand, Türen, Reifendruck, Position)
- Tokens werden automatisch erneuert, die Verbindung wird überwacht und bei Bedarf neu aufgebaut
- Optional: Werte einmalig über die CarData-API abrufen (für einen ersten Stand; BMW erlaubt 50 Abrufe pro Tag)

Nur lesend – BMW CarData erlaubt keine Befehle an das Fahrzeug.

## Voraussetzungen

- IP-Symcon ab 8.0
- BMW ID, mit der das Fahrzeug in der My-BMW-App verknüpft ist (Hauptnutzer)
- Fahrzeug mit BMW CarData (in Deutschland/EU verfügbar)

## Einrichtung

### 1. Im BMW-Portal

1. Auf **bmw.de** mit der BMW ID anmelden → **Meine Fahrzeuge** → Fahrzeug → **BMW CarData**.
2. Unter „Technischer Zugriff auf BMW CarData“ auf **CarData Client erstellen** klicken.
3. Die **Client ID** kopieren.
4. **CarData API** und **CarData Streaming** einschalten (zwischen den beiden Schaltern ein paar Sekunden warten).
5. **Datenstrom konfigurieren**: alle Werte anhaken, die in Symcon ankommen sollen.

### 2. In Symcon

1. Instanz **BMW CarData** hinzufügen. Der benötigte Client Socket wird automatisch angelegt und eingerichtet.
2. **Client ID** eintragen → Änderungen übernehmen.
3. **Bei BMW anmelden** klicken. Es erscheinen ein Code und ein Link.
4. Link im Browser öffnen, mit der BMW ID anmelden und den Code bestätigen.
5. Die Instanz meldet sich innerhalb weniger Sekunden selbst, trägt die VIN ein und verbindet den Stream.
6. Optional unter „Weitere Aktionen“: **Aktuelle Werte jetzt abrufen**, damit die wichtigsten Werte sofort da sind.

Danach erscheinen die Variablen nach und nach – immer dann, wenn das Auto einen Wert sendet (vor allem beim Fahren, Laden, Ab- und Aufschließen).

## Gut zu wissen

- BMW schickt nur **Änderungen**. Ein parkendes Auto sendet wenig.
- Die Anmeldung bleibt gültig, solange Symcon die Tokens regelmäßig erneuert. War Symcon länger aus (ca. 2 Wochen), einfach neu anmelden.
- Pro CarData Client ist nur **eine** Stream-Verbindung sinnvoll. Wer den Stream parallel z. B. in Home Assistant nutzt, legt dafür einen eigenen Client an.
- Variablen, die du nicht brauchst, kannst du einfach löschen. Möchtest du keine neuen mehr bekommen, nimm das Häkchen „Neue Werte automatisch als Variablen anlegen“ raus.

## Instanz-Status

| Code | Bedeutung |
|---|---|
| 102 | Angemeldet |
| 104 | Client ID fehlt |
| 201 | Bitte bei BMW anmelden |
| 202 | Anmeldung abgelaufen – neu anmelden |
| 203 | BMW lehnt den Stream ab – „CarData Streaming“ im Portal aktiv? |
| 204 | Warte auf Bestätigung im Browser |

## PHP-Befehle

| Befehl | Wirkung |
|---|---|
| `BMWCD_FetchCurrentValues($id);` | Werte einmalig per API abrufen (zählt gegen 50/Tag) |
| `BMWCD_Reconnect($id);` | Stream neu verbinden |
| `BMWCD_RefreshTokens($id);` | Tokens sofort erneuern |
| `BMWCD_DetectVIN($id);` | VIN aus dem BMW-Konto übernehmen |
| `BMWCD_StartLogin($id);` / `BMWCD_Logout($id);` | Anmelden / Abmelden |

## Technik

- Stream: MQTT 3.1.1 über TLS zu `customer.streaming-cardata.bmwgroup.com:9000`, Benutzer = GCID, Passwort = id_token, Topic `GCID/VIN`
- Anmeldung: OAuth 2.0 Device Code Flow mit PKCE (`customer.bmwgroup.com/gcdm/oauth/…`)
- API: `api-cardata.bmwgroup.com` (Container + telematicData)

## Lizenz

CC BY-NC-SA 4.0 – Christian Kurscheid (Symcon: Peter Chrisben)

Kein offizielles BMW-Produkt. BMW und MINI sind Marken der BMW AG.
