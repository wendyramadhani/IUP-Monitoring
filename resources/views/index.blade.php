<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IUP Monitoring System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        .welcome {
            color: #333;
        }
        .content {
            text-align: center;
            padding: 40px 0;
        }
        .content h2 {
            color: #495057;
            margin-bottom: 20px;
        }
        .content p {
            color: #6c757d;
            line-height: 1.6;
        }
        .guest-links {
            text-align: center;
        }
        .guest-links a {
            display: inline-block;
            margin: 10px;
            padding: 12px 24px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .guest-links a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="welcome">IUP Monitoring System</h1>
        </div>
        
        <div class="content">
            <h2>Welcome</h2>
            <p>Please login to access the monitoring system.</p>
            
            <div class="guest-links">
                <a href="{{ route('login.show') }}">Login</a>
            </div>
        </div>
    </div>
</body>
</html>
