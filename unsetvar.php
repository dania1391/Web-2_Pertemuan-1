<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unser Variabel</title>
</head>
<body>
    <?php 
    $nama = "Dania Rahma";
    unset($nama); //menghapus variabel nama
    var_dump(isset($nama)); //memunculkan kembali variabel
    ?>
</body>
</html>