<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Todo;

class ToDoController extends Controller
{
    // Show create todo form
    public function create()
    {
        return view('todos.create');
    }

    // Store new todo
    public function store(Request $request)
    {
        Todo::create([
            'user_id'     => Auth::id(),      // logged-in user
            'title'       => $request->title,
            'description' => $request->description,
            // is_completed = false (default)
        ]);

        return redirect()->route('dashboard');
    }

    // Show edit todo form
    public function edit($id)
    {
        $todo = Todo::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('is_completed', false) // only pending
            ->firstOrFail();

        return view('todos.edit', compact('todo'));
    }

    // Update todo
    public function update(Request $request, $id)
    {
        $todo = Todo::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('is_completed', false)
            ->firstOrFail();

        $todo->update([
            'title'       => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('dashboard');
    }

    // Mark todo as completed
    public function complete($id)
    {
        $todo = Todo::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $todo->update([
            'is_completed' => true
        ]);

        return redirect()->route('dashboard');
    }

    // Delete todo
    public function destroy($id)
    {
        $todo = Todo::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $todo->delete();

        return redirect()->route('dashboard');
    }
}
