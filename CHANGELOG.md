# Changelog

## Version 1.0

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
