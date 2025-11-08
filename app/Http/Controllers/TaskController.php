<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
      return view('tasks.index',compact('tasks'));
    }


    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request-> validate(['title' => 'required|min:3']);
        Task::create([
            'title'=>$request->title,
            'is_completed' => false
        ]);
        return redirect()->back()->with('success','Задача успешно создана');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $task = Task::FindOrFail($id);
        return view('tasks.edit',compact('task'));
    }

    public function update(Request $request, string $id)
    {
       $request->validate(['title' => 'required|min:3']);
       $task = Task::FindOrFail($id);
        $task->update([
            'title' => $request->title
        ]);
        return redirect()->route('tasks.index')->with('success','Задача успешно обновлена');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back()->with('success','Задача успешно удалена');
    }
    public function toggle(Task $task)
    {
        $task->is_completed = !$task->is_completed;
        $task->save();
        return redirect()->back()->with('success', 'Статус задачи обновлен');
    }
}
