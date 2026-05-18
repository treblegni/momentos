<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family:sans-serif;max-width:480px;margin:40px auto;color:#333">
  <h2 style="margin-bottom:8px">Sign in to Momentos</h2>
  <p style="color:#666">Click the link below to sign in. It expires in 15 minutes and can only be used once.</p>
  <a href="{{ $link }}" style="display:inline-block;margin:16px 0;padding:12px 24px;background:#4f46e5;color:#fff;text-decoration:none;border-radius:8px;font-weight:600">
    Sign in to Momentos
  </a>
  <p style="font-size:12px;color:#999">If you didn't request this, you can safely ignore this email.</p>
  <p style="font-size:12px;color:#bbb;word-break:break-all">{{ $link }}</p>
</body>
</html>
