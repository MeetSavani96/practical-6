<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Error - Meet Savani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Registration Error</h1>
            <p>Created by Meet Savani</p>
        </div>
        
        <div class="error-message">
            <div class="error-icon">❌</div>
            <h2>Registration Failed</h2>
            <p>Please correct the following errors:</p>
            
            <div class="error-list">
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
            text-align: left;
        }
        .error-list ul {
            margin: 0;
            padding-left: 20px;
                <?php if (!empty($errors)): ?>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            
            <div class="action-buttons">
                <a href="index.html" class="btn btn-primary">Try Again</a>
            </div>
        </div>
    </div>
</body>
</html>