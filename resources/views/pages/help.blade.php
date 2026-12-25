<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $setting->app_name ?? 'ZingChat' }} - Help &amp; Support</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 24px 16px 40px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #f5f6fa;
            color: #222;
            line-height: 1.55;
        }
        .wrap { max-width: 640px; margin: 0 auto; }
        h1 { font-size: 22px; margin: 0 0 4px; }
        .sub { color: #6b7280; font-size: 14px; margin-bottom: 20px; }
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 14px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
        }
        .contact-label { font-size: 13px; color: #6b7280; margin-bottom: 4px; }
        .contact a { color: #4f46e5; font-weight: 600; text-decoration: none; word-break: break-all; }
        .faq-cat { font-size: 15px; font-weight: 700; margin: 0 0 8px; }
        details {
            border-top: 1px solid #eef0f4;
            padding: 10px 0;
        }
        details:first-of-type { border-top: none; }
        summary { cursor: pointer; font-weight: 600; font-size: 14px; list-style: none; }
        summary::-webkit-details-marker { display: none; }
        summary::after { content: "+"; float: right; color: #4f46e5; font-weight: 700; }
        details[open] summary::after { content: "–"; }
        .answer { font-size: 14px; color: #444; padding-top: 8px; }
        .empty { font-size: 14px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Help &amp; Support</h1>
        <div class="sub">{{ $setting->app_name ?? 'ZingChat' }} &mdash; we're here to help.</div>

        <div class="card contact">
            <div class="contact-label">Contact us</div>
            @if (!empty($setting->support_email))
                <a href="mailto:{{ $setting->support_email }}">{{ $setting->support_email }}</a>
            @else
                <span class="empty">Support email is not configured.</span>
            @endif
        </div>

        @forelse ($faqTypes as $type)
            @if (count($type->faqs) > 0)
                <div class="card">
                    <div class="faq-cat">{{ $type->title }}</div>
                    @foreach ($type->faqs as $faq)
                        <details>
                            <summary>{{ $faq->question }}</summary>
                            <div class="answer">{!! nl2br(e($faq->answer)) !!}</div>
                        </details>
                    @endforeach
                </div>
            @endif
        @empty
            <div class="card">
                <div class="empty">No FAQs available yet. Please contact us using the email above for any help.</div>
            </div>
        @endforelse
    </div>
</body>
</html>
