@extends('layouts.layout')
@section('contenido')
<!-- Incluir jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<br>
        <h1 class="text-center">Pedido de Materiales</h1>
         <form action="{{ route('operaciones.pedidos.update', $pedido->id) }}" method="POST">

        @csrf
        @method('PUT')
                 

          <div class="card">
              <div class="card-header d-flex justify-content-between">
                  <div>
                      <p><strong>SUP:</strong> {{ $pedido->supervisora->nombre }}</p>
                      <p><strong>Fecha:</strong> {{ $pedido->created_at->format('d/m/Y') }}</p>
                  </div>
                  <div>
                      <p><strong>Mes:</strong> </p>
                      <p><strong>OP-P5-R1 Rev. 0</strong></p>
                  </div>
                  <div>
                      <p><strong>COSTO TOTAL DEL PEDIDO</strong> </p>
                      <p>
                        <strong>
                            {{ ($total_insumos->total_insumos ?? 0) + ($total_materialadi->total_materialadi ?? 0) + ($total_utensilios->total_utensilios ?? 0) }}
                        </strong>
                    </p>

                  </div>
              </div>
              <div class="card-body">
                  <!-- Tabla de Insumos -->
                  <h4 class="text-center">INSUMOS</h4>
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
                                      <input type="number" required name="pedido_insumos[{{ $insumo->id }}]" value="{{ $insumo->pedidoextra }}" class="form-control"data-cantidad="{{ $insumo->cantidad }}" style="{{ $insumo->pedidoextra > $insumo->cantidad ? 'color: white; background-color: red;' : ($insumo->pedidoextra < $insumo->cantidad ? 'color: white; background-color: green;' : '') }}">
                                  </td>
                                  <td>
                                    <textarea name="pedido_obs[{{ $insumo->id }}]" class="form-control pedido-observacion-input" disabled style="white-space: normal; overflow-wrap: break-word; width: 100%; height: auto; min-height: 60px; max-width: 300px; resize: vertical;">{{ $insumo->observacion }}</textarea>
                                </td>
                              </tr>
                          @endforeach
                      </tbody>
                  </table>

            <div class="text-center mt-4">
              <button type="submit" class="btn btn-primary">Guardar Insumos</button>
            </div>
          </form>


                <!-- Tabla de Materiales Adicionales -->
                <br>
                <!-- Materiales Adicionales -->
                <h2>Materiales Adicionales</h2>
                <div>
                    <select id="materialAdicionalSelect">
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
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pedido->materialesAdicionales as $index => $material)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $material->nombre }}</td>
                                <td>{{ $material->pivot->cantidad }}</td>
                                <td>{{ $material->pivot->unidad }}</td>
                                <td>
                                <form action="{{ route('materialesAdicionales.destroy', ['pedido' => $pedido->id, 'material' => $material->id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de que desea eliminar este material adicional?')">
                                        X
                                    </button>
                                </form>
                            </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>




<br>

                <!-- Utensilios -->
                <h2>Utensilios</h2>
                <div>
                    <select id="utensilioSelect">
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
                              <th>Acciones</th>
                          </tr>
                      </thead>
                      <tbody>
        @foreach($pedido->utensilios as $index => $utensilio)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $utensilio->nombre }}</td>
                <td>{{ $utensilio->pivot->cantidad }}</td>
                <td>{{ $utensilio->pivot->unidad }}</td>
                <td>
                    <form action="{{ route('Utensilios.destroy', ['pedido' => $pedido->id, 'utensilio' => $utensilio->id]) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de que desea eliminar este utensilio?')">
                            X
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>


                  <!-- Sección de Firma -->
                  
                  @if($pedido->firma)
                      <div id="firmaContainer" class="mt-4">
                          <label for="firmaActual" class="block text-sm font-medium text-gray-700">Firma Actual:</label>
                          <img id="firmaImagen" src="{{ asset('firmas/' . $pedido->firma . '.png') }}" alt="Firma de la Supervisora" class="border border-gray-300 rounded-md">
                      </div>
                  @endif

              </div>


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

</script>
     @endsection