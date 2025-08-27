<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $_POST['message'];
    $stmt = $pdo->prepare("INSERT INTO messages (user_id, message) VALUES (?, ?)");
    $stmt->execute([$user_id, $message]);
}

$stmt = $pdo->prepare("SELECT messages.message, messages.timestamp, users.username FROM messages JOIN users ON messages.user_id = users.user_id ORDER BY messages.timestamp DESC");
$stmt->execute();
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<h1>Welcome to the Chat!</h1>
<form method="post">
    <textarea name="message" required></textarea><br>
    <input type="submit" value="Send">
</form>

<div>
    <h2>Chat Messages</h2>
    <?php foreach ($messages as $message): ?>
        <div>
            <strong><?php echo htmlspecialchars($message['username']); ?>:</strong> <?php echo htmlspecialchars($message['message']); ?>
            <em><?php echo $message['timestamp']; ?></em>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>

