# BMW Data Stream (Instanz)

Holt die Fahrzeugdaten live über BMW CarData Streaming. Einrichtung und Hintergründe: siehe [README der Bibliothek](../README.md).

## Einstellungen

| Feld | Bedeutung |
|---|---|
| Client ID | Aus dem BMW-Portal (BMW CarData → CarData Client erstellen) |
| VIN | Leer lassen = automatisch: Das Modul holt die VIN nach der Anmeldung aus dem BMW-Konto und zeigt sie darunter an. Nur bei mehreren Fahrzeugen selbst eintragen |
| Namen und Werte auf Deutsch | Verständliche Namen, übersetzte Textwerte und Ja/Nein-Beschriftungen (Standard an). Aus = BMW-Rohdaten |
| Neue Werte von BMW automatisch als Variable anlegen | Jeder neue Datenpunkt bekommt eine Variable (Standard an) |
| Werte auswählen | Liste aller empfangenen Werte; Häkchen raus + „Änderungen übernehmen“ = Variable wird gelöscht und der Wert ignoriert. Häkchen rein = Variable sofort zurück mit letztem Wert. Neue Werte sind erst einmal sichtbar und erscheinen sofort in der Liste. Archivierte Variablen werden nie gelöscht |
| Abruf über die API | Automatisch nach Fahrtende, bei Ladebeginn/-ende und alle x Stunden (Standard 2) alle angezeigten Werte holen |
| Anzeige → Themen-Ordner | Variablen in Dummy-Instanzen je Thema einsortieren (Standard an) |
| Anzeige → Variablen automatisch sortieren | Ordnet die Variablen nach Themen (Standard an) |
| Anzeige → Zeitpunkt der Messung | Legt zu jedem gemessenen Wert eine Zeitpunkt-Variable an (Standard aus); nicht für Werte, die BMW selbst berechnet. Aus = Zeitpunkt-Variablen werden entfernt |
| Verbindung → Verbindung prüfen alle | MQTT-Keep-Alive (Standard 60 Sekunden) |

## Feste Variablen

| Variable | Bedeutung |
|---|---|
| Verbindung | Verbunden / Verbindet … / Unterbrochen / Anmeldung nötig (ersetzt seit Build 11 „Stream verbunden“) |
| Zuletzt live vom Auto | Wann das Auto zuletzt etwas über den Stream geschickt hat (bis Build 16 „Letzte Daten“) |
| API-Abrufe heute übrig | Verbleibende API-Abrufe des Tages (von 50); Stream-Daten zählen nicht |
| Letzter API-Abruf | Zeitpunkt des letzten Abrufs über die API |

Alle weiteren Variablen entstehen automatisch, sobald BMW den jeweiligen Wert sendet.
