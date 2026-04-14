<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Expedientes\ExpedienteController;
use App\Http\Controllers\Documentos\DocumentoController;
use App\Http\Controllers\Evaluaciones\EvaluacionController;
use App\Http\Controllers\Armados\ArmadoController;
use App\Http\Controllers\Validaciones\ValidacionController;
use App\Http\Controllers\Expedientes\HistorialController;
use App\Http\Controllers\Expedientes\AnalistaController;
use App\Http\Controllers\Auditoria\AuditoriaController;
use App\Http\Controllers\Reportes\ReporteController;
use App\Http\Controllers\Control\ControlController;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['role:Admin'])
        ->group(function () {

            Route::get('/', function () {
                return redirect()->route('admin.users.index');
            })->name('home');

            Route::get('/users', [UserController::class, 'index'])
                ->name('users.index')->middleware('permission:usuarios.ver');

            Route::get('/users/create', [UserController::class, 'create'])
                ->name('users.create')->middleware('permission:usuarios.crear');

            Route::post('/users', [UserController::class, 'store'])
                ->name('users.store')->middleware('permission:usuarios.crear');

            Route::get('/users/{user}/edit', [UserController::class, 'edit'])
                ->name('users.edit')->middleware('permission:usuarios.actualizar');

            Route::put('/users/{user}', [UserController::class, 'update'])
                ->name('users.update')->middleware('permission:usuarios.actualizar');

            Route::delete('/users/{user}', [UserController::class, 'destroy'])
                ->name('users.destroy')->middleware('permission:usuarios.eliminar');

            Route::put('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
                ->name('users.reset-password')->middleware('permission:usuarios.actualizar');

            Route::get('/roles', [RoleController::class, 'index'])
                ->name('roles.index')->middleware('permission:roles.ver');

            Route::get('/roles/create', [RoleController::class, 'create'])
                ->name('roles.create')->middleware('permission:roles.crear');

            Route::post('/roles', [RoleController::class, 'store'])
                ->name('roles.store')->middleware('permission:roles.crear');

            Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
                ->name('roles.edit')->middleware('permission:roles.actualizar');

            Route::put('/roles/{role}', [RoleController::class, 'update'])
                ->name('roles.update')->middleware('permission:roles.actualizar');

            Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
                ->name('roles.destroy')->middleware('permission:roles.eliminar');
        });

    Route::get('/auditoria', [AuditoriaController::class, 'index'])
        ->name('auditoria.index')
        ->middleware('permission:auditoria.ver');

    Route::get('/reportes', [ReporteController::class, 'index'])
        ->name('reportes.index')
        ->middleware('permission:reportes.ver');

    Route::get('/reportes/exportar-pdf', [ReporteController::class, 'exportPdf'])
        ->name('reportes.exportar')
        ->middleware('permission:reportes.exportar');

    Route::get('/control', [ControlController::class, 'index'])
        ->name('control.index')
        ->middleware('permission:auditoria.ver');

    Route::get('/control/{expediente}', [ControlController::class, 'show'])
        ->name('control.show')
        ->middleware('permission:auditoria.ver');

    Route::prefix('expedientes')
        ->name('expedientes.')
        ->group(function () {

            Route::get('/', [ExpedienteController::class, 'index'])
                ->name('index')
                ->middleware('permission:expedientes.ver');
            Route::get('/create', [ExpedienteController::class, 'create'])
                ->name('create')
                ->middleware('permission:expedientes.crear');
            Route::post('/', [ExpedienteController::class, 'store'])
                ->name('store')
                ->middleware('permission:expedientes.crear');

            Route::get('/{expediente}', [ExpedienteController::class, 'show'])
                ->name('show')
                ->middleware('permission:expedientes.ver');
            Route::get('/{expediente}/edit', [ExpedienteController::class, 'edit'])
                ->name('edit')
                ->middleware('permission:expedientes.actualizar');
            Route::put('/{expediente}', [ExpedienteController::class, 'update'])
                ->name('update')
                ->middleware('permission:expedientes.actualizar');

            Route::put('/{expediente}/estado', [ExpedienteController::class, 'changeEstado'])
                ->name('estado')
                ->middleware('permission:expedientes.cambiar_estado');

            Route::delete('/{expediente}', [ExpedienteController::class, 'destroy'])
                ->name('destroy')
                ->middleware('permission:expedientes.eliminar');

            Route::get('/{expediente}/documentos', [DocumentoController::class, 'index'])
                ->name('documentos.index')
                ->middleware('permission:documentos.ver');

            Route::post('/{expediente}/documentos', [DocumentoController::class, 'store'])
                ->name('documentos.store')
                ->middleware('permission:documentos.subir');

            Route::post('/{expediente}/documentos/{expediente_documento}/versiones', [DocumentoController::class, 'storeVersion'])
                ->name('documentos.versiones.store')
                ->middleware('permission:documentos.versionar');

            Route::get('/{expediente}/evaluaciones', [EvaluacionController::class, 'show'])
                ->name('evaluaciones.show')
                ->middleware('permission:evaluaciones.ver');

            Route::post('/{expediente}/evaluaciones', [EvaluacionController::class, 'store'])
                ->name('evaluaciones.store')
                ->middleware('permission:evaluaciones.crear');

            Route::put('/{expediente}/evaluaciones/{evaluacion}/cerrar', [EvaluacionController::class, 'cerrar'])
                ->name('evaluaciones.cerrar')
                ->middleware('permission:evaluaciones.cerrar');

            Route::get('/{expediente}/evaluaciones/{evaluacion}/exportar-pdf', [EvaluacionController::class, 'exportPdf'])
                ->name('evaluaciones.exportar')
                ->middleware('permission:evaluaciones.ver');

            Route::post('/{expediente}/evaluaciones/{evaluacion}/documentos/{expediente_documento}/observaciones', [EvaluacionController::class, 'storeObservacion'])
                ->name('observaciones.store')
                ->middleware('permission:observaciones.crear');

            Route::put('/{expediente}/evaluaciones/{evaluacion}/observaciones/{observacion}', [EvaluacionController::class, 'updateObservacion'])
                ->name('observaciones.update')
                ->middleware('permission:observaciones.actualizar');

            Route::put('/{expediente}/evaluaciones/{evaluacion}/observaciones/{observacion}/subsanar', [EvaluacionController::class, 'subsanarObservacion'])
                ->name('observaciones.subsanar')
                ->middleware('permission:subsanaciones.crear');

            Route::put('/{expediente}/evaluaciones/{evaluacion}/observaciones/{observacion}/cerrar', [EvaluacionController::class, 'cerrarObservacion'])
                ->name('observaciones.cerrar')
                ->middleware('permission:observaciones.cerrar');

            Route::get('/{expediente}/armado', [ArmadoController::class, 'show'])
                ->name('armado.show')
                ->middleware('permission:armados.ver');

            Route::post('/{expediente}/armado/generar', [ArmadoController::class, 'generar'])
                ->name('armado.generar')
                ->middleware('permission:armados.generar_pdf');

            Route::get('/{expediente}/armado/{armado}/descargar', [ArmadoController::class, 'download'])
                ->name('armado.download')
                ->middleware('permission:armados.descargar_pdf');

            Route::delete('/{expediente}/armado/{armado}', [ArmadoController::class, 'destroy'])
                ->name('armado.destroy')
                ->middleware('permission:armados.eliminar_pdf');

            Route::get('/{expediente}/validaciones', [ValidacionController::class, 'show'])
                ->name('validaciones.show')
                ->middleware('permission:validaciones.ver');

            Route::post('/{expediente}/validaciones/aprobar', [ValidacionController::class, 'aprobar'])
                ->name('validaciones.aprobar')
                ->middleware('permission:validaciones.aprobar');

            Route::post('/{expediente}/validaciones/rechazar', [ValidacionController::class, 'rechazar'])
                ->name('validaciones.rechazar')
                ->middleware('permission:validaciones.rechazar');

            Route::post('/{expediente}/validaciones/revertir', [ValidacionController::class, 'revertir'])
                ->name('validaciones.revertir')
                ->middleware('permission:validaciones.revertir');

            Route::get('/{expediente}/historial', [HistorialController::class, 'show'])
                ->name('historial.show')
                ->middleware('permission:expedientes.ver_historial');

            Route::post('/{expediente}/analistas', [AnalistaController::class, 'asignar'])
                ->name('analistas.asignar')
                ->middleware('permission:analistas.asignar');

            Route::put('/{expediente}/analistas/{analista}/completar', [AnalistaController::class, 'completar'])
                ->name('analistas.completar')
                ->middleware('permission:analistas.completar');

            Route::delete('/{expediente}/analistas/{analista}', [AnalistaController::class, 'revocar'])
                ->name('analistas.revocar')
                ->middleware('permission:analistas.revocar');

            Route::post('/{expediente}/analistas/decidir', [AnalistaController::class, 'decidir'])
                ->name('analistas.decidir')
                ->middleware('permission:analistas.asignar');
        });

    Route::get('/documentos/versiones/{version}/descargar', [DocumentoController::class, 'download'])
        ->name('documentos.versiones.download')
        ->middleware('permission:documentos.descargar');

    Route::delete('/documentos/versiones/{version}', [DocumentoController::class, 'destroyVersion'])
        ->name('documentos.versiones.destroy')
        ->middleware('permission:documentos.eliminar');
});

require __DIR__ . '/auth.php';
