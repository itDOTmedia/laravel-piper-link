# laravel-piper-link

Makes a Laravel app reachable for Piper: the system behind Piper calls your app to fetch or hand over data. Wraps [php-piper-link](https://github.com/itDOTmedia/php-piper-link) for Laravel. For the other direction (your app calls Piper) see [laravel-piper-client](https://github.com/itDOTmedia/laravel-piper-client).

## Installation

```bash
composer config repositories.laravel-piper-link vcs https://github.com/itDOTmedia/laravel-piper-link
composer require itdotmedia/laravel-piper-link
php artisan piper:install
```

`piper:install` copies `config/piper-link.json` and creates the token folders in `storage/app/piper/tokens` (git-ignored). `--force` overwrites an existing config.

Add the `IsPiperRoute` middleware in `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->append(\Idm\LaravelPiperLink\Http\Middleware\IsPiperRoute::class);
})
```

The middleware needs `Idm\PiperLink\PiperLink` from the container. `piper:install` does not generate the provider for it yet, so copy these templates from [`stubs/`](stubs) by hand and replace the `[namespace]`/`[piperNamespace]` placeholders:

- `Providers/PiperServiceProvider.stub` → `app/Providers/PiperServiceProvider.php`, registered in `bootstrap/providers.php`. Binds `PiperLink` as a singleton with `config/piper-link.json`.
- `Auth/Authenticate.stub` → `app/Piper/Auth/Authenticate.php`. Checks Piper's API key against `PIPER_AUTH_KEY`:

```dotenv
PIPER_AUTH_KEY=
```

## Usage

Requests below `/piper/` (`router.path` in `config/piper-link.json`) go to PiperLink. If PiperLink has a matching route, it answers and ends the request; otherwise Laravel handles it as usual.

Piper logs in with the API key and receives an access token (2 days) and a refresh token (28 days), configured under `tokens`. Tokens are stored as files in `storage/app/piper/tokens`.

## Docs

[`docs/`](docs) is synced to the Outline wiki by [`.github/workflows/docs.yml`](.github/workflows/docs.yml) on every push to `docs/**`. It is a copy of `outline-docs.yml` from [laravel-workflows](https://github.com/itDOTmedia/laravel-workflows), because public repositories cannot call workflows from that private repository. It needs the repository secrets `OUTLINE_URL`, `OUTLINE_DOCUMENT` and `OUTLINE_API_TOKEN`: as secrets, the wiki URLs stay masked in the public Actions logs.
