<?php

namespace RPWebDevelopment\GeoLocate\Commands;

use Illuminate\Console\Command;

class GeoLocateCommand extends Command
{
    public $signature = 'geo-locate';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
