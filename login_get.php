<?php
session_start();

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $_SESSION['user'] = ['id' => 1, 'email' => $_POST['email']];
    header('Location: app.php?action=profile&user=1');
    exit;
}

// Handle Guestbook Message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guestbook'])) {
    $_SESSION['messages'][] = ['name' => $_POST['name'], 'message' => $_POST['message']];
}

// Handle Product Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $_SESSION['cart'][] = $_POST['product_id'];
}

// Handle Event Registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_event'])) {
    $_SESSION['registrants'][] = ['id' => count($_SESSION['registrants']), 'name' => $_POST['name'], 'email' => $_POST['email']];
}

// Handle Mini Registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mini_register'])) {
    $_SESSION['mini_user'] = $_POST;
}

// Display Logic
$action = $_GET['action'] ?? null;
$userId = $_GET['user'] ?? null;

if ($action === 'profile') {
    echo "<h2>Profile Page</h2>";
    print_r($_SESSION['user']);
} elseif ($action === 'guestbook') {
    echo "<h2>Guestbook</h2>";
    foreach ($_SESSION['messages'] ?? [] as $msg) {
        if (!$userId || $msg['name'] === $userId) {
            echo "<p><strong>{$msg['name']}:</strong> {$msg['message']}</p>";
        }
    }
} elseif ($action === 'cart') {
    echo "<h2>Cart</h2>";
    print_r($_SESSION['cart']);
} elseif ($action === 'event') {
    echo "<h2>Event Participants</h2>";
    foreach ($_SESSION['registrants'] ?? [] as $r) {
        if (!$userId || $r['id'] == $userId) {
            echo "<p>{$r['name']} ({$r['email']})</p>";
        }
    }
} elseif ($action === 'mini_profile') {
    echo "<h2>Mini Profile</h2>";
    print_r($_SESSION['mini_user']);
}
?>
