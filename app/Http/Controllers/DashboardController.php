<?php

namespace App\Http\Controllers;

use App\Models\Child;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = $user->isNgo()
            ? ['mine' => $user->managedChildren()->count(), 'unassigned' => Child::whereNull('ngo_id')->count()]
            : ['children' => $user->children()->count(),
               'unread' => $user->receivedNotifications()->where('status', 'unread')->count()];

        return view('dashboard', compact('stats'));
    }
}
