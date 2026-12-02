<?php

namespace App\Http\Controllers\Supervisora;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PedidoMaterial;
use App\Models\Insumos;
use App\Models\Cliente;
use App\Models\MaterialAdicional;
use App\Models\Utensilio;
use DB;

require_once app_path('Libraries/fpdf/fpdf.php');

class SPedidoMaterialController extends Controller
{
    /**
     * Obtiene el pedido solo si pertenece a la supervisora logueada.
     */
    private function pedidoDeLaSupervisora($id): PedidoMaterial
    {
        $pedido = PedidoMaterial::findOrFail($id);

        if ((int) $pedido->supervisora_id !== (int) auth()->user()->id_userp) {
            abort(403, 'Este pedido no pertenece a tu supervisora.');
        }

        return $pedido;
    }

    public function eliminarUtensilio($pedidoId, $utensilioId)
    {
        $pedido = $this->pedidoDeLaSupervisora($pedidoId);

        // Asegúrate de tener esta relación definida en el modelo PedidoMaterial
        $pedido->utensilios()->detach($utensilioId);

        return response()->json(['success' => true]);
    }

    public function eliminarMaterialAdicional($pedidoId, $materialId)
    {
        $pedido = $this->pedidoDeLaSupervisora($pedidoId);
        $pedido->materialesAdicionales()->detach($materialId);

        return response()->json(['success' => true]);
    }

    public function descargarPDF($id)
    {
        // Obtener el pedido con sus relaciones
        $pedido = $this->pedidoDeLaSupervisora($id);
        $pedido->loadMissing(['insumos']);

        // Crear una instancia de FPDF
        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);

        // Título del PDF
        $pdf->Cell(0, 10, 'PEDIDO DE MATERIAL ' . $pedido->id, 0, 1, 'C');
        $pdf->Ln(10); // Salto de línea

