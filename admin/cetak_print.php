<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Laundry</title>
    <link rel="stylesheet" type="text/css" href="../aset/css/bootstrap.css">
    <script type="text/javascript" src="../aset/js/jquery.js"></script>
    <script type="text/javascript" src="../aset/js/bootstrap.js"></script>
</head>
<body>
    <?php 
        session_start();
        if($_SESSION['status'] != "login"){
            header("location:../index.php?pesan=belum_login");
        }

        include "../koneksi.php";

        $dari   = $_GET['dari'];
        $sampai = $_GET['sampai'];
    ?>

    <div class="col-md-10 col-md-offset-1">
        <center>
            <h4>Data Laporan Laundry dari <b><?php echo $dari; ?></b> sampai <b><?php echo $sampai; ?></b></h4>
        </center>
        <br>
        <table class="table table-bordered table-striped">
            <tr>
                <th width="1%">No</th>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Berat (Kg)</th>
                <th>Tgl Selesai</th>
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
            <tr>
                <td></td>
                <td colspan="7">
                    <b>Daftar Cucian:</b>
                    <table class="table table-bordered" style="margin-top:10px;">
                        <tr>
                            <th>Jenis Pakaian</th>
                            <th width="15%">Jumlah</th>
                        </tr>

                        <?php
                    $id = $d['transaksi_id'];
                    $pakaian = mysqli_query($koneksi,"select * from pakaian where transaksi_id='$id'");
                    while ($p=mysqli_fetch_array($pakaian)) {
                ?>
                    <tr>
                        <td><?php echo $p['pakaian_jenis'] ?></td>
                        <td width="5%"><?php echo $p['pakaian_jumlah']?></td>
                    </tr>
                <?php
                    }
                ?>

                    </table>
                </td>
            </tr>

            <?php } ?>

        </table>

        <p class="text-center"><i>"Terima Kasih Atas Kepercayaan Anda"</i></p>

    </div>
    <script>
        window.print();
    </script>
</body>
</html>