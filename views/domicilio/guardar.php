<style>
    .card {
        max-width: 750px;
        margin: 130px auto;
        padding: 30px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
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

    .btn {
        display: inline-block;
        padding: 10px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-secondary {
        background: #3b141c;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a202d;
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

    .form-group input {
        width: 100%;
        box-sizing: border-box;
        padding: 13px 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        outline: none;
        font-size: 15px;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-color: #7b3545;
        box-shadow: 0 0 0 3px rgba(123, 53, 69, 0.12);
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
        transition: 0.3s;
    }

    .form-actions button:hover {
        background: #5a202d;
        transform: translateY(-2px);
    }

    .form-actions button img {
        width: 19px;
        height: 19px;
        object-fit: contain;
    }

    @media (max-width: 600px) {
        .card {
            margin: 25px 15px;
            padding: 20px;
        }

        .card-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .form-actions button {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="card">
    <div class="card-header">
        <h2>Crear domicilio</h2>
        <a href="?opc=domicilio" class="btn btn-secondary">Volver al listado</a>
    </div>

    <form method="POST">
        <div class="form-grid">

            <div class="form-group">
                <label for="alias">Alias (Ej. Casa, Trabajo)</label>
                <input type="text" id="alias" name="domicilio[alias]" placeholder="Casa / Oficina" required>
            </div>

            <div class="form-group">
                <label for="calle_numero">Calle y Número</label>
                <input type="text" id="calle_numero" name="domicilio[calle_numero]" placeholder="Ej. Av. Juárez 123" required>
            </div>

            <div class="form-group">
                <label for="colonia">Colonia</label>
                <input type="text" id="colonia" name="domicilio[colonia]" placeholder="Ej. Centro" required>
            </div>

            <div class="form-group">
                <label for="referencias">Referencias</label>
                <input type="text" id="referencias" name="domicilio[referencias]" placeholder="Entre calles, color de fachada, etc.">
            </div>

            <div class="form-group">
                <label for="id_cliente">ID Cliente</label>
                <input type="number" id="id_cliente" name="domicilio[id_cliente]" placeholder="Ej. 1" required>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit">
                <img src="../assets/img/guardar.png" alt="Guardar"> Guardar
            </button>
        </div>
    </form>  
</div>