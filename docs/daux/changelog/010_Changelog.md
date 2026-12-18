---
title: Changelog
---

Alle wichtigen Änderungen an diesem Projekt werden in dieser Datei dokumentiert.

Das Format folgt [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

## [6.0.0.0] - 2026-12-02

### Added
- Twig-Templates für Storefront und Administration sowie Übersetzungsadapter für OXID-7-Admin-Themes ergänzt.
- Freigabe für OXID eShop 7.0 bis 7.6 ergänzt.

### Changed
- Paketstruktur und Installationsroutinen für OXID 7 angepasst.
- Dokumentierte Systemanforderungen auf OXID eShop 7.0 bis 7.6 und PHP 8.0 aktualisiert.

### Fixed
- Kompatibilität der Bestellübersicht im Adminbereich und des OXID-Konfigurationszugriffs korrigiert.
- Doppelte Maskierung der Vorschau-Links in Twig korrigiert.

### Security
- Bestell-IDs werden vor der Bildung von Dateipfaden validiert.

## [5.0.1.0] - 2024-01-30

### Added
- Installierbarkeit mit PHP 8.2 ergänzt.

## [5.0.0.0] - 2023-05-12

### Added
- Installierbarkeit mit OXID eShop 6.3.x bis 6.5.x ergänzt.
- Unterstützung für das Wave-Theme ergänzt.

### Changed
- Dokumentation angepasst und Aktionselemente der Maildarstellung formatiert.

### Fixed
- Schreibfehler korrigiert.

## [4.0.1.1] - 2019-01-10

### Fixed
- Fehlendes Template ergänzt.

## [4.0.1.0] - 2018-12-12

### Added
- Template-Block im Popup ergänzt, um eigene Inhalte einzufügen.
- Aufruf-Link zusätzlich im Backend angezeigt.

### Changed
- Encodings auf UTF-8 umgestellt.

### Fixed
- Fehlenden Namespace ergänzt.

## [4.0.0.1] - 2018-12-10

### Fixed
- Fehlende Datei in der Dokumentation ergänzt und d3FileRegister vervollständigt.

## [4.0.0.0] - 2018-11-28

### Changed
- Modul für OXID eShop 6 und die Installation via Composer angepasst.
- Unterstützung für das Mobile-Theme eingestellt.
- Dokumentation umgestellt.

## [3.1.1.3] - 2016-12-21

### Added
- ionCube-Version ergänzt.
- Verarbeitung inkonsistenter Bestellungen mit fehlender Zahlungsart, Versandart oder Artikelauswahl ergänzt.

## [3.1.1.2] - 2016-08-24

### Fixed
- Groß- und Kleinschreibung für Apache 2.4 korrigiert.

## [3.1.1.1] - 2016-08-22

### Added
- Unterstützung für Apache 2.4 ohne Kompatibilitätsmodus ergänzt.

## [3.1.1.0] - 2016-07-21

### Added
- Unterstützung für das OXID-Flow-Theme ergänzt.

### Removed
- Unterstützung für OXID eShop 4.7.x und 5.0.x eingestellt.

## [3.1.0.0] - 2015-10-28

### Added
- Unterstützung für PHP 5.6 und das Mobile-Theme ergänzt.
- Einstellbaren Pfad für gespeicherte Bestellbestätigungen ergänzt.

### Changed
- Modulsprachdateien optimiert und als Quelldateien beigelegt.
- Performance, Installationsanleitung und Installationsvorprüfung verbessert.

### Fixed
- Aktivprüfung innerhalb der Modulblöcke überarbeitet.
- Fehlende Auswahllisten beim Abrufen älterer Bestellbestätigungen korrigiert.

## [3.0.0.0] - 2014-11-12

### Added
- Nachträgliche Erstellung von Bestellbestätigungs-E-Mails und Templates für OXID 5.2.x und 4.9.x ergänzt.
- Update-Vorprüfung ergänzt.

### Changed
- Moduldateien umstrukturiert und Modulverzeichnis an die Modul-ID angepasst.
- Automatische Installation auf Methoden des D3 Modul-Connectors umgestellt.

## [2.0.0.1] - 2014-08-07

### Added
- Templates für OXID EE 5.0.x und 5.1.x sowie PE 4.8.x ergänzt.
- Kompatibilität mit PHP 5.4 hergestellt.

## [2.0.0.0] - 2013-09-11

### Added
- Automatische Installation ergänzt.

### Changed
- Modul für OXID eShop 4.7 angepasst.

## [1.1.1.0] - 2012-10-12

### Added
- `metadata.php` und Modulbild ergänzt.
- Unterstützung für das mit OXID 4.6.0 eingeführte Verzeichnis `out/<themeName>/tpl/custom` ergänzt.
- Verzeichnisstruktur für `email_order_cust_print.tpl` angepasst.
