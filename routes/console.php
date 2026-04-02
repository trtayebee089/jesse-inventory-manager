<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('inventory:sync-ftp')->hourly();
