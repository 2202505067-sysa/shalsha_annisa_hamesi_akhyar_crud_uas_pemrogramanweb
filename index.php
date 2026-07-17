<?php
include_once("config.php");

// Logika untuk fitur pencarian
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($mysqli, $_GET['search']);
    $query = "SELECT * FROM alat WHERE nama_alat LIKE '%$search%' OR merek LIKE '%$search%' OR lokasi LIKE '%$search%' ORDER BY id DESC";
} else {
    $query = "SELECT * FROM alat ORDER BY id DESC";
}

$result = mysqli_query($mysqli, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sim RS - Data Alat</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 30px; 
            background-color: #1a1216; 
            color: #f5e6ec; 
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: #251820; 
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(255, 20, 147, 0.15);
            border: 1px solid #3d2332;
        }
        header { 
            background: linear-gradient(135deg, #8b1e57, #bd1e7a); 
            color: white; 
            padding: 20px; 
            text-align: center; 
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(189, 30, 122, 0.4);
        }
        header h2 { margin: 0 0 10px 0; font-size: 24px; letter-spacing: 1px; }
        .identity {
            background-color: rgba(0, 0, 0, 0.2);
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            font-size: 14px;
            border: 1px solid rgba(255, 105, 180, 0.3);
        }
        .identity span { color: #ff69b4; font-weight: bold; }

        /* Baris Kontrol (Tombol + Form Cari) */
        .control-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .btn-add { 
            display: inline-block; 
            padding: 10px 20px; 
            background-color: #bd1e7a; 
            color: white; 
            text-decoration: none; 
            border-radius: 6px; 
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(189, 30, 122, 0.3);
        }
        .btn-add:hover { 
            background-color: #e02894;
            transform: translateY(-2px);
        }

        /* Form Pencarian */
        .search-form {
            display: flex;
            gap: 8px;
        }
        .search-input {
            padding: 10px 15px;
            background-color: #1f141b;
            border: 1px solid #572641;
            border-radius: 6px;
            color: #f5e6ec;
            font-family: inherit;
            outline: none;
            width: 250px;
            transition: border-color 0.3s;
        }
        .search-input:focus {
            border-color: #ff69b4;
        }
        .btn-search {
            padding: 10px 18px;
            background-color: #381b2a;
            border: 1px solid #572641;
            color: #ff69b4;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-search:hover {
            background-color: #572641;
            color: white;
        }

        /* Tabel */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            background-color: #1f141b;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #3d2332;
        }
        th { 
            background-color: #381b2a; 
            color: #ff69b4; 
            padding: 14px; 
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #572641;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }
        td { 
            padding: 12px 14px; 
            border-bottom: 1px solid #2d1a25;
            color: #e6ccd7;
            font-size: 14px;
        }
        tr:hover { 
            background-color: #2b1924; 
        }
        .action-links a {
            text-decoration: none;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 4px;
            transition: all 0.2s;
        }
        .link-edit { color: #ff69b4; }
        .link-edit:hover { background-color: rgba(255, 105, 180, 0.1); }
        .link-delete { color: #ff4d79; }
        .link-delete:hover { background-color: rgba(255, 77, 121, 0.1); }
        .divider { color: #4a2f3f; margin: 0 4px; }
        .no-data {
            text-align: center;
            padding: 20px;
            color: #a38595;
            font-style: italic;
        }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <h2>Daftar Alat Elektromedis</h2>
            <div class="identity">
                Oleh: <span>Shalsha Annisa Hamesi Akhyar</span> | NIM: <span>2202505067</span>
            </div>
        </header>

        <div class="control-row">
            <a href="add.php" class="btn-add">+ Tambah Alat Baru</a>
            
            <form action="index.php" method="get" class="search-form">
                <input type="text" name="search" class="search-input" placeholder="Cari nama, merek, lokasi..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn-search">Cari</button>
                <?php if($search != ""): ?>
                    <a href="index.php" class="btn-search" style="text-decoration:none; line-height:20px;">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama Alat</th>
                    <th>Tahun</th>
                    <th>Merek</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while($user_data = mysqli_fetch_array($result)) {
                        echo "<tr>";
                        echo "<td>".$user_data['nama_alat']."</td>";
                        echo "<td>".$user_data['tahun']."</td>";
                        echo "<td>".$user_data['merek']."</td>";
                        echo "<td>".$user_data['lokasi']."</td>";
                        echo "<td class='action-links'>
                                <a href='edit.php?id=".$user_data['id']."' class='link-edit'>Edit</a> 
                                <span class='divider'>|</span> 
                                <a href='delete.php?id=".$user_data['id']."' class='link-delete' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Delete</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='no-data'>Data alat tidak ditemukan atau masih kosong.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>