<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:events', function () {
    $this->comment('API del Catálogo de Eventos Medievales');
});
