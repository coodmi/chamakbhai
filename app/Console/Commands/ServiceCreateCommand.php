<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ServiceCreateCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:service {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new service class';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $serviceClassPath = app_path("Services/{$name}.php");

        if (file_exists($serviceClassPath)) {
            $this->error("Service class {$name} already exists!");
            return false;
        }

        if (!file_exists(app_path('Services'))) {
            mkdir(app_path('Services'), 0755, true);
        }

        $stub = file_get_contents(resource_path('stubs/service.stub'));
        $stub = str_replace('{{ class }}', $name, $stub);

        file_put_contents($serviceClassPath, $stub);

        $this->info("Service class {$name} created successfully.");
    }

}
