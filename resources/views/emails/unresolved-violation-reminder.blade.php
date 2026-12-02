<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unresolved Violation Reminder</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Figtree', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1f2937; -webkit-font-smoothing: antialiased;">

    @php
        $statusLabels = [
            'pending_chairman' => 'Pending Chairman Review',
            'pending_dean'     => 'Pending Dean Review',
            'pending_sao'      => 'Pending SAO Review',
            'appealed'         => 'Under Appeal Review',
            'resolved'         => 'Resolved',
            'dismissed'        => 'Dismissed',
        ];
        $formattedStatus = $statusLabels[$violation->status] ?? ucwords(str_replace('_', ' ', $violation->status));
        $daysUnresolved = (int) $violation->created_at->diffInDays(now());
    @endphp

    <!-- Hidden Inbox Preheader -->
    <div style="display: none; max-height: 0; overflow: hidden; mso-hide: all;">
        Action required: Your reported violation ({{ $violation->offense->name }}) has remained unresolved for {{ $daysUnresolved }} days.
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
                                CTU-Danao Campus &bull; Student Affairs Office
                            </p>
                            <h1 style="margin: 0; font-size: 22px; font-weight: 800; color: #ffffff; line-height: 1.3;">
                                Unresolved Violation Reminder
                            </h1>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px;">

                            <p style="margin: 0 0 16px 0; font-size: 15px; font-weight: 700; color: #111827;">
                                Hello {{ $violation->student->name }},
                            </p>

                            <p style="margin: 0 0 24px 0; font-size: 14px; line-height: 1.65; color: #4b5563;">
                                This is a formal reminder from the <strong>Student Affairs Office</strong> that you have a recorded violation that has remained unresolved for <strong style="color: #b45309;">{{ $daysUnresolved }} days</strong>. Please review the details below and take the necessary action through your student portal.
                            </p>

                            <!-- Violation Summary Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">

                                            @if ($violation->offense?->category)
                                                <tr>
                                                    <td style="padding-bottom: 12px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #6b7280; width: 36%;">
                                                        Category
                                                    </td>
                                                    <td style="padding-bottom: 12px; font-size: 13px; font-weight: 700; color: #4338ca;">
                                                        {{ $violation->offense->category }}
                                                    </td>
                                                </tr>
                                            @endif

                                            <tr>
                                                <td style="padding-bottom: 12px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #6b7280; width: 36%; vertical-align: top;">
                                                    Offense
                                                </td>
                                                <td style="padding-bottom: 12px; font-size: 14px; font-weight: 700; color: #111827;">
                                                    {{ $violation->offense->name }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="padding-bottom: 12px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #6b7280;">
                                                    Date Reported
                                                </td>
                                                <td style="padding-bottom: 12px; font-size: 13px; font-weight: 600; color: #374151;">
                                                    {{ $violation->created_at->format('F d, Y \a\t h:i A') }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #6b7280;">
                                                    Current Status
                                                </td>
                                                <td>
                                                    <span style="display: inline-block; padding: 4px 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #92400e; background-color: #fef3c7; border: 1px solid #fde68a; border-radius: 9999px;">
                                                        {{ $formattedStatus }}
                                                    </span>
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
                                        <a href="{{ url('/dashboard') }}"
                                           target="_blank"
                                           style="display: inline-block; background-color: #1f2937; color: #ffffff; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; text-decoration: none; padding: 14px 28px; border-radius: 10px;">
                                            Review Violation in Portal &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Advisory Note -->
                            <div style="background-color: #eef2ff; border-left: 3px solid #4f46e5; padding: 12px 16px; border-radius: 0 8px 8px 0; margin-bottom: 24px;">
                                <p style="margin: 0; font-size: 12px; line-height: 1.6; color: #3730a3;">
                                    <strong>Need to contest or clarify this record?</strong> You may submit a formal appeal with supporting evidence directly from your student dashboard, or visit the Student Affairs Office for assistance.
                                </p>
                            </div>

                            <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #4b5563;">
                                Thank you,<br>
                                <strong style="color: #111827;">Student Affairs Office (SAO)</strong><br>
                                <span style="font-size: 12px; color: #6b7280;">Cebu Technological University &ndash; Danao Campus</span>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; border-top: 1px solid #e5e7eb; padding: 18px 32px; text-align: center;">
                            <p style="margin: 0 0 6px 0; font-size: 11px; color: #6b7280;">
                                If the button above does not work, copy and paste this link into your browser:
                                <a href="{{ url('/dashboard') }}" style="color: #4f46e5; text-decoration: underline; word-break: break-all;">{{ url('/dashboard') }}</a>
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