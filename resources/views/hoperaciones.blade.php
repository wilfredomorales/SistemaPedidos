@extends('layouts.layout')
<style>
  .completed .text {
      text-decoration: line-through;
      color: gray;
  }
</style>
@section('contenido')
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3 id="nuevos-pedidos">0</h3>
                        <p>NUEVO PEDIDO DE MATERIAL</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <a href="#" class="small-box-footer">AGOSTO <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3 id="asignados">0 / 0</h3>
                        <p>PEDIDOS ASIGNADOS</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <a href="#" class="small-box-footer">AGOSTO <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
          <!-- ./col -->
           <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3 id="pedidos-observados">0</h3>
                        <p>PEDIDOS OBSERVADOS</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <a href="#" class="small-box-footer">AGOSTO <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3 id="pedidos-cerrados">0</h3>
                        <p>PEDIDOS CERRADOS</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <a href="#" class="small-box-footer">AGOSTO <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
          <!-- ./col -->
        </div>
        <!-- /.row -->
        <!-- Main row -->
        <div class="row">
          <!-- Left col -->
          <section class="col-lg-7 connectedSortable">
            <!-- TO DO List -->
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="ion ion-clipboard mr-1"></i>
                  To Do List
                </h3>

                <div class="card-tools">
                  <ul class="pagination pagination-sm">
                    <li class="page-item"><a href="#" class="page-link">&laquo;</a></li>
                    <li class="page-item"><a href="#" class="page-link">1</a></li>
                    <li class="page-item"><a href="#" class="page-link">2</a></li>
                    <li class="page-item"><a href="#" class="page-link">3</a></li>
                    <li class="page-item"><a href="#" class="page-link">&raquo;</a></li>
                  </ul>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <ul class="todo-list" data-widget="todo-list">
                  
                  
                </ul>
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#addTaskModal">
                    <i class="fas fa-plus"></i> Add item
                </button>
              </div>
            </div>
            <!-- /.card -->
          </section>

          <!-- Modal -->
<div class="modal fade" id="addTaskModal" tabindex="-1" role="dialog" aria-labelledby="addTaskModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addTaskModalLabel">Agregar nueva tarea</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="text" class="form-control" id="taskDescription" placeholder="Descripción de la tarea">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="saveTaskBtn">Guardar tarea</button>
      </div>
    </div>
  </div>
</div>





          <!-- /.Left col -->
          <!-- right col (We are only adding the ID to make the widgets sortable)-->
          <section class="col-lg-5 connectedSortable">
            <!-- Calendar -->
            <div class="card bg-gradient-success">
              <div class="card-header border-0">

                <h3 class="card-title">
                  <i class="far fa-calendar-alt"></i>
                  Calendar
                </h3>
                <!-- tools card -->
                <div class="card-tools">
                  <!-- button with a dropdown -->
                  <div class="btn-group">
                    <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown" data-offset="-52">
                      <i class="fas fa-bars"></i>
                    </button>
                    <div class="dropdown-menu" role="menu">
                      <a href="#" class="dropdown-item">Add new event</a>
                      <a href="#" class="dropdown-item">Clear events</a>
                      <div class="dropdown-divider"></div>
                      <a href="#" class="dropdown-item">View calendar</a>
                    </div>
                  </div>
                  <button type="button" class="btn btn-success btn-sm" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-success btn-sm" data-card-widget="remove">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
                <!-- /. tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body pt-0">
                <!--The calendar -->
                <div id="calendar" style="width: 100%"></div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </section>
          <!-- right col -->
        </div>
        <!-- /.row (main row) -->
 
@endsection
<!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
  $(document).ready(function () {
    loadTasks();
    // Cuando el botón de guardar tarea es presionado
    $('#saveTaskBtn').on('click', function () {
        let descripcion = $('#taskDescription').val();

        if (descripcion !== '') {
            // Petición AJAX para agregar la tarea
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '/api/tasks',  // La URL a donde envías los datos en el backend
                type: 'POST',
                data: {
                    descripcion: descripcion,
                    completed: 0 // Inicialmente, la tarea no está completada
                },
                success: function (response) {
                    // Agregar la tarea a la lista en el frontend
                    $('.todo-list').append(`
                        <li data-id="${response.id}">
                            <span class="handle">
                              <i class="fas fa-ellipsis-v"></i>
                              <i class="fas fa-ellipsis-v"></i>
                            </span>
                            <div class="icheck-primary d-inline ml-2">
                              <input type="checkbox" value="" id="todoCheck${response.id}" data-id="${response.id}">
                              <label for="todoCheck${response.id}"></label>
                            </div>
                            <span class="text">${response.descripcion}</span>
                            <div class="tools">
                              <i class="fas fa-edit" onclick="editTask(this)"></i>
                              <i class="fas fa-trash-o" onclick="deleteTask(this)"></i>
                            </div>
                        </li>
                    `);
                    $('#addTaskModal').modal('hide'); // Cerrar el modal
                    $('#taskDescription').val(''); // Limpiar el campo de texto
                },
                error: function (error) {
                    console.log('Error al agregar tarea:', error);
                }
            });
        } else {
            alert('Por favor ingresa una descripción');
        }
    });
});


