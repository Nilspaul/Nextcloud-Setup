<?php
$CONFIG = array (
  // Basis-URL-Umschreibung (meistens '/')
  'htaccess.RewriteBase' => '/',

  // Caching-Konfiguration
  'memcache.local' => '\\OC\\Memcache\\APCu',

  // App-Verzeichnisse
  'apps_paths' =>
  array (
    0 =>
    array (
      'path' => '/var/www/html/apps',
      'url' => '/apps',
      'writable' => false,
    ),
    1 =>
    array (
      'path' => '/var/www/html/custom_apps',
      'url' => '/custom_apps',
      'writable' => true,
    ),
  ),

  // Überschreibungen für Reverse Proxy / externe URL
  'overwritehost' => 'example.com',
  'overwriteprotocol' => 'https',
  'overwrite.cli.url' => 'https://example.com/nextcloud',
  'overwritewebroot' => '/nextcloud',

  // Web-Upgrades deaktivieren (optional)
  'upgrade.disable-web' => true,

  // Instanz-ID (wird normalerweise bei der Installation generiert)
  'instanceid' => 'ocxxxxxxxxxx',

  // Sicherheit: diese Werte IMMER individuell generieren und geheim halten!
  'passwordsalt' => 'YOUR_PASSWORD_SALT_HERE',
  'secret' => 'YOUR_SECRET_KEY_HERE',

  // Nextcloud-Version (wird von Nextcloud selbst gepflegt)
  'version' => '32.0.1.2',

  // Vertrauenswürdige Domains
  'trusted_domains' =>
  array (
    0 => 'example.com',
    1 => 'localhost',
    2 => '127.0.0.1',
    // 3 => '192.168.178.xxx',  // interne IP, falls benötigt
  ),

  // Vertrauenswürdige Proxies (z.B. Docker-Service-Name oder IP)
  'trusted_proxies' =>
  array (
    0 => 'reverse-proxy-host-or-ip',
  ),

  // X-Forwarded-For Header
  'forwarded_for_headers' =>
  array (
    0 => 'HTTP_X_FORWARDED_FOR',
  ),

  // Datenverzeichnis
  'datadirectory' => '/var/www/html/data',

  // Datenbank-Konfiguration
  'dbtype' => 'mysql',
  'dbname' => 'nextcloud',
  'dbhost' => 'mariadb',       // Hostname oder IP der DB
  'dbport' => '',              // optional, z.B. '3306'
  'dbtableprefix' => 'oc_',
  'mysql.utf8mb4' => true,
  'dbuser' => 'nextcloud',
  'dbpassword' => 'YOUR_DB_PASSWORD_HERE',

  // Installationsstatus
  'installed' => true,

  // Log-Level: 0 = Debug, 1 = Info, 2 = Warn, 3 = Fehler
  'loglevel' => 2,

  // Wartungsmodus (für Updates etc. auf true setzen)
  'maintenance' => false,
);
