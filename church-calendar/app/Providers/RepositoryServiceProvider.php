<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->autoRegisterRepositories();
    }

    protected function autoRegisterRepositories(): void
    {
        $contractsPath = app_path('Repositories/Contracts');
        $eloquentPath = app_path('Repositories/Eloquent');

        if (! is_dir($contractsPath) || ! is_dir($eloquentPath)) {
            return;
        }

        $contracts = glob("{$contractsPath}/*RepositoryInterface.php");
        $eloquentFiles = glob("{$eloquentPath}/*Repository.php");

        foreach ($contracts as $contract) {
            $contractBaseName = basename($contract, 'Interface.php');

            foreach ($eloquentFiles as $eloquentFile) {
                $eloquentBaseName = basename($eloquentFile, '.php');

                if ($contractBaseName === $eloquentBaseName) {
                    $this->app->bind(
                        "App\\Repositories\\Contracts\\{$contractBaseName}Interface",
                        "App\\Repositories\\Eloquent\\{$eloquentBaseName}"
                    );
                    break;
                }
            }
        }
    }

    public function boot(): void
    {
        //
    }
}