        // Información del pedido
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, 'Sucursal: ' . $pedido->nombreSucursal, 0, 1);
        $pdf->Cell(0, 10, 'Supervisor: ' . $pedido->nombreSupervisora, 0, 1);
        $pdf->Cell(0, 10, 'Mes: ' . $pedido->mes, 0, 1);
        $pdf->Ln(10); // Salto de línea

        // Tabla de Insumos
        $this->agregarTabla($pdf, 'Insumos', $pedido->insumos);

        
        // Tabla de Materiales Adicionales
        $this->agregarTablaM($pdf, 'Materiales Adicionales', $pedido->materialesAdicionales);
        
        // Tabla de Utensilios
        $this->agregarTablaU($pdf, 'Utensilios', $pedido->utensilios);
        
        // Firma del Supervisor
        $pdf->Ln(20); // Salto de línea
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'Firma del Supervisor', 0, 1);

        // Ruta de la firma almacenada
        $firmaPath = public_path('firmas/' . $pedido->supervisora->firma);

        // Verificar si el archivo existe
        if (file_exists($firmaPath)) {
            $pdf->Image($firmaPath, $pdf->GetX(), $pdf->GetY(), 50, 20); // Mostrar la imagen (ajustar tamaño)
            $pdf->Ln(25); // Salto de línea después de la imagen
        } else {
            $pdf->Cell(0, 10, '_________________________', 0, 1);
        }

        // Nombre del Supervisor
        $pdf->Cell(0, 10, $pedido->supervisora->nombre, 0, 1);


        // Descargar el PDF
        $pdf->Output('D', 'pedido_material_' . $pedido->nombreSucursal.'-'.$pedido->mes . '.pdf');
    }

    private function agregarTablaU($pdf, $titulo, $datos)
    {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, $titulo, 0, 1);
        $pdf->SetFont('Arial', '', 9);

        // Anchuras de las columnas
        $anchoNumero = 10;
        $anchoArticulo = 70;
        $anchoCantidad = 20;
        $anchoUnidad = 20;

        // Altura de la fila (ajustar según el contenido)
        $alturaFila = 10;

        // Cabecera de la tabla
        $pdf->SetFillColor(200, 220, 255); // Color de fondo
        $pdf->Cell($anchoNumero, $alturaFila, 'N', 1, 0, 'C', true);
        $pdf->Cell($anchoArticulo, $alturaFila, 'Articulo', 1, 0, 'C', true);
        $pdf->Cell($anchoCantidad, $alturaFila, 'Cantidad', 1, 0, 'C', true);
        $pdf->Cell($anchoUnidad, $alturaFila, 'Unidad', 1, 1, 'C', true);

        // Datos de la tabla
        $numero = 1; // Contador para la columna "N°"
        foreach ($datos as $item) {
            // Calcular el número de líneas que ocupará el texto en la columna "Artículo"
            $textoArticulo = $item->nombre;
            $anchoDisponible = $anchoArticulo - 2; // Ajustar por el borde
            $numeroLineas = ceil($pdf->GetStringWidth($textoArticulo) / $anchoDisponible);
            $alturaNecesaria = $numeroLineas * $alturaFila;

            // Verificar si la fila cabe en la página actual
            if ($pdf->GetY() + $alturaNecesaria > $pdf->GetPageHeight() - 20) { // 20 es el margen inferior
                $pdf->AddPage(); // Agregar una nueva página
                $pdf->SetY(20); // Reiniciar la posición Y en la nueva página
            }

            // Guardar la posición X e Y actual
            $x = $pdf->GetX();
            $y = $pdf->GetY();

            // Columna "N°"
            $pdf->Cell($anchoNumero, $alturaNecesaria, $numero, 1, 0, 'C');

            // Columna "Artículo" (usar MultiCell para texto largo)
            $pdf->MultiCell($anchoArticulo, $alturaFila, $textoArticulo, 1, 'L');

            // Calcular la nueva posición Y después de MultiCell
            $nuevaY = $pdf->GetY();

            // Resto de las columnas
            $pdf->SetXY($x + $anchoNumero + $anchoArticulo, $y); // Mover a la posición de "Cantidad"
            $pdf->Cell($anchoCantidad, $alturaNecesaria, $item->pivot->cantidad, 1, 0, 'C');

            $pdf->SetXY($x + $anchoNumero + $anchoArticulo + $anchoCantidad, $y); // Mover a la posición de "Unidad"
            $pdf->Cell($anchoUnidad, $alturaNecesaria, $item->unidad, 1, 1);

            // Actualizar la posición Y para la siguiente fila
            $pdf->SetY($nuevaY);

            $numero++; // Incrementar el contador
        }

        $pdf->Ln(10); // Salto de línea
    }

    private function agregarTablaM($pdf, $titulo, $datos)
    {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, $titulo, 0, 1);
        $pdf->SetFont('Arial', '', 9);

        // Anchuras de las columnas
        $anchoNumero = 10;
        $anchoArticulo = 70;
        $anchoCantidad = 20;
        $anchoUnidad = 20;

        // Altura de la fila (ajustar según el contenido)
        $alturaFila = 10;

        // Cabecera de la tabla
        $pdf->SetFillColor(200, 220, 255); // Color de fondo
        $pdf->Cell($anchoNumero, $alturaFila, 'N', 1, 0, 'C', true);
        $pdf->Cell($anchoArticulo, $alturaFila, 'Articulo', 1, 0, 'C', true);
        $pdf->Cell($anchoCantidad, $alturaFila, 'Cantidad', 1, 0, 'C', true);
        $pdf->Cell($anchoUnidad, $alturaFila, 'Unidad', 1, 1, 'C', true);

        // Datos de la tabla
        $numero = 1; // Contador para la columna "N°"
        foreach ($datos as $item) {
            // Calcular el número de líneas que ocupará el texto en la columna "Artículo"
            $textoArticulo = $item->nombre;
            $anchoDisponible = $anchoArticulo - 2; // Ajustar por el borde
            $numeroLineas = ceil($pdf->GetStringWidth($textoArticulo) / $anchoDisponible);
            $alturaNecesaria = $numeroLineas * $alturaFila;

            // Verificar si la fila cabe en la página actual
            if ($pdf->GetY() + $alturaNecesaria > $pdf->GetPageHeight() - 20) { // 20 es el margen inferior
                $pdf->AddPage(); // Agregar una nueva página
                $pdf->SetY(20); // Reiniciar la posición Y en la nueva página
            }

            // Guardar la posición X e Y actual
            $x = $pdf->GetX();
            $y = $pdf->GetY();

            // Columna "N°"
            $pdf->Cell($anchoNumero, $alturaNecesaria, $numero, 1, 0, 'C');

            // Columna "Artículo" (usar MultiCell para texto largo)
            $pdf->MultiCell($anchoArticulo, $alturaFila, $textoArticulo, 1, 'L');

            // Calcular la nueva posición Y después de MultiCell
            $nuevaY = $pdf->GetY();

            // Resto de las columnas
            $pdf->SetXY($x + $anchoNumero + $anchoArticulo, $y); // Mover a la posición de "Cantidad"
            $pdf->Cell($anchoCantidad, $alturaNecesaria, $item->pivot->cantidad, 1, 0, 'C');

            $pdf->SetXY($x + $anchoNumero + $anchoArticulo + $anchoCantidad, $y); // Mover a la posición de "Unidad"
            $pdf->Cell($anchoUnidad, $alturaNecesaria, $item->unidad, 1, 1);

            // Actualizar la posición Y para la siguiente fila
            $pdf->SetY($nuevaY);

            $numero++; // Incrementar el contador
        }

        $pdf->Ln(10); // Salto de línea
    }



    // Método para agregar una tabla al PDF
    private function agregarTabla($pdf, $titulo, $datos)
    {
        
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, $titulo, 0, 1);
    $pdf->SetFont('Arial', '', 9);

    // Anchuras de las columnas
    $anchoNumero = 10;
    $anchoArticulo = 70;
    $anchoCantidad = 20;
    $anchoUnidad = 20;
    $anchoPedido = 20;
    $anchoObservacion = 40;

    // Altura de la fila (ajustar según el contenido)
    $alturaFila = 10;

    // Cabecera de la tabla
    $pdf->SetFillColor(200, 220, 255); // Color de fondo
    $pdf->Cell($anchoNumero, $alturaFila, 'N', 1, 0, 'C', true);
    $pdf->Cell($anchoArticulo, $alturaFila, 'Articulo', 1, 0, 'C', true);
    $pdf->Cell($anchoCantidad, $alturaFila, 'Cantidad', 1, 0, 'C', true);
    $pdf->Cell($anchoUnidad, $alturaFila, 'Unidad', 1, 0, 'C', true);
    $pdf->Cell($anchoPedido, $alturaFila, 'Pedido', 1, 0, 'C', true);
    $pdf->Cell($anchoObservacion, $alturaFila, 'Observacion', 1, 1, 'C', true);

    // Datos de la tabla
    $numero = 1; // Contador para la columna "N°"
    foreach ($datos as $item) {
        // Calcular el número de líneas que ocupará el texto en la columna "Artículo"
        $textoArticulo = $item->articulo;
        $anchoDisponible = $anchoArticulo - 2; // Ajustar por el borde
        $numeroLineas = ceil($pdf->GetStringWidth($textoArticulo) / $anchoDisponible);
        $alturaNecesaria = $numeroLineas * $alturaFila;

        // Verificar si la fila cabe en la página actual
        if ($pdf->GetY() + $alturaNecesaria > $pdf->GetPageHeight() - 20) { // 20 es el margen inferior
            $pdf->AddPage(); // Agregar una nueva página
            $pdf->SetY(20); // Reiniciar la posición Y en la nueva página
        }

        // Guardar la posición X e Y actual
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        // Columna "N°"
        $pdf->Cell($anchoNumero, $alturaNecesaria, $numero, 1, 0, 'C');

        // Columna "Artículo" (usar MultiCell para texto largo)
        $pdf->MultiCell($anchoArticulo, $alturaFila, $textoArticulo, 1, 'L');

        // Calcular la nueva posición Y después de MultiCell
        $nuevaY = $pdf->GetY();

        // Resto de las columnas
        $pdf->SetXY($x + $anchoNumero + $anchoArticulo, $y); // Mover a la posición de "Cantidad"
        $pdf->Cell($anchoCantidad, $alturaNecesaria, $item->cantidad, 1, 0, 'C');

        $pdf->SetXY($x + $anchoNumero + $anchoArticulo + $anchoCantidad, $y); // Mover a la posición de "Unidad"
        $pdf->Cell($anchoUnidad, $alturaNecesaria, $item->unidad, 1, 0, 'C');

        $pdf->SetXY($x + $anchoNumero + $anchoArticulo + $anchoCantidad + $anchoUnidad, $y); // Mover a la posición de "Pedido"
        $pdf->Cell($anchoPedido, $alturaNecesaria, $item->pedidoextra, 1, 0, 'C');

        $pdf->SetXY($x + $anchoNumero + $anchoArticulo + $anchoCantidad + $anchoUnidad + $anchoPedido, $y); // Mover a la posición de "Observación"
        $pdf->Cell($anchoObservacion, $alturaNecesaria, $item->observacion, 1, 1);

        // Actualizar la posición Y para la siguiente fila
        $pdf->SetY($nuevaY);

        $numero++; // Incrementar el contador
    }

    $pdf->Ln(10); // Salto de línea

    }

    public function reportesupervisora(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        // Obtener las fechas del request
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        // Obtener el ID de la supervisora logueada
        $idUserp = auth()->user()->id_userp;

        // Consultar los pedidos entre las fechas indicadas
        $pedidos = PedidoMaterial::whereBetween('fecha', [$fechaInicio, $fechaFin])
        ->where('supervisora_id', $idUserp)
        ->get();

        // Retornar la vista con los datos
        return view('supervisora.reportepedidos', compact('pedidos'));
    }

    public function reportepedidos()
    {
        return view('supervisora.reportepedidos');
    }
    public function guardarObservaciones(Request $request, $pedidoId)
    {
        $pedido = $this->pedidoDeLaSupervisora($pedidoId);

        $validated = $request->validate([
            'observaciones' => 'required|array',
            'observaciones.*' => 'nullable|string|max:250',
        ]);
        $observaciones = $validated['observaciones'];

        try {
            // Guardar las observaciones en los insumos correspondientes
            foreach ($observaciones as $insumoId => $observacion) {
                $insumo = Insumos::findOrFail($insumoId);
                if ((int) $insumo->pedido !== (int) $pedido->id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Uno de los insumos no pertenece a este pedido.'
                    ], 403);
                }
                $insumo->observacion = $observacion;
                $insumo->save();
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Error al guardar las observaciones: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'No se pudieron guardar las observaciones.'], 500);
        }
    }


    public function guardarInsumos(Request $request, $pedidoId)
    {
        $pedido = $this->pedidoDeLaSupervisora($pedidoId);

        // Validar y guardar los insumos
        $validated = $request->validate([
            'pedido_insumos' => 'required|array',
            'pedido_insumos.*' => 'nullable|string|max:255',
        ]);
        $insumos = $validated['pedido_insumos'];

        foreach ($insumos as $insumoId => $pedidoextra) {
            $insumo = Insumos::findOrFail($insumoId);
            if ((int) $insumo->pedido !== (int) $pedido->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Uno de los insumos no pertenece a este pedido.'
                ], 403);
            }
            $insumo->pedidoextra = $pedidoextra;
            $insumo->save();
        }

        return response()->json(['success' => true]);
    }

    // Mostrar los pedidos asignados a la supervisora actual
    public function index()
    {
        $idUserp = auth()->user()->id_userp;

        //$supervisoraId = auth()->user()->supervisora->id;
        $pedidosAsig = PedidoMaterial::where('supervisora_id', $idUserp)
                        ->where('estado','ASIGNADO')
                        ->get();
        $pedidosConf = PedidoMaterial::where('supervisora_id', $idUserp)
                        ->where('estado','CONFIRMADO')
                        ->get();
        $pedidosObse = PedidoMaterial::where('supervisora_id', $idUserp)
                        ->where('estado','OBSERVADO')
                        ->get();


        return view('supervisora.suppedidomaterial', compact('pedidosAsig','pedidosConf','pedidosObse'));
    }
    // Mostrar el detalle del pedido con la opción de editar
    public function edit($id)
    {
        $pedido = $this->pedidoDeLaSupervisora($id);
        // Obtener todos los materiales adicionales disponibles
        $materialesAdicionales = MaterialAdicional::all();
        // Obtener todos los materiales adicionales disponibles
        $utensilios = Utensilio::all();
        
        return view('supervisora.editarpedido', compact('pedido', 'materialesAdicionales', 'utensilios'));
    }

    public function ver($id)
    {
        $pedido = $this->pedidoDeLaSupervisora($id);
        // Obtener todos los materiales adicionales disponibles
        $materialesAdicionales = MaterialAdicional::all();
        // Obtener todos los materiales adicionales disponibles
        $utensilios = Utensilio::all();
        
        return view('supervisora.verpedido', compact('pedido', 'materialesAdicionales', 'utensilios'));
    }

    public function update(Request $request, $id)
    {
        $pedido = $this->pedidoDeLaSupervisora($id);

        $validated = $request->validate([
            'pedido_insumos' => 'required|array',
            'pedido_insumos.*' => 'nullable|string|max:255',
        ]);

        // Actualizar los insumos asociados
        foreach ($validated['pedido_insumos'] as $insumoId => $pedidoInsumo) {
            $insumo = Insumos::findOrFail($insumoId);
            if ((int) $insumo->pedido !== (int) $pedido->id) {
                abort(403, 'Uno de los insumos no pertenece a este pedido.');
            }
            $insumo->update(['pedidoextra' => $pedidoInsumo]);
        }

        return redirect()->route('supervisora.pedidos.index')
                         ->with('success', 'Pedido actualizado correctamente.');
    }
    public function updateFirma(Request $request, $id)
    {
        $pedido = $this->pedidoDeLaSupervisora($id);

        $validated = $request->validate([
            'ci' => 'required|string|max:50',
        ]);

        $pedido->update([
            'firma' => $validated['ci'],
        ]);

        return redirect()->route('supervisora.pedidos.index')
                         ->with('success', 'Pedido actualizado correctamente.');
    }
    public function confirmar($id)
    {
        // Obtener el pedido de material por ID
        $pedidoMaterial = $this->pedidoDeLaSupervisora($id);

        // Obtener los insumos, materiales adicionales y utensilios relacionados al pedido
        $insumos = Insumos::where('pedido', $id)->get();
        
        $materialesAdicionalesExist = DB::table('pedido_material_add')
            ->join('materiales_adicionales', 'pedido_material_add.material_adicional_id', '=', 'materiales_adicionales.id')
            ->where('pedido_material_add.pedido_material_id', $id)
            ->select('materiales_adicionales.*') // Selecciona todos los campos de la tabla materiales_adicionales
            ->get();

        $utensiliosExist = DB::table('pedido_utensilio_add')
            ->join('utensilios', 'pedido_utensilio_add.utensilio_id', '=', 'utensilios.id')
            ->where('pedido_utensilio_add.pedido_material_id', $id)
            ->select('utensilios.*') // Seleccionar todos los campos de la tabla utensilios
            ->get();

        // Verificar si el valor original de algún insumo ha cambiado
        foreach ($insumos as $insumo) {
            if ($insumo->cantidad != $insumo->pedidoextra) { // Cambia 'cantidad_original' al nombre real del campo
                $pedidoMaterial->estado = 'OBSERVADO';
                $pedidoMaterial->save();
                return redirect()->back()->with('status', 'Pedido observado por cambio en insumos.');
            }
        }

        // Verificar si se han agregado materiales adicionales o utensilios
        if (!$materialesAdicionalesExist->isEmpty() || !$utensiliosExist->isEmpty()) {
            $pedidoMaterial->estado = 'OBSERVADO';
            $pedidoMaterial->save();
            return redirect()->back()->with('status', 'Pedido observado por agregar materiales adicionales o utensilios.');
        }
        

        /* EVALUAR ESTO NUEVAMENTE, POR QUE POR QUE EVALUAR LOS MONTOS DE LOS INSUMOS, MATERIALES Y UTENSILIOS SI A CUALQUIER CAMBIO YA ESTA OBSERVADO
        */

        /*
        // Calcular el importe total de insumos, materiales adicionales y utensilios
        $importeTotal = 0;
        $importeMaximoContrato = 0;

        foreach ($insumos as $insumo) {
            $importeTotal += $insumo->cantidad * $insumo->monto; // Asegúrate de que exista un campo 'precio' o ajusta según tu modelo
        }

        foreach ($materialesAdicionalesExist as $materialAdicional) {
            $importeTotal += $materialAdicional->cantidad * $materialAdicional->monto;
        }

        dd($importeTotal);
        foreach ($utensiliosExist as $utensilio) {
            //$importeTotal += $utensilio->cantidad * $utensilio->monto;
        }

        if ($pedidoMaterial) {
            // Paso 2: Obtener el nombreSucursal del PedidoMaterial
            $nombreSucursal = $pedidoMaterial->nombreSucursal;

            // Paso 3: Buscar el cliente utilizando el nombreSucursal
            $cliente = Cliente::where('nombre', $nombreSucursal)->first();

            if ($cliente) {
                // Paso 4: Obtener el monto máximo asignado al cliente (montoP)
                $importeMaximoContrato = $cliente->montoP; // Reemplaza 'montoP' con el nombre correcto del campo en la tabla 'clientes'
            } else {
                // Manejar el caso cuando el cliente no se encuentra
                return redirect()->back()->with('error', 'Cliente no encontrado para el nombre de sucursal proporcionado.');
            }
        } else {
            // Manejar el caso cuando el pedido de material no se encuentra
            return redirect()->back()->with('error', 'Pedido de material no encontrado.');
        }


        // Verificar si el importe total excede el importe máximo del contrato
        if ($importeTotal > $importeMaximoContrato) {
            $pedidoMaterial->estado = 'OBSERVADO';
            $pedidoMaterial->save();
            return redirect()->back()->with('status', 'Pedido observado por exceder el importe máximo permitido.');
        }
        */


        // Si ninguna de las condiciones anteriores se cumple, marcar como CONFIRMADO
        $pedidoMaterial->estado = 'CONFIRMADO';
        $pedidoMaterial->save();

        //return redirect()->back()->with('status', 'Pedido confirmado exitosamente.');

        return redirect()->route('supervisora.pedidos.index')
                         ->with('success', 'Pedido actualizado correctamente.');
    }

    public function buscarFirma(Request $request)
    {
        $validated = $request->validate([
            'ci' => 'required|string|max:50',
        ]);
        // Misma ubicación y sanitización que al guardar la firma
        $ci = preg_replace('/[^A-Za-z0-9._-]/', '_', $validated['ci']);
        $path = public_path("firmas/{$ci}.png");

        if (file_exists($path)) {
            return response()->json(['exists' => true, 'path' => asset("firmas/{$ci}.png")]);
        } else {
            return response()->json(['exists' => false]);
        }
    }
}
