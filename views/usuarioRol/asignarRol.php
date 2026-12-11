<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
        background: linear-gradient(135deg, #1f0e11 0%, #2a1418 50%, #15090b 100%);
        font-family: 'Poppins', sans-serif;
        color: #ffffff;
        margin: 0;
        padding: 30px 20px;
        min-height: 100vh;
    }

    .asignar-wrapper {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding-top: 70px;
        box-sizing: border-box;
    }

    .asignar-card {
        background-color: #271215;
        width: 100%;
        max-width: 540px;
        padding: 35px 40px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.06);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6),
                    0 0 25px rgba(255, 159, 0, 0.08);
        box-sizing: border-box;
    }

    .asignar-card h3 {
        margin: 0 0 10px 0;
        font-size: 16px;
        font-weight: 600;
        color: #e0d0d0;
    }

    .asignar-card select {
        width: 100%;
        padding: 13px 16px;
        margin-bottom: 22px;
        background-color: #1a0b0d;
        border: 1px solid #3d2125;
        border-radius: 12px;
        color: #ffffff;
        font-size: 14px;
        font-family: 'Poppins', sans-serif;
        outline: none;
        cursor: pointer;
        box-sizing: border-box;
        transition: all 0.3s ease;
    }

    .asignar-card select:focus {
        border-color: #ff9f00;
        box-shadow: 0 0 10px rgba(255, 159, 0, 0.2);
    }

    .asignar-card select option {
        background-color: #1a0b0d;
        color: #ffffff;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        border-top: 1px solid #3d2125;
        padding-top: 22px;
        margin-top: 6px;
    }

    .asignar-card button[type="submit"] {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 28px;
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

    .asignar-card button[type="submit"]:hover {
        background-color: #e68f00;
        box-shadow: 0 6px 20px rgba(255, 159, 0, 0.55);
        transform: translateY(-2px);
    }

    .asignar-card button[type="submit"]:active {
        transform: translateY(0);
    }

    .asignar-card button[type="submit"] img {
        width: 18px;
        height: 18px;
        object-fit: contain;
        display: block;
    }

    @media (max-width: 600px) {
        .asignar-card {
            padding: 25px 20px;
        }
    }
</style>

<div class="asignar-wrapper">
    <form method="POST" class="asignar-card">

        <h3>Usuarios</h3>
        <select name="usuario_rol[usuario_id]" required>
            <?php foreach($usuarios as $usuario) :?>
                <option value="<?= htmlspecialchars($usuario->atributo['id']) ?>">
                    <?= htmlspecialchars($usuario->atributo['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <h3>Roles</h3>
        <select name="usuario_rol[rol_id]" required>
            <?php foreach($roles as $rol) :?>
                <option value="<?= htmlspecialchars($rol->atributo['id']) ?>">
                    <?= htmlspecialchars($rol->atributo['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="form-actions">
            <button type="submit">
                <img src="../assets/img/guardar.png" alt="Guardar"> Guardar
            </button>
        </div>
    </form>
</div>