<x-app-layout>
    <div class="py-8 px-6 sm:px-8 min-h-screen" style="background-color: #EDE0B8;">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: #C59B27;">
                        Administración · Personal y RR. HH.
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-0.5" style="color: #2d5743;">
                        Registrar Empleado
                    </h1>
                </div>

                <a href="{{ route('employees.index') }}"
                   class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline self-start sm:self-auto"
                   style="color: #2d5743;">
                    <span>←</span>
                    <span>Volver</span>
                </a>
            </div>

            <form action="{{ route('employees.store') }}" method="POST" novalidate
                  class="rounded-3xl border shadow-sm overflow-hidden"
                  style="background-color: #F6EBCB; border-color: #D4C392;">
                @csrf

                <div class="px-6 sm:px-8 py-4 border-b flex items-center justify-between"
                     style="background-color: #2d5743; border-color: #234434;">
                    <span class="text-xs font-bold uppercase tracking-wider" style="color: #EEDCA6;">
                        Registro de nuevo empleado
                    </span>
                    <span class="text-xs font-medium text-white">
                        DESPANIC S.A.
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="employee_code" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Código de Empleado
                            </label>
                            <input type="text"
                                   id="employee_code"
                                   name="employee_code"
                                   value="{{ old('employee_code') }}"
                                   maxlength="50"
                                   placeholder="Ej. EMP-001"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('employee_code')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="full_name" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Nombre Completo
                            </label>
                            <input type="text"
                                   id="full_name"
                                   name="full_name"
                                   value="{{ old('full_name') }}"
                                   maxlength="150"
                                   placeholder="Ej. Juan Pérez"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('full_name')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="job_position" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Puesto de Trabajo
                            </label>
                            <input type="text"
                                   id="job_position"
                                   name="job_position"
                                   value="{{ old('job_position') }}"
                                   maxlength="100"
                                   placeholder="Ej. Supervisor de Despalillo"
                                   required
                                   class="w-full px-4 py-2.5 rounded-xl border text-sm font-semibold focus:outline-none transition"
                                   style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                            @error('job_position')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="state" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: #2d5743;">
                                Estado
                            </label>
                            <select id="state"
                                    name="state"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none transition"
                                    style="background-color: #FFFDF7; border-color: #D4C392; color: #2d5743;">
                                <option value="Activo" @selected(old('state', 'Activo') === 'Activo')>Activo</option>
                                <option value="Inactivo" @selected(old('state') === 'Inactivo')>Inactivo</option>
                            </select>
                            @error('state')
                                <p class="text-xs font-semibold mt-1.5" style="color: #8A5A10;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t flex items-center justify-end gap-3" style="border-color: #D4C392;">
                        <a href="{{ route('employees.index') }}"
                           class="px-5 py-2.5 rounded-xl border text-sm font-semibold transition hover:bg-[#EEDCA6]"
                           style="background-color: #EEDCA6; border-color: #C59B27; color: #2d5743;">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-bold transition hover:opacity-95 shadow-sm"
                                style="background-color: #2d5743; color: #F6EBCB;">
                            Guardar Empleado
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
