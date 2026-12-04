# Compose a parameterized project search query

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer. Enable PDO SQLite to run this repository's standalone tests.
2. Copy `ProjectSearch.php` to `app/Services/ProjectSearch.php`. Change its namespace to `App\Services` and import `App\Services\ProjectSearch` wherever you use it.
3. Use your existing `projects` table or migrate it with `workspace_id`, `status`, and `name` columns and an index for the tenant and filter. Laravel resolves the default connection.
4. Authorize access to the workspace in the listing controller. Validate the optional status against your supported values and pass the authorized workspace ID.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   $names = app(ProjectSearch::class)->search($workspace->id, 'open');
   ~~~

6. Confirm that selecting open projects excludes closed projects and records from other workspaces. Copy `ProjectSearchTest.php` to `tests/Unit/ProjectSearchTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=ProjectSearchTest`.

[Laravel documentation](https://laravel.com/docs/13.x/queries)
