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
        .btn { display: inline-block; padding: 10px 20px; background-color: #1976d2; color: white; text-decoration: none; border-radius: 3px; margin-top: 15px; }
        .alert { background-color: #ffebee; border: 1px solid #f44336; padding: 15px; border-radius: 3px; margin-bottom: 15px; color: #c62828; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Payment Failed - Action Required</h1>
        </div>
        <div class="content">
            <div class="alert">
                <strong>Important:</strong> We were unable to process a payment for your subscription renewal.
            </div>
            
            <p>Hello {{ $user->name }},</p>
            
            <p>We attempted to charge your account for the renewal of your {{ $subscription->plan->name }} subscription, but the payment was unsuccessful.</p>
            
            <h3>What This Means</h3>
            <ul>
                <li>Your access to premium content may be suspended if the payment is not resolved</li>
                <li>You have {{ 3 - $subscription->failed_payment_attempts }} attempt(s) remaining before your subscription is automatically cancelled</li>
            </ul>
            
            <h3>What You Can Do</h3>
            <ol>
                <li>Log in to your account and check your payment information</li>
                <li>Ensure your card details are correct and the card has sufficient funds</li>
                <li>Try updating your card information and retry the payment</li>
            </ol>
            
            <a href="{{ route('subscription.billing') }}" class="btn">Update Payment Method</a>
            
            <p style="margin-top: 20px;">If you continue to experience issues, please contact our support team immediately.</p>
            
            <p>Best regards,<br>AfriSportPro Team</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} AfriSportPro. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
