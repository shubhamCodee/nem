<?php

namespace Acme\MassActions\View\Components;

use Illuminate\View\Component;

class MassActionsForm extends Component
{
    public string $model;

    public array $updatableColumns;

    public function __construct(string $model)
    {
        $this->model = $model;

        $this->updatableColumns = config('mass-actions.models.' . $model . '.updatable', []);
    }

    public function render()
    {
        return view('mass-actions::components.form');
    }
}
