<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Token Voting Anda</title>
</head>
@php
    $siteName = \App\Models\SiteSetting::current()->site_name ?? 'E-Voting PPI Sakarya';
@endphp
<body style="margin:0;padding:0;background-color:#f4ead8;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#2b1608;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background-color:#fffdf9;border:1px solid #d7a764;border-radius:16px;overflow:hidden;">
                <tr>
                    <td style="background-color:#381c0a;border-bottom:3px solid #d7a764;padding:22px 28px;color:#faeed7;">
                        <p style="margin:0;font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#f4c586;">{{ $siteName }}</p>
                        <h1 style="margin:6px 0 0;font-size:20px;line-height:1.35;font-weight:700;color:#faeed7;">{{ $election->election_title }}</h1>
                    </td>
                </tr>
                <tr>
                    <td style="padding:26px 28px;">
                        <p style="margin:0 0 12px;font-size:15px;line-height:1.6;color:#2b1608;">
                            Halo, <strong>{{ $voter->name }}</strong>.
                        </p>
                        <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#6e4e35;">
                            Berikut adalah token unik Anda untuk masuk ke bilik suara pada pemilihan <strong>{{ $election->election_title }}</strong>:
                        </p>

                        <div style="margin:0 0 22px;padding:18px;background-color:#faf1e1;border:1px dashed #c8964e;border-radius:12px;text-align:center;">
                            <p style="margin:0 0 6px;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#8c5a26;">Token Login Anda</p>
                            <p style="margin:0;font-family:'Courier New',Courier,monospace;font-size:28px;font-weight:800;letter-spacing:0.22em;color:#2b1608;">{{ $voter->token }}</p>
                        </div>

                        <p style="margin:0 0 22px;text-align:center;">
                            <a href="{{ route('home') }}" style="display:inline-block;padding:12px 24px;background-color:#9a5b13;background-image:linear-gradient(135deg,#a8671b,#7c460d);border:1px solid #d7a764;color:#fffdf9;text-decoration:none;font-size:14px;font-weight:700;border-radius:10px;">
                                Buka Halaman Voting ({{ parse_url(config('app.url'), PHP_URL_HOST) ?: 'pemilu.tech' }})
                            </a>
                        </p>

                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#faf1e1;border:1px solid #e6d1b1;border-radius:10px;padding:14px 16px;font-size:13px;line-height:1.6;color:#4a2810;">
                            <tr>
                                <td>
                                    <strong style="color:#2b1608;">Jadwal Pemilihan:</strong><br>
                                    {{ \App\Support\DualTime::range($election->start_time, $election->end_time) }}
                                </td>
                            </tr>
                        </table>

                        <p style="margin:18px 0 0;font-size:12px;line-height:1.6;color:#6e4e35;">
                            <strong style="color:#2b1608;">Penting:</strong> Token bersifat rahasia pribadi dan hanya dapat digunakan satu kali memilih. Jangan bagikan token ini kepada siapa pun.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:15px 28px;background-color:#f8eedc;border-top:1px solid #e6d1b1;font-size:12px;color:#6e4e35;">
                        Dikirim otomatis oleh sistem {{ $election->election_title }} ({{ config('app.url') }}).
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
