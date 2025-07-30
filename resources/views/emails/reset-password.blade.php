<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password - AlphaFolio X</title>
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }

        /* Container */
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-radius: 20px;
            overflow: hidden;
        }

        /* Header */
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
            position: relative;
        }

        .email-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .logo {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .logo::after {
            content: '';
            display: block;
            width: 50px;
            height: 4px;
            background: linear-gradient(90deg, #ffd700, #ff6b6b);
            margin: 10px auto;
            border-radius: 2px;
        }

        .header-subtitle {
            font-size: 18px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        /* Lock Icon */
        .lock-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px auto;
            position: relative;
            z-index: 1;
        }

        .lock-icon svg {
            width: 40px;
            height: 40px;
            fill: white;
        }

        /* Content */
        .email-content {
            padding: 40px 30px;
        }

        .greeting {
            font-size: 24px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 20px;
        }

        .message {
            font-size: 16px;
            line-height: 1.8;
            color: #4a5568;
            margin-bottom: 30px;
        }

        /* Button */
        .reset-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            padding: 16px 32px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .reset-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .reset-button:hover::before {
            left: 100%;
        }

        .reset-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .button-container {
            text-align: center;
            margin: 30px 0;
        }

        /* Security Info */
        .security-info {
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
            padding: 20px;
            border-radius: 15px;
            margin: 30px 0;
            border-left: 4px solid #667eea;
        }

        .security-info h4 {
            color: #2d3748;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .security-info p {
            color: #4a5568;
            font-size: 14px;
            margin-bottom: 8px;
        }

        /* Footer */
        .email-footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }

        .footer-text {
            color: #718096;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .footer-links {
            margin: 15px 0;
        }

        .footer-links a {
            color: #667eea;
            text-decoration: none;
            margin: 0 15px;
            font-size: 14px;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        .company-info {
            color: #a0aec0;
            font-size: 12px;
            margin-top: 20px;
        }

        /* Alternative link */
        .alternative-link {
            background: #f7fafc;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border: 1px dashed #cbd5e0;
        }

        .alternative-link p {
            color: #4a5568;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .alternative-link code {
            background: #edf2f7;
            padding: 8px 12px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            color: #2d3748;
            word-break: break-all;
            display: block;
            margin-top: 10px;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .email-container {
                margin: 0;
                border-radius: 0;
            }

            .email-header, .email-content, .email-footer {
                padding: 20px;
            }

            .greeting {
                font-size: 20px;
            }

            .reset-button {
                padding: 14px 28px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <div class="logo">AlphaFolio X</div>
            <div class="header-subtitle">Secure Password Reset</div>
            <div class="lock-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12,17A2,2 0 0,0 14,15C14,13.89 13.1,13 12,13A2,2 0 0,0 10,15A2,2 0 0,0 12,17M18,8A2,2 0 0,1 20,10V20A2,2 0 0,1 18,22H6A2,2 0 0,1 4,20V10C4,8.89 4.9,8 6,8H7V6A5,5 0 0,1 12,1A5,5 0 0,1 17,6V8H18M12,3A3,3 0 0,0 9,6V8H15V6A3,3 0 0,0 12,3Z"/>
                </svg>
            </div>
        </div>

        <!-- Content -->
        <div class="email-content">
            <div class="greeting">Hello, {{ $user->name ?? 'Valued User' }}!</div>

            <div class="message">
                We received a request to reset your password for your AlphaFolio X account. Don't worry, we've got you covered! Click the button below to create a new password and regain access to your crypto portfolio.
            </div>

            <div class="button-container">
                <a href="{{ $resetUrl }}" class="reset-button">Reset My Password</a>
            </div>

            <div class="security-info">
                <h4>🔒 Security Information</h4>
                <p>• This reset link will expire in 24 hours for your security</p>
                <p>• The link can only be used once</p>
                <p>• If you didn't request this reset, please ignore this email</p>
                <p>• Your account remains secure until you create a new password</p>
            </div>

            <div class="alternative-link">
                <p><strong>Having trouble with the button?</strong> Copy and paste the following URL into your browser:</p>
                <code>{{ $resetUrl }}</code>
            </div>

            <div class="message">
                If you didn't request a password reset, please ignore this email or contact our support team if you have concerns about your account security.
            </div>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <div class="footer-text">
                <strong>AlphaFolio X</strong> - Your trusted crypto portfolio manager
            </div>

            <div class="footer-links">
                <a href="{{ url('/') }}">Visit Website</a>
                <a href="{{ url('/support') }}">Support Center</a>
                <a href="{{ url('/privacy') }}">Privacy Policy</a>
            </div>

            <div class="company-info">
                © {{ date('Y') }} AlphaFolio X. All rights reserved.<br>
                This email was sent to {{ $user->email }}<br>
                If you no longer wish to receive these emails, you can <a href="#" style="color: #a0aec0;">unsubscribe here</a>
            </div>
        </div>
    </div>
</body>
</html>
