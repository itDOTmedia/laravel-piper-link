<?php

namespace Idm\LaravelPiperLink\Console;

use Idm\LaravelPiperLink\Helpers\StubParser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallPiperLink extends Command
{
    protected $signature = 'piper:install {--namespace=App\\Piper} {--force}';

    protected $description = 'Install Piper Link';

    public function handle(): void
    {
        $force = $this->option('force');
        $piperNamespace = $this->option('namespace');

        $configName = 'piper-link.json';

        $this->info("Installing PiperLink...");
        if (File::exists(config_path($configName)) && !$force) {
            $this->info('PiperLink is already installed!');
            return;
        }

        $this->line("Copying config...");
        File::copy(__DIR__ . "/../../config/{$configName}", config_path($configName));

        $this->line("Adding Classes...");
        $stubsPath = __DIR__ . "/../../stubs";
        $stubNamespaces = [
            'Auth/Authenticate.stub' => "{$piperNamespace}\\Auth",
            'Providers/PiperServiceProvider.stub' => "App\\Providers",
        ];

        foreach ($stubNamespaces as $stub => $namespace) {
            $parser = new StubParser($stub, $namespace, $stubsPath, $piperNamespace);
            $classPath = $parser->getClassPath();

            if (File::exists($classPath) && !$force) {
                $this->info("\"{$classPath}\" already exists.");
                return;
            }

            File::put($classPath, $parser->generateStubContent());
        }

        // $this->line("Create token storage...");
        // File::makeDirectory(storage_path('app/piper/tokens/access'));
        // File::put(storage_path('app/piper/tokens/access/.gitignore'), $this->getGitIgnoreContent());
        // File::makeDirectory(storage_path('app/piper/tokens/refresh'));
        // File::put(storage_path('app/piper/tokens/refresh/.gitignore'), $this->getGitIgnoreContent());

        $this->info("Installed PiperLink.");
    }

    private function getGitIgnoreContent(): string
    {
        return implode("\n", [
            '*',
            '!.gitignore'
        ]);
    }
}
