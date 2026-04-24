<?php
session_start();
include 'config/database.php';
include 'config/functions.php';

check_admin_session();

$news_count = $conn->query("SELECT COUNT(*) as count FROM news")->fetch_assoc()['count'];
$events_count = $conn->query("SELECT COUNT(*) as count FROM events")->fetch_assoc()['count'];
$recent_news = $conn->query("SELECT id, title, date FROM news ORDER BY created_at DESC LIMIT 5");
$upcoming_events = $conn->query("SELECT id, event_name, event_date FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Institutional CMS</title>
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
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stat-number { font-size: 32px; font-weight: bold; color: #667eea; }
        .stat-label { color: #666; margin-top: 5px; }
        .section { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .section h3 { margin-bottom: 15px; color: #333; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f5f5f5; padding: 12px; text-align: left; color: #333; border-bottom: 2px solid #ddd; }
        td { padding: 12px; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f9f9f9; }
        .empty { color: #999; text-align: center; padding: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>CMS Admin</h2>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="manage_news.php">Manage News</a>
            <a href="news_form.php">Add News</a>
            <a href="manage_events.php">Manage Events</a>
            <a href="event_form.php">Add Event</a>
            <a href="index.php" target="_blank">View Site</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
        
        <div class="main">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $news_count; ?></div>
                    <div class="stat-label">Total News</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $events_count; ?></div>
                    <div class="stat-label">Total Events</div>
                </div>
            </div>
            
            <div class="section">
                <h3>Recent News</h3>
                <?php if ($recent_news->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $recent_news->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo format_date($row['date']); ?></td>
                                    <td>
                                        <a href="news_form.php?id=<?php echo $row['id']; ?>">Edit</a> |
                                        <a href="manage_news.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this news?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty">No news yet. <a href="news_form.php">Create one</a></div>
                <?php endif; ?>
            </div>
            
            <div class="section">
                <h3>Upcoming Events</h3>
                <?php if ($upcoming_events->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $upcoming_events->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['event_name']); ?></td>
                                    <td><?php echo format_date($row['event_date']); ?></td>
                                    <td>
                                        <a href="event_form.php?id=<?php echo $row['id']; ?>">Edit</a> |
                                        <a href="manage_events.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this event?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty">No upcoming events. <a href="event_form.php">Create one</a></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>