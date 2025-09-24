<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas2 PHP Dasar</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class = "bg-light">
    <div class = "container mt-4">
        <h2 class="pb-2 mb-4 border-bottom">Daftar Buah-buahan</h2>
        <div class = "row">
            <?php

            // Array daftar buah
            $buah = [
                ["nama" => "Mangga", "deskripsi" => "Manis, kadang kecut"],
                ["nama" => "Jeruk", "deskripsi" => "Kecil"],
                ["nama" => "Alpukat", "deskripsi" => "Biasa aja"]
            ];

            // Looping data buah
            foreach ($buah as $b) {
                if ($b["nama"] == "Jeruk") {
                    $warna = "bg-warning text-dark"; // membuat background kuning dan text hitam
                } else {
                    $warna = "border"; // default putih
                }
            ?>

            <div class = "col-md-3">
                <div class = "card mb-3 <?php echo $warna; ?>">
                    <div class = "card-body">
                        <h5 class = "card-title"><?php echo $b["nama"]; ?></h5>
                        <p class = "card-text"><?php echo $b["deskripsi"]; ?></p>
                    </div>
                </div>
            </div>

            <?php         
            }
            ?>
    </div>
</div>
</body>
</html>
