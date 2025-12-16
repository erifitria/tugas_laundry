<?php
include 'header.php'
?>

<div class="container">
    <br><br>
    <div class ="col-md5 col-md-offset-3">
        <div class="panel">
            <div class="panel-heading">
                <h4>Ganti Password</h4>
            </div>
            <div class="panel-body">
                <form method="POST" action="ganti_password_update.php">
                    <div class="form-group">
                         <label>Masukan Password Baru</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
            </div>
            <br>
            <input type="submit" class="btn btn-primary" value="Ganti password">
                </form>
        </div>
    </div>
</div>