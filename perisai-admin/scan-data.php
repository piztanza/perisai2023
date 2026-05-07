<?php
 session_start();
  
 if(!isset($_SESSION['user_id'])) {
   header('Location: login.php');
   exit;
 }

  include('server/connection.php');
  include('logics/functions.php');

  $perpage = 100;
  $pages = isset($_GET['pages']) ? (int)$_GET['pages'] : 1;
  $first_page = ($pages > 1) ? ($pages * $perpage) - $perpage : 0;
  $previous = $pages - 1;
  $next = $pages + 1;
  $total_data = getCount("SELECT * FROM users");
  $total_page = ceil($total_data / $perpage);
  $userId = $_SESSION['user_id'];
  
  if(!isset($_GET['search'])) {
    $results = getData("SELECT * FROM users WHERE scanner_by = '$userId' ORDER BY scanned_time DESC LIMIT $first_page, $perpage");
  } else {
    $s = mysqli_escape_string($conn, $_GET['search']);
    $results = getData("SELECT * FROM users WHERE scanner_by = '$userId' and fullname LIKE '%$s%' OR status LIKE '%$s%' OR instansi LIKE '%$s%'");
  }
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
  </head>
  <body>

    <main class="bg-white">
      <aside class="my-sidebar" data-sidebar="sidebar">
        <div class="position-relative ps-5" style="min-height: 100vh;">
          <div class="d-flex flex-row align-items-center pt-4 mb-3" style="gap: .5em;">
            <h3 class="fw-medium text-white text-center mb-0">
              YOUR EVENTS
            </h3>
            <div class="my-icons overflow-hidden cursor-pointer" style="border-radius: 50%;" data-sidebar="button-close">
              <img src="img/left-arrow-icon.svg" alt="icons" class="w-100 h-100">
            </div>
          </div>

          <div class="garis mb-5" style="width: calc(100% - 20%);"></div>

          <ul class="list-unstyled d-flex flex-column ps-0" style="gap:1em;">
            <li class="nav-menu py-2" style="gap: 1em; border-radius: 25px 0 0 25px;">
              <a href="index.php" class="text-decoration-none" style="color: inherit;">
                <div class="d-flex align-items-center flex-row ps-3" style="gap: .5em;">
                  <div class="my-icons">
                    <img src="img/dashboard-icon.svg" alt="icons" class="w-100 h-100">
                  </div>
                  <p class="mb-0 text-base">DASHBOARD</p>
                </div>
              </a>
            </li>
            <li class="nav-menu active py-2" style="gap: 1em; border-radius: 25px 0 0 25px;">
              <a href="manage-data.php" class="text-decoration-none" style="color: inherit;">
                <div class="d-flex align-items-center flex-row ps-3" style="gap: .5em;">
                  <div class="my-icons">
                    <img src="img/settings.svg" alt="icons" class="w-100 h-100">
                  </div>
                  <p class="mb-0 text-base">MANAGE DATA</p>
                </div>
              </a>
            </li>
            <li class="nav-menu py-2" style="gap: 1em; border-radius: 25px 0 0 25px;">
              <a href="scan-data.php" class="text-decoration-none" style="color: inherit;">
                <div class="d-flex align-items-center flex-row ps-3" style="gap: .5em;">
                  <div class="my-icons">
                    <img src="img/settings.svg" alt="icons" class="w-100 h-100">
                  </div>
                  <p class="mb-0 text-base">MANAGE SCAN DATA</p>
                </div>
              </a>
            </li>
            <li class="nav-menu py-2" style="gap: 1em; border-radius: 25px 0 0 25px;">
              <a href="send.php" class="text-decoration-none" style="color: inherit;">
                <div class="d-flex align-items-center flex-row ps-3" style="gap: .5em;">
                  <div class="my-icons">
                    <img src="img/paper-send.svg" alt="icons" class="w-100 h-100">
                  </div>
                  <p class="mb-0 text-base">SEND</p>
                </div>
              </a>
            </li>
          </ul>
          <div class="position-absolute" style="bottom: .5em; left: 3em;">
            <a href="logout.php" class="d-block px-3 text-decoration-none cursor-pointer bg-white" style="border-radius: 25px;">
              <div class="d-flex align-items-stretch w-100 px-3" style="gap: .5em">
                <div class="d-flex align-items-center justify-content-center">
                  <div class="my-icons" style="aspect-ratio: 1;">
                    <img src="img/logout-icon.svg" alt="logout" class="w-100 h-100">
                  </div>
                </div>
                <p class="mb-0 fw-semibold text-base py-2" style="color: #005256;">LOGOUT</p>
              </div>
            </a>
          </div>
        </div>
      </aside>

      <nav class="my-nav my-green-background d-flex justify-content-between align-items-center w-100 mb-4" style="border-radius: 0 0 0 68px;">
        <button type="button" data-sidebar="button-open" class="bg-transparent" style="border: none; outline: none;">
          <div class="my-icons overflow-hidden" style="border-radius: 50%;">
            <img src="img/left-arrow-icon.svg" alt="icons" class="w-100 h-100" style="transform: rotate(180deg)">
          </div>
        </button>
        <div class="px-0">
          <div class="d-flex align-items-center justify-content-center">
            <div style="aspect-ratio: 16/9; width: 98px;">
              <img src="img/YOUR DASHBOARD.png" alt="gambar" class="w-100 h-100">
            </div>
          </div>
        </div>
        <div class="px-0">
          <ul class="d-flex align-items-center flex-row-reverse list-unstyled ps-0 pe-2 mb-0 h-100" style="gap: .5em;">
            <li class="my-icons overflow-hidden p-0" style="border-radius: 50%;">
              <a href="logout.php" class="text-decoration-none w-100 h-100 d-block">
                <img src="img/pp.jpg" alt="notif" class="w-100 h-100">
              </a>
            </li>
          </ul>
        </div>
      </nav>

      <section class="mb-4">
        <h3 class="fs-4 fw-bold text-center mb-4" style="color: #005256;">MANAGE YOUR DATABASE</h3>
        
        <article class="w-100">
          <div class="row mx-0 mb-4">
            <div class="col-lg-3 offset-lg-3 col-md-6 col-sm-6 col-12 mb-3">
              <a href="https://admin.perisai2023.id/qrscan.php" target="_blank" class="d-block text-decoration-none my-green-background d-flex p-2" style="border-radius: 8px;">
                <div class="d-flex align-items-center justify-content-center w-100" style="gap: .5em;">
                  <div>
                    <div class="my-icons" style="aspect-ratio: 1; width: calc(25px + (2 * 0.5em)); height: calc(25px + (2 * 0.5em));">
                      <img src="img/scan-icon.svg" alt="gambar" class="w-100 h-100">
                    </div>
                  </div>
                  <div class="p-2 d-flex flex-column align-items-center">
                    <p class="text-white text-base mb-0">SCAN</p>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
              <form method="post" action="print-tiket.php">
                <?php $i = 1; ?>
                <?php foreach($results as $res) : ?>
                  <input type="checkbox" name="print_data[]" value="<?= $res['id']?>" class="d-none" data-checkbox="print-checkbox">
                <?php endforeach ?>
                <button type="submit" name="button-print" class="my-green-background w-100 d-flex p-2" style="border-radius: 8px; border: none; outline: none;">
                  <div class="d-flex align-items-center justify-content-center w-100" style="gap: .5em;">
                    <div>
                      <div class="my-icons" style="aspect-ratio: 1; width: calc(25px + (2 * 0.5em)); height: calc(25px + (2 * 0.5em));">
                        <img src="img/scan-icon.svg" alt="gambar" class="w-100 h-100">
                      </div>
                    </div>
                    <div class="p-2 d-flex flex-column align-items-center">
                      <p class="text-white text-base mb-0">PRINT TICKET</p>
                    </div>
                  </div>
                </button>
              </form>
            </div>
        </article>

      <section class="mb-4">
        <div class="garis" style="border: 2px solid #005256;"></div>
      </section>
        
      <section class="mb-4">
        <div class="d-flex flex-row align-items-center">
          <form method="get" action="" class="d-flex overflow-hidden align-items-stretch px-2" style="border: 1px solid #005256; border-radius: 25px; flex-grow: 0;">
            <input type="text" id="search" name="search" placeholder="Search" class="w-100 text-base py-2" style="border: none; outline: none;">
            <button type="submit" id="submit" class="bg-transparent" style="outline: none; border: none;">
              <div class="my-icons">
                <img src="img/search-icon.svg" alt="search button" class="w-100 h-100">
              </div>
            </button>
          </form>
          <div class="ms-auto d-flex flex-column me-0" style="gap: .5em; flex-shrink: 0;">
            <div class="w-100">
              <form method="post" action="logics/import-excel.php" enctype="multipart/form-data">
                <input type="file" name="import_file" id="import_file" class="d-none">
                <div class="d-block bg-white" style="color: #005256;">
                  <div class="d-flex align-items-stretch w-100" style="gap: .3em">
                    <div class="overflow-hidden d-flex align-items-center justify-content-center ps-3 pe-2" style="border: 1px solid #005256; border-radius: 25px 0 0 25px; background: #005256;">
                      <button type="submit" name="import_submit" class="my-icons bg-transparent p-0" style="aspect-ratio: 1; outline: none; border: none;">
                        <img src="img/import-icon.svg" alt="import icon" class="w-100 h-100 p-1" style="filter: invert(1) brightness(3);">
                      </button>
                    </div>
                    <label for="import_file" class="d-block fw-medium mb-0 text-base py-2 ps-2 pe-3" style="color: #005256; border: 1px solid #005256; border-radius: 0 25px 25px 0;">
                      IMPORT .XLS FILE
                    </label>
                  </div>
                </div>
              </form>
            </div>
            <div class="w-100">
              <a href="logics/exports.php" class="d-block bg-white text-decoration-none cursor-pointer" style="border-radius: 25px; border: 1px solid #005256; color: #005256;">
                <div class="d-flex align-items-stretch w-100 px-3" style="gap: .5em">
                  <div class="d-flex align-items-center justify-content-center">
                    <div class="my-icons" style="aspect-ratio: 1;">
                      <img src="img/export-icon.svg" alt="export icon" class="w-100 h-100 p-1">
                    </div>
                  </div>
                  <p class="fw-medium mb-0 text-base py-2" style="color: #005256;">
                    EXPORT .XLS FILE
                  </p>
                </div>
              </a>
            </div>
          </div>
        </div>
      </section>

      <section class="mb-4">
        <div class="garis" style="border: 2px solid #005256;"></div>
      </section>
        
      <section>
        <form action="logics/del-or-edit.php" method="post">
          <div class="d-flex flex-row align-items-center mb-3" style="gap: .5em;">
            <div class="overflow-hidden px-3 py-1" style="border: 1px solid #005256; border-radius: 25px">
              <button type="submit" name="submit-edit" class="text-base bg-transparent" style="border: none; outline: none;" readonly disabled>
                Edit Data
              </button>
            </div>
            <div class="overflow-hidden px-3 py-1" style="border: 1px solid #005256; border-radius: 25px">
              <button type="submit" name="submit-hapus" class="text-base bg-transparent text-danger" style="border: none; outline: none;" onclick="return checkDelete()">
                Hapus Data
              </button>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-hover table-light align-middle">
              <thead class="align-middle">
                <tr>
                  <th>
                    <p class="text-base mb-0">NO.</p>
                  </th>
                  <th>
                    <div class="my-icons p-1">
                      <input type="checkbox" class="w-100 h-100" data-checkbox="core-checkbox">
                    </div>
                  </th>
                  <th>
                    <p class="text-base mb-0">Name</p>
                  </th>
                  <th>
                    <p class="text-base mb-0">Phone</p>
                  </th>
                  <th>
                    <p class="text-base mb-0">Institution</p>
                  </th>
                  <th>
                    <p class="text-base mb-0">Status</p>
                  </th>
                  <th>
                    <p class="text-base mb-0">Status Verify</p>
                  </th>
                </tr>
              </thead>
              <tbody class="table-group-divider" style="border-color: #005256;">
                <?php $i = 1; ?>
                <?php foreach($results as $result) : ?>
                <tr>
                  <td>
                    <p class="text-base"><?= $i ?></p>
                  </td>
                  <td>
                    <div class="my-icons p-1">
                      <input type="checkbox" name="delete_data[]" value="<?= $result['id']?>" class="w-100 h-100" data-checkbox="main-checkbox">
                    </div>
                  </td>
                  <td>
                    <div class="d-flex align-items-center" style="gap: .5em">
                      <div class="my-icons">
                        <button type="button" class="p-0 bg-transparent cursor-pointer d-block w-100 h-100" style="border: none; outline: none;" data-edit="button-edit">
                          <a href="edit-page.php?edit_id=<?= $result['id']?>">
                            <img src="img/pencil.svg" alt="edit" class="w-100 h-100 p-1">
                          </a>
                        </button>
                      </div>
                      <p data-edit="edit-name" class="text-base mb-0">
                        <?= $result['fullname'] ?>
                      </p>
                    </div>
                  </td>
                  <td>
                    <p data-edit="edit-phone" class="text-base mb-0">
                      <?= $result['phone'] ?>
                    </p>
                  </td>
                  <td>
                    <p data-edit="edit-instansi" class="text-base mb-0">
                      <?= $result['instansi'] ?>
                    </p>
                  </td>
                  <td>
                    <div class="d-flex align-items-center" style="gap: .5em">
                      <p data-edit="edit-status" class="text-base mb-0">
                        <?= $result['status'] ?>
                      </p>
                    </div>
                  </td>
                  <td>
                    <div class="d-flex align-items-center" style="gap: .5em">
                      <p class="mb-0 text-base"><?= $result['status_verifikasi'] === "1" ? "verified" : "unverified" ?></p>
                    </div>
                  </td>
                </tr>
                <?php $i++; ?>
                <?php endforeach; ?>
              </tbody>
            </table>
            <nav aria-label="...">
              <ul class="pagination">
                <li class="page-item">
                  <a class="page-link" <?php if($pages > 1){ echo "href='?pages=$previous'"; } ?>>&laquo;</a>
                </li>
                <?php for($x = 1; $x <= $total_page; $x++) : ?>
                  <li class="page-item <?php if($x === $pages) { echo "active"; } ?>">
                    <a class="page-link" href="?pages=<?php echo $x ?>"><?php echo $x; ?></a>
                  </li>
                <?php endfor; ?>
                <li class="page-item">
                  <a  class="page-link" <?php if($pages < $total_page) { echo "href='?pages=$next'"; } ?>>&raquo;</a>
                </li>
              </ul>
            </nav>
          </div>
        </form>
      </section>
      
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="assets/js/script.js"></script>
    <script>
      function checkDelete(){
        return confirm('Are you sure?');
      }
    </script>
  </body>
</html>