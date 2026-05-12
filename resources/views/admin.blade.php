<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administración</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <!-- Inicio de la cabecera (Logo, Botón Volver y Logout) -->
    <div class="container-fluid px-4 py-3">
        <div class="row align-items-center mb-4 g-3">
            <div class="col-12 col-md-6 d-flex align-items-center justify-content-center justify-content-md-start">
                <img src="{{ asset('img/logo.png') }}" alt="logo-Empresa" width="50px" class="me-3 rounded">
                <h4 class="mb-0">Panel de administración</h4>
            </div>
            <div
                class="col-12 col-md-6 d-flex flex-column flex-sm-row justify-content-center justify-content-md-end align-items-center gap-3">
                <div class="d-flex align-items-center gap-2">
                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('index') }}">
                        <i class="bi bi-person-lines-fill"></i> Volver al inventario
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline mb-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-12">
                <div class="row">
                    <div class="col-6">
                        <!-- Panel izquierdo: Formularios (Pestañas) para añadir nuevos registros (Equipos, Localidades, Proveedores) -->
                        <div class="card shadow-sm mb-3">
                            <div class="card-header bg-dark text-white fw-bold">
                                <i class="bi bi-plus-circle"></i> Añadir nuevos registros
                            </div>
                            <div class="card-body">
                                <ul class="nav nav-tabs" id="adminTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="add-equipos-tab" data-bs-toggle="tab"
                                            data-bs-target="#add-equipos" type="button" role="tab">
                                            <i class="bi bi-pc-display-horizontal"></i> Equipos
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="add-localidades-tab" data-bs-toggle="tab"
                                            data-bs-target="#add-localidades" type="button" role="tab">
                                            <i class="bi bi-map"></i> Localidades
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="add-proveedores-tab" data-bs-toggle="tab"
                                            data-bs-target="#add-proveedores" type="button" role="tab">
                                            <i class="bi bi-shop"></i> Proveedores
                                        </button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="adminTabContent">
                                    <div class="tab-pane fade show active" id="add-equipos" role="tabpanel">
                                        @include('admin.add-equipos')
                                    </div>
                                    <div class="tab-pane fade" id="add-localidades" role="tabpanel">
                                        @include('admin.add-localidades')
                                    </div>
                                    <div class="tab-pane fade" id="add-proveedores" role="tabpanel">
                                        @include('admin.add-proveedores')
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <!-- Panel derecho: Listado de registros actuales (Pestañas) con opciones para editar o eliminar -->
                        <div class="card shadow-sm mb-3">
                            <div class="card-header bg-dark text-white fw-bold">
                                <i class="bi bi-list-ul"></i> Registros Actuales
                            </div>
                            <div class="card-body">
                                <ul class="nav nav-tabs" id="listTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="list-equipos-tab" data-bs-toggle="tab"
                                            data-bs-target="#list-equipos" type="button" role="tab">
                                            Equipos
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="list-localidades-tab" data-bs-toggle="tab"
                                            data-bs-target="#list-localidades" type="button" role="tab">
                                            Localidades
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="list-proveedores-tab" data-bs-toggle="tab"
                                            data-bs-target="#list-proveedores" type="button" role="tab">
                                            Proveedores
                                        </button>
                                    </li>
                                </ul>
                                <div class="tab-content mt-3" id="listTabContent">
                                    <div class="tab-pane fade show active" id="list-equipos" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm text-center align-middle">
                                                <thead class="table-secondary">
                                                    <tr>
                                                        <th>Tipo de Equipo</th>
                                                        <th style="width: 100px;">Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="table-equipos">
                                                    @forelse($equipos as $equipo)
                                                        <tr>
                                                            <td>{{ $equipo->name }}</td>
                                                            <td>
                                                                <form
                                                                    action="{{ route('admin.destroyEquipo', $equipo->id) }}"
                                                                    method="POST"
                                                                    onsubmit="return confirm('¿Seguro que deseas eliminar este equipo?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-danger"><i
                                                                            class="bi bi-trash"></i></button>
                                                                    <button type="button" class="btn btn-sm btn-warning"
                                                                        onclick="editEquipo({{ $equipo->id }}, '{{ $equipo->name }}')"><i
                                                                            class="bi bi-pencil"></i></button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="2">No hay equipos registrados.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="list-localidades" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm text-center align-middle">
                                                <thead class="table-secondary">
                                                    <tr>
                                                        <th>Localidad</th>
                                                        <th>Provincia</th>
                                                        <th style="width: 100px;">Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="table-localidades">
                                                    @forelse($localidades as $localidad)
                                                        <tr>
                                                            <td>{{ $localidad->name }}</td>
                                                            <td>{{ $localidad->provincia }}</td>
                                                            <td>
                                                                <form
                                                                    action="{{ route('admin.destroyLocalidad', $localidad->id) }}"
                                                                    method="POST"
                                                                    onsubmit="return confirm('¿Seguro que deseas eliminar esta localidad?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-danger"><i
                                                                            class="bi bi-trash"></i></button>
                                                                    <button type="button" class="btn btn-sm btn-warning"
                                                                        onclick="editLocalidad({{ $localidad->id }}, '{{ $localidad->name }}', '{{ $localidad->provincia }}')"><i
                                                                            class="bi bi-pencil"></i></button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3">No hay localidades registradas.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="list-proveedores" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm text-center align-middle">
                                                <thead class="table-secondary">
                                                    <tr>
                                                        <th>Proveedor</th>
                                                        <th style="width: 100px;">Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="table-proveedores">
                                                    @forelse($proveedores as $proveedor)
                                                        <tr>
                                                            <td>{{ $proveedor->name }}</td>
                                                            <td>
                                                                <form
                                                                    action="{{ route('admin.destroyProveedor', $proveedor->id) }}"
                                                                    method="POST"
                                                                    onsubmit="return confirm('¿Seguro que deseas eliminar este proveedor?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-danger"><i
                                                                            class="bi bi-trash"></i></button>
                                                                    <button type="button" class="btn btn-sm btn-warning"
                                                                        onclick="editProveedor({{ $proveedor->id }}, '{{ $proveedor->name }}')"><i
                                                                            class="bi bi-pencil"></i></button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="2">No hay proveedores registrados.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel inferior: Gestión completa de Usuarios (Creación, Listado y Edición) -->
            <div class="col-12 mt-2">
                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-dark text-white fw-bold">
                        <i class="bi bi-people"></i> Gestión de Usuarios
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3 border-end">
                                <h6 class="border-bottom pb-2 mb-3">Añadir un nuevo usuario</h6>
                                @include('admin.add-usuarios')
                            </div>
                            <div class="col-md-8 mb-3">
                                <h6 class="border-bottom pb-2 mb-3">Usuarios actuales</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm text-center align-middle">
                                        <thead class="table-secondary">
                                            <tr>
                                                <th>Nombre</th>
                                                <th>Email</th>
                                                <th>Rol</th>
                                                <th style="width: 100px;">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-usuarios">
                                            @forelse($usuarios as $usuario)
                                                <tr>
                                                    <td>{{ $usuario->name }}</td>
                                                    <td>{{ $usuario->email }}</td>
                                                    <td>
                                                        @if($usuario->role === 'super_admin')
                                                            <span class="badge bg-success">Super administrador</span>
                                                        @else
                                                            <span class="badge bg-secondary">Usuario</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('admin.destroyUsuario', $usuario->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"><i
                                                                    class="bi bi-trash"></i></button>
                                                            <button type="button" class="btn btn-sm btn-warning"
                                                                onclick="editUsuario({{ $usuario->id }}, '{{ $usuario->name }}', '{{ $usuario->email }}', '{{ $usuario->role }}')"><i
                                                                    class="bi bi-pencil"></i></button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3">No hay usuarios registrados.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Botón para abrir el modal de Logs de Auditoría -->
                <div class="bottom-0 end-0 m-3">
                    <button type="button" class="btn btn-outline-dark btn-sm" data-bs-toggle="modal"
                        data-bs-target="#modalLogs">
                        <i class="bi bi-clock-history"></i> Logs Auditoría
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal: Historial de Cambios / Logs de Auditoría del Sistema -->
    <div class="modal fade" id="modalLogs" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Historial de Cambios</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-bordered table-sm text-center align-middle"
                            style="font-size: 0.85rem;">
                            <thead class="table-info" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th>Fecha y Hora</th>
                                    <th>Usuario Administrador</th>
                                    <th>Acción</th>
                                    <th>Registro Modificado</th>
                                    <th class="text-start">Detalles de los Cambios</th>
                                    <th>IP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activities as $activity)
                                    @php
                                        $action = 'Actualizado';
                                        if ($activity->event === 'created')
                                            $action = 'Creado';
                                        if ($activity->event === 'deleted')
                                            $action = 'Eliminado';
                                        $badgeClass = $action === 'Creado' ? 'success' : ($action === 'Eliminado' ? 'danger' : 'warning text-dark');

                                        $subjectName = class_basename($activity->subject_type);
                                        if ($subjectName === 'Product')
                                            $subjectName = 'Equipo (Inventario)';

                                        if ($activity->subject) {
                                            $subjectName .= ' (' . ($activity->subject->name ?? $activity->subject->id) . ')';
                                        } else {
                                            $subjectName .= ' (Eliminado)';
                                        }
                                    @endphp
                                    <tr>
                                        <td class="text-nowrap">{{ $activity->created_at->format('d/m/Y H:i:s') }}</td>
                                        <td>{{ $activity->causer ? $activity->causer->name : 'Sistema' }}</td>
                                        <td><span class="badge bg-{{ $badgeClass }}">{{ $action }}</span></td>
                                        <td>{{ $subjectName }}</td>
                                        <td class="text-start">
                                            @php
                                                $attrs = $activity->properties['attributes'] ?? [];
                                                $oldAttrs = $activity->properties['old'] ?? [];
                                            @endphp

                                            @if($activity->event === 'deleted')
                                                @php
                                                    $name = $oldAttrs['name'] ?? ($oldAttrs['nombre'] ?? ($oldAttrs['id'] ?? 'Desconocido'));
                                                @endphp
                                                <span class="text-danger">
                                                    <i class="bi bi-trash"></i> <strong>Registro eliminado:</strong> {{ $name }}
                                                </span>
                                            @elseif(!empty($attrs))
                                                @foreach($attrs as $key => $value)
                                                    @if(!in_array($key, ['created_at', 'updated_at', 'id', 'ip_address', 'x_forwarded_for', 'user_agent']))
                                                        @php
                                                            $oldVal = $oldAttrs[$key] ?? '-';
                                                            $newVal = $value ?? '-';
                                                            if ($activity->event === 'created') $oldVal = 'N/A';
                                                        @endphp
                                                        <strong>{{ $key }}:</strong>
                                                        {{ is_array($oldVal) ? json_encode($oldVal) : $oldVal }} &rarr;
                                                        {{ is_array($newVal) ? json_encode($newVal) : $newVal }}<br>
                                                    @endif
                                                @endforeach
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $ipPublica = $activity->properties['x_forwarded_for'] ?? '-';
                                                $ipPrivada = $activity->properties['ip_address'] ?? '-';
                                            @endphp
                                            <strong>Privada:</strong> {{ $ipPrivada }}<br>
                                            <strong>Pública:</strong> {{ $ipPublica }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">No hay registros de auditoría todavía.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editEquipoModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="formEditEquipo" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Editar Equipo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editEquipoName" class="form-label">Nombre del Equipo</label>
                            <input type="text" class="form-control" id="editEquipoName" name="name" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editLocalidadModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="formEditLocalidad" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Editar Localidad</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editLocalidadName" class="form-label">Nombre de la Localidad</label>
                            <input type="text" class="form-control" id="editLocalidadName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editLocalidadProvincia" class="form-label">Provincia</label>
                            <input type="text" class="form-control" id="editLocalidadProvincia" name="provincia"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editProveedorModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="formEditProveedor" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Editar Proveedor</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editProveedorName" class="form-label">Nombre del Proveedor</label>
                            <input type="text" class="form-control" id="editProveedorName" name="name" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editUsuarioModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="formEditUsuario" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Editar Usuario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editUsuarioName" class="form-label">Nombre del Usuario</label>
                            <input type="text" class="form-control" id="editUsuarioName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editUsuarioEmail" class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="editUsuarioEmail" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="editUsuarioPassword" class="form-label">Contraseña (dejar en blanco para no
                                cambiar)</label>
                            <input type="password" class="form-control" id="editUsuarioPassword" name="password">
                        </div>
                        <div class="mb-3">
                            <label for="editUsuarioRole" class="form-label">Tipo de Perfil</label>
                            <select class="form-select" id="editUsuarioRole" name="role" required>
                                <option value="user">Usuario</option>
                                <option value="super_admin">Super Administrador</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function editEquipo(id, name) {
            const form = document.getElementById('formEditEquipo');
            form.action = `/admin/equipo/${id}`;
            document.getElementById('editEquipoName').value = name;
            new bootstrap.Modal(document.getElementById('editEquipoModal')).show();
        }

        function editLocalidad(id, name, provincia) {
            const form = document.getElementById('formEditLocalidad');
            form.action = `/admin/localidad/${id}`;
            document.getElementById('editLocalidadName').value = name;
            document.getElementById('editLocalidadProvincia').value = provincia;
            new bootstrap.Modal(document.getElementById('editLocalidadModal')).show();
        }

        function editProveedor(id, name) {
            const form = document.getElementById('formEditProveedor');
            form.action = `/admin/proveedor/${id}`;
            document.getElementById('editProveedorName').value = name;
            new bootstrap.Modal(document.getElementById('editProveedorModal')).show();
        }

        function editUsuario(id, name, email, role) {
            const form = document.getElementById('formEditUsuario');
            form.action = `/admin/usuario/${id}`;
            document.getElementById('editUsuarioName').value = name;
            document.getElementById('editUsuarioEmail').value = email;
            document.getElementById('editUsuarioRole').value = role;
            document.getElementById('editUsuarioPassword').value = '';
            new bootstrap.Modal(document.getElementById('editUsuarioModal')).show();
        }
    </script>
</body>

</html>