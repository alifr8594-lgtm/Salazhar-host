<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $now = Carbon::now();
        $year = $now->year;
        $month = $now->month;

        // Get days of the month
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;
        $startDay = Carbon::create($year, $month, 1)->dayOfWeek;

        // Prepare calendar data
        $calendar = [];
        $day = 1;
        for ($i = 0; $i < 6; $i++) {
            $week = [];
            for ($j = 0; $j < 7; $j++) {
                if ($i == 0 && $j < $startDay) {
                    $week[] = null;
                } elseif ($day > $daysInMonth) {
                    $week[] = null;
                } else {
                    $week[] = $day;
                    $day++;
                }
            }
            $calendar[] = $week;
        }

        return view('jadwal', compact('calendar', 'year', 'month'));
    }
}