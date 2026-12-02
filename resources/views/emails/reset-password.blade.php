<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Figtree', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1f2937; -webkit-font-smoothing: antialiased;">

    @php
        $expireMinutes = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);
    @endphp

    <!-- Hidden Inbox Preheader -->
    <div style="display: none; max-height: 0; overflow: hidden; mso-hide: all;">
        We received a request to reset your CTU Smart Violation System password. This link expires in {{ $expireMinutes }} minutes.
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
                                Password Reset Request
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
                                We received a request to reset the password for your <strong>CTU Smart Violation System</strong> account. Click the button below to choose a new password.
                            </p>

                            <!-- Account Summary Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                            <tr>
                                                <td style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #6b7280; width: 34%;">
                                                    Account Email
                                                </td>
                                                <td style="font-size: 13px; font-weight: 700; color: #111827; word-break: break-all;">
                                                    {{ $user->email }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-top: 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #6b7280;">
                                                    Link Validity
                                                </td>
                                                <td style="padding-top: 10px; font-size: 13px; font-weight: 700; color: #4338ca;">
                                                    {{ $expireMinutes }} Minutes
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Call-to-Action Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 24px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $resetUrl }}"
                                           target="_blank"
                                           style="display: inline-block; background-color: #1f2937; color: #ffffff; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; text-decoration: none; padding: 14px 28px; border-radius: 10px;">
                                            Reset Password &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Security Advisory -->
                            <div style="background-color: #eef2ff; border-left: 3px solid #4f46e5; padding: 12px 16px; border-radius: 0 8px 8px 0; margin-bottom: 24px;">
                                <p style="margin: 0; font-size: 12px; line-height: 1.6; color: #3730a3;">
                                    <strong>Didn't request a password reset?</strong> Your current password remains unchanged. You can safely ignore this email, and no further action is required.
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
                                <a href="{{ $resetUrl }}" style="color: #4f46e5; text-decoration: underline; word-break: break-all;">{{ $resetUrl }}</a>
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