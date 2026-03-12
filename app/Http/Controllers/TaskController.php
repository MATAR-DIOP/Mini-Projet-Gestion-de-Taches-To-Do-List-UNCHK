<?php

namespace App\Http\Controllers;

use App\Services\TaskService;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index()
    {
        $tasks = $this->taskService->getAllTasks();
        return view('tasks.index', compact('tasks'));
    }
    public function store(Request $request)
{
    // On demande au service de créer la tâche
    $this->taskService->createTask($request->only(['title', 'description']));
    
    return redirect()->back()->with('success', 'Tâche ajoutée !');
}

public function complete($id)
{
    $this->taskService->markAsCompleted($id);
    return redirect()->back()->with('success', 'Tâche terminée !');
}

public function destroy($id)
{
    $this->taskService->deleteTask($id);
    return redirect()->back()->with('success', 'Tâche supprimée !');
}

// Affiche le formulaire de modification
public function edit($id)
{
    $task = Task::findOrFail($id);
    return view('tasks.edit', compact('task'));
}

// Enregistre les modifications
public function update(Request $request, $id)
{
    $this->taskService->updateTask($id, $request->only(['title', 'description', 'status']));
    return redirect('/')->with('success', 'Tâche mise à jour !');
}
}

