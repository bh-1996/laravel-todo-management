
@extends('layouts.todo')

@section('title', 'Edit Task')
@section('header', 'Update Task')

@section('content')

<div class="page-heading">
    <div>
        <h1>Edit Task</h1>
        <p class="muted">Update your task details and progress.</p>
    </div>

    <a href="{{ route('todos.index') }}" class="btn btn-light">
        ← Back
    </a>
</div>

<div class="panel form-panel">

    <form method="POST" action="{{ route('todos.update', $todo) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Task Title *</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title', $todo->title) }}"
                   required>
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description"
                      class="form-control">{{ old('description', $todo->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Status *</label>
            <select name="status" class="form-control">
                @foreach(['pending', 'in_progress', 'completed'] as $status)
                    <option value="{{ $status }}"
                        @selected(old('status', $todo->status) === $status)>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Priority *</label>
            <select name="priority" class="form-control">
                @foreach(['low', 'medium', 'high'] as $priority)
                    <option value="{{ $priority }}"
                        @selected(old('priority', $todo->priority) === $priority)>
                        {{ ucfirst($priority) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Due Date</label>
            <input type="date"
                   name="due_date"
                   class="form-control"
                   value="{{ old('due_date', $todo->due_date?->format('Y-m-d')) }}">
        </div>

        <button type="submit" class="btn">
            Update Task
        </button>

        <a href="{{ route('todos.index') }}" class="btn btn-light">
            Cancel
        </a>
    </form>

</div>

@endsection
