<!DOCTYPE html>
<html>
<head>
    <style>
        body { margin:0; padding:20px; background:#f0f2f5; font-family:Arial; }
        .card { max-width:400px; margin:auto; background:white; padding:30px; border-radius:16px; box-shadow:0 8px 25px rgba(0,0,0,0.1); text-align:center; }
        .emoji { font-size:48px; margin-bottom:10px; }
        .title { color:#333; font-size:20px; margin-bottom:10px; }
        .hi { color:#666; margin-bottom:25px; }
        .otp { font-size:52px; font-weight:bold; color:#003399; letter-spacing:12px; margin:25px 0; padding:15px; background:#f8fafc; border-radius:12px; border:2px dashed #cbd5e1; }
        .note { color:#888; font-size:13px; margin-top:20px; padding-top:15px; border-top:1px solid #eee; }
        .brand { color:#003399; font-weight:bold; margin-top:15px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="emoji">🔐</div>
        <div class="title">Delivery Verification</div>
        <div class="hi">Hi {{ $name ?? 'Customer' }}, here's your code:</div>
        <div class="otp">{{ $otp }}</div>
        <div>Give this to your delivery agent</div>
        <div class="note">For security, don't share this code with anyone else.</div>
        <div class="brand">{{ config('app.name') }}</div>
    </div>
</body>
</html>