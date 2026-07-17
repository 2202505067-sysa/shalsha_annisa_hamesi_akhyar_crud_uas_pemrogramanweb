<?php
include_once("config.php");
$result = mysqli_query($mysqli, "SELECT * FROM alat ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sim RS - Data Alat</title>
    <style>
        /* Gaya Dasar Tema Pink Dark */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 30px; 
            background-color: #1a1216; /* Latar belakang gelap dengan tint pink */
            color: #f5e6ec; /* Teks putih keabuan lembut */
        }

        /* Container Utama */
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: #251820; /* Box agak terang */
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(255, 20, 147, 0.15);
            border: 1px solid #3d2332;
        }

        /* Header Identitas & Judul */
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
        
        /* Style Nama & NIM Pemilik */
        .identity {
            background-color: rgba(0, 0, 0, 0.2);
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            font-size: 14px;
            border: 1px solid rgba(255, 105, 180, 0.3);
        }
        .identity span { color: #ff69b4; font-weight: bold; }

        /* Tombol Tambah Alat */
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
            box-shadow: 0 5px 15px rgba(224, 40, 148, 0.5);
        }

        /* Styling Tabel yang Rapi */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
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

        /* Styling Link Aksi (Edit & Delete) */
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

        <a href="add.php" class="btn-add">+ Tambah Alat Baru</a>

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
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>