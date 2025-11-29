<?php
require 'db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric      = $_POST['matric'] ?? '';
    $name        = $_POST['name'] ?? '';
    $password    = $_POST['password'] ?? '';
    $accessLevel = $_POST['accessLevel'] ?? '';

    if ($matric && $name && $password && $accessLevel) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (matric, name, password, accessLevel)
                VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $matric, $name, $hashedPassword, $accessLevel);

        if ($stmt->execute()) {
            $message = "Registration successful!";
        } else {
            $message = "Error: " . $conn->error;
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
    <title>Registration</title>
</head>
<body>
    <h2>Registration</h2>
    <?php if ($message): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label>Matric No:</label><br>
        <input type="text" name="matric" required><br><br>

        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Role:</label><br>
        <select name="accessLevel" required>
            <option value="">--Select--</option>
            <option value="student">Student</option>
            <option value="admin">Lecturer</option>
        </select><br><br>

        <button type="submit">Submit</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>
