
@extends('layouts.todo')

@section('title', 'Create Task')
@section('header', 'Create New Task')

@section('content')

<div class="page-heading">
    <div>
        <h1>Create Task</h1>
        <p class="muted">Add a new task to your workspace.</p>
    </div>

    <a href="{{ route('todos.index') }}" class="btn btn-light">
        ← Back
    </a>
</div>

<div class="panel form-panel">

    <form method="POST" action="{{ route('todos.store') }}">
        @csrf

        <div class="form-group">
            <label>Task Title *</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title') }}"
                   placeholder="Enter task title"
                   required>
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description"
                      class="form-control"
                      placeholder="Enter task description">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Priority *</label>
            <select name="priority" class="form-control">
                @foreach(['low', 'medium', 'high'] as $priority)
                    <option value="{{ $priority }}"
                        @selected(old('priority', 'medium') === $priority)>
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
                   value="{{ old('due_date') }}">
        </div>

        <button type="submit" class="btn">
            Save Task
        </button>

        <a href="{{ route('todos.index') }}" class="btn btn-light">
            Cancel
        </a>
    </form>

</div>

@endsection
