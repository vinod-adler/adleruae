<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Adler Talent Solutions</title>
</head>

<body style="margin:0; padding:0; background-color:#f5f5f5; font-family:Cambria, serif; font-size:11pt;">
<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center">
            <table width="700" cellpadding="0" cellspacing="0"
                   style="background:#ffffff; margin:20px auto; border-radius:6px; overflow:hidden;">
                <tr>
                    <td>
                        <a href="http://adlertalent.com/" target="_blank">
                            <img src="https://adlertalent.com/images/adler_header.png" alt="Adler Talent Solutions"
                                 style="width:100%; max-width:700px; display:block; border:0;">
                        </a>
                    </td>
                </tr>

                <tr>
                    <td style="padding:25px;">
                        <p style="margin:0 0 15px 0;">Hey Adler Team,</p>

                        <p style="margin:0 0 20px 0;">
                            <strong>{{ $contact_name }}</strong> has filled the contact form over our website.
                            Please check the below details and reach out to them:
                        </p>

                        <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;">
                            <tr>
                                <th align="left" style="border:1px solid #999;">Sr. No.</th>
                                <th align="left" style="border:1px solid #999;">Particular</th>
                                <th align="left" style="border:1px solid #999;">Remarks</th>
                            </tr>

                            <tr>
                                <td style="border:1px solid #999;">1</td>
                                <td style="border:1px solid #999;">Company</td>
                                <td style="border:1px solid #999;">{{ $company_name }}</td>
                            </tr>

                            <tr>
                                <td style="border:1px solid #999;">2</td>
                                <td style="border:1px solid #999;">Contact</td>
                                <td style="border:1px solid #999;">{{ $contact_name }}</td>
                            </tr>

                            <tr>
                                <td style="border:1px solid #999;">3</td>
                                <td style="border:1px solid #999;">Service</td>
                                <td style="border:1px solid #999;">{{ $service }}</td>
                            </tr>

                            <tr>
                                <td style="border:1px solid #999;">4</td>
                                <td style="border:1px solid #999;">Email</td>
                                <td style="border:1px solid #999;">{{ $email }}</td>
                            </tr>

                            <tr>
                                <td style="border:1px solid #999;">5</td>
                                <td style="border:1px solid #999;">Phone</td>
                                <td style="border:1px solid #999;">{{ $phone }}</td>
                            </tr>

                            <tr>
                                <td style="border:1px solid #999;">6</td>
                                <td style="border:1px solid #999;">Message</td>
                                <td style="border:1px solid #999;">{{ $msg }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td>
                        <img src="https://adlertalent.com/images/adler_footer.png" alt="Adler Talent Footer"
                             style="width:100%; max-width:700px; display:block; border:0;">
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
