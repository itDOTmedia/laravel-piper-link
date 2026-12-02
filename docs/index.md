# laravel-piper-link

[laravel-piper-link](https://github.com/itDOTmedia/laravel-piper-link) macht eine Laravel-App für Piper erreichbar: Das System hinter Piper ruft die App auf, z. B. um Daten zu holen oder zu übergeben. Das Paket bindet [php-piper-link](https://github.com/itDOTmedia/php-piper-link) in Laravel ein. Für die Gegenrichtung (die App ruft Piper auf) gibt es [laravel-piper-client](https://github.com/itDOTmedia/laravel-piper-client).

## Einbinden

```bash
composer config repositories.laravel-piper-link vcs https://github.com/itDOTmedia/laravel-piper-link
composer require itdotmedia/laravel-piper-link
php artisan piper:install
```

`piper:install` legt `config/piper-link.json` an und erstellt die Token-Ordner unter `storage/app/piper/tokens`. Mit `--force` überschreibt es eine vorhandene Konfiguration.

Danach die Middleware in `bootstrap/app.php` eintragen:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->append(\Idm\LaravelPiperLink\Http\Middleware\IsPiperRoute::class);
})
```

Die Middleware braucht eine `PiperLink`-Instanz aus dem Container. `piper:install` erzeugt den Service Provider dafür noch nicht, er muss von Hand angelegt werden. Vorlagen liegen in [`stubs/`](https://github.com/itDOTmedia/laravel-piper-link/tree/master/stubs):

- `App\Providers\PiperServiceProvider` registriert `PiperLink` als Singleton mit `config/piper-link.json`
- `App\Piper\Auth\Authenticate` prüft den API-Key gegen `PIPER_AUTH_KEY` aus der `.env`

## Nutzung

Alle Anfragen unter `/piper/` (Einstellung `router.path` in `config/piper-link.json`) gehen an PiperLink. Findet PiperLink eine passende Route, beantwortet es die Anfrage selbst. Sonst läuft die Anfrage normal durch Laravel weiter.

Piper meldet sich per API-Key an und bekommt Access- und Refresh-Token. Die Laufzeiten stehen unter `tokens` in der Config (Standard: 2 Tage Access, 28 Tage Refresh). Die Token liegen als Dateien in `storage/app/piper/tokens` und werden nicht eingecheckt.

## Wenn etwas nicht klappt

| Problem | Lösung |
|---------|--------|
| `piper:install` meldet „PiperLink is already installed!“ | Config existiert schon. Mit `--force` neu anlegen |
| Fehler „Unresolvable dependency resolving [Parameter #0 [ <required> string $configPath ]]“ | `PiperServiceProvider` fehlt oder ist nicht in `bootstrap/providers.php` eingetragen |
| Piper bekommt bei der Anmeldung keinen Token | `PIPER_AUTH_KEY` in der `.env` prüfen |
| Anfragen unter `/piper/` landen in Laravel statt bei Piper | Middleware in `bootstrap/app.php` fehlt, oder `router.path` passt nicht |

Technische Details stehen im [README auf GitHub](https://github.com/itDOTmedia/laravel-piper-link#readme).
