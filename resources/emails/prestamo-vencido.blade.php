<h2>Aviso de préstamo vencido</h2>
<p>Hola {{ $prestamo->solicitante->nombre }},</p>
<p>El equipo <strong>{{ $prestamo->equipo->codigo_inventario }} - {{ $prestamo->equipo->nombre }}</strong>
(folio {{ $prestamo->folio }}) debía devolverse el
<strong>{{ $prestamo->fecha_limite->format('d/m/Y H:i') }}</strong>.</p>
<p>Por favor devuélvelo al laboratorio a la brevedad.</p>
<p>— PrestaLab, DTIC UTTEC</p>