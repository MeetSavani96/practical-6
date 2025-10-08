<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Registrations - Meet Savani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>User Registration System</h1>
            <p>Created by Meet Savani - View Registrations</p>
        </div>
        
        <div class="page-header">
            <h2>User Registrations</h2>
            <p>View all registered users</p>
        </div>
        
        <?php
        $registrations = [];
        $totalUsers = 0;
        
        // Read and parse registration data
        if (file_exists('registrations.txt') && filesize('registrations.txt') > 0) {
            $lines = file('registrations.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            
            foreach ($lines as $line) {
                $data = json_decode($line, true);
                if ($data !== null) {
                    $registrations[] = $data;
                    $totalUsers++;
                }
            }
        }
        ?>
        
        <div class="actions">
            <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="refresh-btn">🔄 Refresh</a>
        </div>
        
        <div class="stats-info">
            Total Registered Users: <?php echo $totalUsers; ?>
        </div>
        
        <?php if (empty($registrations)): ?>
            <div class="no-data">
                <h3>No registrations found</h3>
                <p>No users have registered yet. Be the first to register!</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Sort registrations by date (newest first)
                    usort($registrations, function($a, $b) {
                        return strtotime($b['registrationDate']) - strtotime($a['registrationDate']);
                    });
                    
                    foreach ($registrations as $user): ?>
                        <tr>
                            <td class="id-column" title="<?php echo htmlspecialchars($user['id']); ?>">
                                <?php echo htmlspecialchars(substr($user['id'], 0, 8)); ?>...
                            </td>
                            <td><?php echo htmlspecialchars($user['firstName']); ?></td>
                            <td><?php echo htmlspecialchars($user['lastName']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : '<em>Not provided</em>'; ?></td>
                            <td class="date-column"><?php echo date('M j, Y g:i A', strtotime($user['registrationDate'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <div class="back-link">
            <a href="index.html" class="btn btn-primary">← Back to Registration Form</a>
        </div>
        
        <div class="footer">
            <p>&copy; 2025 Meet Savani - Web Development Practice 6</p>
        </div>
    </div>
    <script src="js/basic_script.js"></script>
</body>
</html>
