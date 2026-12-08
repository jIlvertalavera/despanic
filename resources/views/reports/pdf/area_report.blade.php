<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
    <style>
        @page { margin: 28px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10.5px; color: #181A18; }
        .header { background-color: #284B39; color: #FCF8EC; padding: 16px 20px; border-radius: 6px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 17px; letter-spacing: 0.5px; }
        .header p { margin: 4px 0 0; font-size: 10px; color: #EEDCA6; }
        .meta { background-color: #FCF8EC; border: 1px solid #DEC994; border-radius: 6px; padding: 9px 12px; margin-bottom: 14px; font-size: 9.5px; color: #3B5E4B; }
        .meta strong { color: #284B39; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th { background-color: #284B39; color: #FCF8EC; text-align: left; padding: 7px 8px; font-size: 9.5px; text-transform: uppercase; }
        td { border-bottom: 1px solid #DEC994; padding: 6.5px 8px; vertical-align: top; }
        tr:nth-child(even) td { background-color: #FCF8EC; }
        .resumen { margin-top: 14px; background-color: #EEDCA6; border: 1px solid #C59B27; border-radius: 6px; padding: 10px 14px; }
        .resumen span { margin-right: 18px; font-size: 10.5px; color: #284B39; }
        .footer { position: fixed; bottom: -10px; left: 0; right: 0; font-size: 8.5px; color: #8A7430; border-top: 1px solid #DEC994; padding-top: 5px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>DESPANIC S.A. — {{ $titulo }}</h1>
        <p>{{ $area }} · Sistema de Trazabilidad Tabacalera</p>
    </div>

    <div class="meta">
        <strong>Emitido por:</strong> {{ $generadoPor }} ({{ $rolUsuario }}) &nbsp;|&nbsp;
        <strong>Fecha:</strong> {{ $fechaEmision }} &nbsp;|&nbsp;
        <strong>Período:</strong> {{ $desde ?: 'Inicio' }} al {{ $hasta ?: 'Actualidad' }}
    </div>

    <table>
        <thead>
            <tr>
                @foreach ($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) }}" style="text-align: center; padding: 18px; color: #8A7430;">
                        No se encontraron registros para los criterios seleccionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if (! empty($resumen))
        <div class="resumen">
            @foreach ($resumen as $etiqueta => $valor)
                <span><strong>{{ $etiqueta }}:</strong> {{ $valor }}</span>
            @endforeach
        </div>
    @endif

    <div class="footer">
        DESPANIC S.A. · Documento generado automáticamente por el Sistema de Trazabilidad Tabacalera
    </div>
</body>
</html>
