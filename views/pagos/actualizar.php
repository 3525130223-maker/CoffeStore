<div class="card">
    <div class="card-header">
        <h2>Editar Pago</h2>
        <a href="?opc=pago" class="btn btn-secondary">Volver al listado</a>
    </div>

    <form method="POST">
        <input type="hidden" name="pagos[id_pago]" value="<?= htmlspecialchars($modelo->atributo['id_pago']) ?>">

        <div class="form-grid">
            <div class="form-group">
                <label for="pagos[id_pedido]">ID Pedido</label>
                <input type="number" min="1" id="id_pedido" name="pagos[id_pedido]"
                       value="<?= htmlspecialchars($modelo->atributo['id_pedido'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="pagos[metodo_pago]">Método de pago</label>
                <select id="metodo_pago" name="pagos[metodo_pago]" required>
                    <?php foreach(['Efectivo', 'Tarjeta', 'Transferencia'] as $metodo): ?>
                        <option value="<?= $metodo ?>"
                            <?= ($modelo->atributo['metodo_pago'] ?? '') === $metodo ? 'selected' : '' ?>>
                            <?= $metodo ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="pagos[estado]">Estado</label>
                <select id="estado" name="pagos[estado]" required>
                    <?php foreach(['Pendiente', 'Pagado', 'Cancelado', 'Reembolsado'] as $estado): ?>
                        <option value="<?= $estado ?>"
                            <?= ($modelo->atributo['estado'] ?? '') === $estado ? 'selected' : '' ?>>
                            <?= $estado ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">
                <img src="../assets/img/guardar.png" alt=""> Guardar
            </button>
        </div>
    </form>
</div>
