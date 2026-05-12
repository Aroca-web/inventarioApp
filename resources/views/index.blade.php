<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Empresa</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <!-- Inicio de la cabecera (Logo, Selector de registros, Botones CSV, Acceso Admin y Logout) -->
    <div class="container-fluid px-4 py-3">
        <div class="row align-items-center mb-4 g-3">
            <div class="col-12 col-md-6 d-flex align-items-center justify-content-center justify-content-md-start">
                <img src="{{ asset('img/logo.png') }}" alt="logo-Empresa" width="50px" class="me-3 rounded">
                <h4 class="mb-0">Inventario - Equipos</h4>
            </div>
            <div
                class="col-12 col-md-6 d-flex flex-column flex-md-row justify-content-center justify-content-md-end align-items-center gap-3">
                <div class="d-flex align-items-center gap-2">
                    <label for="n-registros" class="mb-0 text-nowrap" style="font-size: 0.9rem;">Nº de
                        registros:</label>
                    <select name="n-registros" id="n-registros" class="form-select form-select-sm" style="width: auto;">
                        <option value="20" selected>20</option>
                        <option value="30">30</option>
                        <option value="40">40</option>
                        <option value="50">50</option>
                        <option value="70">70</option>
                        <option value="100">100</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#exportModal">
                        <i class="bi bi-file-earmark-excel"></i> Exportar CSV
                    </button>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="bi bi-file-earmark-arrow-up"></i> Importar CSV
                    </button>
                    @if(auth()->check() && auth()->user()->role === 'super_admin')
                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin') }}">
                            <i class="bi bi-person-lines-fill"></i> Super Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="d-inline mb-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="row">

            <!-- Panel lateral izquierdo: Formulario para añadir un nuevo equipo al inventario -->
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold">
                        <i class="bi bi-plus-circle"></i> Añadir un nuevo equipo
                    </div>

                    <div class="card-body">
                        <form id="addProductForm">
                            <h6 class="border-bottom pb-2 mb-3">Datos del equipo:</h6>
                            <div class="mb-2">
                                <input type="text" class="form-control form-control-sm" id="name"
                                    placeholder="Nombre del Equipo" required>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <input type="text" class="form-control form-control-sm" id="brand"
                                        placeholder="Marca" required>
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control form-control-sm" id="model"
                                        placeholder="Modelo" required>
                                </div>
                            </div>
                            <div class="mb-2">
                                <input type="text" class="form-control form-control-sm" id="serial" placeholder="Serial"
                                    required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label mb-1" style="font-size: 0.85rem;" for="fCompra">Fecha de
                                    compra:</label>
                                <input type="date" class="form-control form-control-sm" id="fCompra">
                            </div>
                            <div class="mb-2">
                                <select class="form-select form-select-sm" id="type">
                                    <option selected disabled>Tipo de equipo</option>
                                    @foreach($equipos as $equipo)
                                        <option value="{{ $equipo->name }}">{{ $equipo->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <select class="form-select form-select-sm" name="proveedor" id="proveedor">
                                    <option selected disabled>Proveedor</option>
                                    @foreach($proveedores as $proveedor)
                                        <option value="{{ $proveedor->name }}">{{ $proveedor->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control form-control-sm" id="description"
                                    placeholder="Descripción" rows="2"></textarea>
                            </div>

                            <h6 class="border-bottom pb-2 mb-3">Información del asignado:</h6>
                            <div class="mb-2">
                                <input type="text" class="form-control form-control-sm" id="ticket"
                                    placeholder="Ticket">
                            </div>
                            <div class="mb-2">
                                <input type="text" class="form-control form-control-sm" id="user_name"
                                    placeholder="Usuario Asignado" required>
                            </div>
                            <div class="mb-2">
                                <select class="form-select form-select-sm" id="status">
                                    <option class="text-secondary fw-bold" value="Asignado">Asignado</option>
                                    <option class="text-warning fw-bold" value="En Reparación">En Reparación</option>
                                    <option class="text-danger fw-bold" value="Dado de Baja">Dado de Baja</option>
                                    <option class="text-success fw-bold" value="Disponible">Disponible</option>
                                </select>
                            </div>
                            <div class="mb-3 text-center">
                                <button type="button" class="btn btn-outline-dark btn-sm w-100" data-bs-toggle="modal"
                                    data-bs-target="#modalLocality">
                                    Seleccionar localidad
                                </button>
                                <p id="locality" class="mt-2 mb-0 fw-bold text-danger" style="font-size:0.9rem;">
                                    Localidad</p>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-floppy"></i>
                                Añadir Equipo</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-9 col-md-8">
                <div class="card shadow-sm mb-3">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover mb-0"
                                style="font-size: 0.9rem;">
                                <thead class="table-dark align-middle text-center">
                                    <tr>
                                        <th>
                                            Nombre del Equipo
                                            <input type="text" class="form-control form-control-sm mt-1 filter-input"
                                                data-column="name" placeholder="Filtrar por nombre...">
                                        </th>
                                        <th style="min-width: 150px;">
                                            Estado
                                            <select class="form-select form-select-sm mt-1 filter-input"
                                                data-column="status">
                                                <option value="">Todos</option>
                                                <option class="text-secondary fw-bold" value="Asignado">Asignado
                                                </option>
                                                <option class="text-warning fw-bold" value="En Reparación">En Reparación
                                                </option>
                                                <option class="text-danger fw-bold" value="Dado de Baja">Dado de Baja
                                                </option>
                                                <option class="text-success fw-bold" value="Disponible">Disponible
                                                </option>
                                            </select>
                                        </th>
                                        <th style="min-width: 140px;">
                                            Tipo de Equipo
                                            <select class="form-select form-select-sm mt-1 filter-input" name="type"
                                                id="typeFilter" data-column="type">
                                                <option value="">Todos</option>
                                                @foreach($equipos as $equipo)
                                                    <option value="{{ $equipo->name }}">{{ $equipo->name }}</option>
                                                @endforeach
                                            </select>
                                        </th>
                                        <th>
                                            Usuario Asignado
                                            <input type="text" class="form-control form-control-sm mt-1 filter-input"
                                                data-column="user_name" placeholder="Filtrar por usuario...">
                                        </th>
                                        <th>
                                            Localidad
                                            <select class="form-select form-select-sm mt-1 filter-input"
                                                name="localidad" id="localidad" data-column="localidad">
                                                <option value="">Todas</option>
                                                @foreach($localidades as $localidad)
                                                    <option value="{{ $localidad->name }}">{{ $localidad->name }}</option>
                                                @endforeach
                                            </select>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="productsTable" class="align-middle text-center">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="mt-3" id="paginationContainer"></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalLocality" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Selecciona la localidad:</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-start">
                        @php $currentProvincia = ''; @endphp
                        @foreach($localidades as $localidad)
                            @if($localidad->provincia != $currentProvincia)
                                <h6 class="mt-3 mb-2 border-bottom text-primary fw-bold">{{ $localidad->provincia }}</h6>
                                @php $currentProvincia = $localidad->provincia; @endphp
                            @endif
                            <div class="locality-option ms-2">
                                <input type="checkbox" id="loc_{{ $localidad->id }}" name="loc"
                                    value="{{ $localidad->name }}">
                                <label for="loc_{{ $localidad->id }}">{{ $localidad->name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal">Guardar
                        Selección</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editProductModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Equipo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editProductForm">
                        <input type="hidden" id="editProductId">
                        <div class="mb-3">
                            <label for="editName" class="form-label">Nombre del Equipo</label>
                            <input type="text" class="form-control" id="editName" required>
                        </div>
                        <div class="mb-3">
                            <label for="editDescription" class="form-label">Descripción</label>
                            <input type="text" class="form-control" id="editDescription">
                        </div>
                        <div class="mb-3">
                            <label for="editTicket" class="form-label">Ticket</label>
                            <input type="text" class="form-control" id="editTicket">
                        </div>
                        <div class="mb-3">
                            <label for="editUserName" class="form-label">Usuario Asignado</label>
                            <input type="text" class="form-control" id="editUserName" required>
                        </div>
                        <div class="mb-3">
                            <label for="editBrand" class="form-label">Marca</label>
                            <input type="text" class="form-control" id="editBrand" required>
                        </div>
                        <div class="mb-3">
                            <label for="editModel" class="form-label">Modelo</label>
                            <input type="text" class="form-control" id="editModel" required>
                        </div>
                        <div class="mb-3">
                            <label for="editSerial" class="form-label">Serial</label>
                            <input type="text" class="form-control" id="editSerial" required>
                        </div>
                        <div class="mb-3">
                            <label for="editStatus" class="form-label">Estado</label>
                            <select class="form-select" id="editStatus">
                                <option class="text-secondary fw-bold" value="Asignado">Asignado</option>
                                <option class="text-warning fw-bold" value="En Reparación">En Reparación
                                </option>
                                <option class="text-danger fw-bold" value="Dado de Baja">Dado de Baja</option>
                                <option class="text-success fw-bold" value="Disponible">Disponible</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editType" class="form-label">Tipo de Equipo</label>
                            <select class="form-select" id="editType">
                                @foreach($equipos as $equipo)
                                    <option value="{{ $equipo->name }}">{{ $equipo->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editLocalidad" class="form-label">Localidad</label>
                            <select class="form-select" id="editLocalidad">
                                @foreach($localidades as $localidad)
                                    <option value="{{ $localidad->name }}">{{ $localidad->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editF-compra" class="form-label">Fecha de Compra</label>
                            <input type="date" class="form-control" id="editF-compra">
                        </div>
                        <div class="mb-3">
                            <label for="editProveedor" class="form-label">Proveedor</label>
                            <select class="form-select" id="editProveedor">
                                @foreach($proveedores as $proveedor)
                                    <option value="{{ $proveedor->name }}">{{ $proveedor->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para mostrar detalles completos y el historial de asignaciones de un equipo -->
    <div class="modal fade" id="infoProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Información del Equipo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6 col-md-4">
                            <span class="d-block fw-bold">Marca:</span>
                            <span id="infoBrand" class="text-break"></span>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <span class="d-block fw-bold">Modelo:</span>
                            <span id="infoModel" class="text-break"></span>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <span class="d-block fw-bold">Serial:</span>
                            <span id="infoSerial" class="text-break"></span>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <span class="d-block fw-bold">Localidad:</span>
                            <span id="infolocalidad" class="text-break"></span>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <span class="d-block fw-bold">Fecha de compra:</span>
                            <span id="infoF-compra" class="text-break"></span>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <span class="d-block fw-bold">Proveedor:</span>
                            <span id="infoProveedor" class="text-break"></span>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <span class="d-block fw-bold">Estado:</span>
                            <span id="infoStatus" class="text-break"></span>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <span class="d-block fw-bold">Tipo:</span>
                            <span id="infoType" class="text-break"></span>
                        </div>
                        <div class="col-12 mt-2 border-top pt-3">
                            <span class="d-block fw-bold mb-1">Descripción del Equipo:</span>
                            <p id="infoDescription" class="text-break mb-0" style="white-space: pre-line;"></p>
                        </div>
                    </div>

                    <h6>Historial de Usuarios Asignados</h6>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Fecha Asignación</th>
                                <th>Fecha Devolución</th>
                                <th>Ticket</th>
                                <th>Acciones</th>
                                <!-- Persona que hace el cambio -->
                                <th>Aplicado por</th>
                            </tr>
                        </thead>
                        <tbody id="historiesTable">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para consultar todos los equipos asignados a un usuario específico -->
    <div class="modal fade" id="infoUserModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Equipos asignados a <span id="infoUserTitleName"
                            class="text-primary"></span></h5>
                    <div class="mx-3"><button class="btn btn-outline-danger btn-sm" onclick="exportarPDF()">
                            <i class="bi bi-file-earmark-pdf"></i> Exportar PDF</button></div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped table-bordered text-center align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Equipo</th>
                                    <th>Marca</th>
                                    <th>Modelo</th>
                                    <th>Serial</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                    <th>Localidad</th>
                                </tr>
                            </thead>
                            <tbody id="userProductsTable">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exportModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Selecciona las columnas a exportar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="exportCsvForm">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input csv-column" type="checkbox" value="name"
                                        id="csv_name" checked>
                                    <label class="form-check-label" for="csv_name">Nombre del Equipo</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input csv-column" type="checkbox" value="brand"
                                        id="csv_brand" checked>
                                    <label class="form-check-label" for="csv_brand">Marca</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input csv-column" type="checkbox" value="model"
                                        id="csv_model" checked>
                                    <label class="form-check-label" for="csv_model">Modelo</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input csv-column" type="checkbox" value="serial"
                                        id="csv_serial" checked>
                                    <label class="form-check-label" for="csv_serial">Serial</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input csv-column" type="checkbox" value="status"
                                        id="csv_status" checked>
                                    <label class="form-check-label" for="csv_status">Estado</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input csv-column" type="checkbox" value="type"
                                        id="csv_type" checked>
                                    <label class="form-check-label" for="csv_type">Tipo de Equipo</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input csv-column" type="checkbox" value="user_name"
                                        id="csv_user_name" checked>
                                    <label class="form-check-label" for="csv_user_name">Usuario Asignado</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input csv-column" type="checkbox" value="ticket"
                                        id="csv_ticket" checked>
                                    <label class="form-check-label" for="csv_ticket">Ticket</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input csv-column" type="checkbox" value="description"
                                        id="csv_description" checked>
                                    <label class="form-check-label" for="csv_description">Descripción</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input csv-column" type="checkbox" value="f_compra"
                                        id="csv_f_compra" checked>
                                    <label class="form-check-label" for="csv_f_compra">Fecha de compra</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input csv-column" type="checkbox" value="proveedor"
                                        id="csv_proveedor" checked>
                                    <label class="form-check-label" for="csv_proveedor">Proveedor</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input csv-column" type="checkbox" value="localidad"
                                        id="csv_localidad" checked>
                                    <label class="form-check-label" for="csv_localidad">Localidad</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="exportarCSV()">Exportar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="importModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Importar Equipos desde CSV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info" style="font-size: 0.85rem;">
                        <strong>Formato esperado (CSV):</strong><br>
                        Nombre, Usuario, Modelo, Serial, Tipo, Marca<br>
                        <em>La primera fila debe ser la cabecera.</em>
                    </div>
                    <div class="mb-3">
                        <label for="csv_file" class="form-label">Selecciona el archivo .csv</label>
                        <input class="form-control" type="file" id="csv_file" accept=".csv">
                    </div>
                    <div id="importProgress" class="d-none">
                        <div class="progress mb-2">
                            <div id="importProgressBar" class="progress-bar" role="progressbar" style="width: 0%;">
                            </div>
                        </div>
                        <small id="importStatusText" class="text-muted"></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnDoImport">Importación</button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"
        integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{asset('js/modalProvincia.js')}}"></script>
    <script src="{{asset('js/script.js')}}"></script>
    <script src="{{asset('js/exportar.js')}}"></script>
    <script src="{{asset('js/importar.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>