<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="format-detection" content="telephone=no,address=no,email=no,date=no,url=no">
    <meta name="color-scheme" content="dark">
    <meta name="supported-color-schemes" content="dark">
    <title>{{ $dispatch->subject }} — {{ $siteName }}</title>
    <style>
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #070c18 !important;
            -webkit-text-size-adjust: 100% !important;
            -ms-text-size-adjust: 100% !important;
        }
        table, td {
            mso-table-lspace: 0pt !important;
            mso-table-rspace: 0pt !important;
            border-collapse: collapse !important;
        }
        .email-rich-content {
            color: #e2e8f0;
            font-size: 14px;
            line-height: 1.75;
            word-break: break-word;
            overflow-wrap: break-word;
        }
        .email-rich-content p {
            margin: 0 0 12px 0;
        }
        .email-rich-content h1, .email-rich-content h2, .email-rich-content h3, .email-rich-content h4 {
            color: #ffffff;
            margin: 16px 0 8px 0;
            font-weight: 800;
            line-height: 1.3;
        }
        .email-rich-content ul, .email-rich-content ol {
            margin: 0 0 14px 20px;
            padding: 0;
        }
        .email-rich-content li {
            margin-bottom: 6px;
        }
        .email-rich-content a {
            color: #818cf8;
            text-decoration: underline;
        }
        .email-rich-content img {
            max-width: 100% !important;
            height: auto !important;
            border-radius: 10px;
            margin: 10px 0;
        }
        .email-rich-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
        }
        .email-rich-content th, .email-rich-content td {
            border: 1px solid rgba(255, 255, 255, 0.14);
            padding: 8px 12px;
            text-align: left;
        }
        .email-rich-content blockquote {
            border-left: 3px solid #6366f1;
            margin: 12px 0;
            padding: 8px 14px;
            background: rgba(99, 102, 241, 0.08);
            color: #cbd5e1;
        }
        @media only screen and (max-width: 620px) {
            .email-wrapper { padding: 16px 8px !important; }
            .email-container { width: 100% !important; max-width: 100% !important; border-radius: 16px !important; }
            .email-header-pad { padding: 26px 18px 14px 18px !important; }
            .email-hero-pad { padding: 8px 16px 14px 16px !important; }
            .email-body-pad { padding: 10px 18px 24px 18px !important; }
            .email-footer-pad { padding: 18px 16px !important; }
        }
    </style>
