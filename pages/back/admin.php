<?php
if (isset($_GET['admin'])) {
    if (!isset($_SESSION['user'])) {
        header("Location: index.php");
        exit;
    }
    ?>

    <!doctype html>
    <html lang="az">
    <head>
        <meta charset="utf-8">
        <title>Admin Panel</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css"
              integrity="sha512-2bBQCjcnw658Lho4nlXJcc6WkV/UxpE/sAokbXPxQNGqmNdQrWqtw26Ns9kFF/yG792pKR1Sx8/Y1Lf1XN4GKA=="
              crossorigin="anonymous" referrerpolicy="no-referrer"/>
    </head>
    <body class="bg-light">
    <div class="container py-5">
        <h1>Admin Panel</h1>
        <form method="post">
            <label class="form-label">Başlıq</label>
            <input type="text" name="title" class="form-control mb-3">

            <label for="image" class="form-label">Şəkil seçin</label>
            <input type="file" id="image" name="image" class="form-control mb-3">

            <label class="form-label">Təsvir</label>
            <textarea id="description" name="description" class="form-control"></textarea>
            <script>
                CKEDITOR.replace('description');
            </script>

            <a href="index.php" class="btn btn-secondary mt-3" style="background-color: green">Yadda Saxla</a>
            <a href="index.php" class="btn btn-secondary mt-3">Geriyə</a>
        </form>
    </div>
    <script src="../../assets/ckeditor/ckeditor.js"></script>
    </body>
    </html>

    <?php
    exit;
}
