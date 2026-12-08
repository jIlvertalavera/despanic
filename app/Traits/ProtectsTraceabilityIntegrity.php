<?php

namespace App\Traits;

use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

trait ProtectsTraceabilityIntegrity
{
    /**
     * Verifica si un registro tiene dependencias en otras tablas antes de permitir su eliminación.
     *
     * @param  int|string  $recordId
     * @param  array<string, array{column: string, label: string}>  $dependencies
     */
    protected function blockIfHasDependencies(int|string $recordId, array $dependencies): ?string
    {
        $found = [];

        foreach ($dependencies as $table => $config) {
            $column = $config['column'];
            $label  = $config['label'];

            if (Schema::hasTable($table) && Schema::hasColumn($table, $column)) {
                $count = DB::table($table)->where($column, $recordId)->count();
                if ($count > 0) {
                    $found[] = "{$count} {$label}";
                }
            }
        }

        if (empty($found)) {
            return null;
        }

        return 'No se puede eliminar este registro porque mantiene trazabilidad activa con: ' . implode(', ', $found) . '.';
    }

    /**
     * Ejecuta la eliminación de forma segura capturando cualquier restricción de integridad referencial.
     */
    protected function safeDelete(callable $deleteCallback, string $redirectRoute, string $successMessage = 'Registro eliminado correctamente.'): RedirectResponse
    {
        try {
            $deleteCallback();

            return redirect()->route($redirectRoute)->with('success', $successMessage);
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'No se puede eliminar este registro porque está vinculado a otros procesos de trazabilidad.');
            }

            return back()->with('error', 'Ocurrió un error al intentar eliminar el registro. Intenta nuevamente.');
        }
    }
}
