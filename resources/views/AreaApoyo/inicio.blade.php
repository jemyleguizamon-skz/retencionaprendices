<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Área de Apoyo - Mis Valoraciones</title>

    <!-- Bootstrap 5 CSS e Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <!-- Navbar / Encabezado superior -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success py-3 shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('area_apoyo.inicio') }}">
                <i class="bi bi-shield-check fs-4"></i> Bienestar Aprendiz
            </a>

            <div class="d-flex align-items-center gap-3">
                <span class="text-white d-flex align-items-center gap-2 bg-white bg-opacity-25 px-3 py-1 rounded-pill">
                    <i class="bi bi-person-circle"></i>
                    {{ Auth::user()->nombre ?? Auth::user()->name ?? 'Profesional de Apoyo' }}
                </span>

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm rounded-pill px-3">
                        <i class="bi bi-box-arrow-right"></i> Salir
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="container-fluid px-4 my-4">

        <!-- Mensajes de Alerta/Éxito -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Banner de Bienvenida con botón hacia el Formulario -->
        <div class="bg-dark text-white rounded-3 p-4 mb-4 shadow-sm d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="fw-bold mb-1">Módulo de Atención y Valoración</h3>
                <p class="text-secondary mb-0">Consulta y gestiona las valoraciones registradas a tu nombre en {{ $areaAsignada ?? 'el área de apoyo' }}.</p>
            </div>
            <div>
                <a href="{{ route('valoracion.historial.index') }}" class="btn btn-success fw-bold px-4 py-2 shadow-sm">
                    <i class="bi bi-plus-circle-fill me-2"></i> Registrar Nueva Valoración
                </a>
            </div>
        </div>

        <!-- Tabla de Mis Valoraciones Registradas -->
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="card-header bg-success text-white py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-journal-check"></i> Mis Valoraciones Registradas
                </h5>

                <div class="d-flex align-items-center gap-2">
                    <form action="{{ route('area_apoyo.inicio') }}" method="GET" class="d-flex m-0">
                        <div class="input-group input-group-sm">
                            <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control border-0 shadow-none" placeholder="Buscar por aprendiz...">
                            <button type="submit" class="btn btn-light text-success fw-bold">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>

                    <span class="badge bg-white text-success fw-bold px-3 py-2 rounded-pill">
                        {{ $valoraciones->count() }} {{ $valoraciones->count() === 1 ? 'Registro' : 'Registros' }}
                    </span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th class="ps-4 py-3">Aprendiz</th>
                            <th class="py-3">Ficha</th>
                            <th class="py-3">Área</th>
                            <th class="py-3">Apoyo Institucional</th>
                            <th class="py-3">Fecha Atención</th>
                            <th class="py-3">Seguimiento (Archivo)</th>
                            <th class="pe-4 py-3 text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($valoraciones as $item)
                            <tr>
                                <td class="ps-4 py-3 fw-bold text-dark">{{ $item->nombre_aprendiz }}</td>
                                <td>
                                    <span class="badge bg-secondary px-2 py-1"># {{ $item->ficha }}</span>
                                </td>
                                <td class="text-secondary">{{ $item->area_nombre }}</td>
                                <td class="text-secondary">{{ $item->apoyo_nombre ?? 'Seguimiento' }}</td>
                                <td class="text-muted small">{{ $item->fecha_inicio }}</td>
                                <td>
                                    @if (!empty($item->archivo))
                                        <a href="{{ asset('storage/' . $item->archivo) }}" target="_blank" class="btn btn-outline-success btn-sm">
                                            <i class="bi bi-file-earmark-arrow-down me-1"></i> Ver Documento
                                        </a>
                                    @else
                                        <span class="text-muted small">Sin archivo</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('valoracion.edit', $item->idProcesoaconmpaniamento) }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-pencil-square me-1"></i> Editar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-3 d-block mb-2 text-secondary"></i>
                                    Aún no tienes valoraciones registradas. Haz clic en <strong>"Registrar Nueva Valoración"</strong> para crear una.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>