
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Message Reply - Troy Aviation</title>
</head>
<body style="margin:0; padding:0; background:#f1f5f9; font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0"
           style="background:#f1f5f9; padding:35px 15px;">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0"
                       style="max-width:600px; width:100%; background:#ffffff;
                       border-radius:10px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="background:#005A9C; padding:30px;
                                   text-align:center; color:#ffffff;">

                            <h1 style="margin:0; font-size:25px;">
                                Troy Aviation
                            </h1>

                            <p style="margin:10px 0 0; font-size:14px;">
                                Contact Message Response
                            </p>

                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding:35px 30px; color:#334155;">

                            <h2 style="color:#005A9C; font-size:21px;">
                                Hello {{ $contact->name ?? 'Valued Customer' }},
                            </h2>

                            <p style="font-size:15px; line-height:1.7;">
                                Thank you for contacting Troy Aviation.
                                We have reviewed your message and would like
                                to provide the following response.
                            </p>

                            <div style="background:#f1f5f9; padding:20px;
                                        border-left:4px solid #005A9C;
                                        margin:25px 0;">

                                <h3 style="margin-top:0; color:#005A9C;">
                                    Your Original Message
                                </h3>

                                <p style="font-size:14px; line-height:1.7;">
                                    {{ $contact->message ?? 'Your original enquiry.' }}
                                </p>

                            </div>

                            <h3 style="color:#005A9C;">
                                Our Response
                            </h3>

                            <div style="font-size:15px; line-height:1.8;
                                        white-space:pre-line;">
                                {{ $replyMessage }}
                            </div>

                            <p style="margin-top:30px; font-size:15px;
                                      line-height:1.7;">
                                Thank you for choosing Troy Aviation.
                                Please contact us if you require any
                                further assistance.
                            </p>

                            <p style="margin-top:25px; font-size:14px;">
                                Kind regards,<br>
                                <strong>Troy Aviation Support Team</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f8fafc; padding:22px;
                                   text-align:center; color:#64748b;
                                   font-size:12px;">

                            <p style="margin:0;">
                                &copy; {{ date('Y') }} Troy Aviation.
                                All rights reserved.
                            </p>

                            <p style="margin:8px 0 0;">
                                This email was sent in response to your enquiry.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
