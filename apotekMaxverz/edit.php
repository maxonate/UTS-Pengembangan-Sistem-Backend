<?php
include 'config.php';

$id = $_GET['id'];

if (isset($_POST['submit'])) {
    $kode_obat = mysqli_real_escape_string($conn, $_POST['kode_obat']);
    $nama_obat = mysqli_real_escape_string($conn, $_POST['nama_obat']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
    $tanggal_kadaluarsa = mysqli_real_escape_string($conn, $_POST['tanggal_kadaluarsa']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $query = "UPDATE obat SET 
              kode_obat='$kode_obat', 
              nama_obat='$nama_obat', 
              kategori='$kategori', 
              harga='$harga', 
              stok='$stok', 
              satuan='$satuan', 
              tanggal_kadaluarsa='$tanggal_kadaluarsa', 
              deskripsi='$deskripsi' 
              WHERE id_obat='$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?pesan=update");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$query = "SELECT * FROM obat WHERE id_obat='$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Obat - Apotek</title>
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
        
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        
        .btn-warning:hover {
            background: #e0a800;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 193, 7, 0.4);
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
        <h1>✏️ Edit Data Obat</h1>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Kode Obat <span class="required">*</span></label>
                <input type="text" name="kode_obat" value="<?php echo $data['kode_obat']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Nama Obat <span class="required">*</span></label>
                <input type="text" name="nama_obat" value="<?php echo $data['nama_obat']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Kategori <span class="required">*</span></label>
                <select name="kategori" required>
                    <option value="Tablet" <?php if($data['kategori']=='Tablet') echo 'selected'; ?>>Tablet</option>
                    <option value="Kapsul" <?php if($data['kategori']=='Kapsul') echo 'selected'; ?>>Kapsul</option>
                    <option value="Sirup" <?php if($data['kategori']=='Sirup') echo 'selected'; ?>>Sirup</option>
                    <option value="Salep" <?php if($data['kategori']=='Salep') echo 'selected'; ?>>Salep</option>
                    <option value="Injeksi" <?php if($data['kategori']=='Injeksi') echo 'selected'; ?>>Injeksi</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Harga (Rp) <span class="required">*</span></label>
                <input type="number" name="harga" value="<?php echo $data['harga']; ?>" required min="0" step="0.01">
            </div>
            
            <div class="form-group">
                <label>Stok <span class="required">*</span></label>
                <input type="number" name="stok" value="<?php echo $data['stok']; ?>" required min="0">
            </div>
            
            <div class="form-group">
                <label>Satuan <span class="required">*</span></label>
                <input type="text" name="satuan" value="<?php echo $data['satuan']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Tanggal Kadaluarsa <span class="required">*</span></label>
                <input type="date" name="tanggal_kadaluarsa" value="<?php echo $data['tanggal_kadaluarsa']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"><?php echo $data['deskripsi']; ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" name="submit" class="btn btn-warning">💾 Update Data</button>
                <a href="index.php" class="btn btn-secondary">❌ Batal</a>
            </div>
        </form>
    </div>
</body>
</html>