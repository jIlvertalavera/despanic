<?php

namespace Database\Seeders;

use App\Models\Actividad;
use App\Models\BaleComposition;
use App\Models\BaleDrying;
use App\Models\BalePackaging;
use App\Models\DestemmingClousure;
use App\Models\DestemmingDelivery;
use App\Models\DestemmingDrawer;
use App\Models\DestemmingPreparation;
use App\Models\DetailedDestemming;
use App\Models\DrawersEntry;
use App\Models\DryingClosure;
use App\Models\DryingReception;
use App\Models\Employee;
use App\Models\Event;
use App\Models\ExitDrying;
use App\Models\LotsDetail;
use App\Models\LotsReception;
use App\Models\OvenHorno;
use App\Models\Pilon;
use App\Models\PilonOrigin;
use App\Models\Temperature;
use App\Models\TobaccoClass;
use App\Models\VeinDestemming;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DespanicDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->command?->info('Sembrando trazabilidad completa de DESPANIC S.A. (20+ registros por tabla)...');

        $clases = collect([
            ['code' => 'SEC-C98', 'name' => 'Seco Criollo 98',         'type' => 'Seco',   'quality_status' => 'Primera',     'size' => 'Grande'],
            ['code' => 'VIS-C99', 'name' => 'Viso Corojo 99',          'type' => 'Viso',   'quality_status' => 'Primera',     'size' => 'Mediana'],
            ['code' => 'LIG-H20', 'name' => 'Ligero Habano 2000',      'type' => 'Ligero', 'quality_status' => 'Exportación', 'size' => 'Grande'],
            ['code' => 'VOL-JAL', 'name' => 'Volado Jalapa',           'type' => 'Volado', 'quality_status' => 'Segunda',     'size' => 'Mediana'],
            ['code' => 'CAP-HCL', 'name' => 'Capa Habano Claro',       'type' => 'Capa',   'quality_status' => 'Exportación', 'size' => 'Grande'],
            ['code' => 'BAN-CON', 'name' => 'Banda Condega',           'type' => 'Banda',  'quality_status' => 'Primera',     'size' => 'Mediana'],
            ['code' => 'SEC-JAL', 'name' => 'Seco Jalapa Fino',        'type' => 'Seco',   'quality_status' => 'Exportación', 'size' => 'Grande'],
            ['code' => 'VIS-EST', 'name' => 'Viso Estelí Oscuro',      'type' => 'Viso',   'quality_status' => 'Primera',     'size' => 'Grande'],
            ['code' => 'LIG-C99', 'name' => 'Ligero Corojo 99',        'type' => 'Ligero', 'quality_status' => 'Exportación', 'size' => 'Mediana'],
            ['code' => 'CAP-MAD', 'name' => 'Capa Habano Maduro',      'type' => 'Capa',   'quality_status' => 'Exportación', 'size' => 'Grande'],
            ['code' => 'BAN-OME', 'name' => 'Banda Ometepe',           'type' => 'Banda',  'quality_status' => 'Primera',     'size' => 'Mediana'],
            ['code' => 'VOL-EST', 'name' => 'Volado Estelí Claro',     'type' => 'Volado', 'quality_status' => 'Segunda',     'size' => 'Mediana'],
            ['code' => 'SEC-H20', 'name' => 'Seco Habano 2000',        'type' => 'Seco',   'quality_status' => 'Primera',     'size' => 'Grande'],
            ['code' => 'VIS-CON', 'name' => 'Viso Condega Selecto',    'type' => 'Viso',   'quality_status' => 'Exportación', 'size' => 'Mediana'],
            ['code' => 'LIG-C98', 'name' => 'Ligero Criollo 98',       'type' => 'Ligero', 'quality_status' => 'Primera',     'size' => 'Grande'],
            ['code' => 'CAP-C99', 'name' => 'Capa Corojo Rosado',      'type' => 'Capa',   'quality_status' => 'Exportación', 'size' => 'Grande'],
            ['code' => 'BAN-JAL', 'name' => 'Banda Jalapa Especial',   'type' => 'Banda',  'quality_status' => 'Primera',     'size' => 'Grande'],
            ['code' => 'VOL-CON', 'name' => 'Volado Condega Suave',    'type' => 'Volado', 'quality_status' => 'Segunda',     'size' => 'Mediana'],
            ['code' => 'SEC-EST', 'name' => 'Seco Estelí Tradicional', 'type' => 'Seco',   'quality_status' => 'Primera',     'size' => 'Mediana'],
            ['code' => 'VIS-JAL', 'name' => 'Viso Jalapa Colorado',    'type' => 'Viso',   'quality_status' => 'Exportación', 'size' => 'Grande'],
        ])->map(fn ($row) => TobaccoClass::updateOrCreate(['code' => $row['code']], $row));

        collect([
            ['employee_code' => 'EMP-001', 'full_name' => 'Carlos Antonio Mendoza Ruiz',       'job_position' => 'Supervisor de Recepción', 'state' => 'Activo'],
            ['employee_code' => 'EMP-002', 'full_name' => 'José Luis Blandón Zeledón',         'job_position' => 'Encargado de Pilones',    'state' => 'Activo'],
            ['employee_code' => 'EMP-003', 'full_name' => 'María José Castillo Herrera',       'job_position' => 'Operaria de Despalillo',  'state' => 'Activo'],
            ['employee_code' => 'EMP-004', 'full_name' => 'Karla Patricia Rugama López',       'job_position' => 'Operaria de Secadero',    'state' => 'Activo'],
            ['employee_code' => 'EMP-005', 'full_name' => 'Erick Fernando Herrera Valdivia',   'job_position' => 'Empacador de Pacas',      'state' => 'Activo'],
            ['employee_code' => 'EMP-006', 'full_name' => 'Rosa Amelia Gutiérrez Rivera',      'job_position' => 'Operaria de Despalillo',  'state' => 'Activo'],
            ['employee_code' => 'EMP-007', 'full_name' => 'Bayardo José Talavera Olivas',      'job_position' => 'Auxiliar de Recepción',   'state' => 'Activo'],
            ['employee_code' => 'EMP-008', 'full_name' => 'Marisol del Carmen Mairena Cruz',   'job_position' => 'Operaria de Despalillo',  'state' => 'Activo'],
            ['employee_code' => 'EMP-009', 'full_name' => 'Óscar Danilo Úbeda Castellón',      'job_position' => 'Operador de Hornos',      'state' => 'Activo'],
            ['employee_code' => 'EMP-010', 'full_name' => 'Yolanda Esperanza Arauz Gámez',     'job_position' => 'Clasificadora de Hoja',   'state' => 'Activo'],
            ['employee_code' => 'EMP-011', 'full_name' => 'Maynor Javier Espinoza Centeno',    'job_position' => 'Auxiliar de Pilones',     'state' => 'Activo'],
            ['employee_code' => 'EMP-012', 'full_name' => 'Scarleth Vanessa Pineda Morales',   'job_position' => 'Operaria de Despalillo',  'state' => 'Activo'],
            ['employee_code' => 'EMP-013', 'full_name' => 'Lester Ramón Toruño Briones',       'job_position' => 'Empacador de Pacas',      'state' => 'Activo'],
            ['employee_code' => 'EMP-014', 'full_name' => 'Fátima del Socorro Rayo Laguna',    'job_position' => 'Operaria de Secadero',    'state' => 'Activo'],
            ['employee_code' => 'EMP-015', 'full_name' => 'Wilmer Antonio Altamirano Siles',   'job_position' => 'Control de Bodega',       'state' => 'Activo'],
            ['employee_code' => 'EMP-016', 'full_name' => 'Heydi Carolina Benavides Moncada',  'job_position' => 'Operaria de Despalillo',  'state' => 'Activo'],
            ['employee_code' => 'EMP-017', 'full_name' => 'Denis Alberto Rodríguez Calderón',  'job_position' => 'Operador de Hornos',      'state' => 'Activo'],
            ['employee_code' => 'EMP-018', 'full_name' => 'Nubia Ester Lanuza González',       'job_position' => 'Clasificadora de Hoja',   'state' => 'Activo'],
            ['employee_code' => 'EMP-019', 'full_name' => 'Marvin Josué Peralta Picado',       'job_position' => 'Auxiliar de Pilones',     'state' => 'Activo'],
            ['employee_code' => 'EMP-020', 'full_name' => 'Aracely del Rosario Moreno Ochoa',  'job_position' => 'Control de Calidad',      'state' => 'Activo'],
        ])->each(fn ($row) => Employee::updateOrCreate(['employee_code' => $row['employee_code']], $row));

        $lotesBase = [
            ['producer' => 'Finca La Esperanza',          'origin' => 'Jalapa, Nueva Segovia',    'pounds' => 2450.50, 'remarks' => 'Lote seco y uniforme, humedad en rango óptimo (16%).'],
            ['producer' => 'Agrícola San Ramón',          'origin' => 'Estelí',                   'pounds' => 3180.00, 'remarks' => 'Tabaco Corojo 99 de primer corte sin daños mecánicos.'],
            ['producer' => 'Productora El Paraíso',       'origin' => 'Condega, Estelí',          'pounds' => 1920.75, 'remarks' => 'Ingreso en 38 bolsas selladas y pesadas en báscula 1.'],
            ['producer' => 'Hacienda Santa Rosa',         'origin' => 'Isla de Ometepe, Rivas',   'pounds' => 1640.00, 'remarks' => 'Hoja de textura fina seleccionada para capa.'],
            ['producer' => 'Finca Los Pinos',             'origin' => 'Estelí',                   'pounds' => 2890.25, 'remarks' => 'Ligero Habano 2000 de alta densidad foliar.'],
            ['producer' => 'Finca El Regadío Sur',        'origin' => 'El Regadío, Estelí',       'pounds' => 2310.00, 'remarks' => 'Hoja Criollo 98 con buena elasticidad y color parejo.'],
            ['producer' => 'Tabacalera Valle de Jalapa',  'origin' => 'Jalapa, Nueva Segovia',    'pounds' => 2740.50, 'remarks' => 'Seco fino en 44 bolsas etiquetadas, humedad medida al 15%.'],
            ['producer' => 'Finca San Antonio',           'origin' => 'Condega, Estelí',          'pounds' => 2150.00, 'remarks' => 'Viso de corte intermedio con aroma limpio y sin manchas.'],
            ['producer' => 'Cooperativa Las Mesas',       'origin' => 'Estelí',                   'pounds' => 2560.40, 'remarks' => 'Entrega puntual en 40 bolsas revisadas en recepción.'],
            ['producer' => 'Finca Monte Verde',           'origin' => 'Pueblo Nuevo, Estelí',     'pounds' => 1890.00, 'remarks' => 'Hoja Habano maduro seleccionada en campo para capa.'],
            ['producer' => 'Hacienda La Unión',           'origin' => 'Isla de Ometepe, Rivas',   'pounds' => 2045.80, 'remarks' => 'Banda Ometepe de vena delgada y buena combustión.'],
            ['producer' => 'Finca Santa Lucía',           'origin' => 'San Juan de Limay, Estelí','pounds' => 1780.00, 'remarks' => 'Volado claro limpio, sin presencia de humedad excesiva.'],
            ['producer' => 'Agrícola El Carmen',          'origin' => 'Jalapa, Nueva Segovia',    'pounds' => 2620.00, 'remarks' => 'Seco Habano 2000 ingresado en 42 bolsas verificadas.'],
            ['producer' => 'Productora Las Brisas',       'origin' => 'Condega, Estelí',          'pounds' => 2290.60, 'remarks' => 'Viso selecto de buena estructura y curado uniforme.'],
            ['producer' => 'Finca Miraflor Abajo',        'origin' => 'Estelí',                   'pounds' => 2975.00, 'remarks' => 'Ligero Criollo 98 de último corte con excelente cuerpo.'],
            ['producer' => 'Finca Buena Vista',           'origin' => 'Jalapa, Nueva Segovia',    'pounds' => 2180.40, 'remarks' => 'Capa Corojo rosado en 36 bolsas con color uniforme.'],
            ['producer' => 'Agrícola Santa Elena',        'origin' => 'El Regadío, Estelí',       'pounds' => 2495.00, 'remarks' => 'Banda de hoja amplia, sin roturas ni humedad alta.'],
            ['producer' => 'Finca San Francisco',         'origin' => 'Condega, Estelí',          'pounds' => 1840.50, 'remarks' => 'Volado suave bien curado, recibido en 32 bolsas.'],
            ['producer' => 'Productora El Rosario',       'origin' => 'Estelí',                   'pounds' => 2685.00, 'remarks' => 'Seco tradicional revisado y pesado en báscula principal.'],
            ['producer' => 'Hacienda Los Robles',         'origin' => 'Jalapa, Nueva Segovia',    'pounds' => 2540.20, 'remarks' => 'Viso colorado de alta calidad listo para fermentación.'],
        ];

        $hornos = ['Horno #01', 'Horno #02', 'Horno #03'];
        $horasInicio = ['06:30:00', '07:00:00', '07:30:00', '08:00:00'];
        $horasFin = ['18:30:00', '19:00:00', '20:30:00', '22:00:00'];
        $estadosPaca = ['Empacada', 'Lista para Despacho', 'En Bodega'];
        $porcentajesMerma = [16.0, 17.0, 15.0, 15.5, 16.5, 16.0, 15.2, 16.8, 15.8, 16.2, 15.4, 16.6, 15.5, 16.0, 15.8, 16.1, 15.6, 16.4, 15.3, 16.2];
        $horasCiclo = [36.0, 40.0, 34.0, 35.0, 38.0, 36.0, 34.0, 39.0, 36.0, 37.0, 35.0, 38.0, 36.0, 37.0, 35.0, 36.0, 38.0, 34.0, 37.0, 36.0];
        $tempsHorno = [112.5, 115.0, 110.8, 111.4, 114.2, 112.0, 110.5, 114.8, 113.0, 112.6, 111.2, 113.8, 112.4, 113.5, 111.8, 112.2, 114.0, 110.9, 113.2, 112.8];
        $bolsasPrep = [24, 30, 20, 22, 28, 25, 29, 23, 27, 21, 24, 19, 28, 25, 31, 24, 26, 21, 29, 27];
        $librasEntradaPrep = [980.00, 1200.00, 840.50, 890.00, 1140.00, 1020.00, 1180.00, 940.00, 1100.00, 860.00, 960.00, 790.00, 1120.00, 1010.00, 1240.00, 950.00, 1060.00, 820.00, 1150.00, 1080.00];
        $pesosNetosPaca = [102.00, 105.80, 100.00, 104.50, 103.20, 101.50, 106.40, 102.80, 104.00, 101.20, 103.60, 100.50, 105.20, 102.40, 104.80, 101.80, 103.40, 100.90, 105.00, 102.60];

        $drawerSeq = 1;
        $fechaBase = Carbon::create(2026, 9, 24);

        foreach ($lotesBase as $i => $item) {
            $fechaLote = $fechaBase->copy()->addDays($i * 3);
            $clase = $clases[$i];

            $lote = LotsReception::create([
                'producer'        => $item['producer'],
                'origin'          => $item['origin'],
                'date'            => $fechaLote->format('Y-m-d'),
                'pounds_received' => $item['pounds'],
                'remarks'         => $item['remarks'],
            ]);

            if ($i % 2 === 0) {
                $corte1 = round($item['pounds'] * 0.58, 2);
                $corte2 = round($item['pounds'] - $corte1, 2);

                LotsDetail::create([
                    'cut_number'        => 'Corte 1',
                    'pounds'            => $corte1,
                    'quality'           => $clase->quality_status,
                    'lots_reception_id' => $lote->id,
                ]);
                LotsDetail::create([
                    'cut_number'        => 'Corte 2',
                    'pounds'            => $corte2,
                    'quality'           => $clase->quality_status === 'Segunda' ? 'Segunda' : 'Primera',
                    'lots_reception_id' => $lote->id,
                ]);
            } else {
                LotsDetail::create([
                    'cut_number'        => $i % 3 === 0 ? 'Corte 3' : 'Corte 1',
                    'pounds'            => $item['pounds'],
                    'quality'           => $clase->quality_status,
                    'lots_reception_id' => $lote->id,
                ]);
            }

            $fechaArmado = $fechaLote->copy()->addDays(2);
            $codigoPilon = 'PIL-2026-' . str_pad($i + 1, 2, '0', STR_PAD_LEFT);
            $estadoPilon = $i < 15 ? 'Finalizado' : 'En Proceso';

            $pilon = Pilon::updateOrCreate(
                ['number' => $codigoPilon],
                [
                    'weight'        => $item['pounds'],
                    'assembly_date' => $fechaArmado->format('Y-m-d'),
                    'status'        => $estadoPilon,
                ]
            );

            PilonOrigin::create([
                'pounds_contributed' => $item['pounds'],
                'lots_reception_id'  => $lote->id,
                'pilon_id'           => $pilon->id,
            ]);

            $temp1 = round(111.5 + (($i * 3) % 12) * 0.6, 2);
            $temp2 = round(121.0 + (($i * 5) % 16) * 0.85, 2);
            $temp3 = round(113.0 + (($i * 4) % 14) * 0.55, 2);

            Temperature::create([
                'date_time'              => $fechaArmado->copy()->addDays(4)->format('Y-m-d') . ' 08:00:00',
                'temperature_fahrenheit' => $temp1,
                'pilon_id'               => $pilon->id,
            ]);
            Temperature::create([
                'date_time'              => $fechaArmado->copy()->addDays(8)->format('Y-m-d') . ' 10:30:00',
                'temperature_fahrenheit' => $temp2,
                'pilon_id'               => $pilon->id,
            ]);
            Temperature::create([
                'date_time'              => $fechaArmado->copy()->addDays(12)->format('Y-m-d') . ' 14:15:00',
                'temperature_fahrenheit' => $temp3,
                'pilon_id'               => $pilon->id,
            ]);

            Event::create([
                'type'         => $temp2 >= 130 ? 'Viraje por Temperatura' : 'Primer Viraje',
                'date'         => $fechaArmado->copy()->addDays(8)->format('Y-m-d'),
                'observations' => $temp2 >= 130
                    ? 'Aireación de núcleo y reacomodo de manos al alcanzar ' . number_format($temp2, 1) . ' °F.'
                    : 'Volteo completo con humectación ligera en bordes del pilón.',
                'pilon_id'     => $pilon->id,
            ]);

            if ($i < 15) {
                Event::create([
                    'type'         => 'Cierre de Fermentación',
                    'date'         => $fechaArmado->copy()->addDays(13)->format('Y-m-d'),
                    'observations' => 'Fermentación completada; aprobado para traslado a área de despalillo.',
                    'pilon_id'     => $pilon->id,
                ]);
            } elseif ($i % 2 === 1) {
                Event::create([
                    'type'         => 'Revisión de Humedad',
                    'date'         => $fechaArmado->copy()->addDays(11)->format('Y-m-d'),
                    'observations' => 'Humedad ambiental y de hoja estable dentro de parámetros de planta.',
                    'pilon_id'     => $pilon->id,
                ]);
            }

            $fechaPrep = $fechaArmado->copy()->addDays(14);
            $bolsas = $bolsasPrep[$i];
            $lbEntrada = $librasEntradaPrep[$i];

            $prep = DestemmingPreparation::create([
                'wet_date'     => $fechaPrep->format('Y-m-d'),
                'bag_quantity' => $bolsas,
                'pound_entry'  => $lbEntrada,
                'pilon_id'     => $pilon->id,
            ]);

            $fechaDespalillo = $fechaPrep->copy()->addDay();
            $lbVena = round($lbEntrada * 0.215, 2);
            $lbTripa = round($lbEntrada * 0.72, 2);
            $lbPicadura = round($lbEntrada - $lbVena - $lbTripa, 2);

            VeinDestemming::create([
                'amount_bags'     => max(6, (int) round($bolsas * 0.42)),
                'total_pounds'    => $lbVena,
                'date_weighing'   => $fechaDespalillo->format('Y-m-d'),
                'vein_destemming' => 'Vena ' . $clase->name . ' — Línea ' . (($i % 3) + 1),
                'pilon_id'        => $pilon->id,
            ]);

            $entrega = DestemmingDelivery::create([
                'delivery_date'             => $fechaDespalillo->format('Y-m-d'),
                'bags_delivered'            => $bolsas,
                'destemming_preparation_id' => $prep->id,
                'pilon_id'                  => $pilon->id,
            ]);

            DetailedDestemming::create([
                'detailed_week'          => 'Semana ' . $fechaDespalillo->weekOfYear,
                'days'                   => ($i % 2) + 1,
                'pounds_tripe'           => $lbTripa,
                'pounds_sting'           => $lbPicadura,
                'registration_date'      => $fechaDespalillo->format('Y-m-d'),
                'destemming_delivery_id' => $entrega->id,
                'tobacco_classes_id'     => $clase->id,
            ]);

            if ($i < 5) {
                $mitad1 = round($lbTripa / 2, 2);
                $mitad2 = round($lbTripa - $mitad1, 2);

                DestemmingDrawer::create([
                    'number'             => 'CAJ-' . str_pad($drawerSeq++, 3, '0', STR_PAD_LEFT),
                    'pounds_tripe'       => $mitad1,
                    'collection_date'    => $fechaDespalillo->format('Y-m-d'),
                    'pilon_id'           => $pilon->id,
                    'tobacco_classes_id' => $clase->id,
                ]);
                DestemmingDrawer::create([
                    'number'             => 'CAJ-' . str_pad($drawerSeq++, 3, '0', STR_PAD_LEFT),
                    'pounds_tripe'       => $mitad2,
                    'collection_date'    => $fechaDespalillo->format('Y-m-d'),
                    'pilon_id'           => $pilon->id,
                    'tobacco_classes_id' => $clase->id,
                ]);
            } else {
                DestemmingDrawer::create([
                    'number'             => 'CAJ-' . str_pad($drawerSeq++, 3, '0', STR_PAD_LEFT),
                    'pounds_tripe'       => $lbTripa,
                    'collection_date'    => $fechaDespalillo->format('Y-m-d'),
                    'pilon_id'           => $pilon->id,
                    'tobacco_classes_id' => $clase->id,
                ]);
            }

            $fechaCierreDesp = $fechaDespalillo->copy()->addDay();

            $cierreDesp = DestemmingClousure::create([
                'peso_gold'     => $lbTripa,
                'total_sting'   => $lbPicadura,
                'total_vein'    => $lbVena,
                'date_clousure' => $fechaCierreDesp->format('Y-m-d'),
                'pilon_id'      => $pilon->id,
            ]);

            $pesSoHumedo = round($lbTripa * 1.18, 2);
            $estadoSecado = $i < 16 ? 'Procesado' : 'En Horno';

            $recepSecado = DryingReception::create([
                'date_income'            => $fechaCierreDesp->format('Y-m-d'),
                'weigth_gold'            => $lbTripa,
                'weight_damp'            => $pesoHumedo,
                'status'                 => $estadoSecado,
                'destemming_clousure_id' => $cierreDesp->id,
            ]);

            $fechaCiclo = $fechaCierreDesp->copy()->addDay();
            $fechaRetiro = $fechaCierreDesp->copy()->addDays(2);
            $hornoNombre = $hornos[$i % count($hornos)];
            $horaIni = $horasInicio[$i % count($horasInicio)];
            $horaFin = $horasFin[$i % count($horasFin)];
            $horasProg = $horasCiclo[$i];
            $tempPromHorno = $tempsHorno[$i];
            $cantCajonesCarga = max(12, (int) round($pesoHumedo / 52));

            DrawersEntry::create([
                'number'              => 'ENT-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'weight_humedity'     => $pesoHumedo,
                'date_registration'   => $fechaCierreDesp->format('Y-m-d'),
                'control_oven'        => $hornoNombre,
                'date_cycle'          => $fechaCiclo->format('Y-m-d'),
                'start_time'          => $horaIni,
                'scheduled_hours'     => $horasProg,
                'average_temperature' => $tempPromHorno,
                'observations'        => 'Carga controlada de ' . $cantCajonesCarga . ' cajones de ' . $clase->name . '.',
                'tobacco_classes_id'  => $clase->id,
                'drying_reception_id' => $recepSecado->id,
            ]);

            OvenHorno::create([
                'start_time'          => $horaIni,
                'end_time'            => $horaFin,
                'scheduled_hours'     => $horasProg,
                'average_temperature' => $tempPromHorno,
                'observations'        => 'Ciclo estable en ' . $hornoNombre . ', humedad final de salida en rango (13-15%).',
                'drying_reception_id' => $recepSecado->id,
            ]);

            $mermaPct = $porcentajesMerma[$i];
            $pesoSecoSalida = round($pesoHumedo * (1 - ($mermaPct / 100)), 2);
            $perdidaHumedad = round($pesoHumedo - $pesoSecoSalida, 2);
            $pacasEstimadas = max(1, (int) floor($pesoSecoSalida / 100));
            $remanente = round($pesoSecoSalida - ($pacasEstimadas * 100), 2);

            ExitDrying::create([
                'weight_dry_exit'       => $pesoSecoSalida,
                'humedity_weight_entry' => $pesoHumedo,
                'quantity_bale'         => $pacasEstimadas,
                'remnat_weight'         => $remanente,
                'pickup_date'           => $fechaRetiro->format('Y-m-d'),
                'drying_reception_id'   => $recepSecado->id,
                'tobacco_classes_id'    => $clase->id,
            ]);

            DryingClosure::create([
                'extended_date'       => $fechaCiclo->format('Y-m-d'),
                'pickup_date'         => $fechaRetiro->format('Y-m-d'),
                'weight_gold'         => $lbTripa,
                'weight_damp'         => $pesoHumedo,
                'weight_dry'          => $pesoSecoSalida,
                'loss_humedity'       => $perdidaHumedad,
                'percentage_loss'     => $mermaPct,
                'bales_total'         => $pacasEstimadas,
                'weight_remnant'      => $remanente,
                'hours_total'         => $horasProg,
                'final_status'        => 'Cerrado',
                'date_cloused'        => $fechaRetiro->format('Y-m-d'),
                'drying_reception_id' => $recepSecado->id,
            ]);

            $fechaEmpaque = $fechaRetiro->copy()->addDay();
            $pesoPaca = $pesosNetosPaca[$i];
            $codigoBaleDrying = 'BD-2026-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT);
            $codigoPaca = 'PAC-2026-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT);

            $baleDrying = BaleDrying::updateOrCreate(
                ['bale_code' => $codigoBaleDrying],
                [
                    'net_weight'         => $pesoPaca,
                    'packaging_date'     => $fechaEmpaque->format('Y-m-d'),
                    'tobacco_classes_id' => $clase->id,
                ]
            );

            BaleComposition::create([
                'pounds_contributed'  => $pesoPaca,
                'remant'              => $remanente,
                'drying_reception_id' => $recepSecado->id,
                'bale_drying_id'      => $baleDrying->id,
            ]);

            BalePackaging::create([
                'bale_number'       => $codigoPaca,
                'packing_date'      => $fechaEmpaque->format('Y-m-d'),
                'class_name'        => $clase->name,
                'provenance'        => $item['origin'],
                'pylon_origin'      => $codigoPilon,
                'net_weight'        => $pesoPaca,
                'status_bale'       => $estadosPaca[$i % count($estadosPaca)],
                'registration_date' => $fechaEmpaque->format('Y-m-d'),
                'bale_drying_id'    => $baleDrying->id,
            ]);
        }

        collect([
            ['usuario_nombre' => 'Carlos Antonio Mendoza Ruiz',      'area' => '1. Recepción',  'descripcion' => 'Registró lote de 2,450.50 lb de Finca La Esperanza (Jalapa, Nueva Segovia).'],
            ['usuario_nombre' => 'Bayardo José Talavera Olivas',     'area' => '1. Recepción',  'descripcion' => 'Verificó ingreso de 3,180.00 lb de Agrícola San Ramón en báscula principal.'],
            ['usuario_nombre' => 'Carlos Antonio Mendoza Ruiz',      'area' => '1. Recepción',  'descripcion' => 'Registró 2,975.00 lb de Finca Miraflor Abajo para clasificación por corte.'],
            ['usuario_nombre' => 'Bayardo José Talavera Olivas',     'area' => '1. Recepción',  'descripcion' => 'Validó entrega de 2,540.20 lb procedentes de Hacienda Los Robles.'],
            ['usuario_nombre' => 'José Luis Blandón Zeledón',        'area' => '2. Pilones',    'descripcion' => 'Armó pilón PIL-2026-02 con 3,180.00 lb y registró control térmico diario.'],
            ['usuario_nombre' => 'Maynor Javier Espinoza Centeno',   'area' => '2. Pilones',    'descripcion' => 'Ejecutó viraje por temperatura en pilón PIL-2026-05 tras superar 130 °F.'],
            ['usuario_nombre' => 'José Luis Blandón Zeledón',        'area' => '2. Pilones',    'descripcion' => 'Cerró etapa de fermentación en pilón PIL-2026-15 para envío a despalillo.'],
            ['usuario_nombre' => 'Marvin Josué Peralta Picado',      'area' => '2. Pilones',    'descripcion' => 'Verificó humedad interna y lectura térmica estable en pilón PIL-2026-19.'],
            ['usuario_nombre' => 'María José Castillo Herrera',      'area' => '3. Despalillo', 'descripcion' => 'Registró entrega de 24 bolsas de preparación del pilón PIL-2026-01.'],
            ['usuario_nombre' => 'Rosa Amelia Gutiérrez Rivera',     'area' => '3. Despalillo', 'descripcion' => 'Completó pesaje de vena y detallado de Viso Corojo 99 en Línea 2.'],
            ['usuario_nombre' => 'Marisol del Carmen Mairena Cruz',  'area' => '3. Despalillo', 'descripcion' => 'Finalizó cierre de despalillo del pilón PIL-2026-09 con 792.00 lb de peso gold.'],
            ['usuario_nombre' => 'Heydi Carolina Benavides Moncada', 'area' => '3. Despalillo', 'descripcion' => 'Clasificó cajón CAJ-025 de Viso Jalapa Colorado listo para traslado a secadero.'],
            ['usuario_nombre' => 'Karla Patricia Rugama López',      'area' => '4. Secadero',   'descripcion' => 'Registró ingreso de cajones ENT-001 en Horno #01 para ciclo de 36 horas.'],
            ['usuario_nombre' => 'Óscar Danilo Úbeda Castellón',     'area' => '4. Secadero',   'descripcion' => 'Supervisó ciclo en Horno #02 con temperatura promedio estable de 115.0 °F.'],
            ['usuario_nombre' => 'Fátima del Socorro Rayo Laguna',   'area' => '4. Secadero',   'descripcion' => 'Cerró secado de recepción #12 con 16.6% de merma y humedad en rango óptimo.'],
            ['usuario_nombre' => 'Denis Alberto Rodríguez Calderón', 'area' => '4. Secadero',   'descripcion' => 'Completó retiro de secado ENT-020 en Horno #02 listo para empaque final.'],
            ['usuario_nombre' => 'Erick Fernando Herrera Valdivia',  'area' => '5. Pacas',      'descripcion' => 'Empacó y codificó paca PAC-2026-003 (100.00 lb) lista para despacho.'],
            ['usuario_nombre' => 'Lester Ramón Toruño Briones',      'area' => '5. Pacas',      'descripcion' => 'Registró composición de paca BD-2026-010 de Capa Habano Maduro.'],
            ['usuario_nombre' => 'Wilmer Antonio Altamirano Siles',  'area' => '5. Pacas',      'descripcion' => 'Confirmó ingreso a bodega de paca PAC-2026-018 procedente de PIL-2026-18.'],
            ['usuario_nombre' => 'Aracely del Rosario Moreno Ochoa', 'area' => '5. Pacas',      'descripcion' => 'Aprobó control de calidad final de la paca PAC-2026-020 en bodega.'],
        ])->each(fn ($row) => Actividad::create($row));

        $this->command?->info('✓ Las 22 tablas operativas y la bitácora de DESPANIC S.A. fueron sembradas con 20+ registros coherentes.');
    }
}
