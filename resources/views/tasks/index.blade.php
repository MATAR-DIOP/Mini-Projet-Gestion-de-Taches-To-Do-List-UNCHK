<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion de Tâches - UNCHK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Ma Liste de Tâches</h2>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form action="/tasks" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" name="title" class="form-control" placeholder="Titre de la tâche" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="description" class="form-control" placeholder="Description (optionnelle)">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive bg-white p-3 rounded shadow-sm">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->description }}</td>
                        <td>
                            <span class="badge {{ $task->status == 'Terminé' ? 'bg-success' : 'bg-warning' }}">
                                {{ $task->status }}
                            </span>
                        </td>
                        
                            <td class="d-flex gap-2">
    @if($task->status !== 'Terminé')
        <form action="/tasks/{{ $task->id }}/complete" method="POST">
            @csrf
            @method('PATCH')
            <button class="btn btn-sm btn-success">Terminer</button>
        </form>
    @endif
<a href="/tasks/{{ $task->id }}/edit" class="btn btn-sm btn-info text-white">Modifier</a>
    <form action="/tasks/{{ $task->id }}" method="POST" onsubmit="return confirm('Supprimer ?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-danger">Supprimer</button>
    </form>
</td>
                        

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>