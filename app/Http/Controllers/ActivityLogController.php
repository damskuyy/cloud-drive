<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('activity.index', compact('logs'));
    }
}
