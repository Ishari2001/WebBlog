<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome to Blog Paradise 🎉</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            background-color: #f5f7fa;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        h2 {
            color: #2c3e50;
        }

        p {
            line-height: 1.6;
        }

        .highlight {
            color: #10b981;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            font-size: 12px;
            color: #888;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hi {{ $user->first_name }} {{ $user->last_name }} 👋</h2>

        <p>Welcome to <span class="highlight">Blog Paradise</span> — your new creative space on the internet. ✨</p>

        <p>Here, you can share your thoughts, discover new voices, and connect with a growing community of passionate bloggers.</p>

        <p>We're thrilled to have you with us. 🚀</p>

        <p>If you have any questions or feedback, feel free to reach out anytime.</p>

        <p>Happy blogging! 📝</p>

        <div class="footer">
            — The Blog Paradise Team<br>
            <small>This is an automated email. Please do not reply.</small>
        </div>
    </div>
</body>
</html>
