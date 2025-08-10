=== eRecht24 Safe Sharing ===
Contributors: eRecht24, 3UU, starguide
Tags: Shariff, Facebook, Twitter, WhatsApp, share buttons, sharing, privacy, social
Requires at least: 4.9
Requires PHP: 7.0
Tested up to: 5.8.9
Stable tag: 2.0.22
License: MIT
License URI: http://opensource.org/licenses/mit

== Description ==
Dieses Plugin ermöglicht das rechtssichere Platzieren von Share-Buttons für Facebook, Twitter, anderen sozialen Netzwerken und Messengern.

== Installation ==

1. Upload everything to the `/wp-content/plugins/` directory
2. Activate the plugin using the plugins menu in WordPress
3. Use <code>[erechtshare]</code> anywhere in your post and/or use the Shariff settings menu.

To enable it for all posts please check the options in the plugin settings.

== Changelog ==
= 2.0.22 =
- Auf Facebook Graph API v11.0 aktualisiert
- Kleinere Fehler behoben
- Kompatibilität mit WordPress 5.8 getestet

= 2.0.21 =
- Probleme in Verbindung mit dem Plugin "Filebird Pro" behoben
- Kleinere Fehler behoben

= 2.0.20 =
- Probleme behoben, die beim Update von älteren Versionen auftreten konnten
- Kompatibilität mit WordPress 5.7 getestet
- Kompatibilität mit PHP 8 getestet
- Auf Facebook Graph API v6.0 aktualisiert
- Kleinere Fehler behoben

= 2.0.19 =
- Kompatibilität mit WordPress 5.4 getestet
- Aktualisiert: Facebook Graph API v6.0

= 2.0.18 =
- Alle Links auf externe Webseiten haben jetzt das Tag `rel="nofollow noreferrer noopener"`

= 2.0.17 =
- Kompatibilität mit WordPress 5.3.2 getestet
- Deutsche Übersetzung aktualisiert
- Auf der Übersichtsseite der Plugins kann man nun per Link in die Einstellungen des Safe-Sharing Tools navigieren.
- Aktualisiert: Facebook Graph API v5.0
- Aktualisiert: WhatsApp Parameter für URL und Titel vertauscht, damit eine Webseitenvorschau generiert wird.
- Entfernt: Xing Share Counts (Xing hat die API dafür deaktiviert)

= 2.0.16 =
- Kompatibilität mit WordPress 5.3 getestet
- Kompatibilität mit neuem WordPress-Theme "Twenty Twenty" hergestellt

= 2.0.15 =
- Kompatibilität mit WordPress 5.2.4 getestet
- Abhängigkeiten aktualisiert

= 2.0.14 =
- FIX: Die Kompatibiltät mit anderen Plugins, die den "Plugin Update Checker" benutzen, wurde verbessert. Damit sind einige Fehlermeldungen bei der Aktivierung des eRecht24 Safe Sharing Tools behoben.

= 2.0.13 =
- Kompatibilität mit WordPress 5.2.3

= 2.0.12 =
- FIX: Sharelink für WhatsApp funktioniert wieder mit allen Geräten
- UPDATE: auf Facebook Graph API v3.3
- Achtung: Facebook Share Counts benötigen jetzt immer eine App ID und Secrets!

= 2.0.11 =
- Kompatibilität mit WordPress 5.2.2

= 2.0.10 =
- FIX: Pfade zu bestimmten Javascript-Dateien anpassen.

= 2.0.9 =
- HINZUGEFÜGT: Alle deutsche Sprachen: de_AT, de_CH, de_DE_formal, de_CH_informal

= 2.0.8 =
- ENTFERNT: Google+, da die Plattform zum 02.04.2019 deaktiviert wurde
- ENTFERNT: APIs OpenShareCount und NewShareCount, da die Services abgeschaltet wurden
- HINZUGEFÜGT: twitcount.com API für Twitter Share counts
- HINZUGEFÜGT: Neues Theme mit hohem Kontrast
- AKTUALISIERT: WhatsApp Share Link (unterstützt jetzt auch WhatsApp Web)
- AKTUALISIERT: API für Pinterest und Xing für Share Counts
- AKTUALISIERT: Handling bei passwortgeschützten Seiten verbessert

= 2.0.7 =
- ADDED: Integration in den seit WordPress 4.9.6 vorhandenen Leitfaden zur Datenschutzerklärung #18
- FIX: Versionsnummer in Update-Meldungen zum Teil fehlerhaft #21
- FIX: PHP-Notice: Undefined index: shariff3uu #22
- FIX: Info-Button wird nicht angezeigt #13

= 2.0.6 =
- FIX: Kompatibilität mit "Worth The Read"
- FIX: Kompatibilität mit "UX Builder"
- FIX: Xing Share URL aktualisiert
- FIX: Verbesserte Beschreibungen
- FIX: Aktualisierte Übersetzungen, nun 25 Sprachen unterstützt
- FIX: Anzahl der Shares wurde nicht richtig ausgegeben
- ADDED: Automatisches auswählen der Button-Sprache anhand von WPML
- ADDED: Support für "AMP for WP" und "AMP for WordPress"
- ADDED: Alternative Überschriften, wenn Inhalt noch nie geteilt wurde
- ADDED: Einstellungen beim Bearbeiten von Beiträgen (Metabox) ausblenden

= 2.0.5 =
- FIX: Selecting a pinterest image will cause the Safe Sharing Buttons to disappear #6

= 2.0.4 =
- Small fixes for PHP 7.2 compatibility

= 2.0.3 =
- Replace icons
- Fix update message

= 2.0.2 =
- add missing translations

= 2.0.1 =
- add icons
- complete rewrite of plugin
