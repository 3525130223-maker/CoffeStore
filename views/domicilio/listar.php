<style>
    .usuarios-page {
        position: relative;
        padding: 180px 30px 50px;
        min-height: 100vh;
        background: #f4f5f7;
        box-sizing: border-box;
    }

    .usuarios-card {
        max-width: 1100px;
        margin: auto;
        padding: 30px;
        background: white;
        border-radius: 14px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.07);
    }

    .usuarios-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        gap: 20px;
        flex-wrap: wrap;
    }

    .usuarios-header h2 {
        color: #3b141c;
        font-size: 27px;
        margin: 0 0 8px;
    }

    .usuarios-header p {
        color: #777;
        margin: 0;
    }

    .btn-nuevo {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        background: #3b141c;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
    }

    .btn-nuevo:hover {
        background: #682b37;
    }

    .btn-nuevo img {
        width: 19px;
        height: 19px;
    }

    .tabla-contenedor {
        width: 100%;
        overflow-x: auto;
    }

    .tabla-usuarios {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .tabla-usuarios thead {
        background: #3b141c;
        color: white;
    }

    .tabla-usuarios th,
    .tabla-usuarios td {
        padding: 16px 20px;
    }

    .tabla-usuarios td {
        color: #444;
        border-bottom: 1px solid #eee;
    }

    .tabla-usuarios tbody tr:nth-child(even) {
        background: #faf8f8;
    }

    .tabla-usuarios tbody tr:hover {
        background: #f5ebed;
    }

    .usuario-id {
        font-weight: bold;
        color: #3b141c !important;
    }

    .acciones {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .btn-accion {
        width: 36px;
        height: 36px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }

    .btn-accion img {
        width: 19px;
        height: 19px;
        object-fit: contain;
    }

    .btn-editar {
        background: #e7f0ff;
    }

    .btn-eliminar {
        background: #ffe8e8;
    }

    @media (max-width: 650px) {
        .usuarios-page {
            padding: 150px 12px 30px;
        }

        .usuarios-card {
            padding: 18px;
        }

        .usuarios-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .tabla-usuarios th,
        .tabla-usuarios td {
            white-space: nowrap;
            padding: 12px;
        }
    }
</style>

<div class="usuarios-page">
    <div class="usuarios-card">
        <div class="usuarios-header">
            <div>
                <h2>Gestión de Domicilios</h2>
                <p>Administra las direcciones de entrega registradas en CoffeeStore</p>
            </div>
            <a href="?opc=domicilio/guardar" class="btn-nuevo">
                <img src="../assets/img/nuevo.png" alt="">
                Registrar Domicilio
            </a>
            <a href="?opc=domicilio" class="btn-nuevo">
                <img src="../assets/img/nuevo.png" alt="">
                Mostrar Todo
            </a>
            <a href="?opc=domicilio/buscarDomicilio" class="btn-nuevo">
                <img src="../assets/img/nuevo.png" alt="">
                Buscar por Cliente
            </a>
        </div>

        <div class="tabla-contenedor">
            <table class="tabla-usuarios">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Alias</th>
                        <th>Calle y Número</th>
                        <th>Colonia</th>
                        <th>Referencias</th>
                        <th>ID Cliente</th>
                        <th class="col-acciones">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($modelos as $registro): ?>
                    <tr>
                        <td class="usuario-id">
                            <?= htmlspecialchars($registro->atributo["id"]) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($registro->atributo["alias"]) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($registro->atributo["calle_numero"]) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($registro->atributo["colonia"]) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($registro->atributo["referencias"] ?? '') ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($registro->atributo["id_cliente"]) ?>
                        </td>
                        <td class="acciones">
                            <a href="index.php?opc=domicilio/actualizar&id=<?= $registro->atributo["id"] ?>"
                               class="btn-accion btn-editar">
                                <img src="../assets/img/editar.png" alt="Editar">
                            </a>

                            <button type="button"
                                class="btn-accion btn-eliminar"
                                onclick="abrirModal(
                                    'index.php?opc=domicilio/eliminar&id=<?= $registro->atributo['id'] ?>',
                                    '<?= htmlspecialchars($registro->atributo['alias'], ENT_QUOTES) ?>'
                                )">
                                <img src="../assets/img/eliminar.png" alt="Eliminar">
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>