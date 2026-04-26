<!DOCTYPE html>
<html>
<head>
    <title>Visitation Approved</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #003366; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .qr-code { text-align: center; margin: 20px 0; }
        .details { margin: 20px 0; }
        .footer { text-align: center; margin-top: 20px; font-size: 0.9em; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Visitation Request Approved</h2>
        </div>
        
        <div class="content">
            <p>Dear {{ $visitor->first_name }} {{ $visitor->last_name }},</p>
            
            <p>Your visitation request has been approved. Please find your QR code and details below:</p>
            
            <div class="details">
                <p><strong>Reference ID:</strong> {{ $visitor->reference_id }}</p>
                <p><strong>Date:</strong> {{ $visitor->visit_date }}</p>
                <p><strong>Time:</strong> {{ $visitor->visit_time }}</p>
                <p><strong>Building:</strong> {{ $visitor->building }}</p>
                <p><strong>Office:</strong> {{ $visitor->office }}</p>
                <p><strong>Purpose:</strong> {{ $visitor->purpose }}</p>
            </div>
            
            <p><strong>Important Notes:</strong></p>
            <ul>
                <li>Please bring a valid ID when visiting</li>
                <li>Show this QR code to the security guard upon arrival</li>
                <li>Keep this email for your records</li>
            </ul>
        </div>

        <div class="footer">
            <p>Thank you for using our visitation system!</p>
            <p>Pamantasan ng Lungsod ng Valenzuela</p>
        </div>
    </div>
</body>
</html> 