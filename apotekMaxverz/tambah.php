<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $kode_obat = mysqli_real_escape_string($conn, $_POST['kode_obat']);
    $nama_obat = mysqli_real_escape_string($conn, $_POST['nama_obat']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
    $tanggal_kadaluarsa = mysqli_real_escape_string($conn, $_POST['tanggal_kadaluarsa']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $query = "INSERT INTO obat (kode_obat, nama_obat, kategori, harga, stok, satuan, tanggal_kadaluarsa, deskripsi) 
              VALUES ('$kode_obat', '$nama_obat', '$kategori', '$harga', '$stok', '$satuan', '$tanggal_kadaluarsa', '$deskripsi')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?pesan=tambah");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Obat - Apotek</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 600;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
            margin-left: 10px;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .form-actions {
            margin-top: 30px;
            text-align: center;
        }
        
        .required {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Tambah Data Obat</h1>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Kode Obat <span class="required">*</span></label>
                <input type="text" name="kode_obat" required placeholder="Contoh: OBT006">
            </div>
            
            <div class="form-group">
                <label>Nama Obat <span class="required">*</span></label>
                <input type="text" name="nama_obat" required placeholder="Contoh: Paracetamol 500mg">
            </div>
            
            <div class="form-group">
                <label>Kategori <span class="required">*</span></label>
                <select name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Tablet">Tablet</option>
                    <option value="Kapsul">Kapsul</option>
                    <option value="Sirup">Sirup</option>
                    <option value="Salep">Salep</option>
                    <option value="Injeksi">Injeksi</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Harga (Rp) <span class="required">*</span></label>
                <input type="number" name="harga" required placeholder="Contoh: 15000" min="0" step="0.01">
            </div>
            
            <div class="form-group">
                <label>Stok <span class="required">*</span></label>
                <input type="number" name="stok" required placeholder="Contoh: 100" min="0">
            </div>
            
            <div class="form-group">
                <label>Satuan <span class="required">*</span></label>
                <input type="text" name="satuan" required placeholder="Contoh: Strip, Botol, Tube">
            </div>
            
            <div class="form-group">
                <label>Tanggal Kadaluarsa <span class="required">*</span></label>
                <input type="date" name="tanggal_kadaluarsa" required>
            </div>
            
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" placeholder="Deskripsi obat (opsional)"></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" name="submit" class="btn btn-primary">💾 Simpan Data</button>
                <a href="index.php" class="btn btn-secondary">❌ Batal</a>
            </div>
        </form>
    </div>
</body>
</html>