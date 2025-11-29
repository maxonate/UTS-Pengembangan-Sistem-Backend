<?php
include 'config.php';

$id = $_GET['id'];
$query = "SELECT * FROM obat WHERE id_obat='$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Obat - Apotek</title>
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
        
        .detail-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .detail-row {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: 600;
            color: #495057;
            width: 200px;
            flex-shrink: 0;
        }
        
        .detail-value {
            color: #212529;
            flex: 1;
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
        
        .btn-warning {
            background: #ffc107;
            color: #333;
            margin-left: 10px;
        }
        
        .btn-warning:hover {
            background: #e0a800;
        }
        
        .actions {
            text-align: center;
            margin-top: 30px;
        }
        
        .badge {
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 14px;
            font-weight: bold;
        }
        
        .badge-success {
            background: #28a745;
            color: white;
        }
        
        .badge-warning {
            background: #ffc107;
            color: #333;
        }
        
        .badge-danger {
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Detail Informasi Obat</h1>
        
        <div class="detail-card">
            <div class="detail-row">
                <div class="detail-label">ID Obat:</div>
                <div class="detail-value"><?php echo $data['id_obat']; ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Kode Obat:</div>
                <div class="detail-value"><strong><?php echo $data['kode_obat']; ?></strong></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Nama Obat:</div>
                <div class="detail-value"><strong><?php echo $data['nama_obat']; ?></strong></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Kategori:</div>
                <div class="detail-value"><?php echo $data['kategori']; ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Harga:</div>
                <div class="detail-value"><strong>Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></strong></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Stok:</div>
                <div class="detail-value">
                    <?php
                    $stokClass = '';
                    if ($data['stok'] > 50) {
                        $stokClass = 'badge-success';
                    } elseif ($data['stok'] > 20) {
                        $stokClass = 'badge-warning';
                    } else {
                        $stokClass = 'badge-danger';
                    }
                    ?>
                    <span class="badge <?php echo $stokClass; ?>">
                        <?php echo $data['stok']; ?> <?php echo $data['satuan']; ?>
                    </span>
                </div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Satuan:</div>
                <div class="detail-value"><?php echo $data['satuan']; ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Tanggal Kadaluarsa:</div>
                <div class="detail-value"><?php echo date('d F Y', strtotime($data['tanggal_kadaluarsa'])); ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Deskripsi:</div>
                <div class="detail-value">
                    <?php echo $data['deskripsi'] ? $data['deskripsi'] : '<em>Tidak ada deskripsi</em>'; ?>
                </div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Dibuat pada:</div>
                <div class="detail-value"><?php echo date('d F Y, H:i', strtotime($data['created_at'])); ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Terakhir diupdate:</div>
                <div class="detail-value"><?php echo date('d F Y, H:i', strtotime($data['updated_at'])); ?></div>
            </div>
        </div>
        
        <div class="actions">
            <a href="index.php" class="btn btn-primary">⬅️ Kembali</a>
            <a href="edit.php?id=<?php echo $data['id_obat']; ?>" class="btn btn-warning">✏️ Edit Data</a>
        </div>
    </div>
</body>
</html>