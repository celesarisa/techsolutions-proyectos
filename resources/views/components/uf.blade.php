@props(['valor'])

<div class="alert alert-info">
    <b>Valor UF hoy:</b> ${{ number_format($valor, 0, ',', '.') }}
</div>