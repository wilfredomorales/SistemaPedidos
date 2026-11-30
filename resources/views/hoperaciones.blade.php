@extends('layouts.layout')

@section('css')
<style>
  .operations-dashboard {
      --dashboard-accent: #1f7a8c;
  }

  .dashboard-heading {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 1rem;
      margin-bottom: 1rem;
  }

  .dashboard-heading h1 {
      margin-bottom: .25rem;
      font-size: 1.65rem;
      font-weight: 600;
  }

  .dashboard-heading p {
      margin-bottom: 0;
      color: #6c757d;
  }

  .dashboard-month-picker {
      min-width: 190px;
  }

  .dashboard-stat {
      min-height: 155px;
      border-radius: .6rem;
      box-shadow: 0 .2rem .7rem rgba(31, 45, 61, .1);
      transition: transform .18s ease, box-shadow .18s ease;
  }

  .dashboard-stat:hover {
      transform: translateY(-3px);
      box-shadow: 0 .5rem 1rem rgba(31, 45, 61, .16);
  }

  .dashboard-stat h3 {
      font-size: 2rem;
      font-weight: 700;
  }

  .dashboard-stat p {
      max-width: 75%;
      font-size: .95rem;
      font-weight: 600;
  }

  .dashboard-stat .icon {
      top: 8px;
      right: 12px;
      font-size: 58px;
      opacity: .35;
  }

  .dashboard-stat .small-box-footer {
      text-align: left;
      background: rgba(0, 0, 0, .08);
  }

  .dashboard-card {
      height: 100%;
      border-radius: .6rem;
      box-shadow: 0 .2rem .7rem rgba(31, 45, 61, .08);
  }

  .dashboard-card .card-title {
      font-weight: 600;
  }

  .todo-list-dashboard {
      min-height: 160px;
      max-height: 390px;
      overflow-y: auto;
      margin: 0;
      padding: 0;
      list-style: none;
  }

  .task-entry {
      display: flex;
      align-items: center;
      gap: .75rem;
      padding: .8rem 1rem;
      border-bottom: 1px solid #edf0f2;
  }

  .task-entry:last-child {
      border-bottom: 0;
  }

  .task-entry .task-text {
      flex: 1;
      overflow-wrap: anywhere;
  }

  .task-entry.is-completed .task-text {
      color: #7a858e;
      text-decoration: line-through;
  }

  .task-actions {
      display: flex;
      gap: .35rem;
  }

  .task-empty {
      padding: 2rem 1rem;
      color: #7a858e;
      text-align: center;
  }

  .calendar-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1rem;
  }

  .calendar-toolbar h4 {
      margin: 0;
      font-size: 1rem;
      font-weight: 600;
      text-transform: capitalize;
  }

  .calendar-weekdays,
  .calendar-days {
      display: grid;
      grid-template-columns: repeat(7, minmax(0, 1fr));
      gap: .25rem;
      text-align: center;
  }

  .calendar-weekdays {
      margin-bottom: .35rem;
      color: #6c757d;
      font-size: .78rem;
      font-weight: 600;
  }

  .calendar-day {
      display: flex;
      min-height: 36px;
      align-items: center;
      justify-content: center;
      border: 0;
      border-radius: 50%;
      background: transparent;
      color: #343a40;
      cursor: pointer;
  }

  .calendar-day:not(.is-empty):hover {
      background: #e8f3f5;
  }

  .calendar-day.is-today {
      box-shadow: inset 0 0 0 1px var(--dashboard-accent);
      color: var(--dashboard-accent);
      font-weight: 700;
  }

  .calendar-day.is-selected {
      background: var(--dashboard-accent);
      color: #fff;
  }

  .calendar-day.is-empty {
      cursor: default;
  }

  @media (max-width: 575.98px) {
      .dashboard-heading {
          align-items: stretch;
          flex-direction: column;
      }

      .dashboard-month-picker {
          width: 100%;
      }
  }
</style>
@endsection

