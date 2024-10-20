@extends('layouts.layout2')
@section('contenido')
<!-- Incluir jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Choices.js CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />

<!-- Choices.js JS -->
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>


<br>
        <h1 class="text-center">Pedido de Materiales</h1>
          <div class="card">
              <div class="card-header d-flex justify-content-between">
                  <div>
                      <p><strong>SUP:</strong> {{ $pedido->supervisora->nombre }}</p>
                      <p><strong>Fecha:</strong> {{ $pedido->created_at->format('d/m/Y') }}</p>
                  </div>
                  <div>
                      <p><strong>Mes:</strong> Agosto</p>
                      <p><strong>OP-P5-R1 Rev. 0</strong></p>
                  </div>
              </div>
              <div class="card-body">
                  <!-- Tabla de Insumos -->
                  <h4 class="text-center">INSUMOS</h4>
                  <form id="guardarInsumosForm">
                    @csrf
                  <table class="table table-bordered">
                      <thead class="thead-dark">
                          <tr>
                              <th>N°</th>
                              <th>Artículo</th>
                              <th>Cantidad</th>
                              <th>Unidad</th>
                              <th>Pedido</th>
                              <th>Observacion</th>
                          </tr>
                      </thead>
                      <tbody>
                          @foreach($pedido->insumos as $index => $insumo)
                              <tr>
                                  <td>{{ $index + 1 }}</td>
                                  <td>{{ $insumo->articulo }}</td>
                                  <td>{{ $insumo->cantidad }}</td>
                                  <td>{{ $insumo->unidad }}</td>
                                  <td>
                                      <input type="number" required name="pedido_insumos[{{ $insumo->id }}]" value="{{ $insumo->pedidoextra }}" class="form-control pedido-insumo-input">
                                  </td>
                                  
                                  <td>
                                    <textarea name="pedido_obs[{{ $insumo->id }}]" class="form-control pedido-observacion-input"  style="white-space: normal; overflow-wrap: break-word; width: 100%; height: auto; min-height: 60px; max-width: 300px; resize: vertical;">{{ $insumo->observacion }}</textarea>
                                </td>
                              </tr>
                          @endforeach
                      </tbody>
                  </table>

                <!-- Botón Guardar Insumos -->
                <div class="text-center mt-4">
                    <button type="button" class="btn btn-primary" id="guardarInsumosBtn">Guardar Insumos</button>
                    <button type="button" class="btn btn-secondary" id="guardarObservacionesBtn">Guardar Observaciones</button>
                </div>
            </form>
        

                <!-- Tabla de Materiales Adicionales -->
                <br>
                <!-- Materiales Adicionales -->
                <h2>Materiales Adicionales</h2>
                <div>
                    <select id="materialAdicionalSelect" class="choices">
                        @foreach($materialesAdicionales as $material)
                            <option value="{{ $material->id }}" data-unidad="{{ $material->unidad }}">{{ $material->nombre }}</option>
                        @endforeach
                    </select>
                    <input type="number" id="cantidadMaterialAdicional" placeholder="Cantidad" min="1">
                    <span id="unidadMaterialAdicional"></span>
                    <button id="agregarMaterialAdicional">Agregar</button>
                </div>
               
                  
                <!-- Tabla de MATERIALES ADICIONALES -->
                <h4 class="text-center">MATERIALES ADICIONALES</h4>
                <table id="tablaMateriales" class="table table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>N°</th>
                            <th>Artículo</th>
                            <th>Cantidad</th>
                            <th>Unidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pedido->materialesAdicionales as $index => $material)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $material->nombre }}</td>
                                <td>{{ $material->pivot->cantidad }}</td>
                                <td>{{ $material->pivot->unidad }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>




<br>

                <!-- Utensilios -->
                <h2>Utensilios</h2>
                <div>
                    <select id="utensilioSelect" class="choices2">
                        @foreach($utensilios as $utensilio)
                            <option value="{{ $utensilio->id }}" data-unidad="{{ $utensilio->unidad }}">{{ $utensilio->nombre }}</option>
                        @endforeach
                    </select>
                    <input type="number" id="cantidadUtensilio" placeholder="Cantidad" min="1">
                    <span id="unidadUtensilio"></span>
                    <button id="agregarUtensilio">Agregar</button>
                </div>
                


                  <!-- Tabla de Utensilios -->
                 
                  <table id="tablaUtensilios" class="table table-bordered" >
                      <thead class="thead-dark">
                          <tr>
                              <th>N°</th>
                              <th>Artículo</th>
                              <th>Vida Útil</th>
                              <th>Unidad</th>
                          </tr>
                      </thead>
                      <tbody>
        @foreach($pedido->utensilios as $index => $utensilio)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $utensilio->nombre }}</td>
                <td>{{ $utensilio->pivot->cantidad }}</td>
                <td>{{ $utensilio->pivot->unidad }}</td>
            </tr>
        @endforeach
    </tbody>
