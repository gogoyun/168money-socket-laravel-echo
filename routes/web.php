<?php

use Illuminate\Support\Facades\Route;
use App\Events\TestEvent;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-event', function () {
    event(new TestEvent('Test message from route!'));
    return 'Event dispatched!';
});
