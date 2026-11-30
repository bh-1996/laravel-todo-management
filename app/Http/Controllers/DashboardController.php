<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole('Admin');

        $totalTodos = $isAdmin
            ? Todo::count()
            : $user->todos()->count();

        $pendingTodos = $isAdmin
            ? Todo::where('status', 'pending')->count()
            : $user->todos()->where('status', 'pending')->count();

        $inProgressTodos = $isAdmin
            ? Todo::where('status', 'in_progress')->count()
            : $user->todos()->where('status', 'in_progress')->count();

        $completedTodos = $isAdmin
            ? Todo::where('status', 'completed')->count()
            : $user->todos()->where('status', 'completed')->count();

        return view('dashboard', [
            'isAdmin' => $isAdmin,
            'totalUsers' => $isAdmin ? User::count() : null,
            'totalTodos' => $totalTodos,
            'pendingTodos' => $pendingTodos,
            'inProgressTodos' => $inProgressTodos,
            'completedTodos' => $completedTodos,
        ]);
    }
}