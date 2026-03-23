<?php
function get_all_tasks($conn) {
    $sql = "SELECT * FROM tasks ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_all_tasks_by_id($conn, $id) {
    $sql = "SELECT * FROM tasks WHERE assigned_to = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return 0;
    }
}

function get_task_by_id($conn, $id) {
    $sql = "SELECT * FROM tasks WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        return 0;
    }
}

function count_tasks($conn) {
    $sql = "SELECT COUNT(id) as count FROM tasks";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function count_my_tasks($conn, $id) {
    $sql = "SELECT COUNT(id) as count FROM tasks WHERE assigned_to = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function count_tasks_due_today($conn) {
    $sql = "SELECT COUNT(id) as count FROM tasks WHERE due_date = CURDATE()";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function count_tasks_overdue($conn) {
    $sql = "SELECT COUNT(id) as count FROM tasks WHERE due_date < CURDATE() AND due_date IS NOT NULL";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function count_my_tasks_overdue($conn, $id) {
    $sql = "SELECT COUNT(id) as count FROM tasks WHERE assigned_to = ? AND due_date < CURDATE() AND due_date IS NOT NULL";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function count_tasks_NoDeadline($conn) {
    $sql = "SELECT COUNT(id) as count FROM tasks WHERE due_date IS NULL OR due_date = ''";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function count_my_tasks_NoDeadline($conn, $id) {
    $sql = "SELECT COUNT(id) as count FROM tasks WHERE assigned_to = ? AND (due_date IS NULL OR due_date = '')";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function count_pending_tasks($conn) {
    $sql = "SELECT COUNT(id) as count FROM tasks WHERE status = 'pending'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function count_my_pending_tasks($conn, $id) {
    $sql = "SELECT COUNT(id) as count FROM tasks WHERE assigned_to = ? AND status = 'pending'";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function count_in_progress_tasks($conn) {
    $sql = "SELECT COUNT(id) as count FROM tasks WHERE status = 'in_progress'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function count_my_in_progress_tasks($conn, $id) {
    $sql = "SELECT COUNT(id) as count FROM tasks WHERE assigned_to = ? AND status = 'in_progress'";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function count_completed_tasks($conn) {
    $sql = "SELECT COUNT(id) as count FROM tasks WHERE status = 'completed'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function count_my_completed_tasks($conn, $id) {
    $sql = "SELECT COUNT(id) as count FROM tasks WHERE assigned_to = ? AND status = 'completed'";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

function get_all_tasks_due_today($conn) {
    $sql = "SELECT * FROM tasks WHERE due_date = CURDATE() ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_all_tasks_overdue($conn) {
    $sql = "SELECT * FROM tasks WHERE due_date < CURDATE() AND due_date IS NOT NULL ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_all_tasks_NoDeadline($conn) {
    $sql = "SELECT * FROM tasks WHERE due_date IS NULL OR due_date = '' ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function delete_task($conn, $data) {
    $sql = "DELETE FROM tasks WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute($data);
}
?>