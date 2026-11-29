<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Comprobante {{ $prestamo->folio }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #0f172a; margin: 0; padding: 24px; }
        .hoja { max-width: 720px; margin: 0 auto; }
        .encabezado { background: #0b2545; color: #fff; padding: 14px 18px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center; }
        .encabezado h1 { font-size: 20px; margin: 0; }
        .folio { font-size: 22px; font-weight: bold; color: #16a34a; margin: 18px 0 6px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        td { padding: 8px 6px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        td:first-child { color: #64748b; width: 36%; }
        .foto { margin-top: 16px; text-align: center; }
        .foto img { max-height: 240px; max-width: 100%; border: 1px solid #cbd5e1; border-radius: 4px; }
        .firmas { display: flex; gap: 40px; margin-top: 56px; font-size: 13px; text-align: center; }
        .firmas div { flex: 1; border-top: 1px solid #0f172a; padding-top: 6px; }
        .aviso { margin-top: 28px; font-size: 11px; color: #64748b; }
        .acciones { margin-bottom: 16px; }
        .acciones button, .acciones a { background: #16a34a; color: #fff; border: 0; padding: 10px 16px; border-radius: 6px; font-size: 14px; cursor: pointer; text-decoration: none; margin-right: 8px; }
        .acciones a { background: #0b2545; }
        @media print { .acciones { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
<div class="hoja">
    <div class="acciones">
        <button onclick="window.print()">Imprimir / Guardar como PDF</button>
        <a href="{{ route('prestamos.show', $prestamo) }}">Volver</a>
    </div>

    <div class="encabezado">
        <h1>PrestaLab · Comprobante de préstamo</h1>
        <span>DTIC · UTTEC</span>
    </div>

    <div class="folio">Folio {{ $prestamo->folio }}</div>

    <table>
        <tr><td>Fecha y hora de salida</td><td>{{ $prestamo->fecha_salida->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Equipo</td><td><strong>{{ $prestamo->equipo->codigo_inventario }}</strong> · {{ $prestamo->equipo->nombre }}
            ({{ $prestamo->equipo->marca }} {{ $prestamo->equipo->modelo }})</td></tr>
        <tr><td>No. de serie</td><td>{{ $prestamo->equipo->num_serie ?? '—' }}</td></tr>
        <tr><td>Solicitante</td><td>{{ $prestamo->solicitante->nombre }} ({{ $prestamo->solicitante->clave }}
            · {{ ucfirst($prestamo->solicitante->tipo) }}{{ $prestamo->solicitante->grupo ? ' · '.$prestamo->solicitante->grupo : '' }})</td></tr>
        <tr><td>Lugar de uso</td><td>{{ $prestamo->lugar_uso }}</td></tr>
        <tr><td>Devolver antes de</td><td><strong>{{ $prestamo->fecha_limite->format('d/m/Y H:i') }}</strong></td></tr>
        <tr><td>Estado al salir</td><td>{{ ucfirst($prestamo->estado_salida) }}</td></tr>
        @if ($prestamo->observaciones)
            <tr><td>Observaciones</td><td style="white-space: pre-line">{{ $prestamo->observaciones }}</td></tr>
        @endif
        <tr><td>Registró</td><td>{{ $prestamo->usuarioSalida->name }}</td></tr>
        <tr><td>Estatus</td><td>{{ ucfirst(str_replace('_', ' ', $prestamo->estatusActual())) }}</td></tr>
    </table>

    <div class="foto">
        <div style="font-size:12px;color:#64748b;margin-bottom:4px">Foto de salida</div>
        <img src="{{ route('prestamos.foto', [$prestamo, 'salida']) }}" alt="Foto de salida">
    </div>

    <div class="firmas">
        <div>Solicitante</div>
        <div>Laboratorista / Responsable</div>
    </div>

    <p class="aviso">
        El solicitante se compromete a devolver el equipo en la fecha y hora indicadas y en el mismo estado en que lo recibió.
        Los datos personales y fotografías se usan solo para el control de préstamos de la DTIC (ver Aviso de privacidad).
    </p>
</div>
</body>
</html>