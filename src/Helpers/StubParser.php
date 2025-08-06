<?php

namespace Idm\LaravelPiperLink\Helpers;

use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Facades\File;

class StubParser
{
    protected $className;
    protected $stubDirectory;
    protected $baseClassPath;

    public function __construct(
        protected string $stubPath,
        protected string $classNamespace,
        string $stubDirectory,
        protected string $piperNamespace = 'App\\Piper'
    ) {
        $this->className = static::generateClassNameFromStub($stubPath);
        $this->stubDirectory = rtrim($stubDirectory, DIRECTORY_SEPARATOR) . '/';

        $classPath = static::generatePathFromNamespace($classNamespace);
        $this->baseClassPath = rtrim($classPath, DIRECTORY_SEPARATOR) . '/';
    }

    public static function generatePathFromNamespace(string $namespace): string
    {
        $name = str($namespace)->finish('\\')->replaceFirst(app()->getNamespace(), '');
        return app('path') . '/' . str_replace('\\', '/', $name);
    }

    public static function generateClassNameFromStub(string $stub): string
    {
        return str($stub)->afterLast('/')->before('.');
    }

    public function getClassPath(): string
    {
        return $this->baseClassPath . $this->getClassFile();
    }

    public function getClassFile(): string
    {
        return $this->className . '.php';
    }

    public function generateStubContent(): string
    {
        if (File::exists($stubPath = $this->stubDirectory . $this->stubPath)) {
            $template = file_get_contents($stubPath);
        } else {
            throw new FileNotFoundException();
        }

        return preg_replace(
            ['/\[piperNamespace\]/', '/\[namespace\]/', '/\[class\]/',],
            [$this->piperNamespace, $this->classNamespace, $this->className],
            $template
        );
    }
}
