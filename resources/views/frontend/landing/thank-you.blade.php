<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thank You | Elitepross</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body { background: #f8fafc; }
        .landing-wrapper { min-height: 100vh; display: flex; align-items: center; padding: 30px 0; }
        .glass { background: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.3); backdrop-filter: blur(10px); box-shadow: 0 8px 32px rgba(0,0,0,0.08); border-radius: 16px; }
        .brand { color:#9144ff }
        .cta-btn { background:#9144ff; color:#fff; border:none; border-radius:10px; padding:12px 18px; font-weight:600; }
        .cta-btn:hover { background:#7c3aed; }
    </style>
</head>
<body>
<div class="landing-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="glass p-5 text-center">
                    <div class="mb-3">
                        <div class="badge" style="background:#9144ff;color:#fff;border-radius:20px;padding:6px 12px;font-weight:600;">Thank You</div>
                    </div>
                    <h1 style="font-weight:800;" class="mb-2">We’ve received your request</h1>
                    <p class="text-muted mb-4">Our team will reach out shortly with details about {{ $page->course?->title }}.</p>
                    <a href="{{ route('course.details', [$page->course?->id, $page->course?->slug]) }}" class="cta-btn">View Course</a>
                    <div class="mt-4 small text-muted">Prefer chatting? Find us on WhatsApp, Telegram, or Messenger from the site footer.</div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

