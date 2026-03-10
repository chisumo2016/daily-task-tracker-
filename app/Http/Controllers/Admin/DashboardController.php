<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $today = today();

        $stats = [
            'overdue' => $user->tasks()->whereNull('completed_at')->whereDate('task_date', '<', $today)->count(),
            'completed_today' => $user->tasks()->whereNotNull('completed_at')->whereDate('completed_at', $today)->count(),
            'completed_last_7' => $user->tasks()->whereNotNull('completed_at')->whereDate('completed_at', '>=', $today->copy()->subDays(6))->count(),
            'pending_total' => $user->tasks()->whereNull('completed_at')->count(),
        ];

        $overdueTasks = $user->tasks()
            ->with('category')
            ->whereNull('completed_at')
            ->whereDate('task_date', '<', $today)
            ->orderBy('task_date')
            ->paginate(8, ['*'], 'overdue_page')
            ->withQueryString();

        $todayTasks = $user->tasks()
            ->with('category')
            ->whereDate('task_date', $today)
            ->orderByRaw('completed_at IS NULL DESC')
            ->orderBy('created_at')
            ->paginate(10, ['*'], 'today_page')
            ->withQueryString();

        return view('dashboard', compact('stats', 'overdueTasks', 'todayTasks'));
    }
}
