# Nexo, comisiones por vendedor en CodeIgniter 4

**[Abrir la aplicación en Vercel](https://nexo-comisiones-mvc.vercel.app/)**

Proyecto de Ingeniería Web de **Paul Chuquitarco**. El usuario elige dos fechas y obtiene el total vendido, la tasa y la comisión de cada vendedor. El cálculo se realiza en PHP con datos de SQLite. Los ocho movimientos del [ejercicio explicado por el docente en Loom](https://www.loom.com/share/6b77b2f85d394a91a02b92344def4266) vienen precargados.

## Video explicativo

La grabación de la solución está pendiente de publicación.

## Enlaces

- [Resumen del 2 al 26 de junio de 2025](https://nexo-comisiones-mvc.vercel.app/?desde=2025-06-02&hasta=2025-06-26) con USD 170 de comisión.
- [Misma consulta hasta el día 23](https://nexo-comisiones-mvc.vercel.app/?desde=2025-06-02&hasta=2025-06-23) con USD 90 de comisión.
- [Ventas incluidas](https://nexo-comisiones-mvc.vercel.app/ventas) y [reglas de comisión](https://nexo-comisiones-mvc.vercel.app/reglas).
- [Descargar el ejemplo en CSV](https://nexo-comisiones-mvc.vercel.app/exportar?desde=2025-06-02&hasta=2025-06-26)
- [Repositorio y código fuente](https://github.com/0995655988Paul/nexo-comisiones-mvc)
- [Contacto de Paul Chuquitarco en GitHub](https://github.com/0995655988Paul)

![Resumen del 2 al 26 de junio de 2025](docs/Resumen.jpg)

## Instalación

Requiere Composer 2 y PHP 8.2 o posterior con las extensiones `intl`, `mbstring` y `sqlite3`. Para ejecutar PHPUnit también se necesitan las extensiones XML habituales de PHP. En macOS con Homebrew puedes instalar PHP y Composer con `brew install php composer`.

Clona el repositorio o descomprime el ZIP y abre una terminal en la carpeta que contiene `spark` y `composer.json`.

```sh
composer install
php spark serve --host 127.0.0.1 --port 8094
```

Abre [http://127.0.0.1:8094/](http://127.0.0.1:8094/). En macOS también puedes ejecutar `./Inicio.command` desde esa carpeta. Para detener el servidor pulsa Control+C.

Composer ejecuta `php bin/preparar.php`, que crea `writable/comisiones.db` con el esquema y los registros de ejemplo. Respeta una base no vacía. Si instalaste las dependencias con `--no-scripts`, ejecuta ese comando manualmente. La carpeta `writable/` necesita permisos de escritura. La raíz web es `public/`.

## Cómo reproducir el ejercicio

1. Abre **Resumen**. Las fechas iniciales son el 2 y el 26 de junio de 2025. Pulsa **Calcular** para cambiar de período.
2. Abre la fila de Perico P. La suma de USD 300 del 9 de junio y USD 500 del 24 alcanza el mínimo de USD 800. El 10 % del acumulado da USD 80.
3. En **Ventas** comprueba los cinco registros incluidos. La operación de Johny del 26 cuenta. Su venta del día 30 y las dos de mayo quedan fuera. **Todas las fechas** muestra los ocho movimientos.
4. Cambia la fecha final al 23 de junio. El total vendido queda en USD 1.400 y solo Aquiles genera comisión, USD 90. **Restablecer** recupera el intervalo original.
5. Pulsa **Exportar CSV** para descargar el resumen calculado con las fechas que aparecen en el informe.

| Vendedor | Ventas | Monto en USD | Tasa | Comisión en USD |
|---|---:|---:|---:|---:|
| Perico P | 2 | 800,00 | 10 % | 80,00 |
| Zoila Baca | 1 | 200,00 | 0 % | 0,00 |
| Aquiles C | 1 | 900,00 | 10 % | 90,00 |
| Johny M | 1 | 300,00 | 0 % | 0,00 |
| **Total** | **5** | **2.200,00** | | **170,00** |

## Regla de cálculo

Se compara el acumulado de cada vendedor con los mínimos de la tabla `reglas`. Se selecciona el **mayor mínimo alcanzado**, aunque la tabla esté desordenada o la tasa disminuya. Se aplica una sola tasa a toda la suma. Por debajo del primer mínimo, la comisión es cero. El cálculo usa centavos enteros y redondea una sola vez por vendedor.

| Acumulado en USD | Tasa | Regla de la hoja |
|---|---:|---:|
| Menos de 500,00 | 0 % | Sin regla |
| 500,00 a 599,99 | 8 % | 2 |
| 600,00 a 799,99 | 6 % | 1 |
| 800,00 a 999,99 | 10 % | 3 |
| Desde 1.000,00 | 115 % | 4 |

**Criterio de transcripción.** El [Loom del docente](https://www.loom.com/share/6b77b2f85d394a91a02b92344def4266) muestra factores de 0,06 para 600, 0,08 para 500, 0,10 para 800 y 1,15 para 1.000. Se conserva la bajada de 8 % a 6 % y el valor literal de 115 %. El ejemplo principal solo utiliza el 10 % y el 0 %. Para modificar una tasa en instalaciones nuevas, edita [datos.sql](app/Database/datos.sql) y ajusta las pruebas y la nota de la vista de reglas. Una base existente mantiene sus propios datos.

## Tablas y relación

[El esquema](app/Database/esquema.sql) crea exactamente tres tablas. `vendedor.id` se relaciona uno a muchos con `ventas.vendedor_id` mediante una clave foránea. `ventas.fecha` usa el formato AAAA-MM-DD y `ventas.monto_centavos` contiene el importe. La relación con `reglas` se calcula al consultar, comparando la suma por vendedor con `reglas.minimo_centavos`. Una venta puede contribuir a distintos acumulados según el intervalo. La aplicación es de consulta, sin registro de usuarios ni mantenimiento de datos.

## Recorrido MVC

| Componente | Responsabilidad |
|---|---|
| [Rutas](app/Config/Routes.php) | Las rutas GET `/`, `/ventas`, `/reglas` y `/exportar` apuntan al controlador. |
| [Controlador](app/Controllers/Comisiones.php) | Recibe `desde` y `hasta`, pide los datos y devuelve HTML o CSV. |
| [Período](app/Services/Periodo.php) | Rechaza fechas incompletas, inexistentes o invertidas con HTTP 422. Admite intervalos de un día. |
| [Vendedor](app/Models/VendedorModel.php), [venta](app/Models/VentaModel.php) y [regla](app/Models/ReglaModel.php) | Consultan SQLite mediante Query Builder. Los extremos del rango se incluyen. |
| [Calculador](app/Services/CalculadorComisiones.php) | Agrupa por identificador, conserva vendedores sin ventas, selecciona la tasa y calcula comisiones. |
| [Vista principal](app/Views/informe.php) y [resumen](app/Views/informe/resumen.php) | Presentan el formulario, los importes y el desglose de cada vendedor. |

## Pruebas

```sh
composer test
```

[Las pruebas](tests/ComisionesTest.php) usan una base SQLite en memoria. Cubren el ejemplo completo, los umbrales, el redondeo, un intervalo sin operaciones, una sola fecha, errores de entrada y la correspondencia del CSV con el filtro. También verifican que una consulta válida después de un error muestre el resultado correcto. Con PHP 8.5.11 y CodeIgniter 4.7.7 pasaron 27 pruebas con 61 comprobaciones.

## Despliegue en Vercel

El [Dockerfile.vercel](Dockerfile.vercel) usa FrankenPHP y prepara la base de ejemplo durante la construcción de la imagen. [Caddyfile](Caddyfile) sirve únicamente `public/`. La aplicación solo consulta datos precargados y no necesita una base externa. Cada nueva imagen usa los registros de los archivos SQL.

Para probar el contenedor en un equipo con Docker, ejecuta los comandos siguientes y abre el puerto 8095.

```sh
docker build -f Dockerfile.vercel -t nexo-comisiones .
docker run --rm -p 127.0.0.1:8095:80 nexo-comisiones
```

El [entorno de contenedores de Vercel](https://vercel.com/kb/guide/deploy-php-on-vercel-with-docker) detecta `Dockerfile.vercel` en la raíz del proyecto. El puerto se configura con `PORT` y el valor predeterminado es 80.

## Recursos de aprendizaje

- [Modelos, vistas y controladores en CodeIgniter 4](https://codeigniter4.github.io/userguide/concepts/mvc.html).
- [Query Builder de CodeIgniter 4](https://codeigniter4.github.io/userguide/database/query_builder.html).
- [Curso CodeIgniter 4, controladores](https://www.youtube.com/watch?v=358xXP8uYBI), de Códigos de Programación.
- [CRUD en CodeIgniter 4](https://www.youtube.com/watch?v=1uJE2SWU-m0), de Códigos de Programación. Las secciones de modelos, controladores y rutas comienzan en 25:11, 27:22 y 35:15.
