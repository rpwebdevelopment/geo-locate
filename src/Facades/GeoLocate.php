<?php

namespace RPWebDevelopment\GeoLocate\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \RPWebDevelopment\GeoLocate\GeoLocate
 */
class GeoLocate extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \RPWebDevelopment\GeoLocate\GeoLocate::class;
    }
}
