# BMWCarData – Prüfung für den Module Store

Stand: 09.10.2026, geprüft wurde Version 1.0 Build 10 gegen die Store-Regeln (Symcon-Doku „SDK-PHP → Store → Einreichen“).
Das ist nur eine Notiz. Am Code wurde nichts geändert. Die Punkte müssen vor einer Einreichung behoben werden.

## Muss geändert werden

### 1. Modul schreibt eigene Properties: Liste „Werte auswählen“
- **Wo:** `BMWCarData/module.php` → `SyncValueSelection()`. Die Funktion wird in `ApplyChanges()` und über den Timer `SyncSelection` aufgerufen und schreibt `IPS_SetProperty($this->InstanceID, 'ValueSelection', …)` + `IPS_ApplyChanges`.
- **Regel:** Properties gehören nach dem Anlegen dem Benutzer, `IPS_SetProperty`/`IPS_ApplyChanges` im Modul ist nicht erlaubt.
- **Lösung:**
  - Die Liste nur in der **Anzeige** vollständig machen: In `GetConfigurationForm()` die `values` aus allen bekannten Datenpunkten aufbauen und die gespeicherte Auswahl darüberlegen.
  - Gespeichert wird erst, wenn der Benutzer „Übernehmen“ drückt.
  - Beim Lesen Abweichungen tolerieren: Ein Datenpunkt, der in der Liste fehlt, gilt als „anzeigen“.
  - Neue Werte als Attribut merken (gibt es schon: `Descriptors`).
  - Das bekannte Problem „Symcon ordnet Zeilen nach Zeilennummer zu“ lässt sich umgehen, wenn jede Zeile ihre Kennung (`Descriptor`) als Spalte mitführt und beim Lesen per Kennung statt per Index zugeordnet wird.

### 2. Modul schreibt eigene Property: VIN
- **Wo:** `DetectVIN()`, das nach der Anmeldung automatisch aufgerufen wird und auch per Knopf „VIN aus dem BMW-Konto holen“. Dort `IPS_SetProperty($this->InstanceID, 'VIN', …)` + `IPS_ApplyChanges`.
- **Regel:** wie Punkt 1.
- **Lösung:**
  - Gefundene VIN in ein Attribut schreiben (z. B. `DetectedVIN`). Verwendet wird `Property VIN ?: Attribut DetectedVIN`. Das Feld bleibt so leer = automatisch, wie es im Formular heißt.
  - Im Formular per `UpdateFormField('VIN', 'value', …)` nur vorschlagen.

### 3. Darstellungen werden bei jedem Übernehmen neu gesetzt
- **Wo:**
  - `CreateVar()` → `SetVarPresentation()` (`IPS_SetVariableCustomProfile`/`IPS_SetVariableCustomPresentation`) für Variablen in Themen-Ordnern.
  - Zusätzlich `ApplyTranslation()`, das in jedem `ApplyChanges` läuft. Es setzt bei allen Bool-Variablen die Darstellung erneut.
  - Außerdem `EnsureFloatPresentation()`.
- **Regel:** Profil und Darstellung gehören dem Benutzer. Ändert er sie, setzt das Modul sie zurück. Außerdem schreibt das Modul in die *benutzerdefinierte* Darstellung statt in die des Moduls.
- **Lösung (wie in SYM3DC Build 10):**
  - Variablen immer mit `RegisterVariable*()` direkt unter der Instanz anlegen bzw. pflegen und danach per `IPS_SetParent` in den Themen-Ordner verschieben. ID, Archiv und Verknüpfungen bleiben dabei erhalten.
  - Variablen im Ordner nur dann kurz zurückholen und neu registrieren, wenn sich die Darstellung wirklich geändert hat. Das wird über eine Versionsnummer bzw. den gemerkten Schlüssel `ps` in `Meta` erkannt.
  - Danach `IPS_SetVariableCustomProfile` und `IPS_SetVariableCustomPresentation` ganz entfernen.

## Grauzone – beim Einreichen erklären oder umbauen

### 4. Client Socket wird vom Modul eingestellt
- **Wo:** `ConfigureSocket()`. Dort `IPS_SetProperty($parentID, 'Host'/'Port'/'Open'/SSL …)` + `IPS_ApplyChanges($parentID)`.
- **Bewertung:** Das Verbot betrifft die eigenen Properties, der Socket ist der eigene Parent. Trotzdem gibt es dafür den vorgesehenen Weg.
- **Lösung:**
  - `GetConfigurationForParent()` implementieren. Diese Funktion liefert Host, Port und SSL als JSON, und Symcon übernimmt das selbst.
  - Bleibt nur noch `Open` übrig. Das ist üblich, sollte aber in der Beschreibung erwähnt werden.

## In Ordnung
- Nur `<?php`, kein `IPS_LogMessage`, keine Ereignisse (nur `RegisterTimer`), kein Dateizugriff.
- Themen-Ordner sind Dummy-Instanzen **unter** der Instanz, also eigene Objekte.
- Namen werden nur nachgezogen, wenn noch der automatische Name drinsteht. Eigene Namen bleiben.
- Markenhinweis steht im README („Kein offizielles BMW-Produkt …“).
- Für die Einreichung:
  - Bundle-ID z. B. `de.kurscheid.bmwcardata`
  - Store-Name ohne „Symcon“
  - Lokalisierung Deutsch
