<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comité Académico - SPRAS SENA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light min-vh-100">

    <!-- Barra Superior -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm px-3 px-lg-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('comite.inicio') }}">
                <i class="bi bi-shield-check"></i> SPRAS
            </a>

            <div class="d-flex align-items-center gap-3 me-auto ms-3">
                <a href="{{ route('comite.inicio') }}" class="nav-link text-white fw-semibold small">
                    <i class="bi bi-house-door-fill me-1"></i> Inicio
                </a>
                <a href="#" class="nav-link text-white-50 small">
                    <i class="bi bi-bell-fill me-1"></i> Notificaciones
                </a>
                <a href="#" class="nav-link text-white-50 small">
                    <i class="bi bi-calendar-event me-1"></i> Calendario
                </a>
            </div>

            <div class="input-group input-group-sm w-auto">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" id="buscadorAprendiz" class="form-control border-start-0 ps-0 shadow-none" placeholder="Buscar aprendiz o ficha...">
            <button class="navbar-tog
            gler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 fw-semibold">
                    <li class="nav-item">
                        <a class="nav-link active d-flex align-items-center gap-1" href="{{ route('login') }}">
                            <i class="bi bi-house-door-fill"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-1" href="#">
                            <i class="bi bi-bell-fill"></i> Notificaciones
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled d-flex align-items-center gap-1" aria-disabled="true">
                            <i class="bi bi-calendar-event"></i> Calendario
                        </a>
                    </li>
                </ul>
                
                <form class="d-flex" role="search" action="#" method="GET">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                        <input class="form-control border-0 shadow-none ps-0" type="search" placeholder="Buscar aprendiz..." style="width: 170px;">
                    </div>
                </form>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="container-fluid px-3 px-lg-5 py-4">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        <div class="card border-0 rounded-4 shadow-sm overflow-hidden bg-white">
            <!-- Encabezado de Tarjeta -->
            <div class="bg-success text-white p-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-people-fill fs-5"></i>
                    <h5 class="mb-0 fw-bold">Comité Académico — Gestión y Seguimiento de Aprendices</h5>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold text-success shadow-sm">
                        <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
                    </button>
                </form>
            </div>

            <!-- Pestañas -->
            <ul class="nav nav-tabs px-4 pt-3 bg-light border-bottom" id="comiteTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold text-success d-flex align-items-center gap-2" id="pendientes-tab" data-bs-toggle="tab" data-bs-target="#pendientes" type="button" role="tab">
                        <i class="bi bi-inbox-fill"></i> Por Remitir (Pendientes)
                        <span class="badge rounded-pill bg-warning text-dark">{{ ($pendientes ?? collect())->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold text-secondary d-flex align-items-center gap-2" id="seguimiento-tab" data-bs-toggle="tab" data-bs-target="#seguimiento" type="button" role="tab">
                        <i class="bi bi-clipboard2-check-fill"></i> Seguimiento General
                        <span class="badge rounded-pill bg-success-subtle text-success">{{ ($seguimientos ?? collect())->count() }}</span>
                    </button>
                </li>
            </ul>

            <!-- Contenido de Pestañas -->
            <div class="tab-content" id="comiteTabsContent">

                <!-- PESTAÑA 1: APRENDICES PENDIENTES POR REMITIR -->
                <div class="tab-pane fade show active" id="pendientes" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary small text-uppercase">
                                <tr>
                                    <th class="ps-4 py-3">Aprendiz</th>
                                    <th class="py-3">Ficha</th>
                                    <th class="py-3">Instructor Responsable</th>
                                    <th class="py-3">Fecha Ingreso</th>
                                    <th class="py-3">Plantilla Adjunta</th>
                                    <th class="pe-4 py-3 text-end">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pendientes ?? collect() as $aprendiz)
                                    @php
                                        $nombreCompleto = trim(($aprendiz->nombre ?? '') . ' ' . ($aprendiz->apellido ?? ''));
                                        $inicial = strtoupper(mb_substr($nombreCompleto ?: 'A', 0, 1));
                                    @endphp
                                    <tr class="fila-aprendiz">
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge rounded-circle bg-success-subtle text-success fw-bold p-2">{{ $inicial }}</span>
                                                <span class="fw-semibold text-dark">{{ $nombreCompleto }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1 fw-semibold">
                                                # {{ $aprendiz->ficha }}
                                            </span>
                                        </td>
                                        <td class="text-secondary">
                                            {{ $aprendiz->instructor_nombre ?? 'Instructor' }} {{ $aprendiz->instructor_apellido ?? '' }}
                                        </td>
                                        <td class="text-muted small">{{ $aprendiz->created_at ?? '-' }}</td>
                                        <td>
                                            @if (!empty($aprendiz->archivo))
                                                <a href="{{ asset('storage/' . $aprendiz->archivo) }}" target="_blank" class="btn btn-outline-success btn-sm rounded-3">
                                                    <i class="bi bi-file-earmark-arrow-down me-1"></i> Ver Documento
                                                </a>
                                            @else
                                                <span class="text-muted small">Sin archivo</span>
                                            @endif
                                        </td>
                                        <td class="pe-4 text-end">
                                            <button type="button"
                                                    class="btn btn-success btn-sm rounded-pill px-3 fw-semibold btn-remitir"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalRemitir"
                                                    data-id="{{ $aprendiz->idAprendiz ?? $aprendiz->id }}"
                                                    data-nombre="{{ $nombreCompleto }}"
                                                    data-ficha="{{ $aprendiz->ficha }}">
                                                <i class="bi bi-send-fill me-1"></i> Remitir a Área
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-check2-circle fs-3 d-block mb-2 text-success"></i>
                                            No hay aprendices pendientes por remitir en este momento.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- PESTAÑA 2: SEGUIMIENTO GENERAL (usa $seguimientos de tu controlador) -->
                <div class="tab-pane fade" id="seguimiento" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary small text-uppercase">
                                <tr>
                                    <th class="ps-4 py-3">Aprendiz</th>
                                    <th class="py-3">Ficha</th>
                                    <th class="py-3">Área de Apoyo</th>
                                    <th class="py-3">Profesional</th>
                                    <th class="py-3">Fecha</th>
                                    <th class="pe-4 py-3">Seguimiento (Archivo)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($seguimientos ?? collect() as $item)
                                    @php
                                        $nombreAprendiz = trim($item->nombre_aprendiz ?? 'Aprendiz');
                                        $inicial = strtoupper(mb_substr($nombreAprendiz, 0, 1));
                                        $areaNombre = strtolower(trim($item->nombre_area ?? ''));
                                        $claseArea = match (true) {
                                            str_contains($areaNombre, 'bienestar') => 'bg-success-subtle text-success',
                                            str_contains($areaNombre, 'psicolog')  => 'bg-info-subtle text-info-emphasis',
                                            str_contains($areaNombre, 'enfermer')  => 'bg-danger-subtle text-danger',
                                            str_contains($areaNombre, 'econom')    => 'bg-warning-subtle text-warning-emphasis',
                                            default                                => 'bg-primary-subtle text-primary',
                                        };
                                    @endphp
                                    <tr class="fila-aprendiz">
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge rounded-circle bg-success-subtle text-success fw-bold p-2">{{ $inicial }}</span>
                                                <span class="fw-semibold text-dark">{{ $nombreAprendiz }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1 fw-semibold">
                                                # {{ $item->ficha }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill px-3 py-2 fw-semibold {{ $claseArea }}">
                                                {{ $item->nombre_area ?? 'Sin área' }}
                                            </span>
                                        </td>
                                        <td class="text-secondary">{{ $item->nombre_profesional ?? 'Profesional Asignado' }}</td>
                                        <td class="text-muted small">{{ $item->fecha ?? '-' }}</td>
                                        <td class="pe-4">
                                            @if (!empty($item->archivo))
                                                <a href="{{ asset('storage/' . $item->archivo) }}" target="_blank" class="btn btn-outline-success btn-sm rounded-3">
                                                    <i class="bi bi-file-earmark-arrow-down me-1"></i> Ver Documento
                                                </a>
                                            @else
                                                <span class="text-muted small">Sin archivo</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            Aún no hay aprendices remitidos en seguimiento.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Modal para Remitir Aprendiz a un Área de Apoyo -->
    <div class="modal fade" id="modalRemitir" tabindex="-1" aria-labelledby="modalRemitirLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header bg-success text-white rounded-top-4 border-0">
                    <h5 class="modal-title fw-bold" id="modalRemitirLabel">
                        <i class="bi bi-send-check me-2"></i>Remitir Aprendiz a Área de Apoyo
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <form action="{{ route('comite.remitir') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <input type="hidden" name="id_aprendiz" id="modal_id_aprendiz">

                        <div class="p-3 rounded-3 bg-light border mb-3">
                            <div class="small text-muted">Aprendiz seleccionado:</div>
                            <div class="fw-bold text-dark" id="modal_nombre_aprendiz">-</div>
                            <div class="small text-success fw-semibold">Ficha # <span id="modal_ficha_aprendiz">-</span></div>
                        </div>

                        <div class="mb-3">
                            <label for="idarea" class="form-label fw-semibold small text-secondary">ÁREA DE APOYO</label>
                            <select name="idarea" id="idarea" class="form-select" required>
                                <option value="" disabled selected>Seleccione un área...</option>
                                @foreach ($areas ?? collect() as $area)
                                    <option value="{{ $area->idarea }}">{{ $area->nombre }}</option>
                                @endforeach
                            </select>

                            <!-- Vista previa del color predeterminado -->
                            <div class="mt-2 d-flex align-items-center gap-2">
                                <span class="small text-muted">Etiqueta asignada:</span>
                                <span id="preview_area_badge" class="badge rounded-pill px-3 py-2 fw-semibold bg-secondary-subtle text-secondary">
                                    Sin seleccionar
                                </span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="idprofesionalcaso" class="form-label fw-semibold small text-secondary">PROFESIONAL ASIGNADO</label>
                            <select name="idprofesionalcaso" id="idprofesionalcaso" class="form-select" required>
                                <option value="" disabled selected>Seleccione el profesional...</option>
                                @foreach ($profesionales ?? collect() as $prof)
                                    <option value="{{ $prof->idprofesionalcaso }}">{{ $prof->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-0">
                            <label for="observaciones" class="form-label fw-semibold small text-secondary">OBSERVACIONES DEL COMITÉ (OPCIONAL)</label>
                            <textarea name="observaciones" id="observaciones" rows="2" class="form-control" placeholder="Motivo de remisión o recomendación..."></textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-0 px-4 pb-4 pt-0">
                        <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">
                            <i class="bi bi-check2-circle me-1"></i> Confirmar Remisión
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function obtenerClaseArea(nombreArea) {
            const texto = nombreArea.toLowerCase();
            if (texto.includes('bienestar')) return 'bg-success-subtle text-success';
            if (texto.includes('psicolog'))  return 'bg-info-subtle text-info-emphasis';
            if (texto.includes('enfermer'))  return 'bg-danger-subtle text-danger';
            if (texto.includes('econom'))    return 'bg-warning-subtle text-warning-emphasis';
            return 'bg-primary-subtle text-primary';
        }

        // Cargar datos del aprendiz al abrir el modal
        document.querySelectorAll('.btn-remitir').forEach(btn => {
            btn.addEventListener('click', function () {
                document.getElementById('modal_id_aprendiz').value = this.dataset.id;
                document.getElementById('modal_nombre_aprendiz').textContent = this.dataset.nombre;
                document.getElementById('modal_ficha_aprendiz').textContent = this.dataset.ficha;

                document.getElementById('idarea').selectedIndex = 0;
                const badge = document.getElementById('preview_area_badge');
                badge.textContent = 'Sin seleccionar';
                badge.className = 'badge rounded-pill px-3 py-2 fw-semibold bg-secondary-subtle text-secondary';
            });
        });

        // Vista previa del color predeterminado al elegir área
        document.getElementById('idarea').addEventListener('change', function () {
            const nombreArea = this.options[this.selectedIndex].text;
            const badge = document.getElementById('preview_area_badge');
            badge.textContent = nombreArea;
            badge.className = 'badge rounded-pill px-3 py-2 fw-semibold ' + obtenerClaseArea(nombreArea);
        });

        // Buscador en vivo para ambas tablas
        document.getElementById('buscadorAprendiz').addEventListener('input', function () {
            const filtro = this.value.toLowerCase().trim();
            document.querySelectorAll('.fila-aprendiz').forEach(fila => {
                const texto = fila.textContent.toLowerCase();
                fila.classList.toggle('d-none', !texto.includes(filtro));
            });
        });
    </script>
</body>
</html>