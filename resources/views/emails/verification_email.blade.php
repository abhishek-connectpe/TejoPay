<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Email Verification - RafiFintech</title>
    <link href="https://fonts.googleapis.com/css2?family=Gidole&display=swap" rel="stylesheet">
</head>
<body style="margin: 0; padding: 0; font-family: 'Gidole', Arial, sans-serif; background-color: #f0f4f8;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width: 100%; background-color: #f0f4f8;">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table role="presentation" width="100%" max-width="600" cellspacing="0" cellpadding="0" border="0" style="width: 100%; max-width: 600px; background-color: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style=" padding: 20px; text-align: center;">
                            <img src="{{ asset('/media/logos/logo.jpeg') }}" alt="RafiFintech Logo" style="max-height: 80px; max-width: 200px; border-radius: 10px;" />
                        </td>
                       
                    </tr>
                  <hr style="
    border: none;
    height: 1px;
    background: #e0e7ff;
   
    box-shadow: 0 1px 3px rgba(0,0,0,0.12);
"/>
                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px 30px; text-align: center;">
                            <h1 style="color: #1e3a8a; font-size: 24px; margin-bottom: 20px;">Verify Your Email</h1>
                            
                            <p style="color: #4b5563; font-size: 16px; line-height: 1.6; margin-bottom: 30px;">
                                Welcome to RafiFintech! To complete your account setup, please verify your email address by clicking the button below.
                            </p>
                            
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center">
                                <tr>
                                    <td style="border-radius: 8px; background-color: #2563eb;">
                                        <a href="{{ $verificationUrl }}" style="display: inline-block; color: white; padding: 12px 24px; font-size: 16px; text-decoration: none; border-radius: 8px;">
                                            Verify Email Address
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f3f4f6; padding: 20px; text-align: center; font-size: 12px; color: #6b7280;">
                            <p style="margin: 0;">
                                If you did not request this verification, please ignore this email or contact our support team.
                            </p>
                            <p style="margin-top: 10px;">
                                © {{ date('Y') }} RafiFintech. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>