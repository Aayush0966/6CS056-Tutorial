<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $user = $request->user();
    $query = $user->isAdmin() ? Task::query() : $user->tasks();

    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    $tasks = $query->latest()->paginate(5)->withQueryString();

    if ($request->ajax()) {
        return response()->json($tasks, 200);
    }

    return view("tasks.index", compact('tasks'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("tasks.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $validated = $request->validated();

        $request->user()->tasks()->create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        if (Gate::denies('manage-task', $task)) {
    return redirect()->route('tasks.index')
        ->with('error', 'You do not have permission to manage this task.');
}

        return view('tasks.show', compact("task"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        if (Gate::denies('manage-task', $task)) {
    return redirect()->route('tasks.index')
        ->with('error', 'You do not have permission to manage this task.');
}

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        if (Gate::denies('manage-task', $task)) {
    return redirect()->route('tasks.index')
        ->with('error', 'You do not have permission to manage this task.');
}

        $validated = $request->validated();

        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function delete(Task $task)
    {
        Gate::authorize('manage-task', $task);

        return view('tasks.partials.delete-confirmation', compact('task'));
    }

    public function destroy(Request $request, Task $task)
    {
        if (Gate::denies('manage-task', $task)) {
            return redirect()->route('tasks.index')
                ->with('error', 'You do not have permission to manage this task.');
        }

        $task->delete();

        if ($request->ajax()) {
            return response()->noContent();
        }

        return redirect()
            ->route('tasks.index')
            ->with("success", "Task deleted successfully.");
    }
}
