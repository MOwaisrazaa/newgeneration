<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Support Ticket Reply — Bawany Traders Official</title>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            background-color: #fffcf8;
            color: #351b0d;
            margin: 0;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid rgba(215, 166, 74, 0.3);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(53, 27, 13, 0.06);
        }
        .email-header {
            background: linear-gradient(135deg, #44240f 0%, #5c3e21 100%);
            padding: 24px 32px;
            text-align: center;
        }
        .header-logo {
            color: #ffffff;
            font-family: 'Great Vibes', Georgia, serif;
            font-size: 2.2rem;
            margin: 0;
            line-height: 1;
        }
        .header-subtitle {
            color: #c29f74;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 6px;
        }
        .email-body {
            padding: 32px 28px;
        }
        .greeting {
            font-size: 1.1rem;
            font-weight: 700;
            color: #44240f;
            margin-bottom: 16px;
        }
        .ticket-info-badge {
            background: #fff3df;
            border: 1px solid rgba(215, 166, 74, 0.4);
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 24px;
            font-size: 0.9rem;
            color: #351b0d;
        }
        .reply-box {
            background: #faf6f0;
            border-left: 4px solid #44240f;
            border-radius: 0 10px 10px 0;
            padding: 20px;
            margin-bottom: 24px;
            font-size: 0.95rem;
            line-height: 1.6;
            color: #351b0d;
        }
        .email-footer {
            background: #fdfaf5;
            border-top: 1px solid rgba(215, 166, 74, 0.2);
            padding: 20px 28px;
            text-align: center;
            font-size: 0.85rem;
            color: #8a7355;
        }
        .footer-brand {
            font-weight: 700;
            color: #44240f;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1 class="header-logo">Bawany Traders Official</h1>
            <div class="header-subtitle">Customer Support Response</div>
        </div>

        <div class="email-body">
            <div class="greeting">Dear {{ $ticket->customer_name }},</div>

            <p style="font-size: 0.95rem; line-height: 1.6; color: #351b0d; margin-bottom: 20px;">
                Thank you for contacting Bawany Traders Official. Our support team has reviewed your query and provided a response below:
            </p>

            <div class="ticket-info-badge">
                <strong>Ticket ID:</strong> {{ $ticket->ticket_number }}<br>
                <strong>Subject:</strong> {{ $ticket->subject }}<br>
                <strong>Date Submitted:</strong> {{ $ticket->created_at ? $ticket->created_at->format('M d, Y h:i A') : now()->format('M d, Y') }}
            </div>

            <div style="font-weight: 700; color: #44240f; margin-bottom: 8px; font-size: 0.95rem;">Support Team Reply:</div>
            <div class="reply-box">
                {!! nl2br(e($replyMessage)) !!}
            </div>

            <p style="font-size: 0.9rem; color: #8a7355; line-height: 1.5;">
                If you have further questions, feel free to reply directly to this message or contact us anytime.
            </p>
        </div>

        <div class="email-footer">
            <div class="footer-brand">Bawany Traders Official</div>
            <div>Little Essentials, Big Joy</div>
            <div style="margin-top: 8px;">Support Email: info@bawanytraders.pk | Phone: 0311-2678863</div>
        </div>
    </div>
</body>
</html>
