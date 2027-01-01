# Versions-Historie

- 2.0.2 @ 01.01.2027 13:36
  - update submodule CommonStubs
    - Konstanten `OBJECTID_INVALID`/`OBJECTID_MIN`/`OBJECTID_MAX`, Stand der Umstellung in `Migrate()`
    - Übersetzung: Schaltfläche „Update abschließen“
    - nur noch IPSModuleStrict
    - Fix: Maskierung in Debug-Ausgaben

- 2.0.1 @ 26.12.2026 15:49
  - Fix: Abbruch im IO („Return value must be of type string“), wenn eine Abfrage der Cloud scheiterte
  - Neu: Passwort im Formular verdeckt, mit _einblenden_ lesbar
  - Änderung: Konfigurator: Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_ im neuen Panel „Protokollierung und Debug“ statt im Experten-Bereich; Liste 5 bis 20 Zeilen hoch
  - Änderung: IO, Gerät: Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_ im Panel „Protokollierung und Debug“ statt im Experten-Bereich
  - interne Änderungen
    - `curl_close()` entfernt (ohne Wirkung seit PHP 8.0)
    - Übersetzungsdateien: eindeutige Gliederungs-Marker (gültiges JSON)
  - update submodule CommonStubs
    - Panel „Protokollierung und Debug“ mit Modul-Informationen/Ressourcenverbrauch, verdeckte Felder mit _einblenden_, Zuordnung des WebHooks prüfbar, Listen im Formular (Referenzen, Ressourcenverbrauch) 5 bis 20 Zeilen hoch

- 2.0 @ 20.12.2026 13:16
  - Änderung: Umstellung auf die Basisklasse `IPSModuleStrict`
    - die Statusvariablen sind schreibgeschützt, `SetValue()` aus eigenen Skripten ist nicht mehr möglich
    - die übergeordnete Instanz wird beim Anlegen über die Konsole vorgeschlagen
  - Änderung: Mindestversion Symcon 8.2
  - interne Änderungen
  - update submodule CommonStubs
    - Unterstützung von `IPSModuleStrict`
    - Hilfsfunktionen für den Datenfluss (HEX-Kodierung bei `IPSModuleStrict`)
    - Fix: Datenfluss mit sehr großen Datenpaketen

- 1.14 @ 18.12.2026 15:00
  - Neu: optional Darstellungen statt Variablenprofilen (ab Symcon 9.0; Voreinstellung bei neuen Instanzen); bei Darstellungen werden keine Variablenprofile mehr angelegt, nicht mehr benutzte lassen sich im Experten-Bereich löschen
  - Änderung: Konfigurationsformular: Panel „Protokollierung und Debug“ (API-Aufrufe sammeln, Meldung bei inaktivem Gateway, Zugangsdaten unmaskiert anzeigen), Modul-Informationen und Ressourcenverbrauch im Experten-Bereich, Version in der Kopfzeile
  - Änderung: Variablenprofile werden nur noch von der Geräte-Instanz und erst beim Übernehmen der Konfiguration angelegt
  - Änderung: Mindestversion Symcon 8.0
  - interne Änderungen
  - Änderung: Voreinstellung „Darstellungen statt Variablenprofilen“ jetzt über `Migrate()`: bestehende Instanzen behalten beim Update verlässlich die Variablenprofile, neue Instanzen erhalten Darstellungen
  - update submodule CommonStubs
    - Darstellungen statt Variablenprofilen
    - Formular: Panel „Protokollierung und Debug“, Modul-Informationen als Dialog und auch im Debug
    - Darstellungen: negative Werte in roter Schrift, Wertanzeige mit Abstufung der Einheit
    - Darstellungen: bei abgeschaltetem Gerät (ohne Aktion) Wertanzeige mit Text statt Aufzählung
    - Prüfung von Werten gegen die Profil-Definition auch ohne angelegtes Variablenprofil
    - Darstellungen: Hilfsfunktion für eine Dauer mit Abstufung der Zeiteinheit
    - Darstellungen: bei Einheit dBm keine rote Schrift für negative Werte
    - Darstellungen: Hilfsfunktion für eine Datenrate mit Abstufung der Einheit
    - bestehende Instanzen behalten beim Update die Variablenprofile (über `Migrate()`)

