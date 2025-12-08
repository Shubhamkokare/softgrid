<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Job Application</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f5f7fa; margin:0; padding:0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f5f7fa; padding: 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #1a73e8; padding: 20px; text-align: center; color: #ffffff; font-size: 24px; font-weight: bold;">
                            New Job Application Received
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 20px; color: #333333; font-size: 16px; line-height: 1.6;">
                           <p><strong>Candidate Name:</strong> {{ $candidate->profile->full_name ?? $candidate->name }}</p>
                            <p><strong>Email:</strong> {{ $candidate->email }}</p>
                            <p><strong>Phone:</strong> {{ $candidate->profile->contact_details ?? 'N/A' }}</p>
                           <p><strong>Applied for Job:</strong> {{ $candidate->email }}</p>

                            <p style="margin-top: 30px; text-align: center;">
                                <a href="{{ $adminLink }}" style="background-color: #1a73e8; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 4px; display: inline-block; font-weight: bold;">
                                    View Application
                                </a>
                            </p>

                            <p style="margin-top: 30px; font-size: 14px; color: #888888; text-align: center;">
                                This is an automated notification from Softgrid Careers.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f1f3f4; padding: 15px; text-align: center; font-size: 12px; color: #666666;">
                            &copy; {{ date('Y') }} Softgrid Info. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
