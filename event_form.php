<?php
session_start();
include 'config/database.php';
include 'config/functions.php';

check_admin_session();

$edit_mode = false;
$event = null;

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM events WHERE id = $id");
    if ($result->num_rows === 1) {
        $event = $result->fetch_assoc();
        $edit_mode = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_name = sanitize_input($_POST['event_name'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    
    if (empty($event_name) || empty($event_date)) {
        $error = "All fields are required";
    } else {
        if ($edit_mode) {
            $id = (int)$_GET['id'];
            $stmt = $conn->prepare("UPDATE events SET event_name = ?, event_date = ? WHERE id = ?");
            $stmt->bind_param("ssi", $event_name, $event_date, $id);
            $success_msg = "Event updated successfully";
        } else {
            $stmt = $conn->prepare("INSERT INTO events (event_name, event_date) VALUES (?, ?)");
            $stmt->bind_param("ss", $event_name, $event_date);
            $success_msg = "Event created successfully";
        }
        
        if ($stmt->execute()) {
            $success = $success_msg;
            $edit_mode = false;
            $event = null;
        } else {
            $error = "Database error: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $edit_mode ? 'Edit Event' : 'Add Event'; ?> - Institutional CMS</title>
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
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 500px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; color: #333; margin-bottom: 8px; font-weight: 500; }
        input[type="text"], input[type="date"] { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; }
        input:focus { outline: none; border-color: #667eea; box-shadow: 0 0 5px rgba(102, 126, 234, 0.3); }
        .button-group { display: flex; gap: 10px; margin-top: 30px; }
        button { padding: 12px 30px; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; transition: transform 0.2s; }
        .btn-primary { background: #667eea; color: white; }
        .btn-primary:hover { transform: translateY(-2px); }
        .btn-secondary { background: #ddd; color: #333; }
        .btn-secondary:hover { background: #ccc; }
        .success { background: #efe; color: #3c3; padding: 12px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #3c3; }
        .error { background: #fee; color: #c33; padding: 12px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #c33; }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>CMS Admin</h2>
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_news.php">Manage News</a>
            <a href="news_form.php">Add News</a>
            <a href="manage_events.php">Manage Events</a>
            <a href="event_form.php" class="active">Add Event</a>
            <a href="index.php" target="_blank">View Site</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
        
        <div class="main">
            <h1><?php echo $edit_mode ? 'Edit Event' : 'Add New Event'; ?></h1>
            
            <?php if (isset($success)): ?>
                <div class="success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label for="event_name">Event Name</label>
                        <input type="text" id="event_name" name="event_name" value="<?php echo $event['event_name'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="event_date">Event Date</label>
                        <input type="date" id="event_date" name="event_date" value="<?php echo $event['event_date'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="button-group">
                        <button type="submit" class="btn-primary"><?php echo $edit_mode ? 'Update Event' : 'Create Event'; ?></button>
                        <a href="manage_events.php" class="btn-secondary" style="padding: 12px 30px; text-decoration: none; display: flex; align-items: center;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>