<?php
include 'config/database.php';
include 'config/functions.php';

$page = $_GET['page'] ?? 'home';
$recent_news = $conn->query("SELECT id, title, date, department, content, image_path FROM news ORDER BY date DESC");
$upcoming_events = $conn->query("SELECT id, event_name, event_date FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 5");
$all_events = $conn->query("SELECT id, event_name, event_date FROM events ORDER BY event_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Institutional CMS</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; }
        header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 0; }
        nav { display: flex; justify-content: space-between; align-items: center; padding: 0 40px; }
        nav h1 { font-size: 24px; }
        nav ul { list-style: none; display: flex; gap: 30px; }
        nav a { color: white; text-decoration: none; transition: opacity 0.3s; }
        nav a:hover { opacity: 0.8; }
        .admin-link { font-size: 14px; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .news-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .news-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s; cursor: pointer; }
        .news-card:hover { transform: translateY(-5px); }
        .news-image { width: 100%; height: 200px; object-fit: cover; background: #f0f0f0; }
        .news-content { padding: 20px; }
        .news-title { font-size: 18px; font-weight: bold; margin-bottom: 10px; color: #333; }
        .news-meta { font-size: 14px; color: #666; margin-bottom: 10px; }
        .news-department { display: inline-block; background: #667eea; color: white; padding: 4px 8px; border-radius: 3px; font-size: 12px; margin-bottom: 10px; }
        .news-excerpt { color: #666; font-size: 14px; line-height: 1.5; }
        .events-section { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .events-section h2 { margin-bottom: 20px; color: #333; }
        .event-item { padding: 15px; border-left: 4px solid #667eea; margin-bottom: 15px; background: #f9f9f9; }
        .event-name { font-weight: bold; color: #333; }
        .event-date { color: #666; font-size: 14px; margin-top: 5px; }
        footer { background: #333; color: white; text-align: center; padding: 20px; margin-top: 40px; }
        h2 { color: #333; margin-bottom: 20px; }
    </style>
</head>
<body>
    <header>
        <nav>
            <h1>📚 Institutional CMS</h1>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php">News</a></li>
                <li><a href="index.php">Events</a></li>
                <li><a href="login.php" class="admin-link">Admin Login</a></li>
            </ul>
        </nav>
    </header>
    
    <div class="container">
        <h2>Latest News</h2>
        <?php if ($recent_news->num_rows > 0): ?>
            <div class="news-grid">
                <?php while ($row = $recent_news->fetch_assoc()): ?>
                    <div class="news-card">
                        <?php if (!empty($row['image_path']) && file_exists($row['image_path'])): ?>
                            <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="news-image">
                        <?php else: ?>
                            <div class="news-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 14px;">No Image</div>
                        <?php endif; ?>
                        <div class="news-content">
                            <div class="news-department"><?php echo htmlspecialchars($row['department']); ?></div>
                            <h3 class="news-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                            <div class="news-meta"><?php echo format_date($row['date']); ?></div>
                            <p class="news-excerpt"><?php echo substr(strip_tags($row['content']), 0, 100) . '...'; ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="text-align: center; color: #999;">No news available</p>
        <?php endif; ?>
        
        <h2>Upcoming Events</h2>
        <div class="events-section">
            <?php if ($upcoming_events->num_rows > 0): ?>
                <?php while ($row = $upcoming_events->fetch_assoc()): ?>
                    <div class="event-item">
                        <div class="event-name"><?php echo htmlspecialchars($row['event_name']); ?></div>
                        <div class="event-date">📅 <?php echo format_date($row['event_date']); ?></div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color: #999;">No upcoming events</p>
            <?php endif; ?>
        </div>
    </div>
    
    <footer>
        <p>&copy; 2026 Institutional CMS. All rights reserved.</p>
    </footer>
</body>
</html>