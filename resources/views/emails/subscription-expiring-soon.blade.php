<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #ff9800; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background-color: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 0 0 5px 5px; }
        .footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; font-size: 12px; color: #666; }
        .btn { display: inline-block; padding: 10px 20px; background-color: #ff9800; color: white; text-decoration: none; border-radius: 3px; margin-top: 15px; }
        .alert { background-color: #fff3cd; border: 1px solid #ffc107; padding: 15px; border-radius: 3px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Subscription Expiring Soon</h1>
        </div>
        <div class="content">
            <div class="alert">
                <strong>Attention!</strong> Your subscription will expire in {{ $daysRemaining }} day(s).
            </div>
            
            <p>Hello {{ $user->name }},</p>
            
            <p>Your {{ $subscription->plan->name }} subscription is set to expire on <strong>{{ $subscription->ends_at->format('F d, Y') }}</strong>.</p>
            
            <p>To continue enjoying premium content including live streams and match highlights, please renew your subscription before it expires.</p>
            
            <a href="{{ route('subscription.billing') }}" class="btn">Renew Subscription</a>
            
            <p style="margin-top: 20px;">Your subscription will automatically be renewed unless you manually cancel it. If you don't wish to renew, you can cancel anytime from your account settings.</p>
            
            <p>Best regards,<br>AfriSportPro Team</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} AfriSportPro. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
