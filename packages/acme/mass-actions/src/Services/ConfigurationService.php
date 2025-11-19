<?php

namespace Acme\MassActions\Services;

use Acme\MassActions\Models\MassActionConfig;

class ConfigurationService
{
    public function save(string $modelClass, array $updatableColumns): void
    {
        MassActionConfig::updateOrCreate(
            ['model_class' => $modelClass],
            ['updatable_columns' => $updatableColumns]
        );
    }

    public function getUpdatableColumns(string $modelClass): array
    {
        $config = MassActionConfig::where('model_class', $modelClass)->first();

        return $config ? $config->updatable_columns : [];
    }
}
