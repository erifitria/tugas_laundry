<?php
include "header.php";
?>

<div class="container">
    <br><br><br>
    <div class="col-md-5 col-md-offset-3">
        <div class="panel">
            <div class="panel-heading">
                <h4>Tambah Pelanggan Baru</h4>
            </div>
            <div class="panel-body">
                <form method="POST" action="pelanggan_aksi.php">
                    <div clas="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control"
                        placeholder="Masukkan Nama">
                    </div>
                    <div clas="form-group">
                        <label>HP</label>
                        <input type="number" name="hp" class="form-control"
                        placeholder="Masukkan NO.Hp">
                    </div> 
                    <div clas="form-group">
                        <label>Alamat</label>
                        <input type="text" name="alamat" class="form-control"
                        placeholder="Masukkan Alamat">
                    </div>         
                    <br>
                    <input type="submit" class="btn btn-primary" value="simpan">
                </form>
            </div>       
        </div>
    </div>
</div>