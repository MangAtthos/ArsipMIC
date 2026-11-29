 <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Akun Guru Baru Berhasil Terdaftar</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #334155; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f8fafc; padding: 30px 15px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); padding: 32px 30px; text-align: center;">
                            <div style="display: inline-block; padding: 8px 16px; background-color: rgba(255, 255, 255, 0.15); border-radius: 9999px; margin-bottom: 12px;">
                                <span style="color: #e0f2fe; font-size: 12px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;">PANEL ADMINISTRATOR &bull; PEMBERITAHUAN</span>
                            </div>
                            <h1 style="color: #ffffff; font-size: 22px; font-weight: 800; margin: 0; line-height: 1.3;">Akun Guru Baru Berhasil Terdaftar</h1>
                            <p style="color: #bae6fd; font-size: 13px; margin: 6px 0 0 0;">Telah Terverifikasi Kode Email &bull; Status Aktif</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px 30px;">
                            <p style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.6; color: #1e293b;">
                                <strong>Assalamu'alaikum Wr. Wb.</strong>,<br>
                                Yth. <strong>Administrator SIARSIP</strong>,
                            </p>
                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                Pemberitahuan bahwa terdapat akun Guru/Ustadz baru yang telah menyelesaikan verifikasi email dan <strong>berhasil terdaftar serta aktif</strong> di portal repositori SIARSIP Pondok Pesantren MIC Samarinda.
                            </p>

                            <!-- Candidate Details Table -->
                            <div style="font-size: 13px; font-weight: 700; color: #0f172a; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">
                                Rincian Guru Terdaftar
                            </div>
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; margin-bottom: 24px;">
                                <tr style="background-color: #f8fafc;">
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; width: 35%; border-bottom: 1px solid #e2e8f0;">Nama Guru</td>
                                    <td style="padding: 10px 16px; font-size: 13px; font-weight: 700; color: #1e293b; border-bottom: 1px solid #e2e8f0;">{{ $guru->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Username</td>
                                    <td style="padding: 10px 16px; font-size: 13px; font-weight: 600; color: #0369a1; font-family: monospace; border-bottom: 1px solid #e2e8f0;">{{ $guru->username }}</td>
                                </tr>
                                <tr style="background-color: #f8fafc;">
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; border-bottom: 1px solid #e2e8f0;">NIK</td>
                                    <td style="padding: 10px 16px; font-size: 13px; font-weight: 600; color: #334155; font-family: monospace; border-bottom: 1px solid #e2e8f0;">{{ $guru->nik ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Email Guru</td>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #1e293b; border-bottom: 1px solid #e2e8f0;">{{ $guru->email }}</td>
                                </tr>
                                <tr style="background-color: #f8fafc;">
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b; border-bottom: 1px solid #e2e8f0;">Status Akun</td>
                                    <td style="padding: 10px 16px; font-size: 13px; font-weight: 700; color: #059669; border-bottom: 1px solid #e2e8f0;">Aktif (Terverifikasi Otomatis)</td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #64748b;">Waktu Pendaftaran</td>
                                    <td style="padding: 10px 16px; font-size: 13px; color: #1e293b;">{{ now()->translatedFormat('d F Y, H:i') }} WIB</td>
                                </tr>
                            </table>

                            <!-- Action Button -->
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="margin: 28px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('admin.gurus.index') }}" style="display: inline-block; background-color: #0284c7; color: #ffffff; text-decoration: none; padding: 12px 28px; border-radius: 10px; font-size: 14px; font-weight: 700; box-shadow: 0 4px 6px -1px rgba(2, 132, 199, 0.3);">
                                            Lihat Data di Manajemen Guru →
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #64748b; text-align: center;">
                                Anda dapat memantau aktivitas unggahan berkas guru ini melalui menu <strong>Manajemen Guru</strong> di panel administrator.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f1f5f9; padding: 20px 30px; text-align: center; border-top: 1px solid #e2e8f0;">
                            <p style="margin: 0; font-size: 11px; color: #94a3b8; line-height: 1.4;">
                                Sistem Informasi Arsip & Dokumen Digital (SIARSIP) MIC Samarinda<br>
                                Notifikasi Otomatis Keamanan Panel Administrator
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
