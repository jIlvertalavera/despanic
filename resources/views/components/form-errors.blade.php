@if ($errors->any())
    <div id="despanic-error-summary"
         role="alert"
         aria-live="assertive"
         class="mb-6 rounded-2xl border p-4 sm:p-5 shadow-sm"
         style="background-color: #FEF2F2; border-color: #FCA5A5;">
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0 mt-0.5 w-8 h-8 rounded-xl flex items-center justify-center"
                 style="background-color: #FEE2E2; color: #991B1B;">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-bold" style="color: #991B1B;">
                        Revisa {{ $errors->count() === 1 ? 'el siguiente campo' : 'los siguientes ' . $errors->count() . ' campos' }} antes de guardar
                    </h3>
                    <button type="button"
                            onclick="document.getElementById('despanic-error-summary')?.remove()"
                            class="text-xs font-bold px-2 py-1 rounded-lg hover:bg-red-100 transition"
                            style="color: #991B1B;"
                            aria-label="Cerrar resumen de errores">
                        Cerrar
                    </button>
                </div>

                <ul class="mt-2 space-y-1 text-xs font-medium list-disc list-inside" style="color: #7F1D1D;">
                    @foreach ($errors->keys() as $field)
                        @foreach ($errors->get($field) as $message)
                            <li>
                                <button type="button"
                                        onclick="window.DespanicUX?.focusField('{{ $field }}')"
                                        class="text-left hover:underline focus:outline-none">
                                    {{ $message }}
                                </button>
                            </li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
