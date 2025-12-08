<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Job Selection - Upload Documents</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9fafb; margin: 0; padding: 0;">

    <table align="center" width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; margin-top: 40px;">
        <tr>
            <td style="padding: 20px; text-align: center; background: #4F46E5; color: #ffffff; border-radius: 8px 8px 0 0;">
                <h1 style="margin: 0; font-size: 22px;">Congratulations!</h1>
            </td>
        </tr>
        <tr>
            <td style="padding: 25px; color: #374151; font-size: 15px; line-height: 1.6;">
                
                <h2 style="color: #111827; font-size: 18px;">Hi {{ $name }},</h2>

                <p>We’re excited to let you know that you have been 
                <strong style="color: #16a34a;">selected</strong> for the job you applied to!</p>

                {{-- <p>Please upload the required documents by clicking on the button below:</p> --}}

                {{-- <p style="text-align: center; margin: 30px 0;">
                    <a href="{{ $upload_link }}" style="background-color: #4F46E5; color: #ffffff; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-weight: bold; display: inline-block;">
                        Upload Your Documents
                    </a>
                </p>

                @if(!empty($documents))
                    <p>Previously uploaded documents:</p>
                    <ul style="padding-left: 20px; color: #2563eb;">
                        @foreach($documents as $doc)
                            <li><a href="{{ $doc['link'] }}" target="_blank" style="color: #2563eb; text-decoration: none;">{{ $doc['name'] }}</a></li>
                        @endforeach
                    </ul>
                @endif --}}

                <p style="margin-top: 30px;">Best regards,<br>
                <strong>The HR Team</strong></p>
            </td>
        </tr>
        <tr>
            <td style="padding: 15px; text-align: center; background: #f3f4f6; color: #6b7280; font-size: 13px; border-radius: 0 0 8px 8px;">
                © {{ date('Y') }} Your Company. All rights reserved.
            </td>
        </tr>
    </table>

</body>
</html>
