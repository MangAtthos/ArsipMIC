<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode Verifikasi Akun Guru</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #334155; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f8fafc; padding: 30px 15px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #0f766e 0%, #134e4a 100%); padding: 32px 30px; text-align: center;">
                            <div style="display: inline-block; padding: 8px 16px; background-color: rgba(255, 255, 255, 0.15); border-radius: 9999px; margin-bottom: 12px;">
                                <span style="color: #ccfbf1; font-size: 12px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;">SIARSIP MIC SAMARINDA</span>
                            </div>
                            <h1 style="color: #ffffff; font-size: 22px; font-weight: 800; margin: 0; line-height: 1.3;">Kode Verifikasi Pendaftaran</h1>
                            <p style="color: #99f6e4; font-size: 13px; margin: 6px 0 0 0;">Repositori Dokumen Akreditasi Ponpes Muslimin Indonesia Center</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px 30px;">
                            <p style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.6; color: #1e293b;">
                                <strong>Assalamu'alaikum Wr. Wb.</strong>,<br>
                                Yth. <strong>{{ $user->name }}</strong>,
                            </p>
                            <p style="margin: 0 0 24px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                Terima kasih telah mendaftarkan akun di portal <strong>SIARSIP MIC</strong>. Untuk menyelesaikan pendaftaran dan langsung mengaktifkan akun Anda secara otomatis, gunakan kode verifikasi 6-digit di bawah ini:
                            </p>

                            <!-- Verification Code Box -->
                            <div style="text-align: center; margin: 28px 0; padding: 24px 20px; background: linear-gradient(180deg, #f0fdfa 0%, #ffffff 100%); border: 2px dashed #0d9488; border-radius: 16px;">
                                <div style="font-size: 11px; font-weight: 700; color: #0f766e; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 8px;">
                                    Kode Verifikasi Pendaftaran Anda
                                </div>
                                <div style="font-size: 38px; font-weight: 900; letter-spacing: 10px; color: #0f766e; font-family: 'Courier New', Courier, monospace; margin: 6px 0;">
                                    {{ $code }}
                                </div>
                                <div style="font-size: 12px; font-weight: 600; color: #b45309; margin-top: 10px;">
                                    ⏳ Berlaku selama 15 menit ke depan
                                </div>
                            </div>

                            <p style="margin: 0 0 24px 0; font-size: 13px; line-height: 1.6; color: #64748b;">
                                Masukkan kode di atas pada halaman verifikasi pendaftaran di browser Anda. Setelah kode berhasil diverifikasi, akun Anda langsung berstatus <strong>Aktif</strong> dan Anda dapat langsung login untuk mengunggah dokumen akreditasi.
                            </p>

                            <!-- Account Details Table -->
                            <div style="font-size: 13px; font-weight: 700; color: #0f172a; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">
                                Informasi Pendaftaran
                            </div>
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; margin-bottom: 24px;">
                                <tr style="background-color: #f8fafc;">
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; width: 35%; border-bottom: 1px solid #e2e8f0;">Nama Lengkap</td>
                                    <td style="padding: 10px 16px; font-size: 13px; font-weight: 600; color: #1e293b; border-bottom: 1px solid #e2e8f0;">{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Username</td>
                                    <td style="padding: 10px 16px; font-size: 13px; font-weight: 600; color: #0f766e; font-family: monospace; border-bottom: 1px solid #e2e8f0;">{{ $user->username }}</td>
                                </tr>
                                <tr style="background-color: #f8fafc;">
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Email</td>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #1e293b; border-bottom: 1px solid #e2e8f0;">{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b;">Waktu Pengiriman</td>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #1e293b;">{{ now()->translatedFormat('d F Y, H:i') }} WIB</td>
                                </tr>
                            </table>

                            <!-- Security Warning -->
                            <div style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 12px 16px; font-size: 12px; color: #92400e; line-height: 1.5;">
                                ⚠️ <strong>Peringatan Keamanan:</strong> Demi keamanan akun, jangan pernah memberitahukan atau meneruskan kode verifikasi ini kepada orang lain.
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f1f5f9; padding: 20px 30px; text-align: center; border-top: 1px solid #e2e8f0;">
                            <p style="margin: 0 0 6px 0; font-size: 12px; font-weight: 600; color: #475569;">
                                Sistem Informasi Arsip & Akreditasi (SIARSIP)
                            </p>
                            <p style="margin: 0; font-size: 11px; color: #94a3b8; line-height: 1.4;">
                                Pondok Pesantren Muslimin Indonesia Center (MIC) Samarinda<br>
                                Email otomatis dari sistem, mohon untuk tidak membalas email ini secara langsung.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

