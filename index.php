<?php
include("koneksi.php");
// $query = "SELECT * FROM mahasiswa";
$search = $_GET['search'] ?? '';

if (!empty($search)) {
    $query = "SELECT * FROM mahasiswa WHERE nama LIKE '%$search%'";
} else {
    $query = "SELECT * FROM MAHASISWA";
}

$stmt = mysqli_query($connection, $query);
$results = $stmt->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css\style.css">
</head>

<body>
    <div class="navbar-gw">
        <div class="nav-img">
            <img src="https://upload.wikimedia.org/wikipedia/id/0/0d/Logo_Universitas_Pembangunan_Nasional_Veteran_Yogyakarta.png"
                alt="ini logo upn">
        </div>
        <div class="nav-link">
            <a href="#Speda" style="color: white;">Speda</a>
            <a href="index.php" id="home">Home</a>
            <a href="addmhs.php" id="addmhs">Tambah Mahasiswa</a>
        </div>
    </div>
    <div class="content-gw">
        <h3>Daftar Mahasiswa</h3>
        <div class="search-bar">
            <form action="index.php" method="GET">
                <input type="text" placeholder="Cari Mahasiswa" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                <button type="submit">Cari</button>
            </form>
        </div>
        <table class="table table-striped table-dark" style="width: 79.5%;">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">NIM</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Jenis Kelamin</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($results)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">Masih Kosong</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($results as $result): ?>
                        <tr>
                            <th scope="row"><?= $result['id'] ?> </th>
                            <td><?= $result['nim'] ?></td>
                            <td><?= $result['nama'] ?></td>
                            <td><?= $result['jenis_kelamin'] ?></td>
                            <th>
                                <div class="action" style="display: flex; justify-content: center; gap: 10px;">
                                    <form action="update.php?id=<?= $result['id'] ?>" method="POST">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </form>
                                    <button type="button" class="btn btn-danger" id="delete" type="button"
                                        class="btn btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal" data-id="<?= $result['id'] ?>" data-name="<?= htmlspecialchars($result['nama']) ?>">
                                        Delete</button>
                                    <?php $id = htmlspecialchars($result['id']) ?>
                                </div>
                            </th>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="modal" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah anda yakin ingin menghapus data <span id="namaMahasiswagw"></span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <form id="deleteFormgw" method="POST">
                        <input type="hidden" name="id" id="idgw">
                        <button type="submit" class="btn btn-danger" data-bs-dismiss="modal">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="js\main.js"></script>
</body>

</html>