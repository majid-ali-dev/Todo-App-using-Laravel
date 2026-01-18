@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Dashboard</h2>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>

    <p class="text-muted">Welcome to your Todo Dashboard</p>

    <hr>

    <h4>Your Todos</h4>

    @if($todos->count())

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th width="250">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($todos as $index => $todo)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            @if($todo->is_completed)
                                <span class="text-decoration-line-through text-muted">
                                    {{ $todo->title }}
                                </span>
                            @else
                                {{ $todo->title }}
                            @endif
                        </td>

                        <td>{{ $todo->description }}</td>

                        <td>
                            {{-- Complete --}}
                            @if(!$todo->is_completed)
                                <form method="POST" action="{{ route('todos.complete', $todo->id) }}" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-success btn-sm">
                                        Complete
                                    </button>
                                </form>

                                {{-- Edit --}}
                                <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-info btn-sm">
                                    Edit
                                </a>
                            @endif

                            {{-- Delete --}}
                            <form method="POST" action="{{ route('todos.destroy', $todo->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else
        <p>No todos found.</p>
    @endif

    <a href="{{ route('todos.create') }}" class="btn btn-primary mt-3">
        Add New Todo
    </a>

@endsection