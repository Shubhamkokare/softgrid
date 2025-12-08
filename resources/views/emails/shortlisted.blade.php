<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; padding: 20px; font-family: Arial, sans-serif;">
    <tr>
        <td align="center">
            <table role="presentation" cellpadding="0" cellspacing="0" width="600" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);">
                
                <!-- Header -->
                <tr>
                    <td style="background-color: #10B981; padding: 20px; text-align: center;">
                        <h1 style="margin: 0; color: #ffffff; font-size: 22px;">🌟 You've Been Shortlisted!</h1>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding: 30px;">
                        <h2 style="margin-top: 0; color: #111827; font-size: 20px;">Hi {{ $application->user->name }},</h2>
                        
                        <p style="font-size: 16px; color: #374151;">
                            Congratulations! You have been <strong>shortlisted</strong> for the job you applied for.
                        </p>

                        <p style="font-size: 16px; color: #374151;">
                            Our team was impressed with your profile. We will contact you shortly with further details regarding the next steps in the selection process.
                        </p>

                        <p style="font-size: 16px; color: #374151;">Best wishes,</p>
                        <p style="font-size: 16px; color: #10B981; font-weight: bold;">The Hiring Team</p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background-color: #f3f4f6; text-align: center; padding: 15px; font-size: 12px; color: #9ca3af;">
                        &copy; {{ date('Y') }} Your Company Name. All rights reserved.
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>
