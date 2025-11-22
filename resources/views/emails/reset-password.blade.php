<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Reset your password</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background:#f4f6f8; margin:0; padding:24px;">
  <div style="max-width:600px; margin:0 auto; background:#ffffff; padding:28px; border-radius:8px; box-shadow:0 4px 18px rgba(0,0,0,0.06);">
    <div style="text-align:center; margin-bottom:18px;">
      <img src="{{ $logo ?? 'https://skdpl.com/aajkal-images/logo-2.png' }}" alt="Logo" style="height:72px; object-fit:contain;">
    </div>

    <h2 style="color:#111; font-size:20px; margin:0 0 12px">Reset your password</h2>

    <p style="color:#333; line-height:1.6;">
      Hello {{ $email }},<br><br>
      We received a request to reset the password for your account. Click the button below to set a new password. This link will expire in {{ $expire ?? 60 }} minutes.
    </p>

    <p style="text-align:center; margin:18px 0;">
      <a href="{{ $url }}" target="_blank" style="display:inline-block; padding:12px 22px; text-decoration:none; border-radius:6px; background:#0d6efd; color:#fff; font-weight:600;">
        Reset Password
      </a>
    </p>

    <p style="color:#555; font-size:14px; line-height:1.6;">
      If you did not request a password reset, you can safely ignore this email.
    </p>

    <hr style="border:none; border-top:1px solid #eee; margin:20px 0;">

    <p style="color:#888; font-size:13px; margin:0;">
      Regards,<br>
      <strong>Aajkal Care</strong>
    </p>

    <p style="color:#aaa; font-size:12px; margin-top:8px;">
      If the button doesn't work, paste this URL into your browser:<br>
      <a href="{{ $url }}" style="color:#0d6efd; word-break:break-all;">{{ $url }}</a>
    </p>
  </div>
</body>
</html>
