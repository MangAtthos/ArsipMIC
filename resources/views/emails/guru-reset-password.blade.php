<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi Akun Guru SIARSIP</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #334155; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f8fafc; padding: 30px 15px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #0f766e 0%, #047857 100%); padding: 32px 30px; text-align: center;">
                            <div style="display: inline-block; padding: 8px 16px; background-color: rgba(255, 255, 255, 0.18); border-radius: 9999px; margin-bottom: 12px;">
                                <span style="color: #ccfbf1; font-size: 12px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;">KEAMANAN AKUN GURU</span>
                            </div>
                            <h1 style="color: #ffffff; font-size: 24px; font-weight: 800; margin: 0; line-height: 1.3;">Permintaan Atur Ulang Kata Sandi</h1>
                            <p style="color: #99f6e4; font-size: 13px; margin: 6px 0 0 0;">Portal Repositori Akreditasi MIC Samarinda</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px 30px;">
                            <p style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.6; color: #1e293b;">
                                <strong>Assalamu'alaikum Wr. Wb.</strong>,<br>
                                Yth. Ustadz/Ustadzah <strong>{{ $user->name }}</strong>,
                            </p>
                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                Kami menerima permintaan untuk mengatur ulang kata sandi bagi akun Anda pada portal <strong>SIARSIP MIC Samarinda</strong>. Silakan klik tombol di bawah ini untuk membuat kata sandi baru Anda:
                            </p>

                            <!-- Account Info Box -->
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; margin-bottom: 24px; background-color: #f8fafc;">
                                <tr>
                                    <td style="padding: 12px 18px; font-size: 13px; color: #64748b; width: 35%; border-bottom: 1px solid #e2e8f0;">Username Akun</td>
                                    <td style="padding: 12px 18px; font-size: 14px; font-weight: 700; color: #0f766e; font-family: monospace; border-bottom: 1px solid #e2e8f0;">{{ $user->username }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 18px; font-size: 13px; color: #64748b;">Email Terdaftar</td>
                                    <td style="padding: 12px 18px; font-size: 13px; color: #1e293b; font-weight: 600;">{{ $user->email }}</td>
                                </tr>
                            </table>

                            <!-- CTA Button -->
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="margin: 28px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $resetUrl }}" target="_blank" style="display: inline-block; background: linear-gradient(135deg, #0f766e 0%, #047857 100%); color: #ffffff; text-decoration: none; padding: 14px 32px; font-size: 15px; font-weight: 700; border-radius: 10px; box-shadow: 0 4px 6px -1px rgba(15, 118, 110, 0.3); letter-spacing: 0.02em;">
                                            🔑 Atur Ulang Kata Sandi Saya &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Warning Notice -->
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; margin: 0 0 20px 0;">
                                <tr>
                                    <td style="padding: 14px 18px;">
                                        <div style="font-size: 13px; font-weight: 700; color: #92400e; margin-bottom: 4px;">
                                            ⏱️ Batas Waktu Tautan (60 Menit)
                                        </div>
                                        <div style="font-size: 12px; color: #b45309; line-height: 1.5;">
                                            Tautan reset kata sandi ini hanya berlaku selama <strong>60 menit</strong> sejak email ini dikirimkan demi keamanan akun Anda. Jika kedaluwarsa, silakan ajukan permintaan ulang.
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0 0 16px 0; font-size: 12px; line-height: 1.6; color: #64748b;">
                                Jika tombol di atas tidak berfungsi, Anda dapat menyalin dan menempelkan tautan berikut ke peramban (browser) Anda:
                            </p>
                            <div style="background-color: #f1f5f9; padding: 12px 14px; border-radius: 8px; font-family: monospace; font-size: 11px; color: #0f766e; margin-bottom: 24px; border: 1px solid #e2e8f0; word-break: break-all;">
                                <a href="{{ $resetUrl }}" style="color: #0f766e; text-decoration: underline; font-weight: 700; display: block; margin-bottom: 6px;">
                                    Klik di sini untuk membuka halaman pengaturan kata sandi baru &rarr;
                                </a>
                                <span style="color: #64748b; font-size: 10px;">{{ $resetUrl }}</span>
                            </div>

                            <p style="margin: 0; font-size: 12px; line-height: 1.6; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 16px;">
                                <em>Catatan: Jika Anda tidak merasa melakukan permintaan perubahan kata sandi ini, silakan abaikan email ini. Kata sandi lama Anda akan tetap aman dan tidak akan berubah.</em>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 20px 30px; text-align: center;">
                            <p style="margin: 0 0 6px 0; font-size: 12px; font-weight: 600; color: #475569;">
                                Pondok Pesantren Muslimin Indonesia Center (MIC) Samarinda
                            </p>
                            <p style="margin: 0 0 4px 0; font-size: 11px; color: #94a3b8;">
                                Jl. Pangeran Suryanata, Kel. Air Putih, Kec. Samarinda Ulu, Kota Samarinda, Kalimantan Timur
                            </p>
                            <p style="margin: 0; font-size: 11px; color: #94a3b8;">
                                Sistem Informasi Arsip & Repositori Akreditasi Digital
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
