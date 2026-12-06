<?php
declare(strict_types=1);
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function active_page(string $page): string {
    return basename($_SERVER['PHP_SELF'] ?? '') === $page ? 'is-current' : '';
}

function icon(string $name, string $className = ''): string {
    $icons = [
        'arrow-up-right' => '<path d="M7 17 17 7M9 7h8v8"/>',
        'arrow-right' => '<path d="M5 12h14m-5-5 5 5-5 5"/>',
        'arrow-up' => '<path d="M12 19V5m-5 5 5-5 5 5"/>',
        'download' => '<path d="M12 3v12m-4-4 4 4 4-4M5 21h14"/>',
        'location' => '<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'code' => '<path d="m8 9-3 3 3 3m8-6 3 3-3 3M14 5l-4 14"/>',
        'design' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8" cy="8" r="1.5"/><path d="m21 15-5-5L5 21"/>',
        'frontend' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18m-13 7 3-3-3-3"/>',
        'responsive' => '<rect x="3" y="5" width="13" height="10" rx="1.5"/><path d="M8 19h3m-1.5 0v-4M16 10h5v9h-5z"/>',
        'database' => '<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/>',
        'tools' => '<path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4L15 12l-3-3z"/>',
    ];
    $path = $icons[$name] ?? $icons['code'];
    $extraClass = $className !== '' ? ' ' . $className : '';
    return '<svg class="line-icon' . e($extraClass) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}
