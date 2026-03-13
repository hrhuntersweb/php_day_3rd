<?php
    // Ededin tek ve cut olmasi
    function oddEvenChecker(int $elovset){
        if($elovset % 2 == 0){
            return "<br>$elovset cutdur";
        } else return "<br>$elovset tekdir";
    }

    echo oddEvenChecker(4);

    function divisionChecker(int $elovset){
        if($elovset % 3 == 0 && $elovset % 5 == 0){
            return "<br>$elovset 3 ve 5-e bolunur";
        } else return "<br>$elovset 3 ve 5-e bolunmur";
    }

    echo divisionChecker(16);

    $listimiz = [3, 5, 9, 12];

    function cemHesabla(array $ededler){
        $cem = 0;
        for($i=0;$i<count($ededler);$i++){
            $cem+=$ededler[$i];
        }

        return "<br> Cemi: $cem";
    }

    echo cemHesabla($listimiz);



      function hasilHesabla(array $ededler){
        $hasil = 1;
        for($i=0;$i<count($ededler);$i++){
            $hasil*=$ededler[$i];
        }

        return "<br> Hasil: $hasil";
    }

    echo hasilHesabla($listimiz);


 function edediOrta(array $ededler){
        $cem = 0;
        for($i=0;$i<count($ededler);$i++){
            $cem+=$ededler[$i];
        }

        return "<br> Ededi orta: " . $cem / count($ededler);
    }

    echo edediOrta($listimiz);

    function hendesiOrta(array $ededler){
         $hasil = 1;
        for($i=0;$i<count($ededler);$i++){
            $hasil*=$ededler[$i];
        }

        return "<br> Hasil: " . pow($hasil, 1/count($ededler));

    }

    echo hendesiOrta($listimiz);

    function sadeOlmasi(int $eded){
        $isPrime = true;
        for($i=2;$i<$eded;$i++){
            if($eded % $i == 0){
                $isPrime = false;
                break;
            }
        }

        if($isPrime){
            return "<br> $eded sadedir";
        } else return "<br> $eded sade deyil";
    }

    echo sadeOlmasi(8);

      function faktorialHesabla(int $eded){
        $hasil = 1;
        for($i=1;$i<=$eded;$i++){
            $hasil*=$i;
        }

        return "<br> Faktorial: $hasil";
    }

    echo faktorialHesabla(5);

    function calculateViaHeron(int $a, int $b, int $c){
        $P = ($a + $b + $c)/2;
        $S = sqrt($P*($P-$a)*($P-$b)*($P-$c));

        return "<br> $a, $b ve $c terefleri olan ucbucagin Heronla sahesi: $S";
    }
    
    echo calculateViaHeron(6, 8, 10);
?>