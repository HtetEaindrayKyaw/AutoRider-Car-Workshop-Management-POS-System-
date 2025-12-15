<?php
// permissions.php

/**
 * Define role-based permissions
 */
function getRolePermissions(): array {
    return [
        'Manager' => ['view', 'edit', 'delete', 'create', 'manage_roles'],
        'Technician' => ['view', 'edit'],
        'Front Desk Staff' => ['view', 'create'],
    ];
}

/**
 * Check if the role has access to a specific action
 *
 * @param string $role
 * @param string $action
 * @return bool
 */
function hasPermission(string $role, string $action): bool {
    $permissions = getRolePermissions();
    return in_array($action, $permissions[$role] ?? []);
}

/**
 * Optional helper to deny access and exit
 *
 * @param string $action
 */
function requirePermission(string $action): void {
    if (!isset($_SESSION['role']) || !hasPermission($_SESSION['role'], $action)) {
        echo '<h2 style="color:red;text-align:center;">Access Denied</h2>';
        exit;
    }
}
