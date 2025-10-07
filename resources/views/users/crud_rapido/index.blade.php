<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Cocinas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15); }
        .btn-danger { background-color: #dc3545; border-color: #dc3545; }
        .btn-primary { background-color: #0d6efd; border-color: #0d6efd; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Gestión de Cocinas</h2>
            <p class="text-muted">Administra las cocinas del sistema</p>
        </div>
        <a href="{{ route('cocinas.create') }}" class="btn btn-danger">Agregar Cocina</a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Lista de Cocinas</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Tipo de Cocina</th>
                            <th>Capacidad</th>
                            <th>Estado</th>
                            <th width="280px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cocinas as $cocina)
                        <tr>
                            <td>{{ $cocina->id }}</td>
                            <td>{{ $cocina->nombre }}</td>
                            <td>{{ $cocina->tipo_cocina }}</td>
                            <td>{{ $cocina->capacidad }}</td>
                            <td>
                                <span class="badge {{ $cocina->estado == 'activo' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($cocina->estado) }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('cocinas.destroy',$cocina->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta cocina? Esta acción no se puede deshacer.');">
                                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('cocinas.edit',$cocina->id) }}">Editar</a>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {!! $cocinas->links() !!}
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>