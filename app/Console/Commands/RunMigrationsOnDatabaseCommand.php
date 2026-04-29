<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\School;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Artisan;

class RunMigrationsOnDatabaseCommand extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate_clients';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will execute php artisan migrate command for every client';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $schools = School::all();

        if(count($schools) > 0)
        {

                 //Loop through each client
                 foreach($schools as $key => $school){
                    try
                    {
                        changeDB($school->slug);
                       // Config::set('database.connections.' . $school->slug . '.default', true);
                       //Run migration
                       Artisan::call('migrate', ['--force' => true]);
                       // Config::set('database.connections.' . Config::get('database.default') . '.default', true);
                       changeDBToBaseClient();
                    }
                    catch(\Exception $e)
                    {
                        dd($e->getMessage());
                        continue;
                    }

                }
        }
    }
}
