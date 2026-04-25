<?php
function price($amount) {
    return number_format($amount, 2, ',', ' ') . ' ' . CURRENCY;
}

function getCartCount($pdo) {
    if (!isset($_SESSION['user_id'])) return 0;
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return (int)$stmt->fetchColumn();
}

function statusBadge($status) {
    switch ($status) {
        case 'pending': return 'bg-warning text-dark';
        case 'processing': return 'bg-info text-dark';
        case 'shipped': return 'bg-primary';
        case 'delivered': return 'bg-success';
        case 'cancelled': return 'bg-danger';
        default: return 'bg-secondary';
    }
}

function statusLabel($status) {
    switch ($status) {
        case 'pending': return 'En attente';
        case 'processing': return 'En traitement';
        case 'shipped': return 'Expédié';
        case 'delivered': return 'Livré';
        case 'cancelled': return 'Annulé';
        default: return ucfirst($status);
    }
}
?>
