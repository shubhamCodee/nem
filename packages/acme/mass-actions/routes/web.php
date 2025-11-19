<?php

use Acme\MassActions\Http\Controllers\MassActionsController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'web'], function () {

    Route::get('/mass-actions/configurations', [MassActionsController::class, 'showConfigurations'])
        ->name('mass-actions.configurations.show');

    Route::get('/mass-actions/configurations/{config}/edit', [MassActionsController::class, 'editConfiguration'])
        ->name('mass-actions.configurations.edit');

    Route::delete('/mass-actions/configurations/{config}', [MassActionsController::class, 'destroyConfiguration'])
        ->name('mass-actions.configurations.destroy');

    Route::get('/mass-actions/configure', [MassActionsController::class, 'configureShow'])
        ->name('mass-actions.configure.show');

    Route::post('/mass-actions/configure', [MassActionsController::class, 'configureLoadColumns'])
        ->name('mass-actions.configure.load');

    Route::post('/mass-actions/configure/save', [MassActionsController::class, 'configureSave'])
        ->name('mass-actions.configure.save');

    Route::post('/mass-actions/handle', [MassActionsController::class, 'handleAction'])
        ->name('mass-actions.handle');
});
