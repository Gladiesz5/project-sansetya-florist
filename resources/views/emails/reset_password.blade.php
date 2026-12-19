<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color:#4b303b; line-height:1.6;">
    <h2 style="color:#b03a5b;">Sansetya Florist</h2>
    <p>Halo {{ $nama }},</p>
    <p>Kami menerima permintaan untuk mengatur ulang password akun Anda. Klik tombol di bawah untuk membuat password baru:</p>
    <p>
        <a href="{{ $tautan }}"
           style="display:inline-block;background:#b03a5b;color:#fff;padding:10px 22px;border-radius:8px;text-decoration:none;">
            Atur Ulang Password
        </a>
    </p>
    <p>Tautan ini hanya dapat digunakan satu kali dan berlaku selama {{ $menit }} menit.</p>
    <p style="font-size:12px;color:#8a7780;">
        Jika tombol tidak berfungsi, salin tautan berikut ke browser:<br>{{ $tautan }}
    </p>
    <p style="font-size:12px;color:#8a7780;">Jika Anda tidak merasa meminta reset password, abaikan email ini.</p>
</body>
</html>
