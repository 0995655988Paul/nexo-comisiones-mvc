<section class="panel">
    <div class="cabecera"><h2>Movimientos (<?= count($ventas) ?>)</h2><b><?= dinero($informe['monto']) ?></b></div>
    <table>
        <thead><tr><th>Fecha</th><th>Vendedor</th><th>Monto</th></tr></thead>
        <tbody>
        <?php foreach ($ventas as $venta): ?>
            <tr>
                <td><?= fechaCorta($venta['fecha']) ?></td>
                <td><span class="persona"><span class="avatar a<?= (int) $venta['vendedor_id'] ?>" aria-hidden="true"><?= esc(iniciales($venta['nombre'])) ?></span><?= esc($venta['nombre']) ?></span></td>
                <td><?= dinero($venta['monto_centavos']) ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</section>
