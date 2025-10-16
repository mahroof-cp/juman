<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Laravel is working!';
});

require __DIR__.'/auth.php';
