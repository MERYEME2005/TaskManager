<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user(); 
        $tasks = $user->tasks;
        // dd($tasks);
        return view('tasks.index', compact('tasks'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $data['is_completed'] = $request->has('is_completed') ? 1 : 0;
        $data['user_id'] =Auth::id();
        Task::create($data);
        // dd($data);
        return redirect()->route('tasks.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // $taksCompleted=Task::where('is_completed',true)->get();
        // return view('tasks.show',compact('taksCompleted'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task=Task::findOrFail($id);
        return view('tasks.edit',compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        $task=$user->tasks->findOrFail($id);
        $data = $request->all();
        $data['is_completed'] = $request->has('is_completed') ? true : false; 

        $task->update($data); 

        return redirect()->route('tasks.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task=Task::findOrFail($id);
        $task->delete();
        return redirect()->route('tasks.index');

    }
}