</table>


             <form action="{{ route('supervisora.pedidos.updateFirma', $pedido->id) }}" method="POST">
        @csrf

                  <!-- Sección de Firma -->
                  <div class="mt-4">
                  <label for="ci" class="block text-sm font-medium text-gray-700">Ingrese Número de Carnet de la Supervisora</label>
                  <input type="text" id="ci" name="ci" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Número de Carnet" value="{{$pedido->firma}}">
                  
                  <button type="button" onclick="buscarFirma()" class="mt-2 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Mostrar Firma</button>
                  <div id="firmaContainer" class="mt-4 hidden">
                      <img id="firmaImagen" src="" alt="Firma de la Supervisora" class="border border-gray-300 rounded-md">
                  </div>
                  @if($pedido->firma)
                      <div id="firmaContainer" class="mt-4">
                          <label for="firmaActual" class="block text-sm font-medium text-gray-700">Firma Actual:</label>
                          <img id="firmaImagen" src="{{ asset('firmas/' . $pedido->firma . '.png') }}" alt="Firma de la Supervisora" class="border border-gray-300 rounded-md">
                      </div>
                  @endif

              </div>
            <div class="text-center mt-4">
              <button type="submit" class="btn btn-primary" id="firmarPedidoBtn" disabled>Firmar Pedido</button>
            </div>
          </form>


              <script>
              function buscarFirma() {
                  const ci = document.getElementById('ci').value;

                  // Ruta donde se almacenan las firmas
                  const rutaFirma = `/firmas/${ci}.png`;

                  // Crear una solicitud AJAX para verificar si la firma existe
                  fetch(rutaFirma)
                      .then(response => {
                          if (response.ok) {
                              document.getElementById('firmaImagen').src = rutaFirma;
                              document.getElementById('firmaContainer').classList.remove('hidden');
                          } else {
                              alert(`La firma con número de carnet ${ci} no existe.`);
                          }
                      })
                      .catch(error => {
                          console.error('Error al buscar la firma:', error);
                          alert(`La firma con número de carnet ${ci} no existe.`);
                      });
              }
              </script>

              </div>
          </div>





<script>
document.getElementById('materialAdicionalSelect').addEventListener('change', function() {
    document.getElementById('unidadMaterialAdicional').textContent = this.selectedOptions[0].dataset.unidad;
});

document.getElementById('utensilioSelect').addEventListener('change', function() {
    document.getElementById('unidadUtensilio').textContent = this.selectedOptions[0].dataset.unidad;
});

document.getElementById('agregarMaterialAdicional').addEventListener('click', function() {
    let materialId = document.getElementById('materialAdicionalSelect').value;
    let cantidad = document.getElementById('cantidadMaterialAdicional').value;

    // AJAX request to add material
});

</script>

<script type="text/javascript">
    document.getElementById('agregarMaterialAdicional').addEventListener('click', function() {
    event.preventDefault(); // Evitar la recarga de la página

    let materialId = document.getElementById('materialAdicionalSelect').value;
    let cantidad = document.getElementById('cantidadMaterialAdicional').value;
    let unidad = document.getElementById('unidadMaterialAdicional').textContent;

    fetch(`/pedido-material/{{ $pedido->id }}/agregar-material`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ material_adicional_id: materialId, cantidad: cantidad })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Actualizar la tabla de materiales adicionales
            let materialesTableBody = document.querySelector('#tablaMateriales tbody');

            // Crear una nueva fila en la tabla con los datos del nuevo material adicional
            let newRow = `
                <tr>
                    <td>${materialesTableBody.querySelectorAll('tr').length + 1}</td>
                    <td>${data.material.nombre}</td>
                    <td>${cantidad}</td>
                    <td>${data.material.unidad}</td>
                </tr>
            `;

            // Insertar la nueva fila al final del tbody
            materialesTableBody.insertAdjacentHTML('beforeend', newRow);

            // Limpiar los campos de entrada
            document.getElementById('materialAdicionalSelect').value = ''; // Ajusta el ID según tu campo de selección de material
            document.getElementById('cantidadMaterialAdicional').value = ''; // Ajusta el ID según tu campo de entrada de cantidad
            document.getElementById('unidadMaterialAdicional').textContent = ''; // Limpia la unidad mostrada
        } else {
            console.error('Error al agregar el material adicional:', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
});

