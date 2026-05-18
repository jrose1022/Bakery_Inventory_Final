<?php
function logActivity($pdo, $user_id, $username, $action, $entity_type, $entity_id, $description) {
    $stmt = $pdo->prepare("
        INSERT INTO activity_logs (user_id, username, action, entity_type, entity_id, description)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $user_id,
        $username,
        $action,
        $entity_type,
        $entity_id,
        $description
    ]);
}
?>