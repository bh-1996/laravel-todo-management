
@extends('layouts.todo')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')

<div class="page-heading">
    <div>
        <h1>Welcome, {{ auth()->user()->name }}!</h1>
        <p class="muted">
            Here is an overview of your workspace.
        </p>
    </div>

    @if($isAdmin)
        <span class="badge completed">Administrator</span>
    @endif
</div>

<div class="cards">

    @if($isAdmin)
        <div class="stat-card">
            <p>Total Users</p>
            <h2>{{ $totalUsers }}</h2>
        </div>
    @endif

    <div class="stat-card">
        <p>Total Tasks</p>
        <h2>{{ $totalTodos }}</h2>
    </div>

    <div class="stat-card">
        <p>Pending Tasks</p>
        <h2>{{ $pendingTodos }}</h2>
    </div>

    <div class="stat-card">
        <p>In Progress</p>
        <h2>{{ $inProgressTodos }}</h2>
    </div>

    <div class="stat-card">
        <p>Completed Tasks</p>
        <h2>{{ $completedTodos }}</h2>
    </div>

</div>

<div class="panel">
    <div class="panel-heading">
        <h3>Quick Actions</h3>
    </div>

    <p class="muted">
        Manage your tasks from one place.
    </p>

    <br>

    <a href="{{ route('todos.index') }}" class="btn">
        View My Todos
    </a>

    <a href="{{ route('todos.create') }}" class="btn">
        Add New Task
    </a>
</div>

@if($isAdmin)
    <div class="panel" style="margin-top:25px">
        <h3>Administration</h3>
        <p class="muted" style="margin-top:10px">
            You have administrator access. You can manage users,
            roles and permissions from the Admin Panel.
        </p>
    </div>
@endif

@endsection
