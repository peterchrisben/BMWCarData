# BMW CarData (Instanz)

Holt die Fahrzeugdaten live über BMW CarData Streaming. Einrichtung und Hintergründe: siehe [README der Bibliothek](../README.md).

## Einstellungen

| Feld | Bedeutung |
|---|---|
| Client ID | Aus dem BMW-Portal (BMW CarData → CarData Client erstellen) |
| Fahrgestellnummer (VIN) | Leer lassen – wird nach der Anmeldung automatisch eingetragen |
| Namen und Werte auf Deutsch anzeigen | Verständliche Namen, übersetzte Textwerte und Ja/Nein-Beschriftungen (Standard an). Aus = BMW-Rohdaten |
| Neue Werte automatisch als Variablen anlegen | Jeder neue Datenpunkt aus dem Stream bekommt eine Variable |
| Werte auswählen | Liste aller empfangenen Werte; Häkchen raus + „Änderungen übernehmen“ = Variable wird gelöscht und der Wert ignoriert. Häkchen rein = Variable sofort zurück mit letztem Wert. Neue Werte sind erst einmal sichtbar |
| Anzeige → Themen-Ordner | Variablen in Dummy-Instanzen je Thema einsortieren (Standard an) |
| Anzeige → Variablen automatisch sortieren | Ordnet die Variablen nach Themen (Standard an) |
| Anzeige → Zeitpunkt der Messung | Legt zu jedem Wert eine Zeitpunkt-Variable an |
| Verbindung → Verbindung prüfen alle | MQTT-Keep-Alive (Standard 60 Sekunden) |

## Feste Variablen

| Variable | Bedeutung |
|---|---|
| Stream verbunden | Verbindung zum BMW-Stream steht |
| Letzte Daten | Zeitpunkt der letzten empfangenen Werte |
| API-Abrufe heute übrig | Verbleibende API-Abrufe des Tages (von 50); Stream-Daten zählen nicht |

Alle weiteren Variablen entstehen automatisch, sobald BMW den jeweiligen Wert sendet.
