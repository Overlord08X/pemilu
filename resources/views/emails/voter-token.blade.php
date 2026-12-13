<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Token Voting Anda</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background-color:#ffffff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;">
                <tr>
                    <td style="background-color:#4338ca;padding:24px 28px;color:#ffffff;">
                        <p style="margin:0;font-size:12px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#c7d2fe;">E-Voting Daring</p>
                        <h1 style="margin:6px 0 0;font-size:20px;line-height:1.35;font-weight:700;color:#ffffff;">{{ $election->election_title }}</h1>
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px;">
                        <p style="margin:0 0 12px;font-size:15px;line-height:1.6;">
                            Halo, <strong>{{ $voter->name }}</strong>.
                        </p>
                        <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#475569;">
                            Berikut adalah token unik Anda untuk masuk ke bilik suara pada pemilihan <strong>{{ $election->election_title }}</strong>:
                        </p>

                        <div style="margin:0 0 22px;padding:18px;background-color:#eef2ff;border:1px dashed #6366f1;border-radius:12px;text-align:center;">
                            <p style="margin:0 0 6px;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#4338ca;">Token Login Anda</p>
                            <p style="margin:0;font-family:'Courier New',Courier,monospace;font-size:28px;font-weight:800;letter-spacing:0.22em;color:#1e1b4b;">{{ $voter->token }}</p>
                        </div>

                        <p style="margin:0 0 22px;text-align:center;">
                            <a href="{{ route('home') }}" style="display:inline-block;padding:12px 24px;background-color:#4338ca;color:#ffffff;text-decoration:none;font-size:14px;font-weight:600;border-radius:10px;">
                                Buka Halaman Voting ({{ parse_url(config('app.url'), PHP_URL_HOST) ?: 'pemilu.tech' }})
                            </a>
                        </p>

                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f8fafc;border-radius:10px;padding:14px 16px;font-size:13px;line-height:1.6;color:#475569;">
                            <tr>
                                <td>
                                    <strong>Jadwal Pemilihan:</strong><br>
                                    {{ $election->start_time->translatedFormat('d F Y, H:i') }} &ndash; {{ $election->end_time->translatedFormat('d F Y, H:i') }} WIB
                                </td>
                            </tr>
                        </table>

                        <p style="margin:20px 0 0;font-size:12px;line-height:1.6;color:#64748b;">
                            <strong>Penting:</strong> Token bersifat rahasia pribadi dan hanya dapat digunakan satu kali memilih. Jangan bagikan token ini kepada siapa pun.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:16px 28px;background-color:#f8fafc;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">
                        Dikirim otomatis oleh sistem {{ $election->election_title }} ({{ config('app.url') }}).
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
