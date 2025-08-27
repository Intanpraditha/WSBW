<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h3>Membuat deret angka kelipatan 3 dimulai dari angka 4 <br> kemudian dikurangi 1 = 4, 12, 11, 33, 32 s/d 10 angka</h3>

    <?php
        $jumlah = 10;   // banyak angka
        $angka = 4;     // angka awal

        for ($i = 0; $i < $jumlah; $i++) {
            echo $angka;

            // kasih koma kecuali di angka terakhir
            if ($i < $jumlah - 1) {
                echo ", ";
            }

            // aturan pola
            if ($i % 2 == 0) {
                // index genap -> kali 3
                $angka = $angka * 3;
            } else {
                // index ganjil -> kurangi 1
                $angka = $angka - 1;
            }
        }
    ?>

    <h3>Membuat deret angka kelipatan 5 dimulai dari angka 1 <br> kemudian dikurangi 1 = 1, 5, 4, 20, 19 s/d 10 angka</h3>

    <?php
        $jumlah = 10;   // banyak angka
        $angka = 1;     // angka awal

        for ($i = 0; $i < $jumlah; $i++) {
            echo $angka;

            // kasih koma kecuali di angka terakhir
            if ($i < $jumlah - 1) {
                echo ", ";
            }

            // pola: genap -> kali 5, ganjil -> -1
            if ($i % 2 == 0) {
                $angka = $angka * 5;
            } else {
                $angka = $angka - 1;
            }
        }
    ?>



</body>
</html>