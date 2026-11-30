<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $todos = $request->user()
            ->todos()
            ->latest()
            ->paginate(10);

        return view('todos.index', compact('todos'));
    }

    public function create()
    {
        return view('todos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        $request->user()->todos()->create($validated);

        return redirect()
            ->route('todos.index')
            ->with('success', 'Todo created successfully.');
    }

    public function edit(Request $request, Todo $todo)
    {
        abort_unless(
            (int) $todo->user_id === (int) $request->user()->id,
            403
        );

        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, Todo $todo)
    {
        abort_unless(
            (int) $todo->user_id === (int) $request->user()->id,
            403
        );

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        $validated['completed_at'] =
            $validated['status'] === 'completed'
                ? now()
                : null;

        $todo->update($validated);

        return redirect()
            ->route('todos.index')
            ->with('success', 'Todo updated successfully.');
    }

    public function destroy(Request $request, Todo $todo)
    {
        abort_unless(
            (int) $todo->user_id === (int) $request->user()->id,
            403
        );

        $todo->delete();

        return redirect()
            ->route('todos.index')
            ->with('success', 'Todo deleted successfully.');
    }
}