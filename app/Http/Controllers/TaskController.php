<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Menampilkan semua task.
     */
    public function index(Request $request)
    {
        $query = Task::where('user_id', auth()->id());

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query->get();

        $allTasks = Task::where('user_id', auth()->id())->get();

        $totalTasks = $allTasks->count();
        $completedTasks = $allTasks->where('status', 'Completed')->count();
        $pendingTasks = $allTasks->where('status', 'Pending')->count();
        $highPriorityTasks = $allTasks->where('priority', 'High')->count();

        $progress = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100)
            : 0;

        return view('tasks.index', compact(
            'tasks',
            'totalTasks',
            'completedTasks',
            'pendingTasks',
            'highPriorityTasks',
            'progress'
        ));
    }

    /**
     * Menampilkan form tambah task.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Menyimpan task baru.
     */
    public function store(Request $request)
    {
        Task::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'deadline' => $request->deadline,
            'status' => 'Pending',
        ]);

        return redirect()->route('tasks.index');
    }

    /**
     * Menampilkan detail task.
     */
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    /**
     * Menampilkan form edit task.
     */
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update task.
     */
    public function update(Request $request, Task $task)
    {
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'deadline' => $request->deadline,
            'status' => $request->status,
        ]);

        return redirect()->route('tasks.index');
    }

    /**
     * Hapus task.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index');
    }
}