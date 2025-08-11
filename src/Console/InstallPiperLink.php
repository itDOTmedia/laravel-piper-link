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
            // 'Auth/Authenticate.stub' => "{$piperNamespace}\\Auth",
            // 'Providers/PiperServiceProvider.stub' => "App\\Providers",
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

        $this->line("Create token storage...");
        $tokenDir = storage_path('app/piper/tokens');
        File::makeDirectory(path: "{$tokenDir}/access", recursive: true, force: true);
        File::put("{$tokenDir}/access/.gitignore", $this->getGitIgnoreContent());
        File::makeDirectory(path: "{$tokenDir}/refresh", recursive: true, force: true);
        File::put("{$tokenDir}/refresh/.gitignore", $this->getGitIgnoreContent());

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
