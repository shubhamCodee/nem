<?php

namespace Acme\MassActions\Services;

use Illuminate\Filesystem\Filesystem;

class ConfigurationService
{
    protected $files;

    protected $configPath;

    public function __construct(Filesystem $files)
    {
        $this->files = $files;
        $this->configPath = config_path('mass-actions.php');
    }

    public function save(string $modelClass, array $updatableColumns): void
    {
        $config = $this->read();

        $config['models'][$modelClass]['updatable'] = $updatableColumns;

        $this->write($config);
    }

    protected function read(): array
    {
        if (! $this->files->exists($this->configPath)) {
            return ['models' => []]; 
        }

        return require $this->configPath;
    }

    protected function write(array $config): void
    {
        $content = "<?php\n\nreturn " . var_export($config, true) . ";\n";

        $this->files->put($this->configPath, $content);
    }
}
