<?php
echo "<a href=vars.php?nama=Merapi&alamat=Sleman>Gunung</a>";
?>

<?php   
$nama = $_GET['nama'];
$alamat = $_GET['alamat'];
echo "Nama gunung adalah Gunung $nama beralamat di $alamat";
?>

<html>
<body>
<form action="welcome.php" method="post">
Nama: <input type="text" name="nama" />
Umur: <input type="text" name="umur" />
<input type="submit" value="Kirim"/>
</form>
</body>
</html>
