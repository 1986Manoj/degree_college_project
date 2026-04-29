<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
class CreateNewSchool extends Command
{
    protected $signature = 'create-new-school {dbname} {slug}';
    protected $description = 'Create New School';

    public function handle()
    {
        $dbname = $this->argument('dbname');
        $slug = $this->argument('slug');
    

        // Use the default database connection configuration
        $config = config('database.connections.mysql');

        // Create a new PDO connection
        $pdo = new \PDO(
            "mysql:host={$config['host']};port={$config['port']}",
            $config['username'],
            $config['password']
        );

      
        // Execute a raw SQL query to create the new database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS {$dbname} CHARACTER SET {$config['charset']} COLLATE {$config['collation']}");
        $this->info("Database '{$dbname}' created successfully.");

         // Run migrations on the new database
         $this->runMigrations($dbname);
    }

    protected function runMigrations($databaseName)
    {
      
        // Set the configuration for the new database connection
    config(['database.connections.mysql_new.database' => $databaseName]);

    // Create a new instance of the database connection
    $newConnection = DB::connection('mysql_new');

    // Set the new database connection
    DB::setDefaultConnection('mysql_new');

    // Run migrations
    Artisan::call('migrate', [
        '--database' => 'mysql_new', // Specify the connection
        '--force' => true, // Run in production mode
    ]);

    $this->info("Migrations for '{$databaseName}' completed successfully.");

     // Run seeders
     Artisan::call('db:seed', [
        '--database' => 'mysql_new', // Specify the connection
        '--class' => 'DatabaseSeeder', // Run the main seeder class
        '--force' => true, // Run in production mode
    ]);

    $this->info("Seeders for '{$databaseName}' completed successfully.");

    // Disconnect from the new connection to avoid conflicts
    $newConnection->disconnect();
    }
}