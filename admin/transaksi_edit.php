<?php 
	include 'header.php';
	include '../koneksi.php';
?>

<div class="container">
	<div class="panel">
		<div class="panel-heading">
			<h4>Edit Transaksi Laundry</h4>
		</div>
		<div class="panel-body">
			<div class="col-md-8 col-md-offset-2">
				<a href="transkasi.php" class="btn btn-sm btn-info pull-right">Kembali</a>
				<br><br>
			
			<?php
				$id = $_GET['id'];

				$transaksi = mysqli_query($koneksi,"select * from transaksi where transaksi_id='$id'");
				while ($t=mysqli_fetch_array($transaksi)) {
			?>
				<form method="POST" action="transaksi_update.php">
					<input type="hidden" name="id" value="<?php echo $t['transaksi_id']; ?>">
					<div class="form-group">
						<label>Pelanggan</label>
						<select class="form-control" name="pelanggan" required="required">
							<option value="">- Pilih Pelanggan</option>
							<?php
								$data = mysqli_query($koneksi,"select * from pelanggan");
								while ($d=mysqli_fetch_array($data)) {
							?>
								<option <?php if ($d['pelanggan_id']==$t['pelanggan_id']) {
									echo "selected='selected'";} ?> value="<?php echo $d['pelanggan_id']; ?>">
									<?php echo $d['pelanggan_nama']; ?>
								</option>
							<?php
								}
							?>
						</select>
					</div>
					<div class="form-group">
						<label>Berat</label>
						<input type="number" name="berat" class="form-control" placeholder="Masukkan berat cucian" required="required" value="<?php echo $t['transaksi_berat'] ?>">
					</div>
					<div class="form-group">
						<label>Tanggal Selesai</label>
						<input type="date" name="tgl_selesai" class="form-control" placeholder="Masukkan berat cucian" required="required" value="<?php echo $t['transaksi_tgl_selesai'] ?>">
					</div>

					<table class="table table-bordered table-striped">
						<tr>
							<th>Jenis Pakaian</th>
							<th width="20%">Jumlah</th>
						</tr>
						<?php
							$id_transaksi = $t['transaksi_id'];
							$pakaian = mysqli_query($koneksi,"select * from pakaian where transaksi_id='$id_transaksi'");
							while ($p=mysqli_fetch_array($pakaian)) {
						?>
							<tr>
								<td><input type="text" class="form-control" name="pakaian_jenis[]" value="<?php echo $p['pakaian_jenis']; ?>"></td>
								<td><input type="number" class="form-control" name="pakaian_jumlah[]" value="<?php echo $p['pakaian_jumlah']; ?>"></td>
							</tr>
						<?php
							}
						?>						
						<tr>
							<td><input type="text" class="form-control" name="pakaian_jenis[]"></td>
							<td><input type="number" class="form-control" name="pakaian_jumlah[]"></td>
						</tr>
						<tr>
							<td><input type="text" class="form-control" name="pakaian_jenis[]"></td>
							<td><input type="number" class="form-control" name="pakaian_jumlah[]"></td>
						</tr>
						<tr>
							<td><input type="text" class="form-control" name="pakaian_jenis[]"></td>
							<td><input type="number" class="form-control" name="pakaian_jumlah[]"></td>
						</tr>
						<tr>
							<td><input type="text" class="form-control" name="pakaian_jenis[]"></td>
							<td><input type="number" class="form-control" name="pakaian_jumlah[]"></td>
						</tr>
						<tr>
							<td><input type="text" class="form-control" name="pakaian_jenis[]"></td>
							<td><input type="number" class="form-control" name="pakaian_jumlah[]"></td>
						</tr>
						<tr>
							<td><input type="text" class="form-control" name="pakaian_jenis[]"></td>
							<td><input type="number" class="form-control" name="pakaian_jumlah[]"></td>
						</tr>
						<tr>
							<td><input type="text" class="form-control" name="pakaian_jenis[]"></td>
							<td><input type="number" class="form-control" name="pakaian_jumlah[]"></td>
						</tr>
						<tr>
							<td><input type="text" class="form-control" name="pakaian_jenis[]"></td>
							<td><input type="number" class="form-control" name="pakaian_jumlah[]"></td>
						</tr>
						<tr>
							<td><input type="text" class="form-control" name="pakaian_jenis[]"></td>
							<td><input type="number" class="form-control" name="pakaian_jumlah[]"></td>
						</tr>
						<tr>
							<td><input type="text" class="form-control" name="pakaian_jenis[]"></td>
							<td><input type="number" class="form-control" name="pakaian_jumlah[]"></td>
						</tr>
						
						
					</table>
					<div class="form-group alert alert-info">
						<label>Status</label>
						<select class="form-control" name="status" required="required">
							<option <?php if($t['transaksi_status']=="0"){echo "selected='selected'";} ?> value="0">PROSES</option>
							<option <?php if($t['transaksi_status']=="1"){echo "selected='selected'";} ?> value="1">DI CUCI</option>
							<option <?php if($t['transaksi_status']=="2"){echo "selected='selected'";} ?> value="2">SELESAI</option>
						</select>				
					</div>	
					<input type="submit" class="btn btn-primary" value="Simpan">
				</form>
			<?php
				}
			?>
			</div>
		</div>
	</div>
</div>