// Actualiza el campo de unidad cada vez que se selecciona un material
document.getElementById('materialAdicionalSelect').addEventListener('change', function() {
    let selectedOption = this.options[this.selectedIndex];
    let unidad = selectedOption.getAttribute('data-unidad');
    document.getElementById('unidadMaterialAdicional').textContent = unidad;
});


document.getElementById('agregarUtensilio').addEventListener('click', function() {
    event.preventDefault(); // Evitar la recarga de la página
    let utensilioId = document.getElementById('utensilioSelect').value;
    let cantidad = document.getElementById('cantidadUtensilio').value;
    let unidad = document.getElementById('unidadUtensilio').textContent;

    fetch(`/pedido-material/{{ $pedido->id }}/agregar-utensilio`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ utensilio_id: utensilioId, cantidad: cantidad })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Obtener el cuerpo de la tabla de utensilios
            let utensiliosTableBody = document.querySelector('#tablaUtensilios tbody');

            // Crear una nueva fila en la tabla con los datos del nuevo utensilio
            let newRow = `
                <tr>
                    <td>${utensiliosTableBody.querySelectorAll('tr').length + 1}</td>
                    <td>${data.utensilio.nombre}</td>
                    <td>${cantidad}</td>
                    <td>${data.utensilio.unidad}</td>
                </tr>
            `;

            // Insertar la nueva fila al final del tbody
            utensiliosTableBody.insertAdjacentHTML('beforeend', newRow);

            // Limpiar los campos de entrada
            document.getElementById('utensilioSelect').value = '';
            document.getElementById('cantidadUtensilio').value = '';
        }
     })
    .catch(error => {
        console.error('Error al agregar el utensilio:', error);
    });
});


    document.addEventListener('DOMContentLoaded', function() {
        var selectElement = document.querySelector('.choices');
        var choices = new Choices(selectElement);
        var selectElement2 = document.querySelector('.choices2');
        var choices2 = new Choices(selectElement2);
    });

</script>
<script type="text/javascript">
    document.getElementById('guardarInsumosBtn').addEventListener('click', function() {
        
    });
</script>

<script>
    function validarInsumos() {
        // Obtén todos los inputs que tienen nombre pedido_insumos
        const insumosInputs = document.querySelectorAll('input[name^="pedido_insumos"]');
        let valid = true;

        // Recorre los inputs y verifica si están vacíos
        insumosInputs.forEach(input => {
            if (input.value === '' || input.value === null) {
                valid = false;
            }
        });

        // Si alguno está vacío, muestra una alerta y cancela la acción
        if (!valid) {
            alert('Todos los campos de Pedido de Insumos deben estar llenos antes de guardar.');
            return false; // Cancela el envío del formulario
        }

        return true; // Permite el envío del formulario si todo está bien
    }

    document.querySelector('#guardarInsumosBtn').addEventListener('click', function(e) {
        // Detén el envío del formulario si no pasa la validación
        if (validarInsumos()) {
            //e.preventDefault();
        // Recoger los datos del formulario
        const form = document.getElementById('guardarInsumosForm');
        const formData = new FormData(form);

        // Enviar la petición AJAX para guardar los insumos
        fetch('{{ route("supervisora.pedidos.guardarInsumos", $pedido->id) }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Habilitar el botón "Firmar Pedido" después de guardar con éxito
                document.getElementById('firmarPedidoBtn').disabled = false;
                alert('Insumos guardados exitosamente.');
            } else {
                alert('Rellenar todos los espacios pedidos.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Rellenar todos los espacios pedidossss.');
        });
        }
    });


    document.querySelector('#guardarObservacionesBtn').addEventListener('click', function() {
        const observacionInputs = document.querySelectorAll('.pedido-observacion-input');
        let observaciones = {};
        let valid = true;

        // Recorre los inputs de observaciones y valida la longitud
        observacionInputs.forEach(input => {
            const value = input.value;
            if (value.length > 250) {
                valid = false;
                alert('Las observaciones no deben exceder los 250 caracteres.');
                return false;
            }
            const insumoId = input.name.split('[')[1].split(']')[0];
            observaciones[insumoId] = value;
        });

    // Si todas las observaciones son válidas, se envía la solicitud
    if (valid) {
        fetch('/supervisora/pedidos/{{ $pedido->id }}/guardar-observaciones', {
            method: 'POST',
            /*headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },*/
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
            },
            body: JSON.stringify({
                observaciones: observaciones
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Observaciones guardadas correctamente');
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error al guardar las observaciones:', error);
        });
    }
});

</script>
     @endsection