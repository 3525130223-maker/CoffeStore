<div class="card">
    <div class="card-header">
        <h2>Registrar Pago</h2>
        <a href="?opc=pago" class="btn btn-secondary">Volver al listado</a>
    </div>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label for="pagos[id_pedido]">ID Pedido</label>
                <input type="number" min="1" id="id_pedido" name="pagos[id_pedido]" required>
            </div>

            <div class="form-group">
                <label for="pagos[metodo_pago]">Método de pago</label>
                <select id="metodo_pago" name="pagos[metodo_pago]" required>
                    <option value="Efectivo">Efectivo</option>
                    <option value="Tarjeta">Tarjeta</option>
                    <option value="Transferencia">Transferencia</option>
                </select>
            </div>

            <div class="form-group">
                <label for="pagos[estado]">Estado</label>
                <select id="estado" name="pagos[estado]" required>
                    <option value="Pendiente">Pendiente</option>
                    <option value="Pagado">Pagado</option>
                    <option value="Cancelado">Cancelado</option>
                    <option value="Reembolsado">Reembolsado</option>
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
