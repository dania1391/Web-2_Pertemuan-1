<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array di dalam Array</title>
</head>
<body>
    <?php 
    $dania = array (
        "id" => "dania",
        "nama" => "Dania Rahma",
        "age" => 30,
        "jurusan" =>[
            "prodi" => "Teknik Informatika",
            "fakultas" => "FTI"
        ]
    );
    var_dump($dania);
    ?>
</body>
</html>