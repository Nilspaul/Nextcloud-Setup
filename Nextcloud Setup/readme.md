

Die App verwendet für die Kommunikation einen Cloufflare Tunnel. Diesen kann man sich erstellen: https://developers.cloudflare.com/cloudflare-one/networks/connectors/cloudflare-tunnel/get-started/create-remote-tunnel/

Nach dem erstellen muss im Ordner cloudflared eine config.yml, eine cert.pem und eine <myKey>.json abliegen. 

Im Ordner nextcloudData liegen alle relevanten Ornder für den Betrieb von nextcloud bereit. Beim erstmaligen Starten und installieren von benötigten Inhalten, werden die entsprechenden Dateien in diesen Verzeichnissen angelegt. Hier muss nur /config/config.php entsprechend angepasst werden. 

Nginx dient als reverse-proxy und handled und ist für subfolder Betrieb von Nextcloud configuriert z.B. "tile-portals.de/nextcloud"