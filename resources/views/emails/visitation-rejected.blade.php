<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #2c3e50;
            margin: 0;
            padding: 0;
            background-color: #f5f6fa;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #e53935, #c62828);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 30px;
            background-color: #ffffff;
        }
        .greeting {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .details {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .details h3 {
            color: #e53935;
            margin-top: 0;
            font-size: 18px;
        }
        .details ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .details li {
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .details li:last-child {
            border-bottom: none;
        }
        .contact-info {
            background-color: #fef5f5;
            border-left: 4px solid #e53935;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
        }
        .contact-info h3 {
            color: #e53935;
            margin-top: 0;
            font-size: 16px;
        }
        .contact-info ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        .contact-info li {
            margin: 5px 0;
        }
        .footer {
            text-align: center;
            padding: 20px;
            background-color: #f8f9fa;
            color: #6c757d;
            font-size: 13px;
            border-top: 1px solid #e9ecef;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #e53935;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .next-steps {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .next-steps p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Visitation Request Status Update</h2>
        </div>
        <div class="content">
            <div class="greeting">
                Dear {{ $visitor->first_name }} {{ $visitor->last_name }},
            </div>
            
            <p>We regret to inform you that your visitation request has been rejected.</p>

            <div class="details">
                <h3>Request Details</h3>
                <ul>
                    <li><strong>Building:</strong> {{ $visitor->building }}</li>
                    <li><strong>Office:</strong> {{ $visitor->office }}</li>
                    <li><strong>Date:</strong> {{ $visitor->visit_date }}</li>
                    <li><strong>Purpose:</strong> {{ $visitor->purpose }}</li>
                </ul>
            </div>

            <div class="contact-info">
                <h3>Need Assistance?</h3>
                <p>If you believe this is an error or would like to discuss this further, please contact the security office:</p>
                <ul>
                    <li>Email: security@example.com</li>
                    <li>Phone: (123) 456-7890</li>
                </ul>
            </div>

            <div class="next-steps">
                <h3>Next Steps</h3>
                <p>You may submit a new visitation request with updated information if needed. Please ensure all required information is provided and valid.</p>
            </div>

            <p>Thank you for your understanding.</p>
        </div>
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} PLV AR Navigator. All rights reserved.</p>
        </div>
    </div>
</body>
</html> 