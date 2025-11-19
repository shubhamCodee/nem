<?php

namespace Acme\MassActions\View\Components;

use Acme\MassActions\Services\ConfigurationService;
use Illuminate\View\Component;

class MassActionsForm extends Component
{
    public string $model;
    public array $updatableColumns;

    public function __construct(string $model, ConfigurationService $configService)
    {
        $this->model = $model;

        $this->updatableColumns = $configService->getUpdatableColumns($model);
    }

    public function render()
    {
        return view('mass-actions::components.form');
    }
}
