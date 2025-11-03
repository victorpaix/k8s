<?php
$hostname = gethostname();
$node = getenv('NODE_NAME');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kubernetes Victor Test App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            text-align: center;
        }
        .info {
            background-color: #f0f0f0;
            padding: 20px;
            border-radius: 5px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <h1>Hello from Victor!</h1>
    <div class="info">
        <h2>Pod Details:</h2>
        <p><strong>Pod Hostname:</strong> <?php echo $hostname; ?></p>
        <p><strong>Node Name:</strong> <?php echo $node ? $node : 'Not available'; ?></p>
    </div>
</body>
</html>