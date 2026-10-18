<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun Guru Berhasil</title>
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
                                <span style="color: #ccfbf1; font-size: 12px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;">SIARSIP MIC SURYANATA</span>
                            </div>
                            <h1 style="color: #ffffff; font-size: 22px; font-weight: 800; margin: 0; line-height: 1.3;">Pendaftaran Akun Diterima</h1>
                            <p style="color: #99f6e4; font-size: 13px; margin: 6px 0 0 0;">Repositori Akreditasi Madrasah & Pondok Pesantren</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px 30px;">
                            <p style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.6; color: #1e293b;">
                                <strong>Assalamu'alaikum Wr. Wb.</strong>,<br>
                                Yth. <strong>{{ $user->name }}</strong>,
                            </p>
                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                Terima kasih telah mendaftarkan akun Anda di portal <strong>SIARSIP MIC Suryanata</strong>. Data pendaftaran dan berkas KTP Anda telah berhasil kami simpan ke dalam sistem.
                            </p>

                            <!-- Status Box -->
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; margin: 0 0 24px 0;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <div style="font-size: 13px; font-weight: 700; color: #92400e; margin-bottom: 4px;">
                                            ⏳ Status Akun: Menunggu Persetujuan (Pending ACC)
                                        </div>
                                        <div style="font-size: 13px; color: #b45309; line-height: 1.5;">
                                            Sesuai prosedur keamanan repositori madrasah, akun Anda sedang dalam tahap verifikasi oleh Administrator. Anda akan menerima email pemberitahuan otomatis segera setelah akun disetujui.
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <!-- Account Details Table -->
                            <div style="font-size: 13px; font-weight: 700; color: #0f172a; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">
                                Rincian Pendaftaran Anda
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
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Email Terdaftar</td>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #1e293b; border-bottom: 1px solid #e2e8f0;">{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b;">Waktu Pendaftaran</td>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #1e293b;">{{ now()->translatedFormat('d F Y, H:i') }} WIB</td>
                                </tr>
                            </table>

                            <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #64748b;">
                                Jika Anda merasa tidak pernah melakukan pendaftaran ini atau memiliki pertanyaan, silakan hubungi bagian Administrasi Pesantren/Madrasah.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f1f5f9; padding: 20px 30px; text-align: center; border-top: 1px solid #e2e8f0;">
                            <p style="margin: 0 0 6px 0; font-size: 12px; font-weight: 600; color: #475569;">
                                Sistem Informasi Arsip & Akreditasi (SIARSIP)
                            </p>
                            <p style="margin: 0; font-size: 11px; color: #94a3b8; line-height: 1.4;">
                                Pondok Pesantren & Madrasah Istiqamah Cianjur (MIC) Suryanata<br>
                                Email ini dibuat secara otomatis oleh sistem, mohon tidak membalas email ini secara langsung.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
