<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{

    public function index(Request $request)
    {
        $user = Auth::guard('user')->user();

        if (!$user) {
            return redirect()->route('pages.login');
        }

        $tasks = Task::where('user_id',$user->id)->get(); 

            return view('tasks.index', compact('tasks'));
    }

    public function create(Request $request)
    {

        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $field = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required'
        ]);

        $task = $request->user()->tasks()->create($field);


        return redirect()->route('tasks.index')
            ->with('success', 'Task created Successfully');
    }


    public function show(Request $request, $id)
    {
        $task = Task::find($id);

        return view('tasks.show', compact('task'));
    }

    public function edit(Request $request, $id)
    {

        $task = Task::find($id);

        return view('tasks.edit', compact('task'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required'
        ]);

        $tasks = Task::find($id);

        $tasks->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated Successfully');
    }

    public function destroy($id)
    {

        $task = Task::find($id);

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task Deleted Successfully');
    }
}
