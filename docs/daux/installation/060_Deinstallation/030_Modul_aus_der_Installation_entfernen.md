---
title: Modul aus der Installation entfernen
---

### **auf der Kommandozeile**

Starten Sie die Konsole Ihres Webservers und wechseln Sie in das Hauptverzeichnis Ihres Shops (oberhalb des `source`- und `vendor`-Verzeichnisses). Führen Sie dort diesen Befehl aus:

```Bash
php composer remove {$composerident}
``` 

> [i] Benötigt Ihre Installation einen anderen Aufruf von Composer, ändern Sie den Befehl bitte entsprechend ab. Für weitere Optionen dieses Befehls lesen Sie bitte die [Dokumentation von Composer](https://getcomposer.org/doc/03-cli.md#remove).
