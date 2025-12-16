<?php
include 'header.php';
?>

<div class="container">
    <br><br><br>
    <div class="col-md5 col-md-offset-3">
        <div class="panel">
            <div class="panel-heading">
                <h4>Pengaturan Harga Loundry</h4>
            </div>
            <div class="panel-body">
                <?php
                     include '../koneksi.php';
                    $data = mysqli_query($koneksi, "select harga_per_kilo from harga");
                    while($d=mysqli_fetch_array($data))
                    {
                ?>
                        <form  method="POST" action="harga_update.php">
                        <div class="form-group">
                        <label>HARGA PER KILO</label>
                        <input type="number" name="harga" class="form-control" value="<?php echo $d['harga_per_kilo'] ?>">
                        </div>
                        <br>
                        <input type ="submit" class="btn btn-primary" value="Ubah Harga">
                        </form>
                    <?php
                    }
                    ?>
            </div>
        </div>
    </div>
</div>