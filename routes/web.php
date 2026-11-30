<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/




Route::get('reportes/controldec', [App\Http\Controllers\Operaciones\ReportesController::class, 'controldec'])->name('reportes.controldec');
Route::get('reportes/pedidodem', [App\Http\Controllers\Operaciones\ReportesController::class, 'pedidodem'])->name('reportes.pedidodem');
Route::get('reportes/materialadi', [App\Http\Controllers\Operaciones\ReportesController::class, 'materialadi'])->name('reportes.materialadi');
Route::get('reportes/informefinal', [App\Http\Controllers\Operaciones\ReportesController::class, 'informeFinal'])->name('reportes.informefinal');

Route::get('reportes/porclientes', [App\Http\Controllers\Operaciones\ReportesController::class, 'porclientes'])->name('reportes.porclientes');

Route::post('reportes/controldeccargar',[App\Http\Controllers\Operaciones\ReportesController::class, 'controldeccargar'])->name('reportes.controldeccargar');

Route::post('reportes/porclientescargar',[App\Http\Controllers\Operaciones\ReportesController::class, 'porclientescargar'])->name('reportes.porclientescargar');

Route::post('reportes/pedidodemcargar',[App\Http\Controllers\Operaciones\ReportesController::class, 'pedidodemcargar'])->name('reportes.pedidodemcargar');
Route::post('reportes/materialadicargar',[App\Http\Controllers\Operaciones\ReportesController::class, 'materialadicargar'])->name('reportes.materialadicargar');
Route::post('reportes/informefinalcargar', [App\Http\Controllers\Operaciones\ReportesController::class, 'informeFinalCargar'])->name('reportes.informefinalcargar');
Route::post('reportes/informefinal/exportar', [App\Http\Controllers\Operaciones\ReportesController::class, 'informeFinalExportar'])->name('reportes.informefinal.exportar');



Route::post('/materiales/import', [App\Http\Controllers\Operaciones\MaterialAdicionalController::class, 'import'])->name('materiales.import');
Route::post('/utensilios/import', [App\Http\Controllers\Operaciones\MaterialAdicionalController::class, 'importUtensilios'])->name('utensilios.import');

/*ADJUNTAR PDF*/
Route::post('/operaciones/pedidos/{pedido}/adjuntar-pdf', [App\Http\Controllers\Operaciones\PedidoMaterialController::class, 'adjuntarPdf'])->name('operaciones.pedidos.adjuntarPdf');


/*ELIMINAR PEDIDO FLOTANTE*/
Route::post('/operaciones/pedidos/{pedido}/eliminarflotante', [App\Http\Controllers\Operaciones\PedidoMaterialController::class, 'eliminarflotante'])->name('operaciones.pedidos.eliminarflotante');



Route::post('/supervisora/pedidos/{pedido}/guardar-observaciones', [App\Http\Controllers\Supervisora\SPedidoMaterialController::class, 'guardarObservaciones'])->name('supervisora.pedidos.guardarObservaciones');

Route::post('/supervisora/pedidos/{id}/guardar-insumos', [App\Http\Controllers\Supervisora\SPedidoMaterialController::class, 'guardarInsumos'])->name('supervisora.pedidos.guardarInsumos');



//Route::post('/clientes/upload-excel', [ClienteController::class, 'uploadExcel'])->name('clientes.uploadExcel');
Route::post('/operaciones/clientes/upload', [App\Http\Controllers\Operaciones\ClienteController::class, 'uploadExcel'])->name('clientes.upload');
Route::post('/operaciones/clientes/uploadPresupuesto', [App\Http\Controllers\Operaciones\ClienteController::class, 'uploadPresupuesto'])->name('clientes.uploadPresupuesto');



/*CRUD MATERIALES ADICIONALES Y UTENSILIOS*/
use App\Http\Controllers\Operaciones\MaterialAdicionalController;
use App\Http\Controllers\Operaciones\UtensilioController;
Route::resource('materiales', MaterialAdicionalController::class);
Route::resource('utensilios', UtensilioController::class);



//use App\Http\Controllers\Operaciones\MaterialAdicionalController;

Route::post('pedido-material/{pedido}/agregar-material', [MaterialAdicionalController::class, 'agregarMaterialAdicional'])->name('pedido-material.agregar-material');
Route::post('pedido-material/{pedido}/agregar-utensilio', [MaterialAdicionalController::class, 'agregarUtensilio'])->name('pedido-material.agregar-utensilio');





use App\Http\Controllers\UserController;

Route::resource('users', UserController::class);


/***********************************************/


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';







/*RUTAS ORIGINALES*/

