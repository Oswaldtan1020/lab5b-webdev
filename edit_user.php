<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

require 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: users.php");
    exit;
}

$message = "";

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric      = $_POST['matric'] ?? '';
    $name        = $_POST['name'] ?? '';
    $accessLevel = $_POST['accessLevel'] ?? '';

    if ($matric && $name && $accessLevel) {
        $sql = "UPDATE users SET matric = ?, name = ?, accessLevel = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $matric, $name, $accessLevel, $id);

        if ($stmt->execute()) {
            header("Location: users.php");
            exit;
        } else {
            $message = "Update failed: " . $conn->error;
        }

        $stmt->close();
    } else {
        $message = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>

    <?php if ($message): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label>Matric:</label><br>
        <input type="text" name="matric" value="<?php echo htmlspecialchars($user['matric']); ?>" required><br><br>

        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required><br><br>

        <label>Access Level:</label><br>
        <select name="accessLevel" required>
            <option value="student" <?php if ($user['accessLevel'] == 'student') echo 'selected'; ?>>Student</option>
            <option value="admin" <?php if ($user['accessLevel'] == 'admin') echo 'selected'; ?>>Admin</option>
        </select><br><br>

        <button type="submit">Update</button>
    </form>

    <p><a href="users.php">Back to Users List</a></p>
</body>
</html>
