<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
        background: linear-gradient(135deg, #1f0e11 0%, #2a1418 50%, #15090b 100%);
        font-family: 'Poppins', sans-serif;
        color: #ffffff;
        margin: 0;
        padding: 30px 20px;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    .card {
        margin-top: 100px;
        background-color: #271215;
        width: 100%;
        max-width: 750px;
        padding: 35px 40px;
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,.06);
        box-shadow: 0 15px 35px rgba(0,0,0,.6),
                    0 0 25px rgba(255,159,0,.08);
        box-sizing: border-box;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #3d2125;
        padding-bottom: 20px;
        margin-bottom: 28px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .card-header h2 {
        margin: 0;
        font-size: 22px;
        font-weight: 600;
        color: #ffffff;
    }

    .btn-secondary {
        display: inline-block;
        padding: 10px 22px;
        background-color: #1a0b0d;
        color: #e0d0d0;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        border-radius: 30px;
        border: 1px solid #3d2125;
        transition: all .3s ease;
    }

    .btn-secondary:hover {
        border-color: #ff9f00;
        color: #ff9f00;
        box-shadow: 0 0 12px rgba(255,159,0,.2);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit,minmax(260px,1fr));
        gap: 22px;
        margin-bottom: 30px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group label {
        color: #e0d0d0;
        font-size: 14px;
        font-weight: 500;
    }

    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group input[type="date"],
    .form-group select {
        width: 100%;
        padding: 13px 16px;
        background-color: #1a0b0d;
        border: 1px solid #3d2125;
        border-radius: 12px;
        color: #ffffff;
        font-size: 14px;
        font-family: 'Poppins', sans-serif;
        outline: none;
        box-sizing: border-box;
        transition: all .3s ease;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #ff9f00;
        box-shadow: 0 0 10px rgba(255,159,0,.2);
    }

    .form-group select option {
        color: black;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        border-top: 1px solid #3d2125;
        padding-top: 22px;
    }

    .form-actions button[type="submit"] {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 30px;
        background-color: #ff9f00;
        border: none;
        border-radius: 30px;
        color: #1f0e11;
        font-size: 15px;
        font-weight: 700;
        font-family: 'Poppins', sans-serif;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(255,159,0,.35);
        transition: all .3s ease;
    }

    .form-actions button[type="submit"]:hover {
        background-color: #e68f00;
        box-shadow: 0 6px 20px rgba(255,159,0,.55);
        transform: translateY(-2px);
    }

    .form-actions button[type="submit"] img {
        width: 18px;
        height: 18px;
        object-fit: contain;
    }
</style>
<div class="card">
    <div class="card-header">
        <h2>Editar Pedido</h2>
        <a href="?opc=pedido" class="btn btn-secondary">
            Volver al listado
        </a>
    </div>

    <form method="POST">
        <input type="hidden" name="id_pedido"value="<?= htmlspecialchars($modelo->atributo['id_pedido'] ?? '') ?>" >
        <div class="form-grid">
        <div class="form-group">
        <label for="pedido[id_cliente]">ID Cliente</label>
        <input type="text" id="id_cliente" name="pedido[id_cliente]"value="<?= htmlspecialchars($modelo->atributo['id_cliente'] ?? '') ?>"required>
            </div>

        <div class="form-group">
        <label for="pedido[fecha]">Fecha </label>
        <input type="text" id="fecha" name="pedido[fecha]"value="<?= htmlspecialchars($modelo->atributo['fecha'] ?? '') ?>"required>
            </div>

        <div class="form-group">
        <label for="pedido[total]"> Total </label>
        <input type="text" id="total" name="pedido[total]" value="<?= htmlspecialchars($modelo->atributo['total'] ?? '') ?>"required>
            </div>

           <div class="form-group">
    <label for="estado">Estado</label>

    <select id="estado" name="pedido[estado]" required>

        <?php foreach (['Pendiente', 'Preparando', 'Entregado', 'Cancelado'] as $e): ?>
            
            <option value="<?= $e ?>" <?= ($modelo->atributo['estado'] ?? '') === $e ? 'selected' : '' ?>>
               
            <?= $e ?>
           
        </option>
      
        <?php endforeach; ?>
    </select>
</div>
        </div>
        <div class="form-actions">
        <button type="submit">  <img src="../assets/img/guardar.png" alt="Guardar"> Guardar </button>
        </div>
    </form>
</div>