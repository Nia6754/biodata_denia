<?php

// Variabel kondisi
$makanTelur = true;
$minumAlkohol = false;
$minumSusu = true;
$makanDaging = true;
$makanKacang = true;
$makanIkan = true;
$olahraga = true;
$jagaPolaMakan = true;

// 1. Hanya satu kondisi positif
if($makanTelur){
    echo "Protein di dalam tubuh saya akan cukup.<br>";
}

// 2. Hanya satu kondisi negatif
if($minumAlkohol){
    echo "Asupan protein dalam tubuh saya akan berkurang.<br>";
}

// 3. Dua kondisi
if($makanTelur && $minumSusu){
    echo "Kebutuhan protein tubuh saya akan terpenuhi.<br>";
}

// 4. Lebih dari 5 kondisi
if($makanTelur && $minumSusu && $makanDaging && $makanKacang && $makanIkan && $olahraga){
    echo "Tubuh saya akan sehat dan kebutuhan protein terpenuhi dengan optimal.<br>";
}

// 5. Kondisi bersarang (nested if)
if($jagaPolaMakan){
    if($makanTelur){
        if(!$minumAlkohol){
            echo "Protein dalam tubuh saya akan tetap tercukupi dan terjaga dengan baik.<br>";
        }
    }
}

// 6. Menggunakan syarat DAN
if($makanTelur && !$minumAlkohol){
    echo "Kadar protein dalam tubuh saya akan tetap stabil.<br>";
}

// 7. Menggunakan syarat ATAU
if($makanTelur || $makanDaging || $makanKacang || $makanIkan){
    echo "Kebutuhan protein tubuh saya akan tetap terpenuhi.<br>";
}

?>