<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

require 'db.php';

$result = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users List</title>
</head>
<body>
    <h2>Users List</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> (<?php echo $_SESSION['accessLevel']; ?>)</p>
    <p><a href="logout.php">Logout</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Access Level</th>
            <th>Actions</th> 
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['matric']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['accessLevel']); ?></td>
                <td>
                    <a href="edit_user.php?id=<?php echo $row['id']; ?>">Update</a> |
                    <a href="delete_user.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this user?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
