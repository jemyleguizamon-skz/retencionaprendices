<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Instructor - SPRAS</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

    <!-- Navbar Institucional SENA -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm py-3 mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 fs-4" href="#">
                <i class="bi bi-shield-check"></i> SPRAS
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 fw-semibold">
                    <li class="nav-item">
                        <a class="nav-link active d-flex align-items-center gap-1" href="{{ route('instructor.inicio') }}">
                            <i class="bi bi-house-door-fill"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-1" href="#">
                            <i class="bi bi-bell-fill"></i> Notificaciones
                        </a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center gap-2">
                    <!-- Botón Exportar PDF -->
                    <a href="{{ route('instructor.reporte.pdf', ['buscar' => request('buscar')]) }}" 
                        class="btn btn-light btn-sm fw-bold rounded-pill px-3 shadow-sm d-flex align-items-center gap-1 text-success">
                            <i class="bi bi-file-earmark-pdf-fill text-danger"></i> Exportar Reporte PDF
                    </a>

                    <!-- Input de Búsqueda dinámico -->
                    <form method="GET" action="{{ route('instructor.inicio') }}" class="m-0">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" 
                                name="buscar" 
                                class="form-control border-start-0 rounded-end-pill pe-3" 
                                placeholder="Buscar aprendiz..." 
                                value="{{ request('buscar') }}"
                                onchange="this.form.submit()">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="container-fluid px-4">

        <!-- Banner de Bienvenida -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="bg-white p-4 rounded-4 shadow-sm border d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success-subtle text-success p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-hand-index-thumb-fill fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1 text-dark">¡Hola de nuevo, {{ Auth::user()->nombre ?? Auth::user()->name ?? Auth::user()->apellido ?? 'Instructor' }}!</h4>
                            <p class="text-muted mb-0 small">Sistema para la Prevención y Retención del Aprendiz SENA.</p>
                        </div>
                    </div>
                    <a href="{{ route('aprendices.create') }}" class="btn btn-success fw-bold rounded-pill px-4 py-2 d-flex align-items-center gap-2 shadow-sm">
                        <i class="bi bi-person-plus-fill"></i> Crear Aprendiz
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Listado de Aprendices -->
            <div class="col-lg-8 col-xl-9 mb-4">
                <div class="card border-0 rounded-4 shadow-sm bg-white">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold m-0 text-success">Mis Aprendices Asignados</h5>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">Total: {{ count($aprendices) }}</span>
                    </div>
                    
                    <div class="card-body p-0 mt-2">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light text-uppercase text-secondary small">
                                    <tr>
                                        <th class="ps-4 py-3">Aprendiz</th>
                                        <th class="py-3">Apellido</th>
                                        <th class="py-3">Archivos / Historial</th>
                                        <th class="py-3">Ficha / Programa</th>
                                        <th class="pe-4 py-3 text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($aprendices as $aprendiz)
                                        @php
                                            $clave = strtolower(trim($aprendiz->nombre . ' ' . $aprendiz->apellido)) . '|' . $aprendiz->ficha;
                                            $seguimientosProf = ($seguimientosPorAprendiz[$clave] ?? $aprendiz->seguimientos ?? collect());
                                            $totalArchivos = (!empty($aprendiz->archivo) ? 1 : 0) + $seguimientosProf->whereNotNull('archivo')->count();
                                            $modalId = 'modalArchivos_' . $loop->index;
                                        @endphp
                                        <tr>
                                            <td class="ps-4 fw-semibold text-dark">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center fw-bold" style="width: 35px; height: 35px;">
                                                        {{ strtoupper(substr($aprendiz->nombre, 0, 1)) }}
                                                    </div>
                                                    {{ $aprendiz->nombre }}
                                                </div>
                                            </td>
                                            <td class="text-secondary">{{ $aprendiz->apellido }}</td>
                                            
                                            <td class="fw-bold text-secondary">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-success rounded-pill px-3 d-inline-flex align-items-center gap-1 fw-semibold"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#{{ $modalId }}">
                                                    <i class="bi bi-folder2-open"></i> Ver Archivos
                                                    <span class="badge bg-success rounded-pill ms-1">{{ $totalArchivos }}</span>
                                                </button>
                                            </td>

                                            <td>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-3">
                                                    <i class="bi bi-hash"></i>{{ $aprendiz->ficha }}
                                                </span>
                                            </td>

                                            <!-- Botón de Editar -->
                                            <td class="pe-4 text-center">
                                                <a href="{{ route('aprendices.edit', $aprendiz->idAprendiz) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1 shadow-sm">
                                                    <i class="bi bi-pencil-square"></i> Editar
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-5">
                                                <i class="bi bi-people display-6 d-block mb-2 text-secondary opacity-50"></i>
                                                No tienes aprendices asignados actualmente.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Perfil Instructor -->
            <div class="col-lg-4 col-xl-3 mb-4">
                <div class="card border-0 rounded-4 shadow-sm bg-white text-center p-3">
                    <div class="card-body">
                        <div class="mx-auto bg-light text-success rounded-circle d-flex align-items-center justify-content-center shadow-sm border border-2 border-white mb-3" style="width: 80px; height: 80px; font-size: 2.2rem;">
                            <i class="bi bi-person-badge"></i>
                        </div>

                        <h6 class="fw-bold mb-1 text-dark fs-5">{{ auth()->user()->nombre ?? auth()->user()->name ?? '' }} {{ auth()->user()->apellido ?? '' }}</h6>
                        <span class="badge bg-success px-3 py-2 rounded-pill mb-3">
                            {{ ucfirst(auth()->user()->rol ?? auth()->user()->role ?? 'Instructor SENA') }}
                        </span>

                        <hr class="my-3 opacity-25">

                        <div class="d-grid gap-2">
                            <a href="#" class="btn btn-light border btn-sm fw-semibold py-2 d-flex align-items-center justify-content-center gap-2 rounded-3 text-secondary">
                                <i class="bi bi-journal-text"></i> Historial Aprendiz
                            </a>
                            
                            <form action="{{ route('logout') }}" method="POST" class="w-100">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold py-2 w-100 d-flex align-items-center justify-content-center gap-2 rounded-3 mt-1">
                                    <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modales: Todos los archivos de cada aprendiz (Instructor + Profesionales) -->
    @foreach ($aprendices as $aprendiz)
        @php
            $clave = strtolower(trim($aprendiz->nombre . ' ' . $aprendiz->apellido)) . '|' . $aprendiz->ficha;
            $seguimientosProf = ($seguimientosPorAprendiz[$clave] ?? $aprendiz->seguimientos ?? collect())
                ->sortByDesc('idProcesoaconmpaniamento')
                ->sortByDesc('fecha_inicio');
            $modalId = 'modalArchivos_' . $loop->index;
        @endphp
        <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header bg-success text-white rounded-top-4 border-0">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-folder2-open me-2"></i>Archivos de {{ $aprendiz->nombre }} {{ $aprendiz->apellido }} (Ficha #{{ $aprendiz->ficha }})
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body p-4">

                        <!-- Archivo inicial del Instructor -->
                        <div class="p-3 rounded-3 bg-light border mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <span class="badge bg-primary-subtle text-primary mb-1">Archivo del Instructor (Reporte Inicial)</span>
                                <div class="fw-semibold text-dark">Registrado por ti</div>
                            </div>
                            <div>
                                @if (!empty($aprendiz->archivo))
                                    <a href="{{ asset('storage/' . $aprendiz->archivo) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-3">
                                        <i class="bi bi-file-earmark-arrow-down me-1"></i> Ver Archivo
                                    </a>
                                @else
                                    <span class="text-muted small">Sin archivo adjunto</span>
                                @endif
                            </div>
                        </div>

                        <!-- Archivos subidos por Profesionales (Área de Apoyo) -->
                        <div class="fw-bold small text-secondary text-uppercase mb-2">Seguimientos del Profesional (Área de Apoyo)</div>
                        <div class="list-group list-group-flush">
                            @forelse ($seguimientosProf as $seg)
                                <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 px-0 py-3">
                                    <div>
                                        <span class="badge bg-success-subtle text-success mb-1">
                                            Profesional — {{ $seg->nombre_area ?? 'Área de Apoyo' }}
                                        </span>
                                        <div class="fw-semibold text-dark">{{ $seg->nombre_profesional ?? 'Profesional Asignado' }}</div>
                                        <div class="small text-muted">
                                            <i class="bi bi-calendar3 me-1"></i> {{ $seg->fecha_inicio ?? $seg->fecha ?? '-' }}
                                        </div>
                                    </div>
                                    <div>
                                        @if (!empty($seg->archivo))
                                            <a href="{{ asset('storage/' . $seg->archivo) }}" target="_blank" class="btn btn-outline-success btn-sm rounded-3">
                                                <i class="bi bi-file-earmark-arrow-down me-1"></i> Ver Archivo
                                            </a>
                                        @else
                                            <span class="text-muted small">Sin archivo</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-muted small py-3 text-center">
                                    Aún no hay seguimientos registrados por un profesional para este aprendiz.
                                </div>
                            @endforelse
                        </div>

                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>