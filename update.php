<!DOCTYPE html>
<html>
<head>
	<title>CRUD PHP dan MySQLi - WWW.MALASNGODING.COM</title>
</head>
<body>
 
	<h2>CRUD DATA MAHASISWA - WWW.MALASNGODING.COM</h2>
	<br/>
	<a href="index.php">KEMBALI</a>
	<br/>
	<br/>
	<h3>EDIT pemesanan</h3>
 
	<?php
	include 'koneksi.php';
	$ID = $_GET['ID'];
	$data = mysqli_query($koneksi,"select * from peminjaman_user where id='$ID'");
	while($d = mysqli_fetch_array($data)){
		?>
		<form method="post" action="update.php">
			<table>
				<tr>			
					<td>Nama</td>
					<td>
						<input type="hidden" name="ID" value="<?php echo $d['ID']; ?>">
						<input type="text" name="nama" value="<?php echo $d['nama']; ?>">
					</td>
				</tr>
				<tr>
					<td>Alamat</td>
					<td><input type="text" name="alamat" value="<?php echo $d['alamat']; ?>"></td>
				</tr>
				<tr>
					<td>Telepon</td>
					<td><input type="tel" name="telepon" value="<?php echo $d['telepon']; ?>"></td>
				</tr>
                <tr>
                    <td>Tanggal Sewa</td>
                    <td><input type="date" name="tanggal_sewa" value="<?php echo $d['tanggal_sewa']; ?>"></td>
				</tr>
                <tr>
                    <td>Lama Sewa</td>
                    <td><input type="number" name="lama_sewa" value="<?php echo $d['lama_sewa']; ?>"></td>
                </tr>
                <tr>
                    <td>Total Bayar</td>
                    <td><input type="number" name="total_bayar" value="<?php echo $d['total_bayar']; ?>"></td>
                </tr>
				<tr>
					<td></td>
					<td><input type="submit" value="SIMPAN"></td>
				</tr>		
			</table>
		</form>
		<?php 
	}
	?>
 
</body>
</html>