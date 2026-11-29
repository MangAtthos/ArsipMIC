<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Guru SIARSIP Berhasil Terdaftar & Aktif</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #334155; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f8fafc; padding: 30px 15px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #059669 0%, #047857 100%); padding: 32px 30px; text-align: center;">
                            <div style="display: inline-block; padding: 8px 16px; background-color: rgba(255, 255, 255, 0.18); border-radius: 9999px; margin-bottom: 12px;">
                                <span style="color: #d1fae5; font-size: 12px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;">AKUN BERHASIL TERVERIFIKASI & AKTIF</span>
                            </div>
                            <h1 style="color: #ffffff; font-size: 24px; font-weight: 800; margin: 0; line-height: 1.3;">Selamat! Akun Anda Berhasil Terdaftar</h1>
                            <p style="color: #a7f3d0; font-size: 13px; margin: 6px 0 0 0;">Portal Repositori Arsip MIC Samarinda</p>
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
                                Kabar baik! Email Anda telah berhasil diverifikasi dan akun Anda kini resmi <strong>terdaftar serta berstatus aktif</strong>. Anda memiliki hak akses penuh untuk masuk ke sistem, mengunggah berkas bukti fisik, dan mengelola arsip di portal <strong>SIARSIP MIC</strong>.
                            </p>

                            <!-- Success Banner -->
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 12px; margin: 0 0 24px 0;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <div style="font-size: 13px; font-weight: 700; color: #065f46; margin-bottom: 4px;">
                                            ✅ Status Akun: Aktif & Siap Digunakan
                                        </div>
                                        <div style="font-size: 13px; color: #047857; line-height: 1.5;">
                                            Pendaftaran telah selesai diverifikasi. Anda dapat langsung masuk menggunakan nama pengguna (username) dan kata sandi Anda.
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <!-- Account Details Table -->
                            <div style="font-size: 13px; font-weight: 700; color: #0f172a; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">
                                Rincian Akun Terdaftar
                            </div>
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; margin-bottom: 24px;">
                                <tr style="background-color: #f8fafc;">
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; width: 35%; border-bottom: 1px solid #e2e8f0;">Nama Lengkap</td>
                                    <td style="padding: 10px 16px; font-size: 13px; font-weight: 700; color: #1e293b; border-bottom: 1px solid #e2e8f0;">{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Nama Pengguna (Username)</td>
                                    <td style="padding: 10px 16px; font-size: 14px; font-weight: 700; color: #047857; font-family: monospace; border-bottom: 1px solid #e2e8f0;">{{ $user->username }}</td>
                                </tr>
                                <tr style="background-color: #f8fafc;">
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Alamat Email</td>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #1e293b; border-bottom: 1px solid #e2e8f0;">{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Peran Akun</td>
                                    <td style="padding: 10px 16px; font-size: 13px; font-weight: 600; color: #1e293b; border-bottom: 1px solid #e2e8f0;">Guru / Tenaga Pengajar</td>
                                </tr>
                                <tr style="background-color: #f8fafc;">
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b;">Waktu Terverifikasi</td>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #1e293b;">{{ now()->translatedFormat('d F Y, H:i') }} WIB</td>
                                </tr>
                            </table>

                            <!-- CTA Button -->
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="margin: 28px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('login') }}" style="display: inline-block; background-color: #059669; color: #ffffff; text-decoration: none; padding: 13px 32px; border-radius: 10px; font-size: 14px; font-weight: 700; box-shadow: 0 4px 6px -1px rgba(5, 150, 105, 0.35);">
                                            Masuk ke Portal SIARSIP Sekarang →
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #64748b; text-align: center;">
                                Demi keamanan, jangan pernah memberitahukan kata sandi Anda kepada siapa pun.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f1f5f9; padding: 20px 30px; text-align: center; border-top: 1px solid #e2e8f0;">
                            <p style="margin: 0 0 6px 0; font-size: 12px; font-weight: 600; color: #475569;">
                                Sistem Informasi Arsip & Dokumen Digital (SIARSIP)
                            </p>
                            <p style="margin: 0; font-size: 11px; color: #94a3b8; line-height: 1.4;">
                                Pondok Pesantren Muslimin Indonesia Center (MIC) Samarinda<br>
                                Email otomatis - tidak perlu membalas pesan ini.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
