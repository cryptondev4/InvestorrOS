<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Task;   // Modelni chaqiramiz (Laravel 7 da App\Task)

class TaskController extends Controller
{
    // Task ro‘yxati
    public function index()
    {
        // Hozircha hamma tasklarni olish
        $tasks = Task::where('user_id', auth()->id())->get();

        return view('tasks.index', compact('tasks'));
    }

    // Yangi task qo‘shish
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date'
        ]);

        $data['user_id'] = auth()->id();

        Task::create($data);

        return redirect()->route('tasks.index');
    }
}
