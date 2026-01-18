@extends('layouts.app')

@section('title', 'Add Todo')

@section('content')
    <h2>Add New Todo</h2>

    <form method="POST" action="{{ route('todos.store') }}">
        @csrf
        <label>Title</label>
        <input type="text" name="title" placeholder="Todo title">

        <label>Description</label>
        <input type="text" name="description" placeholder="Todo description">

        <button type="submit">Save Todo</button>
    </form>
    {{-- back --}}
    <a href="{{ route('dashboard') }}" class="btn btn-dark mt-1">Back to Dashboard</a>
@endsection