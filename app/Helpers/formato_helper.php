<?php

function dinero(int $centavos): string
{
    return '$' . number_format($centavos / 100, 2, ',', '.');
}

function fechaCorta(string $iso): string
{
    return implode('/', array_reverse(explode('-', $iso)));
}

function iniciales(string $nombre): string
{
    return implode('', array_map(static fn ($parte) => mb_substr($parte, 0, 1), explode(' ', $nombre)));
}

function icono(string $nombre): string
{
    $trazo = match ($nombre) {
        'descargar' => '<path d="M12 3v12m-5-5 5 5 5-5M4 15v5h16v-5"/>',
        'filtrar' => '<path d="M3 6h5m4 0h9M3 18h9m4 0h5M8 3v6m8 6v6"/>',
        'detalle' => '<path d="m6 9 6 6 6-6"/>',
        'dinero' => '<rect x="2" y="5" width="20" height="14" rx="3"/><circle cx="12" cy="12" r="3"/><path d="M5 12h.3M19 12h-.3"/>',
        'ventas' => '<path d="M5 21V3l3 2 4-2 4 2 3-2v18l-3-2-4 2-4-2-3 2ZM9 9h6m-6 5h4"/>',
        'comision' => '<path d="M5 19 19 5"/><circle cx="7" cy="7" r="2.5"/><circle cx="17" cy="17" r="2.5"/>',
        'volver' => '<path d="M4 10a8 8 0 1 1 1 7M4 4v6h6"/>',
        'flecha' => '<path d="M4 12h16m-6-6 6 6-6 6"/>',
    };
    return '<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $trazo . '</svg>';
}
