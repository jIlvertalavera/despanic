<x-app-layout>
    @php
        $registro = $employee ?? $item ?? $record ?? null;

        $creadoFormateado = null;
        if (!empty($registro?->created_at)) {
            try {
                $creadoFormateado = \Carbon\Carbon::parse($registro->created_at)->format('d/m/Y H:i');
            } catch (\Throwable $e) {
                $creadoFormateado = null;
            }
        }
    @endphp

    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Administración · Personal y RR. HH.
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Detalle de Empleado
                    </h1>
                </div>

                <a href="{{ route('employees.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver al listado</span>
                </a>
            </div>

            <div class="rounded-3xl border shadow-sm overflow-hidden"
                 style="background-color: #F6EBCB; border-color: #D4C392;">

                <div class="px-6 sm:px-8 py-5 border-b flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
                     style="background-color: #2d5743; border-color: #234434;">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest" style="color: #EEDCA6;">
                            Ficha de empleado · #{{ $registro->id ?? '—' }}
                        </span>
                        <h2 class="text-xl sm:text-2xl font-bold text-white mt-0.5">
                            {{ $registro->full_name ?? 'Empleado sin nombre' }}
                        </h2>
                    </div>

                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border self-start sm:self-auto"
                          style="background-color: rgba(246, 235, 203, 0.14); border-color: #EEDCA6; color: #F6EBCB;">
                        {{ $registro->state ?? 'Activo' }}
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Código de empleado
                            </p>
                            <p class="text-xl font-bold mt-1" style="color: #2d5743;">
                                {{ $registro->employee_code ?? '—' }}
                            </p>
                        </div>

                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Puesto de trabajo
                            </p>
                            <p class="text-lg font-bold mt-1.5" style="color: #2d5743;">
                                {{ $registro->job_position ?? '—' }}
                            </p>
                        </div>

                        <div class="rounded-2xl p-4 border" style="background-color: #FFFDF7; border-color: #D4C392;">
                            <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #8A7430;">
                                Estado
                            </p>
                            <p class="text-lg font-bold mt-1.5" style="color: #2d5743;">
                                {{ $registro->state ?? 'Activo' }}
                            </p>
                        </div>
                    </div>

                    <div class="rounded-2xl p-5 border space-y-2" style="background-color: #FFFDF7; border-color: #D4C392;">
                        <p class="text-xs font-bold uppercase tracking-wider" style="color: #2d5743;">
                            Resumen del registro
                        </p>
                        <p class="text-sm leading-relaxed" style="color: #3A5A40;">
                            Empleado <strong>{{ $registro->full_name ?? '—' }}</strong> identificado con el código
                            <strong>{{ $registro->employee_code ?? '—' }}</strong>, asignado al puesto de
                            <strong>{{ $registro->job_position ?? '—' }}</strong> con estado
                            <strong>{{ $registro->state ?? 'Activo' }}</strong>.
                        </p>
                    </div>

                    @if ($creadoFormateado)
                        <p class="text-xs" style="color: #8A7430;">
                            Registrado en el sistema el {{ $creadoFormateado }} · DESPANIC S.A.
                        </p>
                    @endif

                    <div class="pt-5 border-t flex flex-wrap items-center justify-between gap-3" style="border-color: #D4C392;">
                        @if (!empty($registro?->id))
                            <form action="{{ route('employees.destroy', $registro) }}"
                                  method="POST"
                                  class="dp-delete-form"
                                  id="form-delete-{{ $registro->id }}"
                                  data-item-label="al empleado {{ $registro->full_name ?? '#' . $registro->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        onclick="confirmarEliminacion({{ $registro->id }})"
                                        class="px-4 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:opacity-90"
                                        style="background-color: #F6EBCB; border-color: #C59B27; color: #8A5A10;">
                                    Eliminar
                                </button>
                            </form>
                        @endif

                        <div class="flex items-center gap-3 ml-auto">
                            <a href="{{ route('employees.index') }}"
                               class="px-5 py-2.5 rounded-xl border text-xs font-bold uppercase tracking-wider transition hover:bg-[#EEDCA6]"
                               style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                                Volver
                            </a>

                            @if (!empty($registro?->id))
                                <a href="{{ route('employees.edit', $registro) }}"
                                   class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition hover:opacity-95 shadow-sm"
                                   style="background-color: #2d5743; color: #F6EBCB;">
                                    Editar empleado
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    @push('scripts')
    <script>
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