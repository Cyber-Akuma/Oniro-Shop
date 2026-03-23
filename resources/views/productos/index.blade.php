<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Oniro tienda</title>

    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

<div class="container py-5">

    <h1 class="mb-4 text-center">Oniro tienda de camisetas</h1>

    <div class="text-end mb-4">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearProductoModal">
            + Crear Producto
        </button>
    </div>

    <div class="row g-4">
        @foreach ($productos as $producto)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm">

                    @if($producto->imagen)
                        <img 
                            src="{{ asset('storage/' . $producto->imagen) }}" 
                            class="card-img-top"
                            style="height: 200px; object-fit: cover;"
                        >
                    @else
                        <img
                            src="https://placehold.co/300x200?text=Sin+Imagen"
                            class="card-img-top"
                        >
                    @endif

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title">{{ $producto->nombre }}</h5>

                        <p class="card-text text-muted small">
                            {{ \Illuminate\Support\Str::limit($producto->descripcion, 80) }}
                        </p>

                        <div class="mt-auto">

                            <div class="fs-5 fw-bold text-success mb-2">
                                ${{ $producto->precio }}
                            </div>

                            @if($producto->stock > 0)
                                <span class="badge bg-primary mb-2">
                                    {{ $producto->stock }} disponibles
                                </span>
                            @else
                                <span class="badge bg-danger mb-2">
                                    Agotado
                                </span>
                            @endif

                            <div class="d-grid gap-1 mt-2">
                                <button
                                    class="btn btn-outline-primary btn-sm"
                                    onclick="abrirEditar(this)"
                                    data-id="{{ $producto->id }}"
                                    data-nombre="{{ e($producto->nombre) }}"
                                    data-descripcion="{{ e($producto->descripcion) }}"
                                    data-precio="{{ $producto->precio }}"
                                    data-stock="{{ $producto->stock }}"
                                >
                                    Editar
                                </button>
                                <button 
                                    class="btn btn-outline-danger btn-sm"
                                    onclick="borrar({{ $producto->id }})"
                                >
                                    Eliminar
                                </button>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $productos->links() }}
    </div>

</div>

<div class="modal fade" id="crearProductoModal" tabindex="-1" aria-labelledby="crearProductoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="crearProductoLabel">Crear Nuevo Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea name="descripcion" id="descripcion" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio</label>
                        <input type="number" step="0.01" name="precio" id="precio" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock</label>
                        <input type="number" name="stock" id="stock" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="imagen" class="form-label">Imagen</label>
                        <input type="file" name="imagen" id="imagen" class="form-control" accept="image/*">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Crear Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="editarProductoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formEditar" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Editar Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Precio</label>
                        <input type="number" step="0.01" name="precio" id="edit_precio" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" id="edit_stock" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Imagen <span class="text-muted small">(opcional, deja vacío para mantener la actual)</span></label>
                        <input type="file" name="imagen" class="form-control" accept="image/*">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function abrirEditar(btn) {
        const { id, nombre, descripcion, precio, stock } = btn.dataset;
        document.getElementById('edit_nombre').value = nombre;
        document.getElementById('edit_descripcion').value = descripcion;
        document.getElementById('edit_precio').value = precio;
        document.getElementById('edit_stock').value = stock;
        document.getElementById('formEditar').action = '/productos/' + id;

        new bootstrap.Modal(document.getElementById('editarProductoModal')).show();
    }

    function borrar(id) {
        if (!confirm('¿Seguro que quieres eliminar este producto?')) return;
        fetch('/productos/' + id, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        }).then(() => location.reload());
    }
</script>

</body>
</html>