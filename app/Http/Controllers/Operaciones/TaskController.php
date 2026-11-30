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
        $tasks = Task::where('user_id', Auth::id())
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();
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
        ], 201);
    }




    // Actualizar una tarea
    public function update(Request $request, $id)
    {
        $task = Task::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $validated = $request->validate([
            'descripcion' => 'sometimes|required|string|max:255',
            'completed' => 'sometimes|boolean',
        ]);
        $task->update($validated);

        return response()->json($task);
    }

    // Eliminar una tarea
    public function destroy($id)
    {
        $task = Task::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $task->delete();

        return response()->json(['message' => 'Tarea eliminada correctamente']);
    }
}
