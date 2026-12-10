<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email Address</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Figtree', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1f2937; -webkit-font-smoothing: antialiased;">

    <!-- Hidden Inbox Preheader -->
    <div style="display: none; max-height: 0; overflow: hidden; mso-hide: all;">
        Welcome to CTU Smart Violation System! Please confirm your email address to activate your account.
    </div>

    <!-- Outer Wrapper Table -->
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f3f4f6; padding: 32px 16px;">
        <tr>
            <td align="center">

                <!-- Main Card Container (600px) -->
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; border: 1px solid #e5e7eb; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">

                    <!-- Top Header Banner -->
                    <tr>
                        <td style="background-color: #1f2937; border-bottom: 3px solid #6366f1; padding: 28px 32px;">
                            <p style="margin: 0 0 6px 0; font-size: 11px; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; color: #a5b4fc;">
                                CTU-Danao Campus &bull; Smart Violation System
                            </p>
                            <h1 style="margin: 0; font-size: 22px; font-weight: 800; color: #ffffff; line-height: 1.3;">
                                Verify Your Email Address
                            </h1>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px;">

                            <p style="margin: 0 0 16px 0; font-size: 15px; font-weight: 700; color: #111827;">
                                Hello {{ $user->name }},
                            </p>

                            <p style="margin: 0 0 24px 0; font-size: 14px; line-height: 1.65; color: #4b5563;">
                                Welcome to the <strong>CTU Smart Violation System</strong>! Thank you for registering. To activate your account and access your violation records, clearance status, and notifications, please confirm your email address by clicking the button below.
                            </p>

                            <!-- Account Summary Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                            <tr>
                                                <td style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #6b7280; width: 34%;">
                                                    Registered Email
                                                </td>
                                                <td style="font-size: 13px; font-weight: 700; color: #111827; word-break: break-all;">
                                                    {{ $user->email }}
                                                </td>
                                            </tr>
                                            @if (!empty($user->id_number))
                                                <tr>
                                                    <td style="padding-top: 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #6b7280;">
                                                        ID Number
                                                    </td>
                                                    <td style="padding-top: 10px; font-size: 13px; font-weight: 700; color: #4338ca;">
                                                        {{ $user->id_number }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Call-to-Action Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 24px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $verificationUrl }}"
                                           target="_blank"
                                           style="display: inline-block; background-color: #1f2937; color: #ffffff; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; text-decoration: none; padding: 14px 28px; border-radius: 10px;">
                                            Verify Email Address &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Security & Expiration Note -->
                            <div style="background-color: #eef2ff; border-left: 3px solid #4f46e5; padding: 12px 16px; border-radius: 0 8px 8px 0; margin-bottom: 24px;">
                                <p style="margin: 0; font-size: 12px; line-height: 1.6; color: #3730a3;">
                                    <strong>Security Notice:</strong> This verification link will expire in {{ config('auth.verification.expire', 60) }} minutes. If you did not create an account on the CTU Smart Violation System, no further action is required and you may safely ignore this email.
                                </p>
                            </div>

                            <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #4b5563;">
                                Best regards,<br>
                                <strong style="color: #111827;">Student Affairs Office (SAO)</strong><br>
                                <span style="font-size: 12px; color: #6b7280;">Cebu Technological University &ndash; Danao Campus</span>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; border-top: 1px solid #e5e7eb; padding: 18px 32px; text-align: center;">
                            <p style="margin: 0 0 8px 0; font-size: 11px; color: #6b7280;">
                                If the button above does not work, copy and paste this link into your browser:
                            </p>
                            <p style="margin: 0 0 10px 0; font-size: 11px;">
                                <a href="{{ $verificationUrl }}" style="color: #4f46e5; text-decoration: underline; word-break: break-all;">{{ $verificationUrl }}</a>
                            </p>
                            <p style="margin: 0; font-size: 11px; color: #9ca3af;">
                                This is an automated system notification from the CTU Smart Violation System. Please do not reply directly to this email.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
