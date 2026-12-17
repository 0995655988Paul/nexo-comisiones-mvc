<?php
$titulos = ['resumen' => 'Comisiones por vendedor', 'ventas' => 'Ventas del período', 'reglas' => 'Reglas de comisión'];
$url = ['resumen' => '/', 'ventas' => '/ventas', 'reglas' => '/reglas'];
$filtro = isset($error) ? '' : '?' . http_build_query(compact('desde', 'hasta'));
?>
<!doctype html>
<html lang="es-EC">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $titulos[$pagina] ?> · Nexo</title>
    <link rel="icon" href="/nexo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/estilos.css">
</head>
<body>
<header>
    <div class="ancho barra">
        <a class="marca" href="/"><img src="/nexo.svg" width="34" height="34" alt="">Nexo</a>
        <nav aria-label="Secciones">
        <?php foreach (['resumen' => 'Resumen', 'ventas' => 'Ventas', 'reglas' => 'Reglas'] as $clave => $texto): ?>
            <a href="<?= esc($url[$clave] . $filtro) ?>" <?= $pagina === $clave ? 'aria-current="page"' : '' ?>><?= $texto ?></a>
        <?php endforeach ?>
        </nav>
        <span class="moneda">USD <span>Dólar estadounidense</span></span>
    </div>
</header>
<main class="ancho">
    <div class="encabezado">
        <h1><?= $titulos[$pagina] ?></h1>
        <?php if (!isset($error) && $pagina === 'resumen'): ?>
            <a class="boton" href="/exportar<?= esc($filtro) ?>"><?= icono('descargar') ?> Exportar CSV</a>
        <?php elseif ($pagina !== 'resumen'): ?>
            <a class="enlace" href="/<?= esc($filtro) ?>">Ver resumen <?= icono('flecha') ?></a>
        <?php endif ?>
    </div>

    <?php if ($pagina !== 'reglas' || isset($error)): ?>
    <form method="get" action="<?= $url[$pagina] ?>">
        <label>Desde<input type="date" name="desde" value="<?= esc($desde, 'attr') ?>" min="0001-01-01" max="9999-12-31" required></label>
        <label>Hasta<input type="date" name="hasta" value="<?= esc($hasta, 'attr') ?>" min="0001-01-01" max="9999-12-31" required></label>
        <button class="boton primario" type="submit"><?= icono('filtrar') ?> Calcular</button>
        <a class="restablecer" href="<?= $url[$pagina] ?>"><?= icono('volver') ?> Restablecer</a>
        <?php if (!empty($limites['primera'])): ?>
        <a class="todas" href="<?= $url[$pagina] ?>?desde=<?= esc($limites['primera']) ?>&amp;hasta=<?= esc($limites['ultima']) ?>">Todas las fechas</a>
        <?php endif ?>
    </form>
    <?php endif ?>

    <?php if (isset($error)): ?>
        <p class="aviso error" role="alert"><?= esc($error) ?></p>
    <?php else: ?>
        <?php if (!$ventas && $pagina !== 'reglas'): ?>
            <p class="aviso" role="status">No hay ventas en este período. Prueba con las fechas de mayo o junio de 2025.</p>
        <?php endif ?>
        <?php require __DIR__ . '/informe/' . $pagina . '.php' ?>
    <?php endif ?>
</main>
<footer class="ancho">Ingeniería Web <span>Ejercicio de comisiones en CodeIgniter 4</span></footer>
</body>
</html>
