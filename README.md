# Gestion d'une bibliotheque
API rest laravel de gestion d'un catalogue de livres, avec une interface web (HTML, Bootstrap, Javascript)

# Structure
-`backend`: API laravel 
-`frontend`: Interface web

# Sur le backend
Créer la base `bibliotheque` dans phpMyAdmin et dans `.env` ajouter :
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bibliotheque
DB_USERNAME=root
DB_PASSWORD=
php artisan migrate: pour ajouter des tables dans la bases de Données
php artisan serve: pour lancer les API de laravel.


# Sur le frontend
Ouvrir `frontend/index.html` avec Live Server (`https://127.0.0.1:5000`)
L'origine autorisée est définie dans `backend/config/cors.php`

# Routes de l'API
| Méthode | URL | Action | Statut |
| GET | /api/livres | Liste | 200 |
| GET | /api/livres/{id} | Détail | 200 / 404 |
| POST | /api/livres | Création | 201 / 422 |
| PUT | /api/livres/{id} | Modification complète | 200 / 422 / 404 |
| PATCH | /api/livres/{id} | Modification partielle | 200 / 422 / 404 |
| DELETE | /api/livres/{id} | Suppression | 204 / 404 |