Route::get('/', function () {
    return view('auth/login');
});
Route::get('/calidad', function(){
    return view('hcalidad');
});
Route::get('/operaciones', function(){
    return view('hoperaciones');
})->name('operaciones');
Route::get('/supervisor', function () {
    return view('hsupervisor');
})->name('supervisor'); // Nombre de la ruta para redireccionar//el name era el problema por lo que no entraba el redireccionamiento
Route::get('/almacen', function(){
    return view('halmacen');
});



Route::group(['middleware' => ['auth', 'role:OPERACIONES']], function() {
    // Rutas para OPERACIONES
    Route::get('operaciones/pedidomaterial', [App\Http\Controllers\Operaciones\PedidoMaterialController::class, 'index'])->name('operaciones.pedidomaterial');

});


/*OPERACIONES*/
Route::get('operaciones/clientes', [App\Http\Controllers\Operaciones\ClienteController::class, 'index'])->name('operaciones.clientes');
Route::post('operaciones/clientes/store', [App\Http\Controllers\Operaciones\ClienteController::class, 'store'])->name('operaciones.clientes.store');

use App\Http\Controllers\Operaciones\ClienteController;

Route::get('operaciones/clientes/{id}', [ClienteController::class, 'show'])->name('operaciones.clientes.show');
Route::get('operaciones/clientes/{id}/edit', [ClienteController::class, 'edit'])->name('operaciones.clientes.edit');
Route::put('operaciones/clientes/{id}', [ClienteController::class, 'update'])->name('operaciones.clientes.update');
Route::delete('operaciones/clientes/{id}', [ClienteController::class, 'destroy'])->name('operaciones.clientes.destroy');


use App\Http\Controllers\Operaciones\PedidoMaterialController;
Route::post('operaciones/pedidos/upload', [PedidoMaterialController::class, 'upload'])->name('operaciones.pedidos.upload');


/*ASIGNAR CONTRATOS MEDIANTE EXCEL*/
Route::post('operaciones/cliente/asignarExcel', [ClienteController::class, 'asignarExcel'])->name('operaciones.cliente.asignarExcel');


Route::get('operaciones/pedidomaterial/{id}', [PedidoMaterialController::class, 'show'])->name('operaciones.pedidomaterial.show');
Route::get('operaciones/pedidomaterial/{id}/edit', [PedidoMaterialController::class, 'edit'])->name('operaciones.pedidomaterial.edit');
Route::delete('operaciones/pedidomaterial/{id}', [PedidoMaterialController::class, 'destroy'])->name('operaciones.pedidomaterial.destroy');

Route::get('operaciones/pedidos/reasignar/{id}', [PedidoMaterialController::class, 'reasignar'])->name('operaciones.pedidos.reasignar');
Route::get('operaciones/pedidos/cerrar/{id}', [PedidoMaterialController::class, 'cerrar'])->name('operaciones.pedidos.cerrar');
Route::get('operaciones/pedidos/editar/{id}', [PedidoMaterialController::class, 'editar'])->name('operaciones.pedidos.editar');
Route::get('operaciones/pedidos/ver/{id}', [PedidoMaterialController::class, 'ver'])->name('operaciones.pedidos.ver');
Route::put('/operaciones/pedidos/{pedido}', [PedidoMaterialController::class, 'update'])->name('operaciones.pedidos.update');



/*MEDIDORES*/

Route::get('/api/pedidos/medidores', [App\Http\Controllers\Operaciones\PedidoMaterialController::class, 'getDashboardMetrics']);
//Route::get('/api/pedidos/nuevos', 'PedidoMaterialController@getNuevosPedidos');
Route::get('/api/pedidos/nuevos', [App\Http\Controllers\Operaciones\PedidoMaterialController::class, 'getNuevosPedidos']);
Route::get('/api/pedidos/asignados', [App\Http\Controllers\Operaciones\PedidoMaterialController::class, 'getAsignadosPedidos']);
//Route::get('/api/pedidos/asignados', 'PedidoController@getAsignadosPedidos');
Route::get('/api/pedidos/observados', [App\Http\Controllers\Operaciones\PedidoMaterialController::class, 'getObservadosPedidos']);
//Route::get('/api/pedidos/observados', 'PedidoController@getObservadosPedidos');
Route::get('/api/pedidos/cerrados', [App\Http\Controllers\Operaciones\PedidoMaterialController::class, 'getCerradosPedidos']);
//Route::get('/api/pedidos/cerrados', 'PedidoController@getCerradosPedidos');


/*LISTA DE TAREAS*/
use App\Http\Controllers\TaskController;

