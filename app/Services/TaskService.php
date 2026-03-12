<?php

namespace App\Services;

use App\Models\Task;

class TaskService
{
    // Lister toutes les tâches [cite: 18]
   public function getAllTasks()
{
    return Task::orderBy('created_at', 'desc')->get(); // Liste toutes les tâches 
}

    // Ajouter une tâche [cite: 15]
    public function createTask(array $data)
    {
        return Task::create($data);
    }
    // Marquer une tâche comme terminée [cite: 19]
public function markAsCompleted($id)
{
    $task = Task::findOrFail($id);
    $task->update(['status' => 'Terminé']);
    return $task;
}

// Supprimer une tâche [cite: 17]
public function deleteTask($id)
{
    $task = Task::findOrFail($id);
    return $task->delete();
}

   //Modifier une tâche
public function updateTask($id, array $data)
{
    $task = Task::findOrFail($id);
    $task->update($data);
    return $task;
}
}