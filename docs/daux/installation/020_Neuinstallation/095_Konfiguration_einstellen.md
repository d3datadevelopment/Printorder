---
title: Konfiguration einstellen
---

### Backend

* ID des verwendeten Themes eintragen:

    [ Erweiterungen ] -> [ Module ] -> [ {$menutitle} ] -> [ Tab: Einstell. ] -> [ Option: Template-Blöcke dem eigenen Theme zuordnen (Einstellung nur für dieses Modul) ]

* Pfad für die Ablage der Bestellbestätigungen hinterlegen:

    [ (D3) Module ] -> [ {$menutitle} ] -> [ Einstellungen ] -> [ Stamm]

    Wählen Sie nach Möglichkeit einen Pfad außerhalb des öffentlich erreichbaren Webroots. Das Modul legt im Ablageordner eine `.htaccess` an, die direkten Dateiabruf für Apache-Webserver sperrt.

    **Nginx:** Nginx wertet `.htaccess`-Dateien nicht aus. Liegt der Ablageordner innerhalb des Webroots oder ist er über eine URL erreichbar, sperren Sie dessen URL-Pfad in der Nginx-Konfiguration. Fügen Sie die Regel in den passenden `server`-Block ein und ersetzen Sie den Beispielpfad durch den URL-Pfad, unter dem Ihr Bestellarchiv erreichbar wäre:

    ```nginx
    location ^~ /GEHEIMER-ARCHIV-URL/ {
        deny all;
    }
    ```

    Prüfen Sie die Nginx-Konfiguration mit `nginx -t` und laden Sie sie anschließend neu. Die Regel muss dem tatsächlichen URL-Pfad entsprechen; der Dateisystempfad aus der Moduleinstellung ist nicht zwingend derselbe.
     