function editTask(element) {
    let li = $(element).closest('li');  // Buscar el elemento <li> más cercano
    let id = li.attr('data-id');  // Obtener el id de la tarea
    let descripcion = li.find('.text').text();  // Obtener la descripción actual

    let nuevaDescripcion = prompt('Editar la tarea:', descripcion);
    if (nuevaDescripcion !== null && nuevaDescripcion !== '') {
        // Petición AJAX para editar la tarea
        $.ajax({
            headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: `/api/tasks/${id}`,  // URL del backend con el id de la tarea
            type: 'PUT',
            data: {
                descripcion: nuevaDescripcion
            },
            success: function (response) {
                li.find('.text').text(nuevaDescripcion);  // Actualizar la descripción en la UI
            },
            error: function (error) {
                console.log('Error al editar tarea:', error);
            }
        });
    }
}

function deleteTask(element) {
    let li = $(element).closest('li');  // Buscar el elemento <li> más cercano
    let id = li.attr('data-id');  // Obtener el id de la tarea

    if (confirm('¿Estás seguro de que deseas eliminar esta tarea?')) {
        // Petición AJAX para eliminar la tarea
        $.ajax({
           headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: `/api/tasks/${id}`,  // URL del backend con el id de la tarea
            type: 'DELETE',
            success: function (response) {
                li.remove();  // Eliminar el elemento <li> del DOM
            },
            error: function (error) {
                console.log('Error al eliminar tarea:', error);
            }
        });
    }
}


function loadTasks() {
    $.ajax({
        url: '/api/tasks',  // URL de tu ruta que apunta al método index en el controlador
        method: 'GET',
        success: function(response) {
            // Limpiar la lista de tareas antes de agregar las nuevas
            $('.todo-list').empty();

            // Iterar sobre las tareas recibidas y agregarlas a la lista
            response.forEach(function(task) {
                var checked = task.completed ? 'checked' : '';
                
                var taskHTML = `
                    <li data-id="${task.id}">
                        <span class="handle">
                            <i class="fas fa-ellipsis-v"></i>
                            <i class="fas fa-ellipsis-v"></i>
                        </span>
                        <div class="icheck-primary d-inline ml-2">
                            <input type="checkbox" ${checked} name="todo${task.id}" id="todoCheck${task.id}" onchange="toggleTaskCompletion(${task.id}, this)">
                            <label for="todoCheck${task.id}"></label>
                        </div>
                        <span class="text">${task.descripcion}</span>
                        <div class="tools">
                            <i class="fas fa-edit" onclick="editTask(this)">${task.id}</i>
                            <i class="fas fa-trash-o" onclick="deleteTask(this)">X</i>
                        </div>
                    </li>
                `;

                // Agregar la tarea a la lista
                $('.todo-list').append(taskHTML);
            });
        },
        error: function(xhr, status, error) {
            console.error('Error al cargar tareas:', error);
        }
    });
}

</script>


<script>
  $(document).ready(function() {
    // Actualización automática de Nuevos Pedidos
    setInterval(function() {
        $.ajax({
            url: '/api/pedidos/nuevos',
            method: 'GET',
            success: function(data) {
                $('#nuevos-pedidos').text(data.count);
            }
        });
    }, 5000); // Cada 5 segundos


    // Actualización de Pedidos Asignados y No Asignados (cuando se refresca la página)
    $.ajax({
        url: '/api/pedidos/asignados',
        method: 'GET',
        success: function(data) {
            $('#asignados').text(data.asignados + ' / ' + data.no_asignados);
        }
    });

    // Actualización automática de Pedidos Observados
    setInterval(function() {
        $.ajax({
            url: '/api/pedidos/observados',
            method: 'GET',
            success: function(data) {
                $('#pedidos-observados').text(data.count);
            }
        });
    }, 5000);

    // Actualización automática de Pedidos Cerrados
    setInterval(function() {
        $.ajax({
            url: '/api/pedidos/cerrados',
            method: 'GET',
            success: function(data) {
                $('#pedidos-cerrados').text(data.count);
            }
        });
    }, 5000);
/*
    // Cambiar el mes en los medidores
    $('#select-mes').change(function() {
        var mesSeleccionado = $(this).val();
        // Hacer la lógica para obtener los datos del mes seleccionado
        $.ajax({
            url: '/api/pedidos/mes/' + mesSeleccionado,
            method: 'GET',
            success: function(data) {
                // Aquí actualizas los medidores según el mes
                $('#nuevos-pedidos').text(data.nuevos);
                $('#asignados').text(data.asignados + ' / ' + data.no_asignados);
                $('#pedidos-observados').text(data.observados);
                $('#pedidos-cerrados').text(data.cerrados);
            }
        });
    });
    */
  });

</script>