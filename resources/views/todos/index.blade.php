
@extends('layouts.todo')

@section('title', 'My Tasks')
@section('header', 'My Workspace')

@section('content')

<div class="page-heading">
    <div>
        <h1>My Tasks</h1>
        <p class="muted">Manage and track your daily activities.</p>
    </div>

    <a href="{{ route('todos.create') }}" class="btn">
        + Create New Task
    </a>
</div>

<div class="cards">
    <div class="stat-card">
        <p>Total Tasks</p>
        <h2>{{ $todos->total() }}</h2>
    </div>

    <div class="stat-card">
        <p>Tasks on this page</p>
        <h2>{{ $todos->count() }}</h2>
    </div>

    <div class="stat-card">
        <p>Current Page</p>
        <h2>{{ $todos->currentPage() }}</h2>
    </div>
</div>

<div class="panel">
    <div class="panel-heading">
        <h3>All Tasks</h3>
        <span class="muted">Your task list</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($todos as $todo)
                    <tr>
                        <td>
                            <strong>{{ $todo->title }}</strong>
                            <p class="muted">
                                {{ $todo->description }}
                            </p>
                        </td>

                        <td>
                            <span class="badge {{ $todo->status }}">
                                {{ ucfirst(str_replace('_', ' ', $todo->status)) }}
                            </span>
                        </td>

                        <td>
                            <strong class="{{ $todo->priority }}">
                                {{ ucfirst($todo->priority) }}
                            </strong>
                        </td>

                        <td>
                            {{ $todo->due_date?->format('d M Y') ?? 'No date' }}
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('todos.edit', $todo) }}"
                                   class="btn btn-light">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('todos.destroy', $todo) }}"
                                      onsubmit="return confirm('Delete this task?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            <h3>No tasks yet!</h3>
                            <p>Create your first task to get started.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <br>
    {{ $todos->links() }}
</div>

@endsection
