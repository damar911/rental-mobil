<!DOCTYPE html>
<html>
<head><title>Order Baru Masuk</title></head>
<body>
    <h3>🔔 Pesanan Sewa Baru!</h3>
    <p>Halo Admin, ada pelanggan baru saja mengajukan sewa mobil.</p>
    <ul>
        <li><strong>Nama:</strong> {{ $details['nama_pelanggan'] }}</li>
        <li><strong>Mobil:</strong> {{ $details['mobil'] }}</li>
        <li><strong>Durasi:</strong> {{ $details['lama_sewa'] }} Hari</li>
        <li><strong>Total:</strong> Rp {{ number_format($details['total_tagihan']) }}</li>
    </ul>
    <p>Segera login ke dashboard admin untuk memverifikasi.</p>
</body>
</html>