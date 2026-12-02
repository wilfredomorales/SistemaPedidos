# Informe de revisión — La Estrella

Fecha: 2 de diciembre de 2026.
Proyecto: sistema Laravel 9 + MySQL de pedidos de materiales (Operaciones / Supervisora).
Base de datos local: `laestrella2`. Rama/estado: árbol limpio antes de los cambios, último commit "version final terminada por probar".

## Resumen ejecutivo

* El flujo principal funciona: cargar pedidos → asignar → supervisora completa/firma/confirma → cerrar → reportes.
* Se corrigió un problema grave de seguridad: casi todas las rutas eran públicas. Ahora exigen login y rol.
* Queda un problema funcional grave: la tabla maestra `insumo` (precios de artículos) no tiene forma de cargarse desde el sistema, así que los costos de pedido salen en 0.
* Pruebas: 44 pruebas, 151 aserciones, 1 solo error ambiental (temporal bloqueado en el sandbox donde se revisó).

## Parte 1 — Seguridad (revisado y corregido)

### Problemas encontrados

1. Casi todas las rutas de `routes/web.php` eran públicas (reportes, clientes, pedidos, usuarios, supervisoras, métricas). Cualquiera podía crear administradores o borrar datos.
2. Cerrar y reasignar pedidos eran enlaces GET (disparables por un crawler o enlace malicioso).
3. Sin autorización por recurso: cualquier ID de pedido/insumo era editable por cualquiera.
4. Registro público roto (error 500 por `role_id` NOT NULL) y sin rol asignado.
5. Validaciones ausentes o débiles: update de cliente sin validar, `foreach` sobre inputs nulos, tabla inexistente `pedido_materials` en una regla `exists`, CI sin validar usado en nombre de archivo (path traversal), `buscarFirma` apuntando a otra carpeta que el guardado.

### Cambios aplicados

* `routes/web.php` reagrupado: OPERACIONES, SUPERVISORA, compartido (agregar material/utensilio, buscar-firma), ALMACEN/CALIDAD (menús), tareas con solo auth.
* `RoleMiddleware`: acepta varios roles (`role:A,B`), devuelve 403 en vez de 500 si falta rol, redirige a login si no hay sesión.
* Cerrar/reasignar pasaron a POST + 4 formularios con CSRF en `operaciones/opasignarpedidos.blade.php`.
* `SPedidoMaterialController`: control de pertenencia del pedido a la supervisora logueada en 10 métodos; insumos verificados contra el pedido; errores 500 sin datos internos.
* Registro público eliminado de `routes/auth.php` (los usuarios los crea Operaciones). Login redirige roles 1→operaciones, 2→supervisor, 3→almacén, 4→calidad, con fallback.
* `Role` con fillable; `UserFactory` con `role_id` OPERACIONES e `id_userp` 0.
* Validaciones corregidas: `exists:pedidomaterial`, update de cliente, updates de insumos (array + pertenencia), asignar pedidos, CI requerido + sanitización de firma, `buscarFirma` unificada a `public/firmas`, contratos, tipos en utensilios.
* Tests: `RegistrationTest` ahora afirma que el registro está deshabilitado (404); `OperationsReportsTest` y `MaterialAdicionalPricingTest` actúan como OPERACIONES; `OperationsDashboardTest` con login y rol supervisora corregido; nuevo `RouteProtectionTest` (invitados→login, roles cruzados→403, cerrar/reasignar exigen POST→405, pedido ajeno→403).

### Notas residuales de seguridad

* Las firmas en `/firmas/*.png` siguen públicas por diseño (el JS las carga directo); son enumerables por CI.
* `RegisteredUserController.php` y `auth/register.blade.php` quedaron sin ruta (se pueden borrar).
* `.env` no está en git (verificado). No subir a producción con `APP_DEBUG=true`, mailhog ni root sin clave.

## Parte 2 — Funcionamiento (revisado, pendiente de corregir)

### Verificado que funciona

* Cableado: 73 nombres de ruta usados en vistas existen; 52 vistas referenciadas existen; lint limpio; existen todas las carpetas de subida.
* Formularios ↔ controladores coinciden: uploads, asignación masiva, adjuntar PDF, confirmar PATCH, firmar, guardar insumos/observaciones, CRUDs, reportes validados, imports.
* Máquina de estados NUEVO→ASIGNADO→CONFIRMADO/OBSERVADO→CERRADO coherente; PDF con fallback de firma; Excel de informe final con 3 hojas.

### Problemas (por gravedad)

1. **Grave — tabla `insumo` sin carga posible.** Sin import, CRUD ni seeder (verificado por búsqueda exhaustiva). Todos los costos de pedido salen en 0 salvo edición manual de la BD.
2. **Medio — `porclientescargar` sin validación.** Lee parámetros directos y el formulario no exige mes/año → envío vacío = error 500.
3. **Medio — ruta legacy rota** `/supervisor/pedidomaterial` (vista inexistente). Sin enlaces; eliminar.
4. **Medio — imports frágiles** (pedidos, clientes, presupuesto, utensilios, asignaciones): asumen columnas exactas, sin transacción (salvo materiales) → un Excel distinto deja importación parcial; montos sin validar.
5. **Medio — sin integridad referencial.** Sin FKs; borrar supervisora/cliente deja huérfanos (pedidos ligan por nombre, no por ID).
6. Menores: rol no editable; `pedidoextra` valida 255 pero la columna es varchar(10); mensajes con `Session::put` en vez de flash; `type="int"` inválido; foto nula rompe imagen; ~50 líneas comentadas en `confirmar()`.

### Mejoras propuestas (en orden)

1. CRUD o import para la maestra `insumo` (desbloquea costos reales).
2. Validar `porclientescargar` + requeridos en el formulario.
3. Eliminar ruta legacy y código muerto (`ReportesController_old`, `collection_oldd`, comentados).
4. Validar encabezados de Excel + transacciones + mensajes flash en todos los imports.
5. FKs o borrado controlado con aviso + cambio de rol al editar usuario.
6. Paginar listados, indexar `nombre`/`mes`/`supervisora_id`, alinear longitudes validación↔BD.
7. Endurecer `.env` de producción y planear upgrade (Laravel 9 EOL); ampliar tests a asignar→confirmar→cerrar y uploads.

## Estado de pruebas

* Antes: 39 pruebas, 12 errores + 1 fallo (casi todo por `role_id` NOT NULL sin default).
* Ahora: 44 pruebas, 151 aserciones, 1 error: `test_final_analysis_excel_applies_red_styles_to_over_budget_cells` falla solo por `tempnam()` bloqueado en el sandbox de revisión; reintentar en máquina normal.
* Comando: `php vendor/phpunit/phpunit/phpunit` (`php artisan test` en paralelo puede fallar por temporales según el entorno).
