<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Alat</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 30px; 
            background-color: #1a1216; 
            color: #f5e6ec; 
        }
        .container {
            max-width: 500px;
            margin: 40px auto;
            background: #251820; 
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(255, 20, 147, 0.15);
            border: 1px solid #3d2332;
        }
        h2 { 
            color: #ff69b4; 
            margin-top: 0; 
            margin-bottom: 20px;
            border-bottom: 1px solid #3d2332;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #e6ccd7;
            font-size: 14px;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            background-color: #1f141b;
            border: 1px solid #572641;
            border-radius: 6px;
            color: #f5e6ec;
            box-sizing: border-box;
            outline: none;
            font-family: inherit;
        }
        .form-control:focus {
            border-color: #ff69b4;
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #bd1e7a;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn-submit:hover {
            background-color: #e02894;
        }
        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            color: #ff69b4;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-back:hover {
            text-decoration: underline;
        }
        .message {
            margin-top: 15px;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            font-size: 14px;
        }
        .success { background-color: rgba(76, 175, 80, 0.1); border: 1px solid #4CAF50; color: #4CAF50; }
    </style>
</head>
<body>

    <div class="container">
        <a href="index.php" class="btn-back">← Kembali ke Beranda</a>
        <h2>Tambah Alat Baru</h2>
        
        <form action="add.php" method="post">
            <div class="form-group">
                <label>Nama Alat</label>
                <input type="text" name="nama_alat" class="form-control" placeholder="Contoh: ECG Machine" required>
            </div>
            <div class="form-group">
                <label>Tahun</label>
                <input type="number" name="tahun" class="form-control" min="1900" max="2099" placeholder="Contoh: 2024" required>
            </div>
            <div class="form-group">
                <label>Merek</label>
                <input type="text" name="merek" class="form-control" placeholder="Contoh: GE Healthcare" required>
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="lokasi" class="form-control" placeholder="Contoh: OK 1" required>
            </div>
            <input type="submit" name="Submit" value="Simpan Alat" class="btn-submit">
        </form>

        <?php
        if(isset($_POST['Submit'])) {
            $nama_alat = $_POST['nama_alat'];
            $tahun = $_POST['tahun'];
            $merek = $_POST['merek'];
            $lokasi = $_POST['lokasi'];

            include_once("config.php");
            $result = mysqli_query($mysqli, "INSERT INTO alat(nama_alat,tahun,merek,lokasi) VALUES('$nama_alat','$tahun','$merek','$lokasi')");
            
            if($result) {
                echo "<div class='message success'>Alat berhasil ditambahkan! <a href='index.php' style='color:#4CAF50; font-weight:bold;'>Lihat Beranda</a></div>";
            }
        }
        ?>
    </div>

</body>
</html>