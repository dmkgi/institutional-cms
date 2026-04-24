<?php
session_start();
include 'config/database.php';
include 'config/functions.php';

check_admin_session();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $news = $conn->query("SELECT image_path FROM news WHERE id = $id")->fetch_assoc();
    
    if ($news && !empty($news['image_path']) && file_exists($news['image_path'])) {
        unlink($news['image_path']);
    }
    
    $conn->query("DELETE FROM news WHERE id = $id");
    header('Location: manage_news.php?deleted=1');
    exit;
}

$news_list = $conn->query("SELECT id, title, date, department, created_at FROM news ORDER BY date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage News - Institutional CMS</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #333; color: white; padding: 20px; }
        .sidebar h2 { margin-bottom: 30px; font-size: 18px; }
        .sidebar a { display: block; padding: 12px; color: #ccc; text-decoration: none; margin-bottom: 10px; border-radius: 5px; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #667eea; color: white; }
        .sidebar .logout { margin-top: 30px; background: #d32f2f; padding: 12px; text-align: center; border-radius: 5px; cursor: pointer; }
        .main { flex: 1; padding: 40px; }
        h1 { color: #333; margin-bottom: 30px; }
        .toolbar { margin-bottom: 20px; }
        .btn-add { background: #667eea; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; transition: all 0.3s; }
        .btn-add:hover { background: #5568d3; }
        .success { background: #efe; color: #3c3; padding: 12px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #3c3; }
        .content { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f5f5f5; padding: 12px; text-align: left; color: #333; border-bottom: 2px solid #ddd; }
        td { padding: 12px; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f9f9f9; }
        .action-buttons { display: flex; gap: 10px; }
        .btn-edit, .btn-delete { padding: 6px 12px; text-decoration: none; border-radius: 3px; font-size: 14px; }
        .btn-edit { background: #667eea; color: white; }
        .btn-delete { background: #d32f2f; color: white; }
        .btn-delete:hover { background: #b71c1c; }
        .empty { text-align: center; padding: 40px; color: #999; }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>CMS Admin</h2>
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_news.php" class="active">Manage News</a>
            <a href="news_form.php">Add News</a>
            <a href="manage_events.php">Manage Events</a>
            <a href="event_form.php">Add Event</a>
            <a href="index.php" target="_blank">View Site</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
        
        <div class="main">
            <h1>Manage News</h1>
            
            <?php if (isset($_GET['deleted'])): ?>
                <div class="success">News deleted successfully!</div>
            <?php endif; ?>
            
            <div class="toolbar">
                <a href="news_form.php" class="btn-add">+ Add New News</a>
            </div>
            
            <div class="content">
                <?php if ($news_list->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Department</th>
                                <th>Date</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $news_list->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                                    <td><?php echo format_date($row['date']); ?></td>
                                    <td><?php echo format_datetime($row['created_at']); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="news_form.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                                            <a href="manage_news.php?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this news?')">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty">
                        <p>No news found. <a href="news_form.php">Create your first news</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>