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
use Illuminate\Database\Seeder;

class DespanicDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->command?->info('Sembrando trazabilidad completa de DESPANIC S.A. (22 tablas)...');

        // =====================================================
        // 1. CATÁLOGO: CLASES DE TABACO
        // =====================================================
        $clases = collect([
            ['code' => 'SEC-C98', 'name' => 'Seco Criollo 98',    'type' => 'Seco',   'quality_status' => 'Primera',     'size' => 'Grande'],
            ['code' => 'VIS-C99', 'name' => 'Viso Corojo 99',     'type' => 'Viso',   'quality_status' => 'Primera',     'size' => 'Mediana'],
            ['code' => 'LIG-H20', 'name' => 'Ligero Habano 2000', 'type' => 'Ligero', 'quality_status' => 'Exportación', 'size' => 'Grande'],
            ['code' => 'VOL-JAL', 'name' => 'Volado Jalapa',      'type' => 'Volado', 'quality_status' => 'Segunda',     'size' => 'Mediana'],
            ['code' => 'CAP-HCL', 'name' => 'Capa Habano Claro',  'type' => 'Capa',   'quality_status' => 'Exportación', 'size' => 'Grande'],
            ['code' => 'BAN-CON', 'name' => 'Banda Condega',      'type' => 'Banda',  'quality_status' => 'Primera',     'size' => 'Mediana'],
        ])->map(fn ($row) => TobaccoClass::updateOrCreate(['code' => $row['code']], $row));

        // =====================================================
        // 2. CATÁLOGO: EMPLEADOS
        // =====================================================
        collect([
            ['employee_code' => 'EMP-001', 'full_name' => 'Carlos Antonio Mendoza Ruiz',    'job_position' => 'Supervisor de Recepción', 'state' => 'Activo'],
            ['employee_code' => 'EMP-002', 'full_name' => 'José Luis Blandón Zeledón',      'job_position' => 'Encargado de Pilones',    'state' => 'Activo'],
            ['employee_code' => 'EMP-003', 'full_name' => 'María José Castillo Herrera',    'job_position' => 'Operaria de Despalillo',  'state' => 'Activo'],
            ['employee_code' => 'EMP-004', 'full_name' => 'Karla Patricia Rugama López',    'job_position' => 'Operaria de Secadero',    'state' => 'Activo'],
            ['employee_code' => 'EMP-005', 'full_name' => 'Erick Fernando Herrera Valdivia','job_position' => 'Empacador de Pacas',      'state' => 'Activo'],
            ['employee_code' => 'EMP-006', 'full_name' => 'Rosa Amelia Gutiérrez Rivera',   'job_position' => 'Operaria de Despalillo',  'state' => 'Activo'],
        ])->each(fn ($row) => Employee::updateOrCreate(['employee_code' => $row['employee_code']], $row));

        // =====================================================
        // 3. ÁREA 01: RECEPCIÓN DE LOTES Y DETALLES DE CORTE
        // =====================================================
        $lotes = collect([
            [
                'producer'        => 'Finca La Esperanza',
                'origin'          => 'Jalapa, Nueva Segovia',
                'date'            => '2026-11-10',
                'pounds_received' => 2450.50,
                'remarks'         => 'Lote seco y uniforme, humedad en rango óptimo (16%).',
            ],
            [
                'producer'        => 'Agrícola San Ramón',
                'origin'          => 'Estelí',
                'date'            => '2026-11-15',
                'pounds_received' => 3180.00,
                'remarks'         => 'Tabaco Corojo 99 de primer corte sin daños mecánicos.',
            ],
            [
                'producer'        => 'Productora El Paraíso',
                'origin'          => 'Condega, Estelí',
                'date'            => '2026-11-20',
                'pounds_received' => 1920.75,
                'remarks'         => 'Ingreso en 38 tercios sellados y pesados en báscula 1.',
            ],
            [
                'producer'        => 'Hacienda Santa Rosa',
                'origin'          => 'Isla de Ometepe, Rivas',
                'date'            => '2026-11-25',
                'pounds_received' => 1640.00,
                'remarks'         => 'Hoja de textura fina seleccionada para capa.',
            ],
            [
                'producer'        => 'Finca Los Pinos',
                'origin'          => 'Estelí',
                'date'            => '2026-12-01',
                'pounds_received' => 2890.25,
                'remarks'         => 'Ligero Habano 2000 de alta densidad foliar.',
            ],
        ])->map(fn ($row) => LotsReception::create($row));

        collect([
            ['cut_number' => 'Corte 1', 'pounds' => 1350.50, 'quality' => 'Primera',     'lots_reception_id' => $lotes[0]->id],
            ['cut_number' => 'Corte 2', 'pounds' => 1100.00, 'quality' => 'Segunda',     'lots_reception_id' => $lotes[0]->id],
            ['cut_number' => 'Corte 1', 'pounds' => 1980.00, 'quality' => 'Primera',     'lots_reception_id' => $lotes[1]->id],
            ['cut_number' => 'Corte 3', 'pounds' => 1200.00, 'quality' => 'Exportación', 'lots_reception_id' => $lotes[1]->id],
            ['cut_number' => 'Corte 2', 'pounds' => 1920.75, 'quality' => 'Primera',     'lots_reception_id' => $lotes[2]->id],
            ['cut_number' => 'Corte 1', 'pounds' => 1640.00, 'quality' => 'Exportación', 'lots_reception_id' => $lotes[3]->id],
            ['cut_number' => 'Corte 3', 'pounds' => 2890.25, 'quality' => 'Primera',     'lots_reception_id' => $lotes[4]->id],
        ])->each(fn ($row) => LotsDetail::create($row));

        // =====================================================
        // 4. ÁREA 02: PILONES, ORÍGENES, TEMPERATURAS Y EVENTOS
        // =====================================================
        $pilones = collect([
            ['number' => 'PIL-2026-01', 'weight' => 2450.50, 'assembly_date' => '2026-11-12', 'status' => 'En Proceso'],
            ['number' => 'PIL-2026-02', 'weight' => 3180.00, 'assembly_date' => '2026-11-17', 'status' => 'En Proceso'],
            ['number' => 'PIL-2026-03', 'weight' => 1920.75, 'assembly_date' => '2026-11-22', 'status' => 'Finalizado'],
            ['number' => 'PIL-2026-04', 'weight' => 1640.00, 'assembly_date' => '2026-11-27', 'status' => 'En Proceso'],
            ['number' => 'PIL-2026-05', 'weight' => 2890.25, 'assembly_date' => '2026-12-02', 'status' => 'En Proceso'],
        ])->map(fn ($row) => Pilon::updateOrCreate(['number' => $row['number']], $row));

        collect([
            ['pounds_contributed' => 2450.50, 'lots_reception_id' => $lotes[0]->id, 'pilon_id' => $pilones[0]->id],
            ['pounds_contributed' => 3180.00, 'lots_reception_id' => $lotes[1]->id, 'pilon_id' => $pilones[1]->id],
            ['pounds_contributed' => 1920.75, 'lots_reception_id' => $lotes[2]->id, 'pilon_id' => $pilones[2]->id],
            ['pounds_contributed' => 1640.00, 'lots_reception_id' => $lotes[3]->id, 'pilon_id' => $pilones[3]->id],
            ['pounds_contributed' => 2890.25, 'lots_reception_id' => $lotes[4]->id, 'pilon_id' => $pilones[4]->id],
        ])->each(fn ($row) => PilonOrigin::create($row));

        collect([
            ['date_time' => '2026-12-01 08:00:00', 'temperature_fahrenheit' => 118.40, 'pilon_id' => $pilones[0]->id],
            ['date_time' => '2026-12-05 08:00:00', 'temperature_fahrenheit' => 124.80, 'pilon_id' => $pilones[0]->id],
            ['date_time' => '2026-12-04 09:30:00', 'temperature_fahrenheit' => 133.50, 'pilon_id' => $pilones[1]->id],
            ['date_time' => '2026-12-03 14:00:00', 'temperature_fahrenheit' => 109.20, 'pilon_id' => $pilones[2]->id],
            ['date_time' => '2026-12-05 15:15:00', 'temperature_fahrenheit' => 116.00, 'pilon_id' => $pilones[3]->id],
            ['date_time' => '2026-12-06 08:30:00', 'temperature_fahrenheit' => 121.60, 'pilon_id' => $pilones[4]->id],
        ])->each(fn ($row) => Temperature::create($row));

        collect([
            ['type' => 'Primer Viraje',          'date' => '2026-11-22', 'observations' => 'Volteo completo y humectación ligera en bordes.',          'pilon_id' => $pilones[0]->id],
            ['type' => 'Viraje por Temperatura', 'date' => '2026-12-04', 'observations' => 'Aireación de núcleo al superar 132 °F.',                   'pilon_id' => $pilones[1]->id],
            ['type' => 'Cierre de Fermentación', 'date' => '2026-12-03', 'observations' => 'Aprobado por control de calidad para traslado a despalillo.','pilon_id' => $pilones[2]->id],
            ['type' => 'Revisión de Humedad',    'date' => '2026-12-05', 'observations' => 'Humedad ambiental y de hoja dentro de rango estándar.',    'pilon_id' => $pilones[3]->id],
        ])->each(fn ($row) => Event::create($row));

        // =====================================================
        // 5. ÁREA 03: DESPALILLO
        // =====================================================
        $preparaciones = collect([
            ['wet_date' => '2026-11-26', 'bag_quantity' => 24, 'pound_entry' => 980.00,  'pilon_id' => $pilones[0]->id],
            ['wet_date' => '2026-11-29', 'bag_quantity' => 30, 'pound_entry' => 1200.00, 'pilon_id' => $pilones[1]->id],
            ['wet_date' => '2026-12-02', 'bag_quantity' => 20, 'pound_entry' => 840.50,  'pilon_id' => $pilones[2]->id],
        ])->map(fn ($row) => DestemmingPreparation::create($row));

        collect([
            ['amount_bags' => 10, 'total_pounds' => 210.50, 'date_weighing' => '2026-11-27', 'vein_destemming' => 'Vena limpia Seco Criollo 98 — Turno mañana', 'pilon_id' => $pilones[0]->id],
            ['amount_bags' => 13, 'total_pounds' => 268.00, 'date_weighing' => '2026-11-30', 'vein_destemming' => 'Vena Viso Corojo 99 — Línea 2',              'pilon_id' => $pilones[1]->id],
            ['amount_bags' => 9,  'total_pounds' => 182.40, 'date_weighing' => '2026-12-03', 'vein_destemming' => 'Vena gruesa Ligero Habano 2000',             'pilon_id' => $pilones[2]->id],
        ])->each(fn ($row) => VeinDestemming::create($row));

        $entregas = collect([
            ['delivery_date' => '2026-11-27', 'bags_delivered' => 24, 'destemming_preparation_id' => $preparaciones[0]->id, 'pilon_id' => $pilones[0]->id],
            ['delivery_date' => '2026-11-30', 'bags_delivered' => 30, 'destemming_preparation_id' => $preparaciones[1]->id, 'pilon_id' => $pilones[1]->id],
            ['delivery_date' => '2026-12-03', 'bags_delivered' => 20, 'destemming_preparation_id' => $preparaciones[2]->id, 'pilon_id' => $pilones[2]->id],
        ])->map(fn ($row) => DestemmingDelivery::create($row));

        collect([
            ['detailed_week' => 'Semana 48', 'days' => 2, 'pounds_tripe' => 710.00, 'pounds_sting' => 59.50, 'registration_date' => '2026-11-27', 'destemming_delivery_id' => $entregas[0]->id, 'tobacco_classes_id' => $clases[0]->id],
            ['detailed_week' => 'Semana 49', 'days' => 2, 'pounds_tripe' => 860.00, 'pounds_sting' => 72.00, 'registration_date' => '2026-11-30', 'destemming_delivery_id' => $entregas[1]->id, 'tobacco_classes_id' => $clases[1]->id],
            ['detailed_week' => 'Semana 49', 'days' => 1, 'pounds_tripe' => 610.10, 'pounds_sting' => 48.00, 'registration_date' => '2026-12-03', 'destemming_delivery_id' => $entregas[2]->id, 'tobacco_classes_id' => $clases[2]->id],
        ])->each(fn ($row) => DetailedDestemming::create($row));

        collect([
            ['number' => 'CAJ-001', 'pounds_tripe' => 355.00, 'collection_date' => '2026-11-27', 'pilon_id' => $pilones[0]->id, 'tobacco_classes_id' => $clases[0]->id],
            ['number' => 'CAJ-002', 'pounds_tripe' => 355.00, 'collection_date' => '2026-11-27', 'pilon_id' => $pilones[0]->id, 'tobacco_classes_id' => $clases[0]->id],
            ['number' => 'CAJ-003', 'pounds_tripe' => 430.00, 'collection_date' => '2026-11-30', 'pilon_id' => $pilones[1]->id, 'tobacco_classes_id' => $clases[1]->id],
            ['number' => 'CAJ-004', 'pounds_tripe' => 430.00, 'collection_date' => '2026-11-30', 'pilon_id' => $pilones[1]->id, 'tobacco_classes_id' => $clases[1]->id],
            ['number' => 'CAJ-005', 'pounds_tripe' => 610.10, 'collection_date' => '2026-12-03', 'pilon_id' => $pilones[2]->id, 'tobacco_classes_id' => $clases[2]->id],
        ])->each(fn ($row) => DestemmingDrawer::create($row));

        $cierresDespalillo = collect([
            ['peso_gold' => 710.00, 'total_sting' => 59.50, 'total_vein' => 210.50, 'date_clousure' => '2026-11-28', 'pilon_id' => $pilones[0]->id],
            ['peso_gold' => 860.00, 'total_sting' => 72.00, 'total_vein' => 268.00, 'date_clousure' => '2026-12-01', 'pilon_id' => $pilones[1]->id],
            ['peso_gold' => 610.10, 'total_sting' => 48.00, 'total_vein' => 182.40, 'date_clousure' => '2026-12-04', 'pilon_id' => $pilones[2]->id],
        ])->map(fn ($row) => DestemmingClousure::create($row));

        // =====================================================
        // 6. ÁREA 04: SECADERO Y HORNOS
        // =====================================================
        $recepcionesSecado = collect([
            ['date_income' => '2026-11-28', 'weigth_gold' => 710.00, 'weight_damp' => 850.00,  'status' => 'Procesado', 'destemming_clousure_id' => $cierresDespalillo[0]->id],
            ['date_income' => '2026-12-01', 'weigth_gold' => 860.00, 'weight_damp' => 1020.00, 'status' => 'Procesado', 'destemming_clousure_id' => $cierresDespalillo[1]->id],
            ['date_income' => '2026-12-04', 'weigth_gold' => 610.10, 'weight_damp' => 680.50,  'status' => 'En Horno',  'destemming_clousure_id' => $cierresDespalillo[2]->id],
        ])->map(fn ($row) => DryingReception::create($row));

        collect([
            [
                'number'              => 'ENT-001',
                'weight_humedity'     => 850.00,
                'date_registration'   => '2026-11-28',
                'control_oven'        => 'Horno #01',
                'date_cycle'          => '2026-11-29',
                'start_time'          => '07:00:00',
                'scheduled_hours'     => 36.00,
                'average_temperature' => 112.50,
                'observations'        => 'Carga completa de 16 cajones Seco Criollo 98.',
                'tobacco_classes_id'  => $clases[0]->id,
                'drying_reception_id' => $recepcionesSecado[0]->id,
            ],
            [
                'number'              => 'ENT-002',
                'weight_humedity'     => 1020.00,
                'date_registration'   => '2026-12-01',
                'control_oven'        => 'Horno #02',
                'date_cycle'          => '2026-12-02',
                'start_time'          => '06:30:00',
                'scheduled_hours'     => 40.00,
                'average_temperature' => 115.00,
                'observations'        => 'Carga de 20 cajones Viso Corojo 99.',
                'tobacco_classes_id'  => $clases[1]->id,
                'drying_reception_id' => $recepcionesSecado[1]->id,
            ],
            [
                'number'              => 'ENT-003',
                'weight_humedity'     => 680.50,
                'date_registration'   => '2026-12-04',
                'control_oven'        => 'Horno #01',
                'date_cycle'          => '2026-12-05',
                'start_time'          => '08:00:00',
                'scheduled_hours'     => 34.00,
                'average_temperature' => 110.80,
                'observations'        => 'Secado controlado para Ligero Habano 2000.',
                'tobacco_classes_id'  => $clases[2]->id,
                'drying_reception_id' => $recepcionesSecado[2]->id,
            ],
        ])->each(fn ($row) => DrawersEntry::create($row));

        collect([
            [
                'start_time'          => '07:00:00',
                'end_time'            => '19:00:00',
                'scheduled_hours'     => 36.00,
                'average_temperature' => 112.50,
                'observations'        => 'Ciclo estable en Horno #01, humedad final 13.6%.',
                'drying_reception_id' => $recepcionesSecado[0]->id,
            ],
            [
                'start_time'          => '06:30:00',
                'end_time'            => '22:30:00',
                'scheduled_hours'     => 40.00,
                'average_temperature' => 115.00,
                'observations'        => 'Ciclo completado en Horno #02 sin variaciones bruscas.',
                'drying_reception_id' => $recepcionesSecado[1]->id,
            ],
            [
                'start_time'          => '08:00:00',
                'end_time'            => '18:00:00',
                'scheduled_hours'     => 34.00,
                'average_temperature' => 110.80,
                'observations'        => 'Ciclo suave completado en Horno #01.',
                'drying_reception_id' => $recepcionesSecado[2]->id,
            ],
        ])->each(fn ($row) => OvenHorno::create($row));

        collect([
            [
                'weight_dry_exit'       => 714.00,
                'humedity_weight_entry' => 850.00,
                'quantity_bale'         => 7,
                'remnat_weight'         => 14.00,
                'pickup_date'           => '2026-11-30',
                'drying_reception_id'   => $recepcionesSecado[0]->id,
                'tobacco_classes_id'    => $clases[0]->id,
            ],
            [
                'weight_dry_exit'       => 846.60,
                'humedity_weight_entry' => 1020.00,
                'quantity_bale'         => 8,
                'remnat_weight'         => 46.60,
                'pickup_date'           => '2026-12-03',
                'drying_reception_id'   => $recepcionesSecado[1]->id,
                'tobacco_classes_id'    => $clases[1]->id,
            ],
            [
                'weight_dry_exit'       => 578.40,
                'humedity_weight_entry' => 680.50,
                'quantity_bale'         => 5,
                'remnat_weight'         => 78.40,
                'pickup_date'           => '2026-12-06',
                'drying_reception_id'   => $recepcionesSecado[2]->id,
                'tobacco_classes_id'    => $clases[2]->id,
            ],
        ])->each(fn ($row) => ExitDrying::create($row));

        collect([
            [
                'extended_date'       => '2026-11-29',
                'pickup_date'         => '2026-11-30',
                'weight_gold'         => 710.00,
                'weight_damp'         => 850.00,
                'weight_dry'          => 714.00,
                'loss_humedity'       => 136.00,
                'percentage_loss'     => 16.00,
                'bales_total'         => 7,
                'weight_remnant'      => 14.00,
                'hours_total'         => 36.00,
                'final_status'        => 'Cerrado',
                'date_cloused'        => '2026-11-30',
                'drying_reception_id' => $recepcionesSecado[0]->id,
            ],
            [
                'extended_date'       => '2026-12-02',
                'pickup_date'         => '2026-12-03',
                'weight_gold'         => 860.00,
                'weight_damp'         => 1020.00,
                'weight_dry'          => 846.60,
                'loss_humedity'       => 173.40,
                'percentage_loss'     => 17.00,
                'bales_total'         => 8,
                'weight_remnant'      => 46.60,
                'hours_total'         => 40.00,
                'final_status'        => 'Cerrado',
                'date_cloused'        => '2026-12-03',
                'drying_reception_id' => $recepcionesSecado[1]->id,
            ],
            [
                'extended_date'       => '2026-12-05',
                'pickup_date'         => '2026-12-06',
                'weight_gold'         => 610.10,
                'weight_damp'         => 680.50,
                'weight_dry'          => 578.40,
                'loss_humedity'       => 102.10,
                'percentage_loss'     => 15.00,
                'bales_total'         => 5,
                'weight_remnant'      => 78.40,
                'hours_total'         => 34.00,
                'final_status'        => 'Cerrado',
                'date_cloused'        => '2026-12-06',
                'drying_reception_id' => $recepcionesSecado[2]->id,
            ],
        ])->each(fn ($row) => DryingClosure::create($row));

        // =====================================================
        // 7. ÁREA 05: EMPAQUE Y PACAS
        // =====================================================
        $baleDryings = collect([
            ['bale_code' => 'BD-2026-001', 'net_weight' => 102.00, 'packaging_date' => '2026-12-01', 'tobacco_classes_id' => $clases[0]->id],
            ['bale_code' => 'BD-2026-002', 'net_weight' => 105.80, 'packaging_date' => '2026-12-04', 'tobacco_classes_id' => $clases[1]->id],
            ['bale_code' => 'BD-2026-003', 'net_weight' => 100.00, 'packaging_date' => '2026-12-06', 'tobacco_classes_id' => $clases[2]->id],
            ['bale_code' => 'BD-2026-004', 'net_weight' => 104.50, 'packaging_date' => '2026-12-07', 'tobacco_classes_id' => $clases[0]->id],
        ])->map(fn ($row) => BaleDrying::updateOrCreate(['bale_code' => $row['bale_code']], $row));

        collect([
            ['pounds_contributed' => 102.00, 'remant' => 14.00, 'drying_reception_id' => $recepcionesSecado[0]->id, 'bale_drying_id' => $baleDryings[0]->id],
            ['pounds_contributed' => 105.80, 'remant' => 46.60, 'drying_reception_id' => $recepcionesSecado[1]->id, 'bale_drying_id' => $baleDryings[1]->id],
            ['pounds_contributed' => 100.00, 'remant' => 78.40, 'drying_reception_id' => $recepcionesSecado[2]->id, 'bale_drying_id' => $baleDryings[2]->id],
            ['pounds_contributed' => 104.50, 'remant' => 9.50,  'drying_reception_id' => $recepcionesSecado[0]->id, 'bale_drying_id' => $baleDryings[3]->id],
        ])->each(fn ($row) => BaleComposition::create($row));

        collect([
            [
                'bale_number'       => 'PAC-2026-001',
                'packing_date'      => '2026-12-01',
                'class_name'        => 'Seco Criollo 98',
                'provenance'        => 'Jalapa, Nueva Segovia',
                'pylon_origin'      => 'PIL-2026-01',
                'net_weight'        => 102.00,
                'status_bale'       => 'Empacada',
                'registration_date' => '2026-12-01',
                'bale_drying_id'    => $baleDryings[0]->id,
            ],
            [
                'bale_number'       => 'PAC-2026-002',
                'packing_date'      => '2026-12-04',
                'class_name'        => 'Viso Corojo 99',
                'provenance'        => 'Estelí',
                'pylon_origin'      => 'PIL-2026-02',
                'net_weight'        => 105.80,
                'status_bale'       => 'Empacada',
                'registration_date' => '2026-12-04',
                'bale_drying_id'    => $baleDryings[1]->id,
            ],
            [
                'bale_number'       => 'PAC-2026-003',
                'packing_date'      => '2026-12-06',
                'class_name'        => 'Ligero Habano 2000',
                'provenance'        => 'Condega, Estelí',
                'pylon_origin'      => 'PIL-2026-03',
                'net_weight'        => 100.00,
                'status_bale'       => 'Lista para Despacho',
                'registration_date' => '2026-12-06',
                'bale_drying_id'    => $baleDryings[2]->id,
            ],
            [
                'bale_number'       => 'PAC-2026-004',
                'packing_date'      => '2026-12-07',
                'class_name'        => 'Seco Criollo 98',
                'provenance'        => 'Jalapa, Nueva Segovia',
                'pylon_origin'      => 'PIL-2026-01',
                'net_weight'        => 104.50,
                'status_bale'       => 'En Bodega',
                'registration_date' => '2026-12-07',
                'bale_drying_id'    => $baleDryings[3]->id,
            ],
        ])->each(fn ($row) => BalePackaging::create($row));

        // =====================================================
        // 8. BITÁCORA DE ACTIVIDADES
        // =====================================================
        collect([
            ['usuario_nombre' => 'Encargado de Recepción',  'area' => '1. Recepción',  'descripcion' => 'Registró lote de 2,450.50 lbs de Finca La Esperanza (Jalapa).'],
            ['usuario_nombre' => 'Encargado de Pilones',    'area' => '2. Pilones',    'descripcion' => 'Armó pilón PIL-2026-02 y registró lectura térmica de 133.50 °F.'],
            ['usuario_nombre' => 'Encargado de Despalillo', 'area' => '3. Despalillo', 'descripcion' => 'Completó cierre de despalillo con 710.00 lbs de peso gold y 210.50 lbs de vena.'],
            ['usuario_nombre' => 'Encargado de Secadero',   'area' => '4. Secadero',   'descripcion' => 'Finalizó ciclo en Horno #01 con 714.00 lbs secas (16.0% de merma).'],
            ['usuario_nombre' => 'Encargado de Pacas',      'area' => '5. Pacas',      'descripcion' => 'Empacó y codificó paca PAC-2026-003 (100.00 lbs) lista para despacho.'],
        ])->each(fn ($row) => Actividad::create($row));

        $this->command?->info('✓ Las 22 tablas operativas y la bitácora de DESPANIC S.A. fueron sembradas correctamente.');
    }
}
