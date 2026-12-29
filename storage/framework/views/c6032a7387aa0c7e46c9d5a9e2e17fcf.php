<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Drishti Verification OTP</title>
</head>
<body style="margin:0;padding:0;background-color:#0f172a;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#e2e8f0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:36px 16px;">
        <tr>
            <td align="center">
                <table width="520" cellpadding="0" cellspacing="0" style="background:#1e293b;border:1px solid #334155;border-radius:16px;padding:32px;">
                    <tr>
                        <td>
                            <div style="font-size:20px;font-weight:800;color:#ffffff;margin-bottom:8px;">Drishti Studio</div>
                            <p style="margin:0 0 20px;font-size:14px;color:#94a3b8;line-height:1.6;">
                                Hi <strong style="color:#ffffff;"><?php echo e($username); ?></strong>,<br>
                                Use the 6-digit verification code below to complete your account registration:
                            </p>
                            <div style="text-align:center;margin:24px 0;padding:18px;background:#0f172a;border:1px solid #475569;border-radius:12px;">
                                <span style="font-size:32px;font-weight:800;letter-spacing:8px;color:#c4b5fd;"><?php echo e($otp); ?></span>
                            </div>
                            <p style="margin:0;font-size:12px;color:#94a3b8;line-height:1.5;">
                                This code expires in <strong>10 minutes</strong>. If you did not request this, you can safely ignore this email.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH E:\laragon\www\1\resources\views/emails/otp.blade.php ENDPATH**/ ?>