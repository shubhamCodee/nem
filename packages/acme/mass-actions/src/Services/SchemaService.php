<?php

namespace Acme\MassActions\Services;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SchemaService
{
    private array $excludedColumns = [
        'id',
        'password',
        'remember_token',
        'created_at',
        'updated_at',
        'deleted_at',
        'email',
        'email_verified_at',
        "customer_email",
        "amount",
        "name",
        "price",
        "title"
    ];

    public function getColumns(string $modelClass): array
    {
        $model = new $modelClass();
        $tableName = $model->getTable();
        $allColumns = Schema::getColumnListing($tableName);

        $sensibleColumns = array_filter($allColumns, function ($column) {
            return !in_array($column, $this->excludedColumns) && !Str::endsWith($column, '_id');
        });

        return array_values($sensibleColumns);
    }
}
