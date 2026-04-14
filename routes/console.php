<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('analistas:recordatorios')->dailyAt('08:00');
