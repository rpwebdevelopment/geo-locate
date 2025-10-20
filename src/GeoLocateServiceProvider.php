<?php

namespace RPWebDevelopment\GeoLocate;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use RPWebDevelopment\GeoLocate\Commands\GeoLocateCommand;

class GeoLocateServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('geo-locate')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_geo_locate_table')
            ->hasCommand(GeoLocateCommand::class);
    }
}
