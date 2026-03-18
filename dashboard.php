<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM tasks WHERE user_id=$user_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TaskApp</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

    <div class="dashboard-container">
        <header>
            <h2>Your Tasks</h2>
            <a href="logout.php" class="logout-btn">Logout</a>
        </header>

        <div class="add-task-card">
            <form action="add_task.php" method="POST" class="add-task-form">
                <input name="task" placeholder="What needs to be done?" required autocomplete="off">
                <button type="submit">Add Task</button>
            </form>
        </div>

        <?php if ($result && $result->num_rows > 0): ?>
            <ul class="task-list">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <li class="task-item">
                        <span class="task-text"><?php echo htmlspecialchars($row['task']); ?></span>
                        <a href="delete_task.php?id=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirmDelete()">Delete</a>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <div class="empty-state">
                No tasks yet. Add one above!
            </div>
        <?php endif; ?>
    </div>

    <script src="script.js"></script>
</body>
</html>