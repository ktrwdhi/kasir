<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\activity_log;
use Illuminate\Http\Request;

class activityLogController extends Controller
{
    public function index()
    {
        $activities = activity_log::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.activity_log.index', compact('activities'));
    }

    public function show($id)
    {
        $activity = activity_log::with('user')
            ->findOrFail($id);

        return view('admin.activity_log.show', compact('activity'));
    }
}
