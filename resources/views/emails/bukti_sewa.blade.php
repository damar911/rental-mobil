<!DOCTYPE html>
<html>
<head>
    <title>Bukti Transaksi - CarShare</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
    
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        
        {{-- HEADER --}}
        <div style="text-align: center; border-bottom: 2px solid #0d6efd; padding-bottom: 20px; margin-bottom: 20px;">
            <h2 style="color: #0d6efd; margin: 0;">carShare</h2>
            <p style="color: #555; margin: 5px 0 0;">Bukti Pemesanan Sewa Mobil</p>
        </div>

        {{-- SALAM PEMBUKA --}}
        <p>Halo <strong>{{ $details['nama_pelanggan'] }}</strong>,</p>
        <p>Terima kasih telah melakukan pemesanan di carShare. Berikut adalah rincian pesanan Anda:</p>

        {{-- DETAIL PESANAN --}}
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #eee;"><strong>Unit Mobil</strong></td>
                <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right;">{{ $details['mobil'] }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #eee;"><strong>Tanggal Sewa</strong></td>
                <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right;">{{ \Carbon\Carbon::parse($details['tgl_sewa'])->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #eee;"><strong>Tanggal Kembali</strong></td>
                <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right;">{{ \Carbon\Carbon::parse($details['tgl_kembali'])->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #eee;"><strong>Durasi</strong></td>
                <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right;">{{ $details['lama_sewa'] }} Hari</td>
            </tr>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #eee;"><strong>Status</strong></td>
                <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right; color: orange; font-weight: bold;">{{ $details['status'] }}</td>
            </tr>
        </table>

        {{-- TOTAL HARGA --}}
        <div style="background-color: #e7f1ff; padding: 15px; text-align: center; border-radius: 5px; margin-top: 20px;">
            <p style="margin: 0; font-size: 14px; color: #555;">Total Tagihan</p>
            <h2 style="margin: 5px 0 0; color: #0d6efd;">Rp {{ number_format($details['total_tagihan'], 0, ',', '.') }}</h2>
        </div>

        {{-- FOOTER --}}
        <div style="margin-top: 30px; font-size: 12px; color: #aaa; text-align: center;">
            <p>*Harap tunjukkan email ini saat pengambilan kendaraan.</p>
            <p>&copy; {{ date('Y') }} CarShare Indonesia.</p>
        </div>

    </div>

</body>
</html>