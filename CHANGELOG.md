# Changelog

## Version 1.0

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