Route::middleware('auth')->group(function () {
    Route::get('/api/tasks', [App\Http\Controllers\Operaciones\TaskController::class, 'index']);
    Route::post('/api/tasks', [App\Http\Controllers\Operaciones\TaskController::class, 'store']);
    Route::put('/api/tasks/{id}', [App\Http\Controllers\Operaciones\TaskController::class, 'update']);
    Route::delete('/api/tasks/{id}', [App\Http\Controllers\Operaciones\TaskController::class, 'destroy']);
});




/*OPERACIONES ASIGNAR PEDIDOS*/
use App\Http\Controllers\Operaciones\AsignarPedidoController;
Route::get('operaciones/asignarpedidos', [App\Http\Controllers\Operaciones\AsignarPedidoController::class, 'index'])->name('operaciones.asignarpedido');
Route::post('operaciones/asignar', [App\Http\Controllers\Operaciones\AsignarPedidoController::class, 'asignar'])->name('operaciones.asignar');


Route::post('/pedidos/asignar', [PedidoMaterialController::class, 'asignarPedidos'])->name('pedidos.asignar');





/*OPERACIONES / SUPERVISORAS*/
use App\Http\Controllers\Operaciones\SupervisoraController;
Route::resource('operaciones/supervisoras', SupervisoraController::class);
Route::get('supervisoras/{id}/contratos', [SupervisoraController::class, 'contratos'])->name('supervisoras.contratos');
Route::post('supervisoras/{id}/contratos', [SupervisoraController::class, 'asignarContratos'])->name('supervisoras.asignarContratos');
/*Route::get('/operaciones/supervisoras', function(){
    return view('opsupervisoras');
});*/


/*SUPERVISORA*/
use App\Http\Controllers\Supervisora\SPedidoMaterialController;


Route::get('supervisora/reportepedidos', [SPedidoMaterialController::class, 'reportepedidos'])->name('supervisora.reportepedidos');
Route::get('supervisora/reportesupervisora', [SPedidoMaterialController::class, 'reportesupervisora'])->name('supervisora.reportesupervisora');

//reportes en pdf de la supervisora
Route::get('/pedido/{id}/descargar-pdf', [SPedidoMaterialController::class, 'descargarPDF'])->name('pedido.descargar.pdf');

Route::get('supervisora/pedidos', [SPedidoMaterialController::class, 'index'])->name('supervisora.pedidos.index');


Route::get('supervisora/pedidos/{id}/edit', [SPedidoMaterialController::class, 'edit'])->name('supervisora.pedidos.edit');

Route::get('supervisora/pedidos/{id}/ver', [SPedidoMaterialController::class, 'ver'])->name('supervisora.pedidos.ver');

//Route::patch('supervisora.pedidos/{id}', [SPedidoMaterialController::class, 'update'])->name('supervisora.pedidos.update');
Route::patch('supervisora/pedidos/{id}/confirmar', [SPedidoMaterialController::class, 'confirmar'])->name('supervisora.pedidos.confirmar');

Route::put('/supervisora/pedidos/{pedido}', [SPedidoMaterialController::class, 'update'])->name('supervisora.pedidos.update');

Route::post('/supervisora/pedidos/{pedido}', [SPedidoMaterialController::class, 'updateFirma'])->name('supervisora.pedidos.updateFirma');

Route::post('/buscar-firma', [SPedidoMaterialController::class, 'buscarFirma'])->name('buscarFirma');



/*SUPERVISOR*/
Route::get('/supervisor/pedidomaterial', function(){
    return view('suppedidomaterial');
});


/*ELIMINAR MATERIAL ADICIONAL - SUPERVISORA*/
Route::delete('/pedido/{pedido}/material-adicional/{material}', [SPedidoMaterialController::class, 'eliminarMaterialAdicional'])->name('pedido.material_adicional.eliminar');

/*ELIMINAR UTENSILIO - SUPERVISORA*/
Route::delete('/pedido/{pedido}/utensilio/{utensilio}', [SPedidoMaterialController::class, 'eliminarUtensilio'])->name('pedido.utensilio.eliminar');

//Route::post('/supervisora/pedidos/{id}/guardar-insumos', [App\Http\Controllers\Supervisora\SPedidoMaterialController::class, 'guardarInsumos'])->name('supervisora.pedidos.guardarInsumos');


Route::delete('/pedidos/{pedido}/materiales/{material}', [PedidoMaterialController::class, 'destroyMaterialAdicional'])->name('materialesAdicionales.destroy');
Route::delete('/pedidos/{pedido}/utensilios/{utensilio}', [PedidoMaterialController::class, 'destroyUtensilio'])->name('Utensilios.destroy');