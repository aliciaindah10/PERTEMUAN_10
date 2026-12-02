<html>
    <head>
        <litle> Belajar php 2 </title>
    </head>
    <body>
        <?php
            $variable = "Hello Variable";
            class Mobil
            {
            var $warna;
            function Mobil($warna="merah") {
            $this->warna = $warna;
            }
            function getWarna() {
            return $this->warna;
            }
            }
            $object_mobil = new Mobil;
        ?>
    </body>
</html>