<p class="introduccion">Se suman las ventas de cada vendedor entre las dos fechas, ambas incluidas. Al total se le aplica una sola tasa, la del mínimo más alto que alcanzó.</p>
<section class="panel">
    <div class="cabecera"><h2>Tasas por monto acumulado</h2></div>
    <table>
        <thead><tr><th>Regla</th><th>Desde</th><th>Hasta</th><th>Tasa</th></tr></thead>
        <tbody>
        <?php $ordenadas = array_reverse($reglas); ?>
        <?php if ($ordenadas && $ordenadas[0]['minimo_centavos'] > 0): ?>
            <tr><td>Sin comisión</td><td>$0,00</td><td><?= dinero($ordenadas[0]['minimo_centavos'] - 1) ?></td><td>0 %</td></tr>
        <?php endif ?>
        <?php foreach ($ordenadas as $i => $regla): ?>
            <tr><td>Regla <?= $regla['id'] ?></td>
                <td><?= dinero($regla['minimo_centavos']) ?></td>
                <td><?= isset($ordenadas[$i + 1]) ? dinero($ordenadas[$i + 1]['minimo_centavos'] - 1) : 'Sin límite' ?></td>
                <td><span class="etiqueta activa"><?= $regla['porcentaje'] ?> %</span></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</section>
<p class="aviso">Las tasas reproducen la hoja del ejercicio. El porcentaje baja del 8 % al 6 % al llegar a $600,00. Desde $1.000,00, el factor 1,15 representa el 115 %.</p>
