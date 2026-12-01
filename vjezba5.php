<?php
$cijena = 450;
echo $cijena;          
var_dump($cijena);     
var_dump("450");       
?>

<?php
$ukupno_minuta = 135;
$sati = intdiv($ukupno_minuta, 60);
$minute = $ukupno_minuta % 60;
echo $sati . " h " . $minute . " min";
?>

<?php
$nazivTvrtke = "SigurnaMreža d.o.o.";
echo strlen($nazivTvrtke) . "<br>";      
echo mb_strlen($nazivTvrtke) . "<br>";    
echo strtoupper($nazivTvrtke) . "<br>";    
echo mb_strtoupper($nazivTvrtke) . "<br>"; 
?>