<?php

namespace Acme\MassActions\Http\Controllers;

use Acme\MassActions\Models\MassActionConfig;
use Acme\MassActions\Services\ModelDiscoveryService;
use Acme\MassActions\Services\ConfigurationService;
use Acme\MassActions\Services\SchemaService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MassActionsController extends Controller
{

    public function editConfiguration(MassActionConfig $config, ModelDiscoveryService $modelDiscovery, SchemaService $schemaService)
    {
        $allModels = $modelDiscovery->getModels();

        $allColumns = $schemaService->getColumns($config->model_class);

        return view('mass-actions::configure', [
            'models' => $allModels,
            'columns' => $allColumns,
            'selectedModel' => $config->model_class,
            'savedUpdatableColumns' => $config->updatable_columns,
        ]);
    }


    public function destroyConfiguration(MassActionConfig $config)
    {
        $config->delete();

        return redirect()->route('mass-actions.configurations.show')
            ->with('success', 'Configuration for ' . class_basename($config->model_class) . ' has been deleted.');
    }

    public function showConfigurations()
    {
        $configurations = MassActionConfig::all();

        return view('mass-actions::configurations.index', [
            'configurations' => $configurations,
        ]);
    }


    public function handleAction(Request $request)
    {
        $modelClass = $request->input('model_class');
        $action = $request->input('action');
        $ids = $request->input('ids');

        if (empty($ids)) {
            return back()->with('error', 'Please select at least one item.');
        }

        $count = count($ids);

        if ($action === 'delete') {
            $modelClass::whereIn('id', $ids)->delete();

            return back()->with('success', "Successfully deleted {$count} records.");
        }

        if ($action === 'update') {
            $updateFields = $request->input('update_fields');

            $modelClass::whereIn('id', $ids)->update($updateFields);

            return back()->with('success', "Successfully updated {$count} records.");
        }

        return back()->with('error', 'An unknown action was requested.');
    }

    public function configureSave(Request $request, ConfigurationService $configService)
    {
        $modelClass = $request->input('model_class');
        $updatableColumns = $request->input('updatable_columns', []);

        $configService->save($modelClass, $updatableColumns);

        return redirect()->route('mass-actions.configure.show')->with('success', 'Configuration saved for ' . class_basename($modelClass) . '.');
    }

    public function configureShow(ModelDiscoveryService $modelDiscovery)
    {
        $models = $modelDiscovery->getModels();

        return view('mass-actions::configure', [
            'models' => $models,
            'columns' => [],
            'selectedModel' => null,
        ]);
    }

    public function configureLoadColumns(Request $request, ModelDiscoveryService $modelDiscovery, SchemaService $schemaService)
    {
        $models = $modelDiscovery->getModels();
        $selectedModel = $request->input('model');
        $columns = $schemaService->getColumns($selectedModel);

        return view('mass-actions::configure', [
            'models' => $models,
            'columns' => $columns,
            'selectedModel' => $selectedModel,
        ]);
    }
}
