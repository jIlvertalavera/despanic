<x-app-layout>
    @php
        $listaEmpleados = $employees ?? $employeeList ?? $records ?? collect();
        $coleccion      = method_exists($listaEmpleados, 'getCollection') ? $listaEmpleados->getCollection() : $listaEmpleados;
        $totalRegistros = method_exists($listaEmpleados, 'total') ? $listaEmpleados->total() : $coleccion->count();

        $esInactivo = fn ($item) => in_array(
            mb_strtolower(trim((string) ($item->state ?? ''))),
            ['inactivo', 'baja', 'suspendido', 'cerrado'],
            true
        );

        $empleadosActivos   = $coleccion->reject($esInactivo)->count();
        $empleadosInactivos = $coleccion->filter($esInactivo)->count();
        $puestosUnicos      = $coleccion->pluck('job_position')->filter(fn ($v) => filled(trim((string) $v)))->unique()->count();
    @endphp

    <div class="py-7 px-4 sm:px-8 max-w-[1440px] mx-auto space-y-6">

        {{-- Encabezado --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-blue-600">
                    <span>Administración</span>
                    <span class="text-slate-300">•</span>
                    <span class="text-slate-500">Personal y RR. HH.</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 mt-1">
                    Gestión de Empleados
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Control de códigos, puestos de trabajo y estado operativo del personal en planta.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if (Route::has('employees.menu'))
                    <a href="{{ route('employees.menu') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Menú Área</span>
                    </a>
                @endif

                @if (Route::has('reports.employees.pdf'))
                    <a href="{{ route('reports.employees.pdf') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>PDF</span>
                    </a>
                @endif

                @if (Route::has('reports.employees.excel'))
                    <a href="{{ route('reports.employees.excel') }}" class="dp-btn dp-btn-secondary">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Excel</span>
                    </a>
                @endif

                <a href="{{ route('employees.create') }}" class="dp-btn dp-btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Nuevo Empleado</span>
                </a>
            </div>
        </div>

        {{-- Grid de KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Empleados Totales</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $totalRegistros }}</p>
                        <p class="text-xs text-slate-500 mt-1">Registrados en nómina</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Puestos en Vista</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $puestosUnicos }}</p>
                        <p class="text-xs text-slate-500 mt-1">Cargos distintos en página</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Activos</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $empleadosActivos }}</p>
                        <p class="text-xs text-emerald-600 font-semibold mt-1">Operando actualmente</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="dp-kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Inactivos</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5 dp-tabular">{{ $empleadosInactivos }}</p>
                        <p class="text-xs text-slate-500 mt-1">Sin actividad vigente</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabla principal --}}
        <div class="dp-card overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200/80 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="relative flex-1 max-w-sm">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text"
                           id="dp-search-employees"
                           placeholder="Buscar por código, nombre, puesto o estado..."
                           style="padding-left: 2.4rem;"
                           class="dp-input py-2 text-xs">
                </div>

                <div class="flex items-center gap-1.5 bg-slate-200/70 p-1 rounded-xl self-start sm:self-auto">
                    <button type="button" data-filter-status="all"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-bold bg-white text-slate-900 shadow-xs transition">
                        Todos
                    </button>
                    <button type="button" data-filter-status="activo"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                        Activos
                    </button>
                    <button type="button" data-filter-status="inactivo"
                            class="dp-status-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                        Inactivos
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="dp-table" id="dp-employees-table">
                    <thead>
                        <tr>
                            <th class="text-left">Empleado</th>
                            <th class="text-left">Nombre Completo</th>
                            <th class="text-left">Puesto de Trabajo</th>
                            <th class="text-center">Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listaEmpleados as $employee)
                            @php
                                $codigoEmp = $employee->employee_code ?: ('EMP-' . str_pad((string) $employee->id, 3, '0', STR_PAD_LEFT));
                                $inactivo  = $esInactivo($employee);
                                $estadoTxt = $employee->state ?? 'Activo';
                            @endphp
                            <tr data-status="{{ $inactivo ? 'inactivo' : 'activo' }}"
                                data-search="{{ strtolower('empleado #' . $employee->id . ' ' . $codigoEmp . ' ' . ($employee->full_name ?? '') . ' ' . ($employee->job_position ?? '') . ' ' . $estadoTxt) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs font-bold dp-mono flex-shrink-0">
                                            {{ str_pad((string) $employee->id, 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('employees.show', $employee) }}"
                                               class="dp-mono font-bold text-slate-900 hover:text-blue-600 transition">
                                                {{ $codigoEmp }}
                                            </a>
                                            <p class="dp-mono text-[11px] text-slate-400">ID #{{ str_pad((string) $employee->id, 3, '0', STR_PAD_LEFT) }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap text-sm font-semibold text-slate-800">
                                    {{ $employee->full_name }}
                                </td>

                                <td class="whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold">
                                        {{ $employee->job_position ?: '—' }}
                                    </span>
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <span class="dp-badge {{ $inactivo ? 'dp-badge-neutral' : 'dp-badge-success' }}">
                                        <span class="dp-badge-dot"></span>
                                        {{ $estadoTxt }}
                                    </span>
                                </td>

                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('employees.show', $employee) }}"
                                           title="Ver ficha del empleado"
                                           class="dp-btn-icon text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('employees.edit', $employee) }}"
                                           title="Editar empleado"
                                           class="dp-btn-icon text-slate-600 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-300">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('employees.destroy', $employee) }}"
                                              method="POST"
                                              class="inline dp-delete-form"
                                              id="form-delete-{{ $employee->id }}"
                                              data-item-label="al empleado {{ $employee->full_name ?? $codigoEmp }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmarEliminacion({{ $employee->id }})"
                                                    title="Eliminar empleado"
                                                    class="dp-btn-icon text-slate-600 hover:text-red-600 hover:bg-red-50 hover:border-red-200">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center">
                                    <p class="text-sm font-semibold text-slate-700">No hay empleados registrados todavía</p>
                                    <p class="text-xs text-slate-400 mt-1">Comienza registrando el primer empleado en el sistema.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($listaEmpleados, 'links') && $listaEmpleados->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $listaEmpleados->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('dp-search-employees');
            const pills = document.querySelectorAll('.dp-status-pill');
            const rows = document.querySelectorAll('#dp-employees-table tbody tr[data-status]');
            let currentStatus = 'all';

            const applyFilter = () => {
                const term = (searchInput?.value || '').trim().toLowerCase();
                rows.forEach((row) => {
                    const matchStatus = currentStatus === 'all' || row.dataset.status === currentStatus;
                    const matchSearch = term === '' || (row.dataset.search || '').includes(term);
                    row.style.display = (matchStatus && matchSearch) ? '' : 'none';
                });
            };

            searchInput?.addEventListener('input', applyFilter);

            pills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    currentStatus = pill.dataset.filterStatus;
                    pills.forEach((p) => {
                        p.classList.remove('bg-white', 'text-slate-900', 'shadow-xs', 'font-bold');
                        p.classList.add('text-slate-600', 'font-semibold');
                    });
                    pill.classList.add('bg-white', 'text-slate-900', 'shadow-xs', 'font-bold');
                    pill.classList.remove('text-slate-600', 'font-semibold');
                    applyFilter();
                });
            });
        });

        function confirmarEliminacion(id) {
            const runAlert = () => {
                Swal.fire({
                    title: '¿Eliminar de forma permanente?',
                    text: 'Esta acción no se puede deshacer.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#2d5743',
                    cancelButtonColor: '#ef4444',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    background: '#1e293b',
                    color: '#ffffff',
                    customClass: {
                        popup: 'rounded-2xl border border-gray-700'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('form-delete-' + id)?.submit();
                    }
                });
            };

            if (typeof Swal !== 'undefined') {
                runAlert();
            } else if (confirm('¿Eliminar de forma permanente? Esta acción no se puede deshacer.')) {
                document.getElementById('form-delete-' + id)?.submit();
            }
        }
    </script>
    @endpush
</x-app-layout>
