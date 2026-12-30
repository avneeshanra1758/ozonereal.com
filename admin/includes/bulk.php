<?php
/**
 * Bulk action helpers for Ozone Admin
 */

function bulk_ids_from_post(): array
{
    $ids = $_POST['ids'] ?? [];
    if (!is_array($ids)) $ids = [];
    return array_values(array_unique(array_filter(array_map('intval', $ids), fn($id) => $id > 0)));
}

function bulk_require_ids(): array
{
    $ids = bulk_ids_from_post();
    if (!$ids) {
        flash('error', 'Select at least one item.');
        return [];
    }
    return $ids;
}

function bulk_placeholders(array $ids): string
{
    return implode(',', array_fill(0, count($ids), '?'));
}

function bulk_redirect(string $path): void
{
    $qs = $_POST['return_qs'] ?? '';
    redirect($path . ($qs !== '' ? '?' . ltrim($qs, '?') : ''));
}
