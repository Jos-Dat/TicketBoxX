<?php

use App\Console\Commands\ReleaseExpiredSeats;
use Illuminate\Support\Facades\Artisan;


Artisan::command('seats:release-holds', function () {
    $this->call(ReleaseExpiredSeats::class);
})->purpose('Release expired seat holds and broadcast realtime');