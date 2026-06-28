<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:journal', function () {
    $this->info('College Journal MVP MVP');
})->purpose('Show journal project information');
