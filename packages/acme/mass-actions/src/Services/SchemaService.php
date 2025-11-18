<?php

namespace Acme\MassActions\Services;

use Illuminate\Support\Facades\Schema;

class SchemaService
{
    public function getColumns(string $modelClass): array
    {
        $model = new $modelClass();

        $tableName = $model->getTable();

        $columns = Schema::getColumnListing($tableName);

        return $columns;
    }
}