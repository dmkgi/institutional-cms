<?php
session_start();
include 'config/database.php';
include 'config/functions.php';

check_admin_session();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM events WHERE id = $id");
    header('Location: manage_events.php?deleted=1');
    exit;
}

$events_list = $conn->query("SELECT id, event_name, event_date, created_at FROM events ORDER BY event_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Events - Institutional CMS</title>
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
        .badge { display: inline-block; padding: 4px 8px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .badge-upcoming { background: #c3e6cb; color: #155724; }
        .badge-past { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>CMS Admin</h2>
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_news.php">Manage News</a>
            <a href="news_form.php">Add News</a>
            <a href="manage_events.php" class="active">Manage Events</a>
            <a href="event_form.php">Add Event</a>
            <a href="index.php" target="_blank">View Site</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
        
        <div class="main">
            <h1>Manage Events</h1>
            
            <?php if (isset($_GET['deleted'])): ?>
                <div class="success">Event deleted successfully!</div>
            <?php endif; ?>
            
            <div class="toolbar">
                <a href="event_form.php" class="btn-add">+ Add New Event</a>
            </div>
            
            <div class="content">
                <?php if ($events_list->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Event Date</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $events_list->fetch_assoc()): 
                                $event_date = strtotime($row['event_date']);
                                $today = strtotime(date('Y-m-d'));
                                $status = $event_date >= $today ? 'upcoming' : 'past';
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['event_name']); ?></td>
                                    <td><?php echo format_date($row['event_date']); ?></td>
                                    <td><span class="badge badge-<?php echo $status; ?>"><?php echo ucfirst($status); ?></span></td>
                                    <td><?php echo format_datetime($row['created_at']); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="event_form.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                                            <a href="manage_events.php?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this event?')">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty">
                        <p>No events found. <a href="event_form.php">Create your first event</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>