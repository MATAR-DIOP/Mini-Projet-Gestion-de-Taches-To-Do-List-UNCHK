Présentation
Ce projet est une application web de gestion de tâches réalisée dans le cadre  de l'UFC / UNCHK. Pour ce projet,
 j'ai choisi d'utiliser Laravel pour le backend et le frontend afin de garantir une intégration fluide et une architecture robuste.

🚀 Fonctionnalités implémentées
Conformément au cahier des charges, l'application permet de :

Lister toutes les tâches avec leur identifiant, titre, description et statut.

Ajouter une tâche via un formulaire dédié.

Modifier une tâche existante.

Supprimer une tâche de la liste.

Marquer une tâche comme terminée ou en cours (mise à jour du statut en un clic).

🛠 Architecture & Bonnes Pratiques
Respect des principes SOLID : Utilisation de Services pour séparer la logique métier des contrôleurs et Injection de dépendances.

Architecture en couches : Organisation claire entre les Vues (Blade), les Contrôleurs, les Services et les Modèles (Eloquent).


⚙️ Configuration Technique
Backend & Frontend : Laravel

Base de données : MySQL  (Nom de la BD : todo_db)

Dépôt distant : [Insère ton lien GitHub ici]

🛠 Installation et Lancement
Clonage / Extraction : Cloner le dépôt via git clone [Lien_GitHub] ou décompresser le dossier.

Dépendances : Lancer composer install dans le terminal.

Environnement :

Renommer .env.example en .env.

Configurer la connexion à la base de données :

DB_DATABASE=todo_db

DB_USERNAME=root

DB_PASSWORD= 

Migrations : Exécuter php artisan migrate pour créer la structure des tables.

Démarrage : Lancer le serveur avec php artisan serve.