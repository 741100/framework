# Configuration et migration de la base de données

Instructions minimales pour préparer et appliquer la base de données locale pour cette app Symfony simple.

1. Définir la variable d'environnement `DATABASE_URL` dans `/.env.local` (ne pas commiter). Exemple MySQL :

    DATABASE_URL="mysql://db_user:db_password@127.0.0.1:3306/db_name?serverVersion=8.0"

2. Installer les dépendances (si nécessaire) :

```powershell
composer install
```

3. Créer la base de données (si elle n'existe pas) :

```powershell
php bin/console doctrine:database:create
```

4. Exécuter les migrations fournies (inclut la migration `Version20251205120000`) :

```powershell
php bin/console doctrine:migrations:migrate
```

5. Lancer le serveur local (option 1: Symfony CLI) :

```powershell
symfony server:start
```

ou (option 2: PHP built-in) :

```powershell
php -S 127.0.0.1:8000 -t public
```

Notes:

-   Si vous préférez générer les migrations automatiquement après avoir modifié des entités :

```powershell
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

-   La table créée par la migration s'appelle `note` et contient les colonnes `id`, `title`, `content`, `created_at`.

-- Importer directement un fichier SQL

Si vous préférez importer un fichier SQL directement (plutôt qu'utiliser les migrations Doctrine), j'ai ajouté `database/schema.sql`.

Exemple d'import depuis PowerShell (MySQL) :

```powershell
# importer le fichier schema.sql dans la base locale
mysql -u db_user -p -h 127.0.0.1 -P 3306 < database\schema.sql
```

Remarques :

-   Avant d'importer, assurez-vous que l'utilisateur et la base existent ou modifiez `schema.sql` pour créer la base désirée.
-   Si vous utilisez Doctrine, il est préférable d'utiliser `doctrine:migrations:migrate` pour garder l'historique des migrations.
