<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #f44336; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background-color: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 0 0 5px 5px; }
        .footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Subscription Cancelled</h1>
        </div>
        <div class="content">
            <p>Hello {{ $user->name }},</p>
            
            <p>Your {{ $subscription->plan->name }} subscription has been cancelled.</p>
            
            <h3>Cancellation Details</h3>
            <ul>
                <li><strong>Cancellation Date:</strong> {{ $subscription->canceled_at->format('F d, Y') }}</li>
                <li><strong>Reason:</strong> {{ $subscription->cancellation_reason ?? 'Not specified' }}</li>
            </ul>
            
            <p>Your access to premium content has been revoked. You will no longer have access to live streams and match highlights.</p>
            
            <p>If you'd like to reactivate your subscription, you can do so anytime from your account.</p>
            
            <p style="margin-top: 20px;">We'd love to have you back! If you have any feedback about your experience, please let us know.</p>
            
            <p>Best regards,<br>AfriSportPro Team</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} AfriSportPro. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
