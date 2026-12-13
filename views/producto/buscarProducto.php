
<div class="container mt-4">
    <h2>Buscar Productos</h2>

    <form action="index.php" method="GET">
        <input type="hidden" name="opc" value="producto/buscarProducto">

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del producto:</label>
            <input
                type="text"
                class="form-control"
                id="nombre"
                name="nombre"
                placeholder="Escribe el nombre del producto"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Buscar
        </button>

        <a href="index.php?opc=producto" class="btn btn-secondary">
            Mostrar todos
        </a>
    </form>
</div>
