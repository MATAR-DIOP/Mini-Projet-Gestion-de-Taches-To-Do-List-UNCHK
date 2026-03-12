<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la tâche - UNCHK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Modifier la tâche #{{ $task->id }}</h4>
                    </div>
                    <div class="card-body">
                        <form action="/tasks/{{ $task->id }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label fw-bold">Titre de la tâche</label>
                                <input type="text" name="title" class="form-control" value="{{ $task->title }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Description détaillée</label>
                                <textarea name="description" class="form-control" rows="4">{{ $task->description }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Statut actuel</label>
                                <select name="status" class="form-select">
                                    <option value="En cours" {{ $task->status == 'En cours' ? 'selected' : '' }}>🕒 En cours</option>
                                    <option value="Terminé" {{ $task->status == 'Terminé' ? 'selected' : '' }}>✅ Terminé</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/" class="btn btn-outline-secondary">Annuler</a>
                                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>