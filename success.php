<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful - Meet Savani</title>
    <link rel="stylesheet" href="style.css">
            text-align: center;
        }
        .success-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        h2 {
            margin-bottom: 20px;
        }
        .user-info {
            background: white;
            padding: 20px;
            margin: 20px 0;
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Registration Successful!</h1>
            <p>Created by Meet Savani</p>
        </div>
        
        <div class="success-message">
            <div class="success-icon">✅</div>
            <h2>Thank you for registering!</h2>
            <p>Your account has been created successfully.</p>
            
            <div class="user-info">
                <h3>Registration Details:</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Name:</strong> <?php echo htmlspecialchars($firstName . ' ' . $lastName); ?>
                    </div>
                    <div class="info-item">
                        <strong>Email:</strong> <?php echo htmlspecialchars($email); ?>
                    </div>
                    <?php if (!empty($phone)): ?>
                    <div class="info-item">
                        <strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?>
                    </div>
                    <?php endif; ?>
                    <div class="info-item">
                        <strong>Registration Date:</strong> <?php echo date('Y-m-d H:i:s'); ?>
                    </div>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="index.html" class="btn btn-primary">Register Another User</a>
                <a href="view_registrations.php" class="btn btn-secondary">View All Registrations</a>
            </div>
        </div>
    </div>
</body>
</html>