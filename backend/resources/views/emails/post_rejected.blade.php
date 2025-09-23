<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post Rejected</title>
    <style>
        body {
            background-color: #f4f4f7;
            font-family: 'Segoe UI', sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .header {
            background-color: #ff4c4c;
            color: #fff;
            padding: 10px 10px;
            text-align: center;
        }
        .content {
            padding: 30px;
        }
        .content h2 {
            margin-top: 0;
        }
        .post-title {
            background-color: #f8f8f8;
            padding: 15px;
            border-left: 4px solid #ff4c4c;
            margin: 20px 0;
            font-style: italic;
        }
        .footer {
            padding: 20px 30px;
            background-color: #fafafa;
            text-align: center;
            font-size: 13px;
            color: #888;
        }
        @media (max-width: 600px) {
            .container {
                width: 90%;
                margin: 20px auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Post Rejected</h1>
        </div>
        <div class="content">
            <h2>Hello {{ $user->first_name }} {{ $user->last_name }},</h2>
            <p>We regret to inform you that your post has not met our community guidelines and has been <strong>rejected</strong>.</p>

            <div class="post-title">
                "{{ $post->title }}"
            </div>

            <p>If you believe this was a mistake or you'd like more information, please don't hesitate to contact our support team.</p>

            <p>Thank you,<br>Blog Paradise Team</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Blog Paradise. All rights reserved.
        </div>
    </div>
</body>
</html>
