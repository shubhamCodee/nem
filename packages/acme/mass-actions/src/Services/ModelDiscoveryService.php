<?php

namespace Acme\MassActions\Services;

use Illuminate\Filesystem\Filesystem;

class ModelDiscoveryService
{
    protected $files;

    protected $modelsPath;

    public function __construct(Filesystem $files)
    {
        $this->files = $files;
        $this->modelsPath = app_path('Models');
    }

    public function getModels(): array
    {
        if (! $this->files->isDirectory($this->modelsPath)) {
            return [];
        }

        $models = [];
        $files = $this->files->allFiles($this->modelsPath);

        foreach ($files as $file) {
            $modelClass = 'App\\Models\\' . $file->getFilenameWithoutExtension();
            $shortName = class_basename($modelClass);
            $models[$modelClass] = $shortName;
        }

        return $models;
    }
}
