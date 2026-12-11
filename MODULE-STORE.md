# BMW Data Stream – Prüfung für den Module Store

Erste Prüfung: 09.10.2026 (Build 10) gegen die Store-Regeln (Symcon-Doku „SDK-PHP → Store → Einreichen“).
Stand: 10.12.2026, Build 21 – die drei Pflichtpunkte sind behoben.

## Behoben in Build 16

### 1. Liste „Werte auswählen“
- Vorher: `SyncValueSelection()` schrieb die Liste per `IPS_SetProperty` + `IPS_ApplyChanges` in die eigene Eigenschaft.
- Jetzt: Die Liste hat `loadValuesFromConfiguration: false`. `GetConfigurationForm()` baut die Zeilen aus allen bekannten Datenpunkten (Attribut `Descriptors`) auf und legt die gespeicherte Auswahl über den BMW-Schlüssel (`Descriptor`) darüber. Fehlende Einträge gelten als „anzeigen“. Gespeichert wird nur, wenn der Benutzer übernimmt.

### 2. VIN
- Vorher: `DetectVIN()` schrieb die gefundene VIN per `IPS_SetProperty` in das Feld „VIN“.
- Jetzt: Die VIN landet im Attribut `DetectedVIN`. Verwendet wird `Feld VIN ?: DetectedVIN`. Das Formular zeigt die erkannte VIN in einem Label unter dem Feld.

### 3. Darstellungen
- Vorher: `SetVarPresentation()` setzte `IPS_SetVariableCustomProfile`/`IPS_SetVariableCustomPresentation` (Benutzer-Ebene), bei Ja/Nein-Werten in jedem `ApplyChanges`.
- Jetzt: Variablen werden immer über `RegisterVariable*()` direkt unter der Instanz angelegt und danach per `IPS_SetParent` in den Themen-Ordner verschoben. Ändert sich die Darstellung (Schlüssel `ps` in `Meta`), wird die Variable kurz unter die Instanz geholt, neu registriert und zurückgelegt (`MaintainPresentation()`). ID, Name, Position, Archiv und Verknüpfungen bleiben erhalten. Die Custom-Funktionen kommen im Modul nicht mehr vor.

## Grauzone – beim Einreichen erwähnen

### 4. Client Socket
- `ConfigureSocket()` setzt am eigenen Client Socket `Open` (Anmelden, Abmelden, Neuverbinden) und Host/Port/SSL nur, wenn sie nicht zu BMW passen. `GetConfigurationForParent()` liefert dieselben Werte.
- Text für die Einreichung: „Das Modul öffnet und schließt den eigenen, per RequireParent angelegten Client Socket, weil sich das Passwort (id_token) stündlich ändert und die MQTT-Anmeldung im Modul selbst erfolgt.“

### 5. Lesen der library.json
- `VersionText()` liest die installierte `library.json` (nur lesend) für die Versionszeile im Formular. Gleiches Muster wie in anderen Store-Modulen.

## In Ordnung
- Nur `<?php`, kein `IPS_LogMessage`, keine Ereignisse (nur `RegisterTimer`), kein Schreiben von Dateien.
- Kein `IPS_SetProperty`/`IPS_ApplyChanges` auf die eigene Instanz.
- Themen-Ordner sind Dummy-Instanzen **unter** der Instanz, also eigene Objekte.
- Namen werden nur nachgezogen, wenn noch der automatische Name drinsteht. Eigene Namen bleiben.
- Markenhinweis steht im README.
- Eingabefeld-Beschriftungen höchstens 38 Zeichen.

## Für die Einreichung
- Bundle-ID: `io.github.peterchrisben.bmwcardata`
- Store-Name: „BMW Data Stream“ (ohne „Symcon“; klar unterscheidbar vom Modul „BMW CarData“ eines anderen Entwicklers). Instanz-Alias, Modulname (Spalte „Typ“) und Bibliotheksname ebenso (Build 20). Nur das GitHub-Repo heißt weiter BMWCarData.
- Kategorien: Geräte, Energie
- Lokalisierung: Deutsch (Doku-Link: README auf GitHub)
- Kanal: Beta
