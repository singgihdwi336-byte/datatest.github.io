<?php $thisPage="Dashboard"; ?>
<?php $title = "Dashboard Admin - Data Anggota" ?>
<?php $description = "Dashboard Admin - Data Anggota" ?>
<?php 
include("header.php");
include("../koneksi.php");
?>
	<div class="container">
		<div class="content">
			<?php
			$username = $_SESSION['admin'];
			$sql = mysqli_query($koneksi, "SELECT * FROM rimodatatest_db WHERE username='$username'");
			if(mysqli_num_rows($sql) == 0){
				header("Location: index.php");
			}else{
				$row = mysqli_fetch_assoc($sql);
			}
			?>
			<div class="jumbotron">
				<h1>Arsip Data Anggota</h1>
				<p>Selamat datang admin <br />
				<p><strong><a href="profile.php"><?php echo $row['nama']; ?></a></strong></p>
				<a href="data.php" data-toggle="tooltip" title="Lihat Data Anggota" class="btn btn-info" role="button"><span class="glyphicon glyphicon-list"></span> Lihat Data Anggota</a>
				<a href="tambah.php" data-toggle="tooltip" title="Tambah Data Anggota" class="btn btn-success" role="button"><span class="glyphicon glyphicon-user"></span> Tambah Anggota</a>
			</div>
		</div>
	</div>
<?php 
include("footer.php");
?>