@section('contenido')
<div class="operations-dashboard">
  <div class="dashboard-heading">
    <div>
      <h1>Panel de operaciones</h1>
      <p>Resumen de pedidos y herramientas de trabajo.</p>
    </div>
    <div class="dashboard-month-picker">
      <label for="dashboard-month" class="mb-1">Ver pedidos del mes</label>
      <select id="dashboard-month" class="form-control" data-year="{{ now()->year }}">
        @php
          $mesesDashboard = [
              1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
              5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
              9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
          ];
        @endphp
        @foreach ($mesesDashboard as $numeroMes => $nombreMes)
          <option value="{{ $numeroMes }}" {{ now()->month === $numeroMes ? 'selected' : '' }}>
            {{ $nombreMes }}
          </option>
        @endforeach
      </select>
      <small id="dashboard-period" class="form-text text-muted"></small>
    </div>
  </div>

  <div id="dashboard-message" class="alert alert-warning d-none" role="status" aria-live="polite"></div>

  <div class="row">
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="small-box bg-info dashboard-stat">
        <div class="inner">
          <h3 id="nuevos-pedidos" aria-live="polite">—</h3>
          <p>NUEVOS PEDIDOS DE MATERIAL</p>
        </div>
        <div class="icon"><i class="fas fa-box-open" aria-hidden="true"></i></div>
        <div class="small-box-footer">En el período seleccionado</div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="small-box bg-success dashboard-stat">
        <div class="inner">
          <h3 id="asignados" aria-live="polite">—</h3>
          <p>PEDIDOS ASIGNADOS</p>
        </div>
        <div class="icon"><i class="fas fa-tasks" aria-hidden="true"></i></div>
        <div class="small-box-footer">En el período seleccionado</div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="small-box bg-warning dashboard-stat">
        <div class="inner">
          <h3 id="pedidos-observados" aria-live="polite">—</h3>
          <p>PEDIDOS OBSERVADOS</p>
        </div>
        <div class="icon"><i class="fas fa-exclamation-circle" aria-hidden="true"></i></div>
        <div class="small-box-footer">En el período seleccionado</div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="small-box bg-danger dashboard-stat">
        <div class="inner">
          <h3 id="pedidos-cerrados" aria-live="polite">—</h3>
          <p>PEDIDOS CERRADOS</p>
        </div>
        <div class="icon"><i class="fas fa-lock" aria-hidden="true"></i></div>
        <div class="small-box-footer">En el período seleccionado</div>
      </div>
    </div>
  </div>

  <div class="row">
    <section class="col-12 col-xl-7 mb-3">
      <div class="card dashboard-card card-outline card-primary">
        <div class="card-header">
          <h2 class="card-title"><i class="fas fa-clipboard-list mr-2 text-primary"></i>Mis tareas</h2>
          <div class="card-tools">
            <button type="button" id="reload-tasks" class="btn btn-tool" aria-label="Actualizar tareas" title="Actualizar tareas">
              <i class="fas fa-sync-alt" aria-hidden="true"></i>
            </button>
          </div>
        </div>
        <div class="card-body p-0">
          <div id="task-status" class="small text-muted px-3 pt-3" role="status" aria-live="polite">Cargando tus tareas...</div>
          <ul id="todo-list" class="todo-list-dashboard"></ul>
        </div>
        <div class="card-footer d-flex align-items-center justify-content-between">
          <small id="task-summary" class="text-muted">0 tareas</small>
          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addTaskModal">
            <i class="fas fa-plus mr-1" aria-hidden="true"></i>Agregar tarea
          </button>
        </div>
      </div>
    </section>

    <section class="col-12 col-xl-5 mb-3">
      <div class="card dashboard-card card-outline card-success">
        <div class="card-header">
          <h2 class="card-title"><i class="far fa-calendar-alt mr-2 text-success"></i>Calendario</h2>
          <div class="card-tools">
            <span class="badge badge-light">Solo vista</span>
          </div>
        </div>
        <div class="card-body">
          <div class="calendar-toolbar">
            <button type="button" id="calendar-previous" class="btn btn-sm btn-outline-secondary" aria-label="Mes anterior">
              <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
            <h4 id="calendar-month-label"></h4>
            <button type="button" id="calendar-next" class="btn btn-sm btn-outline-secondary" aria-label="Mes siguiente">
              <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
          </div>
          <div class="calendar-weekdays" aria-hidden="true">
            <span>Lun</span><span>Mar</span><span>Mié</span><span>Jue</span><span>Vie</span><span>Sáb</span><span>Dom</span>
          </div>
          <div id="calendar-days" class="calendar-days" role="grid" aria-label="Días del mes"></div>
          <div class="d-flex align-items-center justify-content-between mt-3">
            <small id="calendar-selected-date" class="text-muted" aria-live="polite"></small>
            <button type="button" id="calendar-today" class="btn btn-sm btn-outline-success">Hoy</button>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>

