# Traffic Hub Platform - Extrait Standalone

Ce dossier contient tous les fichiers nécessaires pour faire fonctionner la plateforme **Traffic Hub** de manière indépendante.

## Structure du dossier
- `app/Controllers/` : Logique de gestion du portail et de l'API.
- `app/Middleware/` : Sécurité et authentification par token.
- `app/Models/` : Modèle de données pour les tokens API.
- `core/` : Algorithme d'analyse de trafic (TrafficAnalyzer).
- `resources/views/` & `resources/layouts/` : Interface utilisateur et documentation.
- `database/` : Migration SQL pour créer la table nécessaire.
- `routes/` : Définition des routes Web et API.

## Comment l'utiliser dans un nouveau projet
1. Copiez les dossiers `app`, `resources` et `database` dans votre nouveau projet Laravel.
2. Intégrez le contenu de `routes/routes.php` dans votre fichier `routes/web.php` ou `routes/api.php`.
3. Lancez les migrations : `php artisan migrate`.
4. Assurez-vous d'avoir configuré l'authentification (Laravel Breeze, Jetstream ou autre) car le portail utilise le middleware `auth`.

## Fonctionnalités
- Génération de clés API sécurisées (SHA256).
- Documentation interactive pour les développeurs tiers.
- API REST pour récupérer les incidents et le trafic auto-détecté.
- Algorithme de détection de congestion optimisé (anti-faux positifs comme les feux rouges).
- WebSockets (Laravel Echo/Pusher) pour les alertes en temps réel.

## État Actuel : Standalone Complet Installé
J'ai transformé cet extrait en une application Laravel complète. Vous pouvez désormais y accéder directement via `traffic.test`.

### Ce qui a été fait :
1.  **Skeleton Laravel** : J'ai ajouté les dossiers `bootstrap/`, `config/`, `public/` et `storage/`.
2.  **Dépendances** : Installation de `laravel/framework` (v11), `laravel/sanctum` et `laravel/tinker`.
3.  **Configuration** : Création du fichier `.env` et génération de la clé d'application (`APP_KEY`).
4.  **Routes** : Configuration de `web.php` et `api.php` pour le Traffic Hub.
5.  **Base de données** : Connecté à la base `fleet_pfe` pour partager les données avec le projet principal.

### Comment Tester :
1.  **Ouvrez votre navigateur** sur : [http://traffic.test/traffic-hub/dashboard](http://traffic.test/traffic-hub/dashboard)
2.  **Identifiez-vous** : Utilisez vos identifiants habituels du projet PFE (le portail utilise la même base de données).
3.  **Générez une clé** : Testez la génération et la révocation des clés API.
4.  **Consultez la doc** : [http://traffic.test/traffic-hub/docs](http://traffic.test/traffic-hub/docs)

### Notes Techniques :
- Le serveur pointe vers la base de données `fleet_pfe`. Assurez-vous que Laragon a bien démarré MySQL.
- Les WebSockets sont prêts (Pusher/Laravel Echo) pour les alertes temps réel.
