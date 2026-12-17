<?php

use App\Models\ReglaModel;
use App\Models\VendedorModel;
use App\Models\VentaModel;
use App\Services\CalculadorComisiones;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use PHPUnit\Framework\Attributes\DataProvider;

final class ComisionesTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        $db = db_connect('tests');
        $db->initialize();
        $sqlite = $db->connID;
        if (!$db->tableExists('vendedor')) {
            $sqlite->exec(file_get_contents(APPPATH . 'Database/esquema.sql'));
            $sqlite->exec(file_get_contents(APPPATH . 'Database/datos.sql'));
        }
    }

    public function testEjemploCompletoDelLoom(): void
    {
        $ventas = (new VentaModel())->enPeriodo('2025-06-02', '2025-06-26');
        $informe = (new CalculadorComisiones())->calcular(
            (new VendedorModel())->todos(), $ventas, (new ReglaModel())->porMinimo()
        );
        self::assertSame(5, $informe['cantidad']);
        self::assertSame(220000, $informe['monto']);
        self::assertSame([80000, 20000, 90000, 30000], array_column($informe['filas'], 'total'));
        self::assertSame([8000, 0, 9000, 0], array_column($informe['filas'], 'comision'));
        self::assertSame(17000, $informe['comision']);
    }

    public static function umbrales(): array
    {
        return [
            [0, 0], [49999, 0], [50000, 8], [59999, 8], [60000, 6],
            [79999, 6], [80000, 10], [99999, 10], [100000, 115], [120000, 115],
        ];
    }

    #[DataProvider('umbrales')]
    public function testMinimoAlcanzado(int $total, int $tasa): void
    {
        $reglas = (new ReglaModel())->orderBy('id')->findAll();
        $regla = (new CalculadorComisiones())->buscarRegla($total, $reglas);
        self::assertSame($tasa, $regla['porcentaje'] ?? 0);
    }

    public function testRedondeoSobreElAcumulado(): void
    {
        $informe = (new CalculadorComisiones())->calcular(
            [['id' => 1]],
            [['vendedor_id' => 1, 'monto_centavos' => 40005], ['vendedor_id' => 1, 'monto_centavos' => 40005]],
            [['minimo_centavos' => 80000, 'porcentaje' => 10]]
        );
        self::assertSame(8001, $informe['comision']);
    }

    public function testMismoDiaIncluyeAmbosLimites(): void
    {
        $ventas = (new VentaModel())->enPeriodo('2025-06-26', '2025-06-26');
        self::assertCount(1, $ventas);
        self::assertSame('Johny M', $ventas[0]['nombre']);
    }

    public function testVistaInicial(): void
    {
        $respuesta = $this->get('/');
        $respuesta->assertStatus(200);
        $respuesta->assertSee('$170,00');
        $respuesta->assertSee('$800,00 × 10 % = $80,00');
    }

    public function testVentasYReglas(): void
    {
        $this->get('/ventas')->assertSee('Movimientos (5)');
        $this->get('/reglas')->assertSee('115 %');
    }

    public function testPeriodoVacioConservaVendedores(): void
    {
        $respuesta = $this->get('/?desde=2025-07-01&hasta=2025-07-31');
        $respuesta->assertStatus(200);
        $respuesta->assertSee('No hay ventas');
        $respuesta->assertSee('Zoila Baca');
        $respuesta->assertSee('$0,00');
    }

    public static function fechasInvalidas(): array
    {
        return [
            ['desde=2025-06-26&hasta=2025-06-02'],
            ['desde=2025-02-29&hasta=2025-06-26'],
            ['hasta=2025-06-26'],
            ['desde=&hasta='],
            ['desde[]=2025-01-01&hasta=2025-02-01'],
            ['desde=2025-06-01&hasta=2025%0006-26'],
        ];
    }

    #[DataProvider('fechasInvalidas')]
    public function testRechazaFechasInvalidas(string $consulta): void
    {
        $this->get('/?' . $consulta)->assertStatus(422);
        $this->get('/exportar?' . $consulta)->assertStatus(422);
    }

    public function testCsvUsaElMismoFiltro(): void
    {
        $respuesta = $this->get('/exportar?desde=2025-06-02&hasta=2025-06-23');
        $respuesta->assertStatus(200);
        $respuesta->assertHeader('Content-Disposition', 'attachment; filename="comisiones-2025-06-02-2025-06-23.csv"');
        $csv = $respuesta->response()->getBody();
        self::assertStringContainsString('"Perico P";1;300,00;0;0,00', $csv);
        self::assertStringContainsString('"Aquiles C";1;900,00;10;90,00', $csv);
        self::assertCount(5, explode("\n", trim($csv)));
    }

    public function testCorregirElIntervaloQuitaElErrorAnterior(): void
    {
        $this->get('/?desde=2025-06-26&hasta=2025-06-02')->assertStatus(422);
        $reporte = $this->get('/?desde=2025-06-02&hasta=2025-06-26');
        $reporte->assertStatus(200);
        $reporte->assertDontSee('La fecha de inicio debe ser anterior');
        $reporte->assertSee('$170,00');
    }

    public function testElCambioDeFechaDescartaLaSegundaVentaDePerico(): void
    {
        $consulta = 'desde=2025-06-02&hasta=2025-06-23';
        $respuesta = $this->get('/?' . $consulta);
        $respuesta->assertStatus(200);
        $respuesta->assertSee('$1.400,00');
        $respuesta->assertSee('$90,00');
        $respuesta->assertSee('$300,00 × 0 % = $0,00');
        $respuesta->assertDontSee('$80,00');
        $this->get('/ventas?' . $consulta)->assertSee('Movimientos (3)');
    }

    public function testUnaVentaEnElMinimoDeQuinientosRecibeElOchoPorCiento(): void
    {
        $respuesta = $this->get('/?desde=2025-06-24&hasta=2025-06-24');
        $respuesta->assertStatus(200);
        $respuesta->assertSee('$500,00 × 8 % = $40,00');
    }

    public function testElIntervaloCompletoActivaLaReglaCuatro(): void
    {
        $respuesta = $this->get('/?desde=2025-05-21&hasta=2025-06-30');
        $respuesta->assertStatus(200);
        $respuesta->assertSee('$1.200,00 × 115 % = $1.380,00');
        $respuesta->assertSee('$1.640,00');
        $respuesta->assertSee('$3.800,00');
    }
}
