<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to {{ $companyName }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        .logo {
            max-width: 150px;
            height: auto;
            margin-bottom: 20px;
            filter: brightness(0) invert(1);
        }
        .content {
            padding: 40px 30px;
        }
        .welcome-title {
            color: #667eea;
            font-size: 28px;
            margin-bottom: 20px;
            text-align: center;
        }
        .user-name {
            color: #764ba2;
            font-weight: bold;
        }
        .highlight-box {
            background: linear-gradient(135deg, #667eea20, #764ba220);
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            margin: 20px 0;
        }
        .footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            color: #666;
            border-top: 1px solid #e9ecef;
        }
        .social-links {
            margin-top: 20px;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header with Logo -->
        <div class="header">
            <img src="{{ $logoUrl }}" alt="{{ $companyName }} Logo" class="logo">
            <h1 style="margin: 0; font-size: 24px;">Welcome to {{ $companyName }}!</h1>
        </div>

        <!-- Main Content -->
        <div class="content">
            <h2 class="welcome-title">🎉 Your Account Has Been Approved!</h2>

            <p>Dear <span class="user-name">{{ $user->first_name }} {{ $user->last_name }}</span>,</p>

            <p>Congratulations! We're thrilled to welcome you to the {{ $companyName }} family. Your account has been successfully approved and you now have full access to our platform.</p>

            <div class="highlight-box">
                <h3 style="margin-top: 0; color: #667eea;">✅ Account Details</h3>
                <p><strong>Name:</strong> {{ $user->first_name }} {{ $user->last_name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Account Status:</strong> <span style="color: #28a745; font-weight: bold;">Active & Verified</span></p>
                <p><strong>Approved on:</strong> {{ now()->format('F j, Y \a\t g:i A') }}</p>
            </div>

            <p>Here's what you can do now:</p>
            <ul>
                <li>✨ Access all premium features</li>
                <li>🔐 Secure and verified account status</li>
                <li>📞 Priority customer support</li>
                <li>🎯 Personalized experience</li>
                <li>📈 Advanced analytics and insights</li>
            </ul>

            <div style="text-align: center; margin: 30px 0;">
                <a style="color: white;" href="{{ config('app.url') }}/sign-in" class="button">Login to Your Account</a>
            </div>

            <div class="highlight-box">
                <h3 style="margin-top: 0; color: #764ba2;">🚀 Getting Started</h3>
                <p>To make the most of your {{ $companyName }} experience:</p>
                <ol>
                    <li>Complete your profile setup</li>
                    <li>Explore our dashboard features</li>
                    <li>Check out our quick start guide</li>
                    <li>Contact support if you need any help</li>
                </ol>
            </div>

            <p>If you have any questions or need assistance, our support team is here to help. You can reach us at:</p>
            <ul>
                <li>💬 Live Chat: Available 24/7 on our website</li>
            </ul>

            <p>Thank you for choosing {{ $companyName }}. We're excited to have you on board and look forward to helping you achieve your goals!</p>

            <p>Best regards,<br>
            <strong>The {{ $companyName }} Team</strong></p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>{{ $companyName }}</strong></p>
            {{-- <p>123 Business Street, Suite 100<br>
            City, State 12345<br>
            Phone: +1 (555) 123-4567</p> --}}

            <div class="social-links">
                <a href="#">Facebook</a> |
                <a href="#">Twitter</a> |
                <a href="#">LinkedIn</a> |
                <a href="#">Instagram</a>
            </div>

            <p style="margin-top: 20px; font-size: 12px; color: #999;">
                This email was sent to {{ $user->email }} because your account was approved on {{ $companyName }}.
                <br>If you didn't request this, please contact our support team immediately.
            </p>
        </div>
    </div>
</body>
</html>
