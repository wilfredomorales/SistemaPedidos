<?php

namespace App\Http\Controllers\Operaciones;

use App\Models\Task;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class TaskController extends Controller
{
    // Mostrar la lista de tareas del usuario logueado
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())->get();
        return response()->json($tasks);
    }

    // Función para agregar una tarea
    public function store(Request $request)
    {
        // Validar los datos que llegan en la solicitud
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'completed' => 'required|boolean'
        ]);

        // Crear una nueva instancia del modelo Task
        $task = new Task();
        $task->descripcion = $request->input('descripcion');
        $task->completed = $request->input('completed');
        $task->user_id = Auth::id(); // Asigna el ID del usuario logueado

        // Guardar la tarea en la base de datos
        $task->save();

        // Devolver una respuesta JSON con los datos de la tarea recién creada
        return response()->json([
            'id' => $task->id,
            'descripcion' => $task->descripcion,
            'completed' => $task->completed,
        ]);
    }




    // Actualizar una tarea
    public function update(Request $request, $id)
    {
        $task = Task::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $task->update([
            'descripcion' => $request->descripcion,
            'completed' => $request->completed ?? false,
        ]);

        return response()->json($task);
    }

    // Eliminar una tarea
    public function destroy($id)
    {
        try {
            // Verificar si la tarea existe y pertenece al usuario autenticado
            $task = Task::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
            $task->delete();

            return response()->json(['message' => 'Tarea eliminada correctamente'], 200);
        } catch (ModelNotFoundException $e) {
            // Si no se encuentra la tarea o no pertenece al usuario autenticado
            return response()->json(['message' => 'Tarea no encontrada o no autorizada'], 404);
        } catch (\Exception $e) {
            // Para cualquier otro tipo de error
            return response()->json(['message' => 'Error al eliminar la tarea'], 500);
        }
    }
}
