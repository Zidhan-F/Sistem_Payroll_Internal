<?php

/**
 * Single-Tenant Helper
 * Sistem ini dioptimasi untuk internal (single-tenant).
 * Semua data menggunakan client_id = 1 (Default Internal Company).
 */

if (!function_exists('getDefaultClientId')) {
    /**
     * Get the default client ID for single-tenant mode.
     * Always returns 1.
     */
    function getDefaultClientId(): int
    {
        return 1;
    }
}

if (!function_exists('injectClientId')) {
    /**
     * Inject client_id into data array if not present or override it.
     * Used by controllers to auto-set client_id = 1.
     */
    function injectClientId(array &$data): void
    {
        $data['client_id'] = getDefaultClientId();
    }
}
