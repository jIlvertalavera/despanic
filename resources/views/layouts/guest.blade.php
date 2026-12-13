<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $appName = config('app.name');
        $tituloSistema = ($appName && $appName !== 'Laravel') ? $appName : 'DESPANIC S.A.';
    @endphp

    <title>{{ $tituloSistema }} — Acceso Corporativo</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('images/WhatsApp Image 2026-11-10 at 10.14.28 PM (1).jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/WhatsApp Image 2026-11-10 at 10.14.28 PM (1).jpeg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('layouts.partials.erp-theme')
</head>
<body class="dp-erp-body min-h-screen">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Panel Corporativo Izquierdo --}}
        <div class="hidden lg:flex lg:col-span-6 xl:col-span-7 flex-col justify-between p-12 text-white relative overflow-hidden"
             style="background: radial-gradient(circle at 20% 20%, #1E293B 0%, #0B1120 65%, #060913 100%);">
            <div class="relative z-10 flex items-center gap-3.5">
                <img src="{{ asset('images/WhatsApp Image 2026-11-10 at 10.14.28 PM (1).jpeg') }}"
                     alt="Logo DESPANIC S.A."
                     class="w-12 h-12 rounded-xl object-cover ring-2 ring-blue-500/40 shadow-lg">
                <div>
                    <p class="text-base font-extrabold tracking-wider uppercase text-white">DESPANIC S.A.</p>
                    <p class="text-xs text-slate-400">Estelí, Nicaragua · Trazabilidad Industrial</p>
                </div>
            </div>

            <div class="relative z-10 max-w-xl space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-500/15 border border-blue-400/30 text-blue-300 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                    Control Integral de Cadena Productiva
                </div>
                <h1 class="text-4xl font-extrabold tracking-tight leading-tight text-white">
                    Gestión de trazabilidad tabacalera de punta a punta.
                </h1>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Supervisión auditable desde la recepción de materia prima en finca hasta el empaque final de pacas, con control térmico, mermas de hornos y bitácora por usuario.
                </p>

                <div class="grid grid-cols-5 gap-2.5 pt-2">
                    @foreach (['01 Recepción', '02 Pilones', '03 Despalillo', '04 Secadero', '05 Pacas'] as $fase)
                        <div class="rounded-xl bg-slate-900/70 border border-slate-800 px-3 py-2.5 text-center">
                            <p class="dp-mono text-[10px] font-bold text-blue-400">{{ substr($fase, 0, 2) }}</p>
                            <p class="text-[11px] font-semibold text-slate-200 mt-0.5 truncate">{{ substr($fase, 3) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="relative z-10 flex items-center justify-between text-xs text-slate-500 border-t border-slate-800/80 pt-6">
                <span>© {{ date('Y') }} DESPANIC S.A. · Todos los derechos reservados</span>
                <span class="dp-mono">ERP v2.0</span>
            </div>
        </div>

        {{-- Panel Formulario Derecho --}}
        <div class="lg:col-span-6 xl:col-span-5 flex flex-col justify-center items-center px-6 py-10 bg-[#F1F5F9]">
            <div class="w-full max-w-md">
                <div class="flex lg:hidden flex-col items-center mb-6">
                    <img src="{{ asset('images/WhatsApp Image 2026-11-10 at 10.14.28 PM (1).jpeg') }}"
                         alt="Logo DESPANIC S.A."
                         class="w-16 h-16 rounded-2xl object-cover ring-2 ring-blue-500/30 shadow-md mb-3">
                    <h1 class="text-xl font-extrabold tracking-wide text-slate-900">DESPANIC S.A.</h1>
                    <p class="text-xs font-medium text-slate-500">Sistema ERP de Trazabilidad</p>
                </div>

                <div class="dp-card p-7 sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials.ux-validation')
    @stack('scripts')
</body>
</html>