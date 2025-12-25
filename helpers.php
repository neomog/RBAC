<?php

function hasPermission($permission) {
    global $conn;
    $role_id = $_SESSION['role_id'];

    $stmt = $conn->prepare('SELECT COUNT(*) FROM role_permissions
                INNER JOIN permissions ON role_permissions.permission_id = permissions.id    
                WHERE role_permissions.role_id = :role_id AND permissions.permission_name = :permission');
    $stmt->bindParam(':role_id', $role_id);
    $stmt->bindParam(':permission', $permission);
    $stmt->execute(['role_id' => $role_id, 'permission' => $permission]);
    return $stmt->fetchColumn() > 0;
}