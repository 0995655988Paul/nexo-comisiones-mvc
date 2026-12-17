<section class="metricas" aria-label="Totales del período">
    <article class="destacado">
        <h2><?= icono('comision') ?> Total en comisiones</h2>
        <strong><?= dinero($informe['comision']) ?></strong>
        <svg class="ondas" viewBox="0 0 185 126" aria-hidden="true">
            <?php for ($i = 0; $i < 20; $i++): ?>
                <path d="M<?= 5 * $i ?> 140 C 105 <?= 90 - $i * 4 ?> 108 <?= 164 - $i * 5 ?> 190 <?= 75 - $i * 6 ?>"/>
            <?php endfor ?>
        </svg>
    </article>
    <article>
        <h2><?= icono('dinero') ?> Total vendido</h2>
        <strong><?= dinero($informe['monto']) ?></strong>
    </article>
    <article>
        <h2><?= icono('ventas') ?> Ventas registradas</h2>
        <strong><?= $informe['cantidad'] ?></strong>
    </article>
</section>
<section class="panel" aria-labelledby="titulo-detalle">
    <div class="cabecera">
        <h2 id="titulo-detalle">Detalle por vendedor</h2>
        <a class="enlace" href="/reglas<?= esc($filtro) ?>">Ver reglas <?= icono('flecha') ?></a>
    </div>
    <div class="columnas fila" aria-hidden="true">
        <span>Vendedor</span><span>Ventas</span><span>Monto vendido</span><span>Tasa</span><span>Comisión</span><span></span>
    </div>
    <?php foreach ($informe['filas'] as $fila): ?>
    <details>
        <summary class="fila">
            <span class="persona"><span aria-hidden="true" class="avatar a<?= (int) $fila['id'] ?>"><?= esc(iniciales($fila['nombre'])) ?></span><?= esc($fila['nombre']) ?></span>
            <span class="cantidad"><small>Ventas</small><?= count($fila['ventas']) ?></span>
            <span class="monto"><small>Monto vendido</small><?= dinero($fila['total']) ?></span>
            <span class="tasa"><small>Tasa</small><span class="etiqueta <?= $fila['tasa'] ? 'activa' : '' ?>"><?= $fila['tasa'] ?> %</span></span>
            <strong><small>Comisión</small><?= dinero($fila['comision']) ?></strong>
            <?= icono('detalle') ?>
        </summary>
        <div class="desglose">
            <?php if ($fila['ventas']): ?>
                <ul>
                <?php foreach ($fila['ventas'] as $venta): ?>
                    <li><?= fechaCorta($venta['fecha']) ?> <b><?= dinero($venta['monto_centavos']) ?></b></li>
                <?php endforeach ?>
                </ul>
                <p>
                    <?= $fila['regla'] ? 'Aplica la regla ' . $fila['regla']['id'] . ' desde ' . dinero($fila['regla']['minimo_centavos']) . '.' : 'El monto no alcanza el mínimo de comisión.' ?>
                    <b><?= dinero($fila['total']) ?> × <?= $fila['tasa'] ?> % = <?= dinero($fila['comision']) ?></b>
                </p>
            <?php else: ?>
                <p>Este vendedor no registró ventas en el período.</p>
            <?php endif ?>
        </div>
    </details>
    <?php endforeach ?>
</section>
