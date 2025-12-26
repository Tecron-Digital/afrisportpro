<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #1976d2; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background-color: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 0 0 5px 5px; }
        .footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; font-size: 12px; color: #666; }
        .btn { display: inline-block; padding: 10px 20px; background-color: #1976d2; color: white; text-decoration: none; border-radius: 3px; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Subscription Renewal Confirmation</h1>
        </div>
        <div class="content">
            <p>Hello {{ $user->name }},</p>
            
            <p>Your subscription has been renewed successfully. Thank you for your continued support!</p>
            
            <h3>Renewal Details</h3>
            <ul>
                <li><strong>Plan:</strong> {{ $subscription->plan->name }}</li>
                <li><strong>Amount Charged:</strong> ${{ number_format($subscription->plan->price, 2) }}</li>
                <li><strong>Renewal Date:</strong> {{ now()->format('F d, Y') }}</li>
                <li><strong>Next Billing Date:</strong> {{ $subscription->next_billing_date->format('F d, Y') }}</li>
            </ul>
            
            <p>You continue to have access to all premium content including live streams and match highlights.</p>
            
            <a href="{{ route('subscription.billing') }}" class="btn">View Invoice</a>
            
            <p style="margin-top: 20px;">If you have any questions about your renewal, please contact our support team.</p>
            
            <p>Best regards,<br>AfriSportPro Team</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} AfriSportPro. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
