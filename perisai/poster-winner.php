<?php
  include('server/koneksi.php');

  $query = mysqli_query($conn, "SELECT * FROM posters ORDER BY total_vote DESC LIMIT 3");

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
  </head>
  <body>

    <main class="py-3" style="min-height: 100vh;">
      <div class="d-flex justify-content-between align-items-center px-5 py-4 mb-3">
        <div class="logos-wrapper">
          <img src="img/gambar/logo-kementrian-white.png" alt="logo" class="w-100 h-100">
        </div>
        <div class="logos-wrapper px-2">
          <img src="img/gambar/logo-sawit-white.png" alt="logo" class="w-100 h-100">
        </div>
      </div>

      <div class="px-5 py-3">
        <div class="row mx-0">
          <?php $i = 1; ?>
          <?php while($val = mysqli_fetch_assoc($query)) : ?>
            <div class="col-lg-4">
              <h1 class="text-white">#<?= $i ?></h1>
              <div class="w-100 mb-4 px-5">
                <img src="img/poster-vote/<?= $val['imgposter'] ?>" alt="poster" class="w-100 h-100">
              </div>
              <h3 class="mb-4 text-white"><?= $val['nama'] ?></h3>
              <div class="garis mb-4"></div>
              <h3 class="mb-0 text-white"><?= $val['total_vote'] ?></h3>
            </div>
            <?php $i++; ?>
            <?php endwhile ?>
        </div>
      </div>
    </main>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <!-- <script src="assets/js/script.js"></script> -->
  </body>
</html>