<?php $thisPage="Home"; ?>
<?php $title = "Home - Data Anggota" ?>
<?php $description = "Home - Aplikasi CRUD" ?>
<?php require('akses.php'); ?>
<?php 
include("header.php");
include("koneksi.php");
?>
	<div class="container">
		<div class="content">
			<div class="jumbotron">
				<h1>Arsip Data Anggota</h1>
				<p>Selamat datang di<br>Rimoru.site<br></p>
				<a href="login.php" data-toggle="tooltip" title="Login" class="btn btn-info" role="button">Login</a>
				<a href="tambahdata.php" data-toggle="tooltip" title="Input Data Anda" class="btn btn-success" role="button"><span class="glyphicon glyphicon-user"></span> Tambah Anggota</a>

			</div>
		</div>
	</div>
<?php 
include("footer.php");
?>