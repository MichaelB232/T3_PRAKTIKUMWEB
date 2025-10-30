<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<style>
    * {
        margin: 0;
        padding: 0;
    }

    body {
        min-height: 100vh;
    }

    .navbar-gw {
        height: 50px;
        background-color: #1f2937;
        padding: 20px;
        display: flex;
        align-items: center;
    }

    .navbar-gw .nav-img {
        display: flex;
        align-items: center;
        margin-left: 200px;
        /* background-color: cyan; */
    }

    .navbar-gw .nav-img img {
        width: 35px;
        height: 35px;
        color: white;
    }

    .navbar-gw .nav-link {
        display: flex;
        align-items: center;
        /* background-color: cyan; */
        margin-left: 8px;
    }

    .navbar-gw .nav-link a {
        padding: 10px;
        text-decoration: none;
        color: gray;
    }

    .navbar-gw .nav-link a.active {
        color: white;
        /* aktif jadi putih */
    }

    .form-content {
        /* background-color: cyan; */
        margin: 50px 0px 0px 250px;
    }

    .form-content .input-form input {
        width: 75%;
        border-radius: 4px 4px 4px 4px;
        padding: 5px;
    }
</style>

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
    </div>
    <form action="update_process.php" method="POST">
        <div class="form-content">
            <h2>Update Mahasiswa</h2>
            <div class="input-form">
                <label for="nim">NIM</label><br>
                <input type="hidden" name="id" id="id" value="<?= $_GET['id'] ?>">
                <input type="number" name="nim" id="nim" min="" max="" step="1" required><br>

                <label for="name">Name</label><br>
                <input type="text" name="name" id="name" placeholder=""><br>
            </div>
            <label for="jk">Jenis Kelamin</label><br>
            <input type="radio" name="jk" id="jk" value="Laki-Laki">Laki-Laki <br>
            <input type="radio" name="jk" id="jk" value="Perempuan">Perempuan <br>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="js\main.js"></script>
</body>

</html>