<?php

use App\Http\Controllers\Operaciones\AsignarPedidoController;
use App\Http\Controllers\Operaciones\ClienteController;
use App\Http\Controllers\Operaciones\MaterialAdicionalController;
use App\Http\Controllers\Operaciones\PedidoMaterialController;
use App\Http\Controllers\Operaciones\ReportesController;
use App\Http\Controllers\Operaciones\SupervisoraController;
use App\Http\Controllers\Operaciones\TaskController;
use App\Http\Controllers\Operaciones\UtensilioController;
use App\Http\Controllers\Supervisora\SPedidoMaterialController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rutas públicas: portada (login) y autenticación. Todo lo demás exige
| sesión iniciada y el rol correspondiente.
|
*/

Route::get('/', function () {
    return view('auth/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';

/*OPERACIONES*/
Route::group(['middleware' => ['auth', 'role:OPERACIONES']], function () {
    Route::get('/operaciones', function () {
        return view('hoperaciones');
    })->name('operaciones');

    /*Reportes*/
    Route::get('reportes/controldec', [ReportesController::class, 'controldec'])->name('reportes.controldec');
    Route::get('reportes/pedidodem', [ReportesController::class, 'pedidodem'])->name('reportes.pedidodem');
    Route::get('reportes/materialadi', [ReportesController::class, 'materialadi'])->name('reportes.materialadi');
    Route::get('reportes/informefinal', [ReportesController::class, 'informeFinal'])->name('reportes.informefinal');
    Route::get('reportes/porclientes', [ReportesController::class, 'porclientes'])->name('reportes.porclientes');
    Route::post('reportes/controldeccargar', [ReportesController::class, 'controldeccargar'])->name('reportes.controldeccargar');
    Route::post('reportes/porclientescargar', [ReportesController::class, 'porclientescargar'])->name('reportes.porclientescargar');
    Route::post('reportes/pedidodemcargar', [ReportesController::class, 'pedidodemcargar'])->name('reportes.pedidodemcargar');
    Route::post('reportes/materialadicargar', [ReportesController::class, 'materialadicargar'])->name('reportes.materialadicargar');
    Route::post('reportes/informefinalcargar', [ReportesController::class, 'informeFinalCargar'])->name('reportes.informefinalcargar');
    Route::post('reportes/informefinal/exportar', [ReportesController::class, 'informeFinalExportar'])->name('reportes.informefinal.exportar');

    /*Importación de catálogos*/
    Route::post('/materiales/import', [MaterialAdicionalController::class, 'import'])->name('materiales.import');
    Route::post('/utensilios/import', [MaterialAdicionalController::class, 'importUtensilios'])->name('utensilios.import');

    /*CRUD materiales adicionales, utensilios y usuarios*/
    Route::resource('materiales', MaterialAdicionalController::class);
    Route::resource('utensilios', UtensilioController::class);
    Route::resource('users', UserController::class);

    /*Clientes*/
    Route::get('operaciones/clientes', [ClienteController::class, 'index'])->name('operaciones.clientes');
    Route::post('operaciones/clientes/store', [ClienteController::class, 'store'])->name('operaciones.clientes.store');
    Route::get('operaciones/clientes/{id}', [ClienteController::class, 'show'])->name('operaciones.clientes.show');
    Route::get('operaciones/clientes/{id}/edit', [ClienteController::class, 'edit'])->name('operaciones.clientes.edit');
    Route::put('operaciones/clientes/{id}', [ClienteController::class, 'update'])->name('operaciones.clientes.update');
    Route::delete('operaciones/clientes/{id}', [ClienteController::class, 'destroy'])->name('operaciones.clientes.destroy');
    Route::post('/operaciones/clientes/upload', [ClienteController::class, 'uploadExcel'])->name('clientes.upload');
    Route::post('/operaciones/clientes/uploadPresupuesto', [ClienteController::class, 'uploadPresupuesto'])->name('clientes.uploadPresupuesto');

    /*Asignar contratos mediante Excel*/
    Route::post('operaciones/cliente/asignarExcel', [ClienteController::class, 'asignarExcel'])->name('operaciones.cliente.asignarExcel');

    /*Pedidos de material*/
    Route::get('operaciones/pedidomaterial', [PedidoMaterialController::class, 'index'])->name('operaciones.pedidomaterial');
    Route::get('operaciones/pedidomaterial/{id}', [PedidoMaterialController::class, 'show'])->name('operaciones.pedidomaterial.show');
    Route::get('operaciones/pedidomaterial/{id}/edit', [PedidoMaterialController::class, 'edit'])->name('operaciones.pedidomaterial.edit');
    Route::delete('operaciones/pedidomaterial/{id}', [PedidoMaterialController::class, 'destroy'])->name('operaciones.pedidomaterial.destroy');
    Route::post('operaciones/pedidos/upload', [PedidoMaterialController::class, 'upload'])->name('operaciones.pedidos.upload');
    Route::post('operaciones/pedidos/reasignar/{id}', [PedidoMaterialController::class, 'reasignar'])->name('operaciones.pedidos.reasignar');
    Route::post('operaciones/pedidos/cerrar/{id}', [PedidoMaterialController::class, 'cerrar'])->name('operaciones.pedidos.cerrar');
    Route::get('operaciones/pedidos/editar/{id}', [PedidoMaterialController::class, 'editar'])->name('operaciones.pedidos.editar');
    Route::get('operaciones/pedidos/ver/{id}', [PedidoMaterialController::class, 'ver'])->name('operaciones.pedidos.ver');
    Route::put('/operaciones/pedidos/{pedido}', [PedidoMaterialController::class, 'update'])->name('operaciones.pedidos.update');
    Route::post('/operaciones/pedidos/{pedido}/adjuntar-pdf', [PedidoMaterialController::class, 'adjuntarPdf'])->name('operaciones.pedidos.adjuntarPdf');
    Route::post('/operaciones/pedidos/{pedido}/eliminarflotante', [PedidoMaterialController::class, 'eliminarflotante'])->name('operaciones.pedidos.eliminarflotante');
    Route::delete('/pedidos/{pedido}/materiales/{material}', [PedidoMaterialController::class, 'destroyMaterialAdicional'])->name('materialesAdicionales.destroy');
    Route::delete('/pedidos/{pedido}/utensilios/{utensilio}', [PedidoMaterialController::class, 'destroyUtensilio'])->name('Utensilios.destroy');
    Route::post('/pedidos/asignar', [PedidoMaterialController::class, 'asignarPedidos'])->name('pedidos.asignar');

    /*Asignar pedidos*/
    Route::get('operaciones/asignarpedidos', [AsignarPedidoController::class, 'index'])->name('operaciones.asignarpedido');
    Route::post('operaciones/asignar', [AsignarPedidoController::class, 'asignar'])->name('operaciones.asignar');

    /*Supervisoras*/
    Route::resource('operaciones/supervisoras', SupervisoraController::class);
    Route::get('supervisoras/{id}/contratos', [SupervisoraController::class, 'contratos'])->name('supervisoras.contratos');
    Route::post('supervisoras/{id}/contratos', [SupervisoraController::class, 'asignarContratos'])->name('supervisoras.asignarContratos');

    /*Medidores del panel*/
    Route::get('/api/pedidos/medidores', [PedidoMaterialController::class, 'getDashboardMetrics']);
    Route::get('/api/pedidos/nuevos', [PedidoMaterialController::class, 'getNuevosPedidos']);
    Route::get('/api/pedidos/asignados', [PedidoMaterialController::class, 'getAsignadosPedidos']);
    Route::get('/api/pedidos/observados', [PedidoMaterialController::class, 'getObservadosPedidos']);
    Route::get('/api/pedidos/cerrados', [PedidoMaterialController::class, 'getCerradosPedidos']);
});

/*SUPERVISORA*/
Route::group(['middleware' => ['auth', 'role:SUPERVISORA']], function () {
    Route::get('/supervisor', function () {
        return view('hsupervisor');
    })->name('supervisor');

    Route::get('/supervisor/pedidomaterial', function () {
        return view('suppedidomaterial');
    });

    Route::get('supervisora/reportepedidos', [SPedidoMaterialController::class, 'reportepedidos'])->name('supervisora.reportepedidos');
    Route::get('supervisora/reportesupervisora', [SPedidoMaterialController::class, 'reportesupervisora'])->name('supervisora.reportesupervisora');
    Route::get('/pedido/{id}/descargar-pdf', [SPedidoMaterialController::class, 'descargarPDF'])->name('pedido.descargar.pdf');
    Route::get('supervisora/pedidos', [SPedidoMaterialController::class, 'index'])->name('supervisora.pedidos.index');
    Route::get('supervisora/pedidos/{id}/edit', [SPedidoMaterialController::class, 'edit'])->name('supervisora.pedidos.edit');
    Route::get('supervisora/pedidos/{id}/ver', [SPedidoMaterialController::class, 'ver'])->name('supervisora.pedidos.ver');
    Route::patch('supervisora/pedidos/{id}/confirmar', [SPedidoMaterialController::class, 'confirmar'])->name('supervisora.pedidos.confirmar');
    Route::put('/supervisora/pedidos/{pedido}', [SPedidoMaterialController::class, 'update'])->name('supervisora.pedidos.update');
    Route::post('/supervisora/pedidos/{pedido}', [SPedidoMaterialController::class, 'updateFirma'])->name('supervisora.pedidos.updateFirma');
    Route::post('/supervisora/pedidos/{pedido}/guardar-observaciones', [SPedidoMaterialController::class, 'guardarObservaciones'])->name('supervisora.pedidos.guardarObservaciones');
    Route::post('/supervisora/pedidos/{id}/guardar-insumos', [SPedidoMaterialController::class, 'guardarInsumos'])->name('supervisora.pedidos.guardarInsumos');
    Route::delete('/pedido/{pedido}/material-adicional/{material}', [SPedidoMaterialController::class, 'eliminarMaterialAdicional'])->name('pedido.material_adicional.eliminar');
    Route::delete('/pedido/{pedido}/utensilio/{utensilio}', [SPedidoMaterialController::class, 'eliminarUtensilio'])->name('pedido.utensilio.eliminar');
});

/*OPERACIONES y SUPERVISORA (vistas de ambos lados los usan)*/
Route::group(['middleware' => ['auth', 'role:OPERACIONES,SUPERVISORA']], function () {
    Route::post('pedido-material/{pedido}/agregar-material', [MaterialAdicionalController::class, 'agregarMaterialAdicional'])->name('pedido-material.agregar-material');
    Route::post('pedido-material/{pedido}/agregar-utensilio', [MaterialAdicionalController::class, 'agregarUtensilio'])->name('pedido-material.agregar-utensilio');
    Route::post('/buscar-firma', [SPedidoMaterialController::class, 'buscarFirma'])->name('buscarFirma');
});

/*ALMACEN y CALIDAD (solo menú por ahora)*/
Route::get('/calidad', function () {
    return view('hcalidad');
})->middleware(['auth', 'role:CALIDAD'])->name('calidad');

Route::get('/almacen', function () {
    return view('halmacen');
})->middleware(['auth', 'role:ALMACEN'])->name('almacen');

/*Lista de tareas (cualquier usuario autenticado; el controlador filtra por usuario)*/
Route::middleware('auth')->group(function () {
    Route::get('/api/tasks', [TaskController::class, 'index']);
    Route::post('/api/tasks', [TaskController::class, 'store']);
    Route::put('/api/tasks/{id}', [TaskController::class, 'update']);
    Route::delete('/api/tasks/{id}', [TaskController::class, 'destroy']);
});
