@extends('layouts.app')

@section('title', 'Edit Todo')

@section('content')
    <h2>Edit Todo</h2>

    <form method="POST" action="{{ route('todos.update', $todo->id) }}">
        @csrf
        @method('PUT')

        <label>Title</label>
        <input type="text" name="title" value="{{ $todo->title }}">

        <label>Description</label>
        <input type="text" name="description" value="{{ $todo->description }}">

        <button type="submit">Update Todo</button>
        {{-- back --}}
        <a href="{{ route('dashboard') }}" class="btn btn-dark mt-2">Back to Dashboard</a>
    </form>

@endsection