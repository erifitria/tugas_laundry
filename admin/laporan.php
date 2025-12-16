<?php
include 'header.php';
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Filter Laporan</h4>
        </div>
        <div class="panel-body">
            <form cation="laporan.php" method="get">
                <table class="table table-bordered table-striped">
                    <tr>
                        <th>Dari Tanggal</th>
                        <th>Sampai Tanggal</th>
                        <th width="1%"></th>
                    </tr>
                    <td>
                        <br>
                        <input type="date" name="tgl_dari" class="form-control">
                    </td>
                    <td>
                        <br>
                        <input type="date" name="tgl_sampai" class="form-control">
                    </td>
                    <td>
                        <br>
                        <input type="submit" class="brn btn-primary" value="Filter">
                    </td>     
                </table>
            </form>
        </div>
    </div>
    <br>
    <?php
    if (isset($_GET['tgl_dari']) && isset($_GET['tgl_sampai'])){
        $dari = $_GET['tgl_dari'];
        $sampai = $_GET['tgl_sampai'];
    ?>
    <div class="panel">
        <div class="panel-heading">
            <h4>Data Laporan Laundry dari <b><?php echo $dari; ?></b> Sampai <b><?php echo $sampai; ?></b></h4>
        </div>
        <div class="panel-body">
            <a target="_blank" href="cetak_print.php?dari=<? echo $dari; ?>&sampai=<?php echo $sampai; ?>" class="btn btn-primary"><i class="glyphicon glyphicon-print"></i>Cetak</a>
            <br>
            <br>
            <table class="table table-bordered table-striped">
             <tr>
                <th width="1%">No</th>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Berat (kg)</th>
                <th>Tgl.Selesai</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
            <?php
                include '../koneksi.php';
                $data = mysqli_query($koneksi,"select * from pelanggan, transaksi where transaksi.pelanggan_id=pelanggan.pelanggan_id and date(transaksi_tanggal) > '$dari' and date(transaksi_tanggal) < '$sampai' order by transaksi_id desc");
                $no = 1;
                while ($d=mysqli_fetch_array($data)) {
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td>INVOICE-<?php echo $d['transaksi_id']; ?></td>
                <td><?php echo $d['transaksi_tanggal']; ?></td>
                <td><?php echo $d['pelanggan_nama']; ?></td>
                <td><?php echo $d['transaksi_berat']; ?></td>
                <td><?php echo $d['transaksi_tgl_selesai']; ?></td>
                <td><?php echo "Rp.".number_format($d['transaksi_harga']); ?></td>

                <td>
                    <?php
                    if ($d['transaksi_status']=='0'){
                        echo "<div class='label label-warning'>PROSES</div>";

                    }elseif ($d['transaksi_status']=='1'){
                        echo "<div class='label label-info'>DICUCI</div>";

                    }elseif ($d['transaksi_status']=='2'){
                        echo "<div class='label label-success'>SELESAI</div>";
                    }
                 
                    ?> 
                </td>
            </tr>
                <?php
                 }
                ?>
            </table>
        </div>
    </div>
    <?php
    }
    ?>
</div>