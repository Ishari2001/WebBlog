<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $recipient->id === $post->user->id ? 'Your Blog Post Has Been Approved ✅' : 'New Blog Post Notification' }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f5f7fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 18px rgba(0,0,0,0.07);">

                    {{-- Header --}}
                    <tr>
                        <td style="background-color: #2f855a; padding: 20px 30px; text-align: left;">
                            <span style="background-color: #38a169; color: white; font-size: 14px; padding: 5px 12px; border-radius: 20px; display: inline-block;">
                                {{ $recipient->id === $post->user->id ? 'Post Approved' : 'New Blog Post' }}
                            </span>
                            <h1 style="color: #ffffff; font-size: 24px; margin: 15px 0 0;">📝 Blog Notification</h1>
                        </td>
                    </tr>

                    {{-- Content --}}
                    <tr>
                        <td style="padding: 30px;">
                            <h2 style="color: #2d3748; margin-top: 0;">Hello 👋</h2>

                            @if ($recipient->id === $post->user->id)
                                {{-- Author view --}}
                                <p style="font-size: 16px; color: #4a5568;">We're excited to let you know that your blog post:</p>

                                <blockquote style="background: #ecf0f1; padding: 10px 15px; border-left: 5px solid #2ecc71; font-style: italic; margin: 20px 0; font-size: 16px;">
                                    "{{ $post->title }}"
                                </blockquote>

                                <p style="font-size: 16px; color: #4a5568;">✅ has been reviewed and officially approved!</p>
                                <p style="font-size: 16px; color: #4a5568;">It’s now live on <strong>Blog Paradise</strong> and ready to inspire our readers. 🚀</p>
                            @else
                                {{-- Follower view --}}
                                <p style="font-size: 16px; color: #4a5568;">
                                    <strong>{{ $post->user->first_name }} {{ $post->user->last_name }}</strong> just published a new blog post:
                                </p>
                                <h3 style="color: #1a202c; font-size: 20px; margin-bottom: 10px;">{{ $post->title }}</h3>
                                <p style="color: #4a5568; font-size: 15px; line-height: 1.6;">{{ $post->content }}</p>
                            @endif

                            @if($post->image)
                                <div style="text-align: center; margin: 25px 0;">
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image" style="max-width: 100%; border-radius: 10px;" />
                                </div>
                            @endif

                            <div style="text-align: center; margin: 35px 0;">
                                <a href="{{ url('/posts/' . $post->id) }}" 
                                   style="background-color: #2ecc71; color: white; padding: 14px 28px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 16px;">
                                   👉 View Post
                                </a>
                            </div>

                            @if ($recipient->id === $post->user->id)
                                <p style="font-size: 16px; color: #4a5568;">Thanks for being part of the community and sharing your voice. 💚</p>
                            @endif
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color: #edf2f7; text-align: center; padding: 20px; font-size: 13px; color: #718096;">
                            — Blog Paradise Team <br>
                            <small>This is an automated message. Please do not reply.</small><br><br>
                            © {{ date('Y') }} Blog Paradise. All rights reserved.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