</head>
<body id="body" style="margin: 0; padding: 0; background-color: #070c18; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #e2e8f0; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" class="email-wrapper" style="background-color: #070c18; padding: 36px 15px; width: 100%;">
        <tr>
            <td align="center" valign="top">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" class="email-container" style="max-width: 640px; width: 100%; background-color: #0b1324; border-radius: 20px; border: 1px solid rgba(99, 102, 241, 0.25); overflow: hidden; box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.7), 0 0 40px -10px rgba(99, 102, 241, 0.15); margin: 0 auto;">
                    <!-- Top Accent Bar -->
                    <tr>
                        <td style="height: 5px; background: linear-gradient(90deg, #6366f1 0%, #06b6d4 50%, #10b981 100%); line-height: 5px; font-size: 1px;">&nbsp;</td>
                    </tr>

                    <!-- Header -->
                    <tr>
                        <td class="email-header-pad" style="padding: 32px 38px 16px 38px; text-align: center;">
                            <div style="display: inline-block; padding: 6px 14px; border-radius: 50px; background-color: rgba(99, 102, 241, 0.12); border: 1px solid rgba(99, 102, 241, 0.35); margin-bottom: 16px;">
                                <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin: 0 auto;">
                                    <tr>
                                        <td style="width: 8px; height: 8px; border-radius: 50%; background-color: #22d3ee; font-size: 1px; line-height: 1px;">&nbsp;</td>
                                        <td style="padding-left: 8px; font-size: 11px; font-weight: 700; color: #a5b4fc; letter-spacing: 0.08em; text-transform: uppercase; font-family: monospace;">
                                            {{ $dispatch->recipient_type_label }} ID: {{ $dispatch->email_id }}
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <h1 style="margin: 0; font-size: 26px; font-weight: 900; color: #ffffff; letter-spacing: -0.02em; line-height: 1.2;">
                                {{ $siteName }}<span style="color: #6366f1;">.</span>
                            </h1>
                            <p style="margin: 6px 0 0 0; font-size: 11px; text-transform: uppercase; letter-spacing: 0.12em; color: #94a3b8; font-family: monospace;">
                                Official Broadcast &bull; {{ $sentAt }}
                            </p>
                        </td>
                    </tr>

                    <!-- Subject Card -->
                    <tr>
                        <td class="email-hero-pad" style="padding: 8px 38px 18px 38px;">
                            <div style="background: linear-gradient(145deg, rgba(99, 102, 241, 0.12) 0%, rgba(15, 23, 42, 0.7) 100%); border: 1px solid rgba(99, 102, 241, 0.25); border-radius: 14px; padding: 18px 22px; text-align: left;">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                    <tr>
                                        <td style="width: 44px; vertical-align: middle; padding-right: 14px;">
                                            <div style="width: 42px; height: 42px; border-radius: 10px; background-color: rgba(6, 182, 212, 0.18); border: 1px solid rgba(6, 182, 212, 0.35); text-align: center; line-height: 42px; font-size: 19px;">
                                                &#9993;
                                            </div>
                                        </td>
                                        <td style="vertical-align: middle;">
                                            <h2 style="margin: 0; font-size: 17px; font-weight: 800; color: #ffffff; line-height: 1.35; word-break: break-word;">
                                                {{ $dispatch->subject }}
                                            </h2>
                                            <p style="margin: 4px 0 0 0; font-size: 11px; color: #94a3b8; font-family: monospace;">
                                                To: {{ $dispatch->recipient_email }}
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td class="email-body-pad" style="padding: 8px 38px 28px 38px;">
                            <p style="font-size: 15px; line-height: 1.6; color: #f1f5f9; margin: 0 0 16px 0;">
                                Hello <strong style="color: #ffffff;">{{ $dispatch->recipient_name ?: 'Valued Recipient' }}</strong>,
                            </p>

                            <div class="email-rich-content" style="background-color: rgba(15, 23, 42, 0.65); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 14px; padding: 22px; margin: 0 0 24px 0;">
                                {!! $dispatch->body_html !!}
                            </div>

                            <!-- Signature Card -->
                            <div style="background-color: rgba(15, 23, 42, 0.5); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 12px; padding: 14px 18px; margin: 0 0 22px 0;">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                    <tr>
                                        <td style="vertical-align: middle;">
                                            <span style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8; font-family: monospace; display: block;">
                                                Sent by
                                            </span>
                                            <strong style="font-size: 14px; color: #ffffff; display: block; margin-top: 2px;">
                                                {{ $senderName }}
                                            </strong>
                                        </td>
                                        <td style="text-align: right; vertical-align: middle;">
                                            <span style="display: inline-block; padding: 4px 10px; border-radius: 6px; background-color: rgba(99, 102, 241, 0.15); border: 1px solid rgba(99, 102, 241, 0.3); font-size: 11px; font-family: monospace; color: #c7d2fe;">
                                                ID: {{ $dispatch->email_id }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <!-- CTA -->
                            <div style="text-align: center; margin: 24px 0 8px 0;">
                                <a href="{{ $websiteUrl }}" style="display: inline-block; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: #ffffff; font-size: 12px; font-weight: 700; text-decoration: none; padding: 13px 30px; border-radius: 12px; letter-spacing: 0.06em; text-transform: uppercase;">
                                    Visit {{ $siteName }} &rarr;
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td class="email-footer-pad" style="padding: 20px 38px; background-color: #070c18; border-top: 1px solid rgba(255, 255, 255, 0.06); text-align: center;">
                            <p style="margin: 0; font-size: 11px; color: #64748b; line-height: 1.5;">
                                &copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.
                            </p>
                            <p style="margin: 5px 0 0 0; font-size: 10px; color: #475569; font-family: monospace;">
                                Reference ID: {{ $dispatch->email_id }} &bull; Recipient Group: {{ ucfirst($dispatch->recipient_type) }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
