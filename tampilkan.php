<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2 class="text-2xl font-bold mb-4">Daftar Peminjaman</h2>
<div class="flex gap-2 mb-4">
    <a href="?modul=produk&aksi=peminjaman" style="background-color: #456882;" class="text-white px-4 py-2 rounded inline-block hover:opacity-80">Tambah Peminjam</a>
    <a href="?modul=produk&aksi=pCetak" style="background-color: #456882;" class="text-white px-4 py-2 rounded inline-block hover:opacity-80">Cetak</a>
</div>
	<section>
<table class="min-w-full bg-white border ">
		 <thead>
        <tr class="bg-gray-200">
            <th class="py-2 px-4 border">No</th>
            <th class="py-2 px-4 border">Nama</th>
            <th class="py-2 px-4 border">Alamat</th>
            <th class="py-2 px-4 border">Telepon</th>
            <th class="py-2 px-4 border">Tanggal Sewa</th>
            <th class="py-2 px-4 border">Lama Sewa</th>
            <th class="py-2 px-4 border">Total Bayar</th>
            <th class="py-2 px-4 border">Status</th>
            <th class="py-2 px-4 border">Aksi Status</th>
            <th class="py-2 px-4 border">Aksi Data</th>
        </tr>
    </thead>

        </tr>
    </thead>
		<?php 
		include 'koneksi.php';
		$no = 1;
		$data = mysqli_query($conn,"select * from peminjaman_user");
		while($d = mysqli_fetch_array($data)){
			?>
			<tr>
				<td class="py-2 px-4 border"><?php echo $no++; ?></td>
				<td class="py-2 px-4 border"><?php echo $d['nama']; ?></td>
				<td class="py-2 px-4 border"><?php echo $d['alamat']; ?></td>
				<td class="py-2 px-4 border"><?php echo $d['telepon']; ?></td>
				<td class="py-2 px-4 border"><?php echo $d['tanggal_sewa']; ?></td>
				<td class="py-2 px-4 border"><?php echo $d['lama_sewa']; ?></td>
				<td class="py-2 px-4 border"><?php echo $d['total_bayar']; ?></td>
				<td class="py-2 px-4 border"><?php echo $d['ststus']; ?></td>
				

				<!-- aksi status -->
				<td>
				<?php
				if ($d['ststus'] == 'pending') {
				?>
					<a href="status.php?id=<?= $d['id']; ?>&aksi=setujui" class="text-blue-500"> Setujui</a> |
					<a href="status.php?id=<?= $d['id']; ?>&aksi=tolak" class="text-red-500"> Tolak</a>
				<?php
				} elseif ($d['ststus'] == 'disetujui') {
				?>
					<a href="status.php?id=<?= $d['id']; ?>&aksi=dipinjam" class="text-green-500" > Pinjamkan</a>
				<?php
				} elseif ($d['ststus'] == 'dipinjam') {
				?>
					<a href="status.php?id=<?= $d['id']; ?>&aksi=pengembalian"> Ajukan Pengembalian</a>
				<?php
				} elseif ($d['ststus'] == 'pengembalian') {
				?>
					<a href="status.php?id=<?= $d['id']; ?>&aksi=dikembalikan">Konfirmasi</a>
				<?php
				} else {
					echo '-';
				}
				?>
				</td>

				<!-- data aksi -->
				<td>
					<a href="edit.php?id=<?= $d['id']; ?>" class="text-blue-500"> Edit</a> |
					<a href="hapus.php?id=<?= $d['id']; ?>" class="text-red-500" 
					onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
					
				</td>

				</tr>
	
		<?php 
		}
		?>
	</table>
	</section>
	<?php
if (isset($_GET['aksi'])) {
    if ($_GET['aksi'] == 'tambah') {
        include 'produk_tambah.php';
    } elseif ($_GET['aksi'] == 'edit') {
        include 'produk_edit.php';
    } elseif ($_GET['aksi'] == 'pCetak') {
        echo "<script>window.print();</script>";
    }
}
?>
</body>
</html>