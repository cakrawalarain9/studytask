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
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'priority' => ['required', 'in:Low,Medium,High'],
            'deadline' => ['required', 'date'],
        ]);

        Task::create([
            'user_id' => auth()->id(),
            ...$validated,
            'status' => 'Pending',
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit task.
     */
    public function edit(Task $task)
    {
        $this->authorizeOwner($task);

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update task.
     */
    public function update(Request $request, Task $task)
    {
        $this->authorizeOwner($task);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'priority' => ['required', 'in:Low,Medium,High'],
            'deadline' => ['required', 'date'],
            'status' => ['required', 'in:Pending,Progress,Completed'],
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task berhasil diperbarui.');
    }

    /**
     * Hapus task.
     */
    public function destroy(Task $task)
    {
        $this->authorizeOwner($task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task berhasil dihapus.');
    }

    public function toggleStatus(Task $task)
    {
        $this->authorizeOwner($task);

        $task->update([
            'status' => $task->status === 'Completed' ? 'Pending' : 'Completed',
        ]);

        return redirect()->route('tasks.index')->with('success', 'Status task berhasil diperbarui.');
    }

    private function authorizeOwner(Task $task): void
    {
        abort_unless($task->user_id === auth()->id(), 403);
    }
}