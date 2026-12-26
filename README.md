[![IPS-Version](https://img.shields.io/badge/Symcon_Version-8.2+-red.svg)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
![Code](https://img.shields.io/badge/Code-PHP-blue.svg)
[![License](https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-green.svg)](https://creativecommons.org/licenses/by-nc-sa/4.0/)

## Dokumentation

**Inhaltsverzeichnis**

1. [Funktionsumfang](#1-funktionsumfang)
2. [Voraussetzungen](#2-voraussetzungen)
3. [Installation](#3-installation)
4. [Funktionsreferenz](#4-funktionsreferenz)
5. [Konfiguration](#5-konfiguration)
6. [Anhang](#6-anhang)
7. [Versions-Historie](#7-versions-historie)

## 1. Funktionsumfang

## 2. Voraussetzungen

- Symcon ab Version 8.2
- ein Produkt, das mit der VeSync-Cloud verbunden ist

Hinweis: Die Statusvariablen werden ausschließlich vom Modul beschrieben; ein `SetValue()` aus eigenen Skripten auf diese Variablen ist nicht möglich (ab Version 2.0).

Getestet wurde das Modul bisher mit:

| Hersteller | Bereich        | Modell |
| :--------- | :------------- | :----- |
| levoit     | Luftreiniger   | Vital 100S |
| levoit     | Luftreiniger   | Core 300S |

Unterstützt, aber nicht getestet: Core 200S, Core 400S, Core 600S, Vital 200S.

Es sollte bei den anderen Luftreinigern von levoit recht einfach sein, diese mit aufzunehmen, bei anderen Geräten, die in VeSync integriert sind, muss eine Anschlussmöglichkeit geprüft werden.
Bei Bedarf bitte an den Autor wenden.

Das Modul basiert unter anderem auf Informationen aus dem Projekt [pyvesync](https://pypi.org/project/pyvesync).

## 3. Installation

### a. Installation des Moduls

Im [Module Store](https://www.symcon.de/service/dokumentation/komponenten/verwaltungskonsole/module-store/) ist das Modul unter dem Suchbegriff *VeSync* zu finden.<br>
Alternativ kann das Modul über [Module Control](https://www.symcon.de/service/dokumentation/modulreferenz/module-control/) unter Angabe der URL `https://github.com/demel42/IPSymconVeSync.git` installiert werden.

### b. Einrichtung in IPS

## 4. Funktionsreferenz

alle Funktionen sind über _RequestAction_ der jew. Variablen ansteuerbar

## 5. Konfiguration

### VeSyncIO

#### Properties

| Eigenschaft            | Typ      | Standardwert | Beschreibung |
| :--------------------- | :------  | :----------- | :----------- |
| Instanz deaktivieren   | boolean  | false        | Instanz temporär deaktivieren |
|                        |          |              | |
| Zugangsdaten           |          |              | Benutzername und Passwort der VeSync-Cloud; Passwort verdeckt, mit _einblenden_ lesbar |
|                        |          |              | |
| API-Aufrufe sammeln    | boolean  | true         | Daten zu den API-Aufrufen in einem Medienobjekt sammeln _[1]_ |

_[1]_: Panel _Protokollierung und Debug_: hier stehen auch die Schaltflächen zum Anzeigen bzw. Löschen der API-Aufruf-Statistik (sofern aktiviert) sowie zum befristeten unmaskierten Anzeigen von Zugangsdaten/Token im Debug (Fehlersuche).

#### Actions

| Bezeichnung    | Beschreibung |
| :------------- | :----------- |
| Zugang testen  | Zugang zur VeSync-Cloud testen |
| Experten-Bereich | Token löschen |
| Modul-Informationen, Ressourcenverbrauch | Panel _Protokollierung und Debug_ |

Zugangsdaten (Token, Passwort) werden im Debug maskiert ausgegeben. Im Panel „Protokollierung und Debug“ lassen sie sich für eine einstellbare Zeit (in Stunden) unmaskiert anzeigen; ein Neustart setzt das zurück.

### VeSyncConfig

| Eigenschaft | Typ      | Standardwert | Beschreibung |
| :---------- | :------  | :----------- | :----------- |
| Kategorie   | integer  | 0            | Kategorie im Objektbaum, unter dem die Instanzen angelegt werden _[2]_ |

_[2]_: nur bis IPS-Version 7 vorhanden, danach ist eine Einstellmöglichkeit Bestandteil des Standard-Konfigurators

Im Panel _Protokollierung und Debug_ stehen die Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_.

### VeSyncDevice

#### Properties

| Eigenschaft              | Typ      | Standardwert | Beschreibung |
| :----------------------- | :------  | :----------- | :----------- |
| Instanz deaktivieren     | boolean  | false        | Instanz temporär deaktivieren |
|                          |          |              | |
| Basis-Konfiguration      |          |              | Basis-Konfiguration, gesetzt durch den Konfigurator |
|                          |          |              | |
| Aktualisierungsintervall | integer  | 60           | Abrufintervall in Sekunden |
| Darstellungen statt Variablenprofilen verwenden | boolean | _[3]_ | ab Symcon 9.0 _[3]_ |
| Meldung bei inaktivem Gateway | boolean | true    | Meldung im Log, wenn die I/O-Instanz nicht aktiv ist (Panel _Protokollierung und Debug_) |

_[3]_: Darstellungen statt Variablenprofilen<br>
Variablen erhalten statt der Variablenprofile eine Darstellung (ohne Aktion _Wertanzeige_, mit Aktion _Aufzählung_ bzw. _Schalter_), ebenso die Variablen mit Standardprofilen (`~Switch`, `~UnixTimestamp`).
Bei Darstellungen legt das Modul keine Variablenprofile an; vorhandene bleiben erhalten und lassen sich im Experten-Bereich mit „Nicht mehr benutzte Variablenprofile löschen“ entfernen (nur Profile, die keine Variable mehr verwendet; Verwendung z. B. in Skripten wird nicht geprüft).
Voreinstellung: bei einer neu angelegten Instanz Darstellungen, bei bestehenden Instanzen weiterhin Variablenprofile. Eine eigene Darstellung bzw. ein eigenes Profil an einer Variable hat Vorrang.

#### Aktionen

| Bezeichnung         | Beschreibung |
| :------------------ | :----------- |
| aktualisiere Status | Geräte-Status abfragen |
| Experten-Bereich    | Variablenprofile erneut einrichten bzw. nicht mehr benutzte löschen |
| Modul-Informationen, Ressourcenverbrauch | Panel _Protokollierung und Debug_ |

### Variablenprofile

Es werden folgende Variablenprofile angelegt (nur ohne Darstellungen, s. _[3]_):
* Boolean<br>
VeSync.OnOff

* Integer<br>
VeSync.AQLevel,
VeSync.AQValue,
VeSync.Percent,
VeSync.PM25,
VeSync.SpeedLevel123,
VeSync.SpeedLevel1234,
VeSync.Wifi,
VeSync.WorkMode013,
VeSync.WorkMode0123,
VeSync.WorkMode01234

## 6. Anhang

### Quellen

https://github.com/webdjoe/pyvesync.git

### GUIDs
- Modul: `{20EF9EEF-5E6E-F702-AAFC-86E3A39AE1E2}`
- Instanzen:
  - VeSyncIO: `{0E57FA4B-B212-E8E7-715D-4F5BA30C7817}`
  - VeSyncConfig: `{845E5FD0-C11E-6405-472A-F3E20EBC2A46}`
  - VeSyncDevice: `{BA4E3595-F713-49CD-D25D-53813601D88E}`
- Nachrichten:
  - `{DEC26699-97AD-BBF3-1764-2E443EC8E1C4}`: an VeSyncIO
  - `{36130503-6A92-BA52-AB31-6D24AFBAA9ED}`: an VeSyncConfig, VeSyncDevice

## 7. Versions-Historie

Siehe [CHANGELOG.md](CHANGELOG.md).
