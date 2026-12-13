<div class="usuarios-page">
    <div class="usuarios-card">
        <div class="usuarios-header">
            <div>
                <h2>Gestión de Pagos</h2>
                <p>Administra los pagos registrados en CoffeeStore</p>
            </div>

            <a href="?opc=pago/guardar" class="btn-nuevo">
                <img src="../assets/img/nuevo.png" alt="">
                Registrar Pago
            </a>

            <a href="?opc=pago" class="btn-nuevo">
                Mostrar Todo
            </a>
        </div>

        <div class="tabla-contenedor">
            <table class="tabla-usuarios">
                <thead>
                    <tr>
                        <th>ID Pago</th>
                        <th>ID Pedido</th>
                        <th>Método de pago</th>
                        <th>Estado</th>
                        <th class="col-acciones">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach($modelos as $registro): ?>
                    <tr>
                        <td><?= htmlspecialchars($registro->atributo['id_pago']) ?></td>
                        <td><?= htmlspecialchars($registro->atributo['id_pedido']) ?></td>
                        <td><?= htmlspecialchars($registro->atributo['metodo_pago']) ?></td>
                        <td><?= htmlspecialchars($registro->atributo['estado']) ?></td>
                        <td class="acciones">
                            <a href="index.php?opc=pago/actualizar&id=<?= urlencode($registro->atributo['id_pago']) ?>"
                               class="btn-accion btn-editar">
                                <img src="../assets/img/editar.png" alt="Editar">
                            </a>

                            <button type="button"
                                    class="btn-accion btn-eliminar"
                                    onclick="abrirModal(
                                        'index.php?opc=pago/eliminar&id=<?= urlencode($registro->atributo['id_pago']) ?>',
                                        'Pago #<?= htmlspecialchars($registro->atributo['id_pago']) ?>'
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