- 1.13 @ 03.12.2026 10:08
  - Fix: Befehle (Ein/Aus, Betriebsart, Lüfterstufe, Display, Lichterkennung) wurden immer als erfolgreich gewertet und die Variable gesetzt, auch wenn der Befehl fehlschlug; jetzt wird die Antwort der Cloud bzw. des Gerätes ausgewertet
  - Fix: ein abgelaufenes Token bei Gerätebefehlen wurde nicht erkannt; jetzt wird neu angemeldet und der Befehl einmal wiederholt
  - Fix: eine ungültige Antwort der Cloud (kein JSON) führte zu einem PHP-Fehler
  - Fix: bei einem Fehler beim Abruf der Geräteliste blieb die Sperre (Semaphore) belegt, nachfolgende Abrufe scheiterten
  - Fix: ohne Antwort des Gerätes wird der Status nicht mehr als aktualisiert ("Letzte Aktualisierung") markiert
  - Fix: der Aktualisierungs-Timer wird beim Systemstart nur bei aktiver Instanz gestartet
  - Änderung: ist das Gerät ausgeschaltet, sind Betriebsart, Lüfterstufe, Display und Lichterkennung nicht bedienbar (wie in der VeSync-App); das Gerät lehnt solche Befehle ab bzw. ignoriert sie
  - Änderung: die Betriebsart "Aus" entfällt (das Gerät kennt sie nicht, Befehle wurden abgelehnt); Ein/Aus über die Variable "Power". Die Variablenprofile 'VeSync.WorkMode01234', 'VeSync.WorkMode0123' und 'VeSync.WorkMode013' werden beim Abschließen des Updates angepasst
  - Neu: Vital 200S (wie Vital 100S, ungetestet)
  - Neu: Zugangsdaten (Token, Passwort) werden im Debug maskiert; im Panel "Information" lassen sie sich für eine einstellbare Zeit (in Stunden) unmaskiert anzeigen
  - Änderung: Bezeichnung "Wifi Signalstärke" → "WLAN-Signalstärke" (nur bei neu angelegten Variablen)
  - Änderung: Versions-Historie aus dem README in CHANGELOG.md verschoben; README korrigiert (Installations-URL u. a.)
  - Änderung: die Geräteliste (für WLAN-Signalstärke bzw. Lüfterstufe der Core-Modelle) wird 30 Sekunden zwischengespeichert, so dass sich mehrere Geräte im selben Intervall einen Abruf teilen; nach einem Befehl wird sie neu geholt
  - interne Änderungen
  - update submodule CommonStubs
    - MaskSecrets(): Geheimnisse in Debug-Ausgaben ausblenden, optional zeitweise unmaskiert (Schalter über GetInformationFormAction(true))
    - GetOAuthState(), CheckOAuthState(), ClearOAuthState()
    - GetArrayElem() korrigiert
    - GitHub-Action und Submodul .style entfernt
    - README überarbeitet, UnregisterOAuth(), Fix UnregisterHook()

- 1.12 @ 09.11.2026 17:20
  - Fix: Anpassung an geänderte API

- 1.11 @ 11.05.2026 15:02
  - Fix: Änderung von deprecated php code
  - update submodule CommonStubs

- 1.10 @ 11.11.2025 07:50
  - Neu: Core 600S hinzugefügt
  - update submodule CommonStubs

- 1.9 @ 03.01.2025 14:17
  - update submodule CommonStubs

- 1.8.1 @ 27.07.2024 17:51
  - Fix: Übernahme der aktuellen Lüfterstufe ("fanSpeedLevel") vom Core?00S korrigiert
  - update submodule CommonStubs

- 1.8 @ 08.05.2024 11:21
  - Fix: Übernahme der aktuellen Lüfterstufe vom Core?00S korrigiert

- 1.7 @ 23.04.2024 08:06
  - Neu: Core 200S hinzugefügt
  - Fix: Lüfterstufen des Core300S angepasst

- 1.6 @ 19.04.2024 10:05
  - Fix: Korrektur der Variablenprofile 'VeSync.SpeedLevel123', 'VeSync.SpeedLevel1234'

- 1.5 @ 18.04.2024 07:29
  - Neu: Core 400S hinzugefügt
  - update submodule CommonStubs

- 1.4 @ 07.02.2024 17:46
  - Fix: Absicherung von Zugriffen auf andere Instanzen in Konfiguratoren
  - Änderung: Medien-Objekte haben zur eindeutigen Identifizierung jetzt ebenfalls ein Ident
  - Neu: Schalter, um Daten zu API-Aufrufen zu sammeln
    Die API-Aufruf-Daten stehen nun in einem Medienobjekt zur Verfügung
  - update submodule CommonStubs

- 1.3 @ 02.01.2024 11:56
  - Verbesserung: Umsetzung der numerischen Stufen von "AQLevel" in entsprechenden Text

- 1.2 @ 22.12.2023 10:43
  - Neu: Core 300S hinzugefügt

- 1.1 @ 09.12.2023 16:40
  - Fix: ein Gerät, das nicht erreichbar ist (z.B. stromlos), wurde als HTTP-Fehler gewertet

- 1.0 @ 05.12.2023 09:50
  - Initiale Version
