<?php
    echo "Hello World";

    $nim = "1202230062";
    $name = "sita";

    echo "NIM: ", $nim;
    echo "\nNama : ", $name;
?>
<?php
    define(constant_name: "NAMA", value: "Jhon doe");
    define(constant_name: "NIM", value: "007");
    echo "Nama: " , NAMA;
    echo "NIM: " , NIM;
?>

<!-- Konstanta -->
 <h2>Ini Materi Konstanta</h2>
    <pre>
        <?php
            define(constant_name: "UNIV", value: "Univ Telkom Surabaya");
             echo "Selamat Datang di ", UNIV;
        ?>
     </pre>
  
<!-- Operator -->
<h2>Tes Operator</h2>
    <pre>
        <?php
        $a = 10;
        $b = 5;
        echo "Tambah: ", ($a + $b) , "<br>";
        echo "Kurang: ", ($a - $b) , "<br>";
        echo "Bagi: ", ($a / $b) , "<br>";
        echo "kali: ", ($a * $b) , "<br>";            
        ?>

    </pre>

<!-- Kondisi -->
 <h2>Kondisi</h2>
 <pre>
    <?php
        $nilai = 85;
        if($nilai >= 75){
            echo "Selamat Anda Cumlaude ";
        }else{
            echo "NT GAESS";
        }
        echo "<br>";

        $grade = "B";
        switch ($grade) {
            case 'A': echo "Bor is winning"; break;
            case 'B': echo "Yang penting lulus"; break;
            default: echo "Belajar lagi"; break;
        }
    ?>
 </pre>

 <!-- Looping -->
  <h2>Perulangan</h2>
  <pre>
    <?php
        for ($i = 1; $i <= 5; $i++){
            echo "Matc ke-$i <br>";
        }
        echo"<br>";

        $i = 1;
        while ($i <= 3){
            echo "Angka: $i", "<br>";
            $i++;
        }
        echo "<br>";

        $warna = ["Merah", "Hijau", "Biru"];
        foreach($warna as $w){
            echo $w, "<br>";
        }
    ?>
  </pre>
  <!-- Function -->
   <h2>Fungsi</h2>
   <pre>
        <?php
            function LuasSegitiga($alas, $tinggi){
                return  0.5 * $alas*$tinggi;
            };
            echo "Luas Segitiga (alas=50, tinggi=10): "
            .LuasSegitiga(alas: 50, tinggi: 10);
        ?>
   </pre>

   <!-- Array -->
    <h2>Array-List</h2>
    <pre>
        <?php
            $buah = ["Apel", "Apel", "Apel"];
            echo "Buah Pertama: ", $buah[0], "<br>";

            $mhs = [
                "nama"=>"Jhon Doe",
                "nim"=>"001",
                "jurusan"=>"DKV",
            ];
            echo "Nama Mahasiswa: " ,$mhs["nama"];
        ?>
    </pre>

