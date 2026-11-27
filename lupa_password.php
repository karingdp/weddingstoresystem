<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Wedding Store</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; font-family: 'Segoe UI', sans-serif; }
        .card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center; max-width: 400px; width: 100%; }
        .icon { font-size: 50px; color: #B76E79; margin-bottom: 20px; }
        .btn-wa { display: block; background: #25D366; color: white; text-decoration: none; padding: 12px; border-radius: 5px; margin-top: 10px; font-weight: bold; transition: 0.3s; }
        .btn-wa:hover { background: #128C7E; }
        .btn-back { display: block; margin-top: 15px; color: #777; text-decoration: none; font-size: 14px; }
        .btn-back:hover { color: #333; }
        .alert-box { background: #fff5f7; padding: 15px; border-radius: 5px; margin: 20px 0; border: 1px dashed #B76E79; font-size: 14px; color: #B76E79; }
    </style>
</head>
<body>

    <div class="card">
        <div class="icon"><i class="fas fa-lock"></i></div>
        <h2 style="margin-bottom: 10px; color: #333;">Lupa Password?</h2>
        <p style="color: #666; line-height: 1.6; font-size: 14px;">
            Demi keamanan data transaksi Anda, fitur reset password mandiri dinonaktifkan.
        </p>
        
        <div class="alert-box">
            Silakan hubungi Admin untuk meminta reset password akun Anda.
        </div>

        <a href="https://wa.me/6289675647937?text=Halo%20Admin%20wedding%20storesystem,%20saya%20lupa%20password%20akun%20saya.%20Mohon%20bantuannya." target="_blank" class="btn-wa">
            <i class="fab fa-whatsapp"></i> Hubungi Admin via WhatsApp
        </a>

        <a href="login.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Login
        </a>
    </div>

</body>
</html>