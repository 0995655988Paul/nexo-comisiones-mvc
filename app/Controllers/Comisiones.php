<?php

namespace App\Controllers;

use App\Models\ReglaModel;
use App\Models\VendedorModel;
use App\Models\VentaModel;
use App\Services\CalculadorComisiones;
use App\Services\Periodo;
use CodeIgniter\HTTP\ResponseInterface;
use InvalidArgumentException;

final class Comisiones extends BaseController
{
    public function index(): ResponseInterface
    {
        return $this->mostrar('resumen');
    }

    public function ventas(): ResponseInterface
    {
        return $this->mostrar('ventas');
    }

    public function reglas(): ResponseInterface
    {
        return $this->mostrar('reglas');
    }

    public function exportar(): ResponseInterface
    {
        return $this->mostrar('resumen', true);
    }

    private function mostrar(string $pagina, bool $exportar = false): ResponseInterface
    {
        $parametros = $this->request->getGet();
        $desde = $parametros['desde'] ?? '';
        $hasta = $parametros['hasta'] ?? '';
        if (!isset($parametros['desde']) && !isset($parametros['hasta'])) {
            $desde = Periodo::INICIO;
            $hasta = Periodo::FIN;
        }
        $desde = is_string($desde) && strlen($desde) === 10 ? $desde : '';
        $hasta = is_string($hasta) && strlen($hasta) === 10 ? $hasta : '';

        try {
            $periodo = new Periodo($desde, $hasta);
        } catch (InvalidArgumentException $e) {
            return $this->response->setStatusCode(422)->setBody(view('informe', [
                'pagina' => $pagina, 'desde' => $desde, 'hasta' => $hasta, 'error' => $e->getMessage(),
            ]));
        }

        $reglas = (new ReglaModel())->porMinimo();
        $modelo = new VentaModel();
        $ventas = $modelo->enPeriodo($periodo->desde, $periodo->hasta);
        $vendedores = (new VendedorModel())->todos();
        $informe = (new CalculadorComisiones())->calcular($vendedores, $ventas, $reglas);

        if ($exportar) {
            return $this->csv($periodo, $informe['filas']);
        }

        $limites = $modelo->limites();
        $datos = compact('pagina', 'desde', 'hasta', 'ventas', 'reglas', 'informe', 'limites');
        return $this->response->setBody(view('informe', $datos));
    }

    private function csv(Periodo $periodo, array $filas): ResponseInterface
    {
        $archivo = fopen('php://temp', 'w+');
        fwrite($archivo, "\xEF\xBB\xBF");
        fputcsv($archivo, ['Desde', 'Hasta', 'Vendedor', 'Ventas', 'Monto USD', 'Tasa %', 'Comisión USD'], ';', '"', '');
        foreach ($filas as $fila) {
            fputcsv($archivo, [
                $periodo->desde, $periodo->hasta, $fila['nombre'], count($fila['ventas']),
                number_format($fila['total'] / 100, 2, ',', ''), $fila['tasa'],
                number_format($fila['comision'] / 100, 2, ',', ''),
            ], ';', '"', '');
        }
        rewind($archivo);
        $contenido = stream_get_contents($archivo);
        fclose($archivo);
        $nombre = "comisiones-{$periodo->desde}-{$periodo->hasta}.csv";
        return $this->response->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $nombre . '"')
            ->setBody($contenido);
    }
}
