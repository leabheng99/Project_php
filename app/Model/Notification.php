<?php
function get_all_my_notifications($conn, $id) {
    $sql = "SELECT * FROM notifications WHERE recipient = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return 0;
    }
}
?>