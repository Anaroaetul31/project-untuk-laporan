<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Activity::with(['causer', 'subject'])->latest();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('subject_type', 'like', "%{$search}%")
                  ->orWhere('properties', 'like', "%{$search}%");
            });
        }

        // Get the latest activity logs, paginated
        $logs = $query->paginate(20)->appends(['search' => $search]);

        return view('activity_log.index', compact('logs', 'search'));
    }
}
