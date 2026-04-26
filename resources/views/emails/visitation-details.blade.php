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
            background: linear-gradient(135deg, #2196f3, #1976d2);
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
            color: #2196f3;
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
        .status {
            background-color: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
        }
        .status h3 {
            color: #2196f3;
            margin-top: 0;
            font-size: 16px;
        }
        .attachment {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .attachment h3 {
            color: #2196f3;
            margin-top: 0;
            font-size: 16px;
        }
        .footer {
            text-align: center;
            padding: 20px;
            background-color: #f8f9fa;
            color: #6c757d;
            font-size: 13px;
            border-top: 1px solid #e9ecef;
        }
        .next-steps {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .next-steps h3 {
            color: #2196f3;
            margin-top: 0;
            font-size: 16px;
        }
        .next-steps p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Visitation Request Details</h2>
        </div>
        <div class="content">
            <div class="greeting">
                Hello,
            </div>
            
            <p>Thank you for submitting your visitation request. Here are the details of your request:</p>

            <div class="details">
                <h3>Personal Information</h3>
                <ul>
                    <li><strong>First Name:</strong> {{ $details['first_name'] ?? 'N/A' }}</li>
                    <li><strong>Last Name:</strong> {{ $details['last_name'] ?? 'N/A' }}</li>
                    <li><strong>Email:</strong> {{ $details['email'] ?? 'N/A' }}</li>
                </ul>
            </div>

            <div class="details">
                <h3>Visit Information</h3>
                <ul>
                    <li><strong>Building:</strong> {{ $details['building'] ?? 'N/A' }}</li>
                    <li><strong>Office:</strong> {{ $details['office'] ?? 'N/A' }}</li>
                    <li><strong>Date:</strong> {{ $details['visit_date'] ?? 'N/A' }}</li>
                    <li><strong>Purpose:</strong> {{ $details['purpose'] ?? 'N/A' }}</li>
                </ul>
            </div>

            <div class="status">
                <h3>Request Status</h3>
                <p>Your request is currently: <strong>{{ ucfirst($details['status'] ?? 'Pending') }}</strong></p>
                <p>You will receive another email once your request has been reviewed.</p>
            </div>

            @if (!empty($details['attachment']))
                <div class="attachment">
                    <h3>Attached Document</h3>

                    @php
                        $ext = pathinfo($details['attachment'], PATHINFO_EXTENSION);
                    @endphp

                    @if (in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                        {{-- Show image inline if it's an image --}}
                        <img src="{{ $message->embed(storage_path('app/public/' . $details['attachment'])) }}"
                            alt="Uploaded Document"
                            style="max-width: 100%; height: auto; border-radius: 5px; margin-top: 10px;">
                    @else
                        {{-- For PDFs or other files --}}
                        <p>Your uploaded document is attached to this email.</p>
                    @endif
                </div>
            @endif


            <div class="next-steps">
                <h3>Next Steps</h3>
                <p>Please wait for our review of your request. We will notify you via email once a decision has been made.</p>
                <p>If you need to make any changes to your request, please contact the security office immediately.</p>
            </div>

            <p>Thank you for your patience.</p>
        </div>
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} PLV AR Navigator. All rights reserved.</p>
        </div>
    </div>
</body>
</html>