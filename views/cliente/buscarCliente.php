<style>
     /* Mini formulario de búsqueda */
    .busqueda-cliente-form {
        margin-top: 200px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
        padding-bottom: 18px;
        border-bottom: 1px solid #eee;
    }

    .busqueda-cliente-form label {
        font-weight: 600;
        color: #3b141c;
        font-size: 14px;
    }

    .busqueda-cliente-form input[type="text"],
    .busqueda-cliente-form input[type="email"],
    .busqueda-cliente-form input[type="search"] {
        padding: 10px 14px;
        min-width: 240px;
        border: 1px solid #d5d7dc;
        border-radius: 8px;
        font-size: 14px;
        color: #333;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .busqueda-cliente-form input:focus {
        border-color: #3b141c;
        box-shadow: 0 0 0 3px rgba(59, 20, 28, 0.12);
    }

    .busqueda-cliente-form button[type="submit"] {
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

    .busqueda-cliente-form button[type="submit"]:hover {
        background: #682b37;
    }
</style>
<form method="POST" class="busqueda-cliente-form">
            <label for="buscar-cliente">Buscar Cliente</label>
            <input type="text"
                   id="buscar-cliente"
                   name="correo"
                   placeholder="Ingrese su correo">
            <button type="submit">Buscar</button>
        </form>