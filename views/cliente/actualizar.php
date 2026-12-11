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

    /* Contenedor principal (Card) */
    .card {
        margin-top:100px;
        background-color: #271215;
        width: 100%;
        max-width: 750px;
        padding: 35px 40px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.06);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6),
                    0 0 25px rgba(255, 159, 0, 0.08);
        box-sizing: border-box;
    }

    /* Cabecera de la tarjeta */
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

    /* Botón "Volver al listado" (estilo secundario como "Contact Us") */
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
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        border-color: #ff9f00;
        color: #ff9f00;
        box-shadow: 0 0 12px rgba(255, 159, 0, 0.2);
    }

    /* Cuadrícula del formulario */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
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
    .form-group input[type="email"] {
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
        transition: all 0.3s ease;
    }

    .form-group input:focus {
        border-color: #ff9f00;
        box-shadow: 0 0 10px rgba(255, 159, 0, 0.2);
    }

    /* Contenedor de botones de acción */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        border-top: 1px solid #3d2125;
        padding-top: 22px;
    }

    /* Botón Guardar (estilo principal naranja vibrante) */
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
        box-shadow: 0 4px 15px rgba(255, 159, 0, 0.35);
        transition: all 0.3s ease;
    }

    .form-actions button[type="submit"]:hover {
        background-color: #e68f00;
        box-shadow: 0 6px 20px rgba(255, 159, 0, 0.55);
        transform: translateY(-2px);
    }

    .form-actions button[type="submit"]:active {
        transform: translateY(0);
    }

    /* Ajuste para el icono guardar.png */
    .form-actions button[type="submit"] img {
        width: 18px;
        height: 18px;
        object-fit: contain;
    }
</style>

<div class="card">
    <div class="card-header">
        <h2>Editar Cliente</h2>
        <a href="?opc=usuario" class="btn btn-secondary">Volver al listado</a>
    </div>

    <form method="POST">
  <input type="hidden" name="id" value="<?= htmlspecialchars($modelo->atributo['id'] ?? '') ?>">
        <div class="form-grid">

            <div class="form-group">
                <label for="cliente[nombre]">Nombre</label>
                <input type="text" id="nombre" name="cliente[nombre]" value="<?= htmlspecialchars($modelo->atributo['nombre'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="cliente[ap]">Apellido Paterno</label>
                <input type="text" id="ap" name="cliente[ap]" value="<?= htmlspecialchars($modelo->atributo['ap'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="cliente[am]">Apellido Materno</label>
                <input type="text" id="am" name="cliente[am]" value="<?= htmlspecialchars($modelo->atributo['am'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="cliente[telefono]">Telefono</label>
                <input type="text" id="telefono" name="cliente[telefono]" value="<?= htmlspecialchars($modelo->atributo['telefono'] ?? '') ?>" required>
            </div>
             <div class="form-group">
                <label for="cliente[correo]">Telefono</label>
                <input type="email" id="correo" name="cliente[correo]" value="<?= htmlspecialchars($modelo->atributo['correo'] ?? '') ?>" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">
                <img src="../assets/img/guardar.png" alt="Guardar"> Guardar
            </button>
        </div>
          
    </form>  
</div>