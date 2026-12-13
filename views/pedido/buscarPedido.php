<style>
    .busqueda-pedido-form {
        margin-top: 200px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
        padding-bottom: 18px;
        border-bottom: 1px solid #eee;
    }

    .busqueda-pedido-form label {
        font-weight: 600;
        color: #3b141c;
        font-size: 14px;
    }

    .busqueda-pedido-form select {
        padding: 10px 14px;
        min-width: 240px;
        border: 1px solid #d5d7dc;
        border-radius: 8px;
        font-size: 14px;
        color: #333;
        outline: none;
        transition: border-color 0.2s ease,
                    box-shadow 0.2s ease;
    }

    .busqueda-pedido-form select:focus {
        border-color: #3b141c;
        box-shadow: 0 0 0 3px rgba(59, 20, 28, 0.12);
    }

    .busqueda-pedido-form button[type="submit"] {
        padding: 10px 18px;
        background: #3b141c;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .busqueda-pedido-form button[type="submit"]:hover {
        background: #682b37;
    }
</style>

<form method="POST" class="busqueda-pedido-form">

    <label for="estado">
        Buscar Pedido
    </label>

    <select id="estado" name="estado">

        <option value="">
            Seleccione un estado
        </option>

        <option value="Pendiente">
            Pendiente
        </option>

        <option value="Preparando">
            Preparando
        </option>

        <option value="Entregado">
            Entregado
        </option>

        <option value="Cancelado">
            Cancelado
        </option>

    </select>

    <button type="submit">
        Buscar
    </button>

</form>