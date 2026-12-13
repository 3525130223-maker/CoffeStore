
<style>
    .card {
        max-width: 750px;
        margin: 130px auto;
        padding: 30px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        font-family: Arial, sans-serif;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
        padding-bottom: 18px;
        border-bottom: 2px solid #eee;
    }

    .card-header h2 {
        margin: 0;
        color: #3b141c;
        font-size: 26px;
    }

    .btn-secondary {
        display: inline-block;
        padding: 10px 18px;
        background: #3b141c;
        color: white;
        text-decoration: none;
        border-radius: 7px;
        font-weight: bold;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 22px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .form-group label {
        color: #3b141c;
        font-size: 15px;
        font-weight: bold;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 13px 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        outline: none;
        font-size: 15px;
        font-family: Arial, sans-serif;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #7b3545;
        box-shadow: 0 0 0 3px rgba(123,53,69,0.12);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 30px;
    }

    .form-actions button {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 24px;
        background: #3b141c;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
    }

    .form-actions button:hover {
        background: #5a202d;
    }

    .form-actions img {
        width: 19px;
        height: 19px;
    }
</style>

<div class="card">

    <div class="card-header">

        <h2>Actualizar Producto</h2>

        <a href="?opc=producto" class="btn-secondary">
            Volver al listado
        </a>

    </div>

    <form method="POST">

        <input
            type="hidden"
            name="id_producto"
            value="<?= htmlspecialchars($modelo->atributo['id_producto']) ?>"
        >

        <div class="form-grid">

            <div class="form-group">

                <label for="nombre">Nombre del producto</label>

                <input
                    type="text"
                    id="nombre"
                    name="producto[nombre]"
                    value="<?= htmlspecialchars($modelo->atributo['nombre'] ?? '') ?>"
                    maxlength="100"
                    required
                >

            </div>

            <div class="form-group">

                <label for="descripcion">Descripción</label>

                <textarea
                    id="descripcion"
                    name="producto[descripcion]"
                ><?= htmlspecialchars($modelo->atributo['descripcion'] ?? '') ?></textarea>

            </div>

            <div class="form-group">

                <label for="precio">Precio</label>

                <input
                    type="number"
                    id="precio"
                    name="producto[precio]"
                    value="<?= htmlspecialchars($modelo->atributo['precio'] ?? '') ?>"
                    min="0"
                    step="0.01"
                    required
                >

            </div>

            <div class="form-group">

                <label for="stock">Stock</label>

                <input
                    type="number"
                    id="stock"
                    name="producto[stock]"
                    value="<?= htmlspecialchars($modelo->atributo['stock'] ?? '') ?>"
                    min="0"
                    step="1"
                    required
                >

            </div>

        </div>

        <div class="form-actions">

            <button type="submit">

                <img src="../assets/img/guardar.png" alt="">

                Actualizar

            </button>

        </div>

    </form>

</div>
