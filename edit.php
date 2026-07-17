<?php
include_once("config.php");

if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_alat = $_POST['nama_alat'];
    $tahun = $_POST['tahun'];
    $merek = $_POST['merek'];
    $lokasi = $_POST['lokasi'];

    $result = mysqli_query($mysqli, "UPDATE alat SET nama_alat='$nama_alat', tahun='$tahun', merek='$merek', lokasi='$lokasi' WHERE id=$id");
    
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$result = mysqli_query($mysqli, "SELECT * FROM alat WHERE id=$id");

while($user_data = mysqli_fetch_array($result)) {
    $nama_alat = $user_data['nama_alat'];
    $tahun = $user_data['tahun'];
    $merek = $user_data['merek'];
    $lokasi = $user_data['lokasi'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alat</title>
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
    </style>
</head>
<body>

    <div class="container">
        <a href="index.php" class="btn-back">← Batal dan Kembali</a>
        <h2>Edit Data Alat</h2>
        
        <form name="update_alat" method="post" action="edit.php">
            <div class="form-group">
                <label>Nama Alat</label>
                <input type="text" name="nama_alat" class="form-control" value="<?php echo $nama_alat;?>" required>
            </div>
            <div class="form-group">
                <label>Tahun</label>
                <input type="text" name="tahun" class="form-control" value="<?php echo $tahun;?>" required>
            </div>
            <div class="form-group">
                <label>Merek</label>
                <input type="text" name="merek" class="form-control" value="<?php echo $merek;?>" required>
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="lokasi" class="form-control" value="<?php echo $lokasi;?>" required>
            </div>
            
            <input type="hidden" name="id" value="<?php echo $_GET['id'];?>">
            <input type="submit" name="update" value="Perbarui Data" class="btn-submit">
        </form>
    </div>

</body>
</html>