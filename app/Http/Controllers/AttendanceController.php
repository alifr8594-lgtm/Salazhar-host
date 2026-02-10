<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function checkIn(Request $request)
    {
        $user = Auth::user();
        $date = Carbon::today();
        $timeIn = Carbon::now()->format('H:i:s');

        $attendance = Attendance::firstOrCreate(
            ['user_id' => $user->id, 'date' => $date],
            ['time_in' => $timeIn]
        );

        if (!$attendance->wasRecentlyCreated) {
            $attendance->time_in = $timeIn;
            $attendance->save();
        }

        return redirect()->back();
    }

    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $date = Carbon::today();
        $timeOut = Carbon::now()->format('H:i:s');

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $date)
            ->first();

        if ($attendance) {
            $attendance->time_out = $timeOut;
            $attendance->save();
        }

        return redirect()->back();
    }
}