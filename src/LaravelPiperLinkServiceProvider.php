<?php

namespace Idm\LaravelPiperLink;

use Idm\LaravelPiperLink\Console\InstallPiperLink;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class LaravelPiperLinkServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package->name('idm-laravel-piper-link')
            ->hasCommand(InstallPiperLink::class);
    }
}
