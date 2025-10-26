<?php
// halaman tampil produk
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">User</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">User</li>
    </ol>
    <a href="?page=register" class="btn btn-primary">+ Tambah User</a>
    <hr>
    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Password</th>
        </tr>
        <?php
        $q = mysqli_query($koneksi, "SELECT * FROM tb_user ");
        $no=1;
        while($d = mysqli_fetch_assoc($q)){
            $password = md5($d['password']);
            ?>
            <tr>
                <td><?php echo $no; ?></td>
                <td><?php echo htmlspecialchars($d['username']); ?></td>
                <td><?php echo htmlspecialchars($password); ?></td>

            </tr>
            <?php
            $no++;
        }
        ?>
    </table>
</div>