<div class="modal fade" id="addTaskModal" tabindex="-1" role="dialog" aria-labelledby="addTaskModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="task-form" novalidate>
        <div class="modal-header">
          <h2 class="modal-title h5" id="addTaskModalLabel">Agregar tarea</h2>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <label for="task-description">Descripción</label>
          <input type="text" class="form-control" id="task-description" maxlength="255" required autocomplete="off"
                 placeholder="¿Qué necesitas recordar?">
          <small class="form-text text-muted">Máximo 255 caracteres.</small>
          <div id="task-form-error" class="invalid-feedback"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" id="save-task" class="btn btn-primary">
            <i class="fas fa-check mr-1" aria-hidden="true"></i>Guardar tarea
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthSelect = document.getElementById('dashboard-month');
    const dashboardMessage = document.getElementById('dashboard-message');
    const taskList = document.getElementById('todo-list');
    const taskStatus = document.getElementById('task-status');
    const taskSummary = document.getElementById('task-summary');
    const taskForm = document.getElementById('task-form');
    const taskDescription = document.getElementById('task-description');
    const taskFormError = document.getElementById('task-form-error');
    const saveTaskButton = document.getElementById('save-task');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let metricsController;

    async function requestJson(url, options) {
        const requestOptions = options || {};
        const headers = Object.assign({
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }, requestOptions.headers || {});
        const response = await fetch(url, Object.assign({}, requestOptions, {
            headers: headers,
            credentials: 'same-origin'
        }));
        const payload = await response.json().catch(function () {
            return {};
        });

        if (!response.ok) {
            throw new Error(payload.message || 'No se pudo completar la solicitud.');
        }

        return payload;
    }

    async function loadMetrics() {
        if (metricsController) {
            metricsController.abort();
        }
        metricsController = new AbortController();
        dashboardMessage.classList.add('d-none');

        const month = monthSelect.value;
        const year = monthSelect.dataset.year;
        const selectedMonth = monthSelect.options[monthSelect.selectedIndex].text;
        document.getElementById('dashboard-period').textContent = selectedMonth + ' ' + year;

        try {
            const metrics = await requestJson(
                '/api/pedidos/medidores?mes=' + encodeURIComponent(month) + '&anio=' + encodeURIComponent(year),
                { signal: metricsController.signal }
            );
            document.getElementById('nuevos-pedidos').textContent = metrics.nuevos;
            document.getElementById('asignados').textContent = metrics.asignados;
            document.getElementById('pedidos-observados').textContent = metrics.observados;
            document.getElementById('pedidos-cerrados').textContent = metrics.cerrados;
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            dashboardMessage.textContent = 'No fue posible cargar los medidores: ' + error.message;
            dashboardMessage.classList.remove('d-none');
        }
    }

    function updateTaskSummary() {
        const tasks = Array.from(taskList.querySelectorAll('.task-entry'));
        const completed = tasks.filter(function (task) {
            return task.classList.contains('is-completed');
        }).length;
        taskSummary.textContent = tasks.length + (tasks.length === 1 ? ' tarea' : ' tareas')
            + (tasks.length ? ' · ' + completed + ' completadas' : '');
    }

    function setTaskStatus(message, isError) {
        taskStatus.textContent = message;
        taskStatus.className = isError
            ? 'alert alert-warning mx-3 mt-3 mb-0'
            : 'small text-muted px-3 pt-3';
    }

    function makeTaskElement(task) {
        const item = document.createElement('li');
        const isCompleted = Number(task.completed) === 1 || task.completed === true;
        item.className = 'task-entry' + (isCompleted ? ' is-completed' : '');
        item.dataset.taskId = task.id;

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.className = 'task-checkbox';
        checkbox.checked = isCompleted;
        checkbox.setAttribute('aria-label', 'Marcar tarea como completada');

        const text = document.createElement('span');
        text.className = 'task-text';
        text.textContent = task.descripcion;

        const actions = document.createElement('div');
        actions.className = 'task-actions';

        const editButton = document.createElement('button');
        editButton.type = 'button';
        editButton.className = 'btn btn-sm btn-outline-secondary';
        editButton.dataset.action = 'edit';
        editButton.setAttribute('aria-label', 'Editar tarea');
        editButton.title = 'Editar tarea';
        editButton.innerHTML = '<i class="fas fa-pen" aria-hidden="true"></i>';

        const deleteButton = document.createElement('button');
        deleteButton.type = 'button';
        deleteButton.className = 'btn btn-sm btn-outline-danger';
        deleteButton.dataset.action = 'delete';
        deleteButton.setAttribute('aria-label', 'Eliminar tarea');
        deleteButton.title = 'Eliminar tarea';
        deleteButton.innerHTML = '<i class="fas fa-trash-alt" aria-hidden="true"></i>';

        actions.append(editButton, deleteButton);
        item.append(checkbox, text, actions);
        return item;
    }

    async function loadTasks() {
        setTaskStatus('Cargando tus tareas...', false);
        try {
            const tasks = await requestJson('/api/tasks');
            if (!Array.isArray(tasks)) {
                throw new Error('La respuesta de tareas no tiene el formato esperado.');
            }
            const fragment = document.createDocumentFragment();
            tasks.forEach(function (task) {
                fragment.appendChild(makeTaskElement(task));
            });
            taskList.replaceChildren(fragment);
            if (tasks.length === 0) {
                const empty = document.createElement('li');
                empty.className = 'task-empty';
                empty.textContent = 'Todavía no tienes tareas. Agrega una para empezar.';
                taskList.appendChild(empty);
            }
            setTaskStatus('', false);
            updateTaskSummary();
        } catch (error) {
            setTaskStatus('No fue posible cargar las tareas. ' + error.message, true);
        }
    }

    monthSelect.addEventListener('change', loadMetrics);
    document.getElementById('reload-tasks').addEventListener('click', loadTasks);
    taskForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        const description = taskDescription.value.trim();
        taskDescription.classList.remove('is-invalid');
        taskFormError.textContent = '';

        if (!description) {
            taskDescription.classList.add('is-invalid');
            taskFormError.textContent = 'Escribe una descripción para la tarea.';
            return;
        }

        saveTaskButton.disabled = true;
        try {
            const task = await requestJson('/api/tasks', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ descripcion: description, completed: false })
            });
            const empty = taskList.querySelector('.task-empty');
            if (empty) {
                empty.remove();
            }
            taskList.appendChild(makeTaskElement(task));
            taskForm.reset();
            $('#addTaskModal').modal('hide');
            setTaskStatus('', false);
            updateTaskSummary();
        } catch (error) {
            taskFormError.textContent = error.message;
            taskDescription.classList.add('is-invalid');
        } finally {
            saveTaskButton.disabled = false;
        }
    });

    taskList.addEventListener('click', async function (event) {
        const button = event.target.closest('button[data-action]');
        if (!button) {
            return;
        }
        const item = button.closest('.task-entry');
        const taskId = item.dataset.taskId;
        const text = item.querySelector('.task-text');

        if (button.dataset.action === 'edit') {
            const edited = window.prompt('Editar tarea:', text.textContent);
            if (edited === null) {
                return;
            }
            const description = edited.trim();
            if (!description) {
                setTaskStatus('La descripción de la tarea no puede estar vacía.', true);
                return;
            }
            try {
                const updated = await requestJson('/api/tasks/' + encodeURIComponent(taskId), {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ descripcion: description })
                });
                text.textContent = updated.descripcion;
                setTaskStatus('', false);
            } catch (error) {
                setTaskStatus('No fue posible actualizar la tarea. ' + error.message, true);
            }
        }

        if (button.dataset.action === 'delete' && window.confirm('¿Eliminar esta tarea?')) {
            try {
                await requestJson('/api/tasks/' + encodeURIComponent(taskId), { method: 'DELETE' });
                item.remove();
                if (!taskList.querySelector('.task-entry')) {
                    const empty = document.createElement('li');
                    empty.className = 'task-empty';
                    empty.textContent = 'Todavía no tienes tareas. Agrega una para empezar.';
                    taskList.appendChild(empty);
                }
                setTaskStatus('', false);
                updateTaskSummary();
            } catch (error) {
                setTaskStatus('No fue posible eliminar la tarea. ' + error.message, true);
            }
        }
    });

    taskList.addEventListener('change', async function (event) {
        const checkbox = event.target.closest('.task-checkbox');
        if (!checkbox) {
            return;
        }
        const item = checkbox.closest('.task-entry');
        const completed = checkbox.checked;
        checkbox.disabled = true;
        try {
            await requestJson('/api/tasks/' + encodeURIComponent(item.dataset.taskId), {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ completed: completed })
            });
            item.classList.toggle('is-completed', completed);
            setTaskStatus('', false);
            updateTaskSummary();
        } catch (error) {
            checkbox.checked = !completed;
            setTaskStatus('No fue posible actualizar el estado de la tarea. ' + error.message, true);
        } finally {
            checkbox.disabled = false;
        }
    });

    const calendarDays = document.getElementById('calendar-days');
    const calendarMonthLabel = document.getElementById('calendar-month-label');
    const calendarSelectedDate = document.getElementById('calendar-selected-date');
    const today = new Date();
    let displayedMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    let selectedDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());
    const monthFormatter = new Intl.DateTimeFormat('es', { month: 'long', year: 'numeric' });
    const dateFormatter = new Intl.DateTimeFormat('es', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });

    function dateKey(date) {
        return date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0')
            + '-' + String(date.getDate()).padStart(2, '0');
    }

    function renderCalendar() {
        calendarMonthLabel.textContent = monthFormatter.format(displayedMonth);
        calendarSelectedDate.textContent = 'Seleccionado: ' + dateFormatter.format(selectedDate);
        calendarDays.replaceChildren();

        const firstWeekday = (new Date(displayedMonth.getFullYear(), displayedMonth.getMonth(), 1).getDay() + 6) % 7;
        const daysInMonth = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth() + 1, 0).getDate();

        for (let blank = 0; blank < firstWeekday; blank += 1) {
            const emptyCell = document.createElement('span');
            emptyCell.className = 'calendar-day is-empty';
            emptyCell.setAttribute('aria-hidden', 'true');
            calendarDays.appendChild(emptyCell);
        }

        for (let dayNumber = 1; dayNumber <= daysInMonth; dayNumber += 1) {
            const date = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth(), dayNumber);
            const dayButton = document.createElement('button');
            dayButton.type = 'button';
            dayButton.className = 'calendar-day';
            dayButton.textContent = dayNumber;
            dayButton.dataset.date = dateKey(date);
            dayButton.setAttribute('role', 'gridcell');
            dayButton.setAttribute('aria-label', dateFormatter.format(date));
            if (dateKey(date) === dateKey(today)) {
                dayButton.classList.add('is-today');
            }
            if (dateKey(date) === dateKey(selectedDate)) {
                dayButton.classList.add('is-selected');
                dayButton.setAttribute('aria-selected', 'true');
            }
            calendarDays.appendChild(dayButton);
        }
    }

    calendarDays.addEventListener('click', function (event) {
        const dayButton = event.target.closest('button[data-date]');
        if (!dayButton) {
            return;
        }
        const parts = dayButton.dataset.date.split('-').map(Number);
        selectedDate = new Date(parts[0], parts[1] - 1, parts[2]);
        renderCalendar();
    });

    document.getElementById('calendar-previous').addEventListener('click', function () {
        displayedMonth = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth() - 1, 1);
        renderCalendar();
    });
    document.getElementById('calendar-next').addEventListener('click', function () {
        displayedMonth = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth() + 1, 1);
        renderCalendar();
    });
    document.getElementById('calendar-today').addEventListener('click', function () {
        selectedDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        displayedMonth = new Date(today.getFullYear(), today.getMonth(), 1);
        renderCalendar();
    });

    loadMetrics();
    loadTasks();
    renderCalendar();
});
</script>
@endsection
