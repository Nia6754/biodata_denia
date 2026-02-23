<?php
$nama = "Denia"; //nama saya sendiri digunakan untuk menandai di jadwal piket

// jadwal mapel
$senin = ["Matematika","Matematika","Sejarah","PABP","PABP","PABP","Bahasa Inggris","Bahasa Inggris","Bahasa Indonesia","Bahasa Indonesia"];
$selasa = ["IPAS","IPAS","IPAS","IPAS","PPS","PPS","Bahasa Jawa","Bahasa Jawa","Seni Musik","Seni Musik"];
$rabu = ["PGD","PGD","PGD","PGD","PGD","PGD","GIM","GIM","GIM","GIM"];
$kamis = ["POR","POR","POR","Sejarah","Bahasa Inggris","Bahasa Inggris","Matematika","Matematika","Bahasa Indonesia","Bahasa Indonesia"];
$jumat = ["Doa Pagi","Informatika","Informatika","KKA","KKA","IPAS","IPAS","PGD","PGD","Pulang"];

// jadwal piket
$piket = [
"Senin" => ["Naila,"," Nata,","Habibi"],
"Selasa" => ["Keisha,","Aurora,","Sila"],
"Rabu" => ["Anin,","Shifa,","Eka"],
"Kamis" => ["Denia","Aida,","Ravid"],
"Jumat" => ["Aqila,","Raka,","Rayhan"]
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Jadwal Pelajaran</title>

<style>
body{
    font-family: Arial;
    background:#e6f2ff;
}
/*kotak utama*/
.kotak{
    width:85%;
    margin:auto;
    background:white;
    padding:20px;
}
/*judul*/
h2{
    text-align:center;
    background:#3399ff;
    color:white;
    padding:8px;
}
/*tabel*/
table{
    border-collapse:collapse;
    width:100%;
    margin-top:10px;
}

th{
    background:#99ccff;
}

th,td{
    border:1px solid black;
    padding:6px;
    text-align:center;
}
/*warna highlight*/
.kuning{
    background:yellow;
    font-weight:bold;
}
/*untuk mengatur tampilan link yang menggunakan tag <a>*/
a{
    text-decoration:none;
    background:#3399ff;
    color:white;
    padding:6px 10px;
}
</style>

</head>

<body>

<div class="kotak">

<h2>Jadwal Pelajaran</h2>

<table>
<tr>
<th>Jam</th>
<th>Senin</th>
<th>Selasa</th>
<th>Rabu</th>
<th>Kamis</th>
<th>Jumat</th>
</tr>

<?php
//loop jadwal
for($i=0; $i<10; $i++){
?>
<tr>
<td><?= $i+1 ?></td>
<td><?= $senin[$i] ?></td>
<td><?= $selasa[$i] ?></td>
<td><?= $rabu[$i] ?></td>
<td><?= $kamis[$i] ?></td>
<td><?= $jumat[$i] ?></td>
</tr>
<?php } ?>
</table>

<br>

<h2>Jadwal Piket</h2>

<table>
<tr>
<th>Hari</th>
<th>Nama</th>
</tr>

<?php
//loop piket
foreach($piket as $hari => $list){
echo "<tr>";
echo "<td>$hari</td>";
echo "<td>";
// loop untuk menampilkan daftar piket per hari
foreach($list as $orang){
    //jika nama sama dengan $nama akan berwarna kuning (highlight)
if($orang == $nama){
echo "<span class='kuning'>$orang</span> ";
}else{
echo "$orang ";
}
}

echo "</td>";
echo "</tr>";
}
?>
</table>

<br>
<a href="biodata.php">Kembali ke Biodata</a>

</div>

</body>
</html>