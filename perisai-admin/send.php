<?php
  session_start();
  
  if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
  }

  include('logics/functions.php');
  
  $perpage = 100;
  $pages = isset($_GET['pages']) ? (int)$_GET['pages'] : 1;
  $first_page = ($pages > 1) ? ($pages * $perpage) - $perpage : 0;
  $previous = $pages - 1;
	$next = $pages + 1;
  $total_data = getCount("SELECT * FROM users");
  $total_page = ceil($total_data / $perpage);

  $results = getData("SELECT * FROM users ORDER BY id DESC LIMIT $first_page, $perpage");
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Send Document</title>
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
            <li class="nav-menu py-2" style="gap: 1em; border-radius: 25px 0 0 25px;">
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
            <li class="nav-menu active py-2" style="gap: 1em; border-radius: 25px 0 0 25px;">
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

      <form method="post" action="logics/send-to-email.php" enctype="multipart/form-data">
        <section class="mb-4">
          <h3 class="fs-4 fw-bold text-center mb-4" style="color: #005256;">SEND DOC</h3>
          
          <div class="d-flex flex-row-reverse align-items-center">
            <button type="submit" name="submit-send" id="submit" class="d-block px-3 bg-white" style="border-radius: 25px; border: 1px solid #005256; outline: none;">
              <div class="d-flex align-items-stretch w-100 px-3" style="gap: .5em">
                <div class="d-flex align-items-center justify-content-center">
                  <div class="my-icons" style="aspect-ratio: 1;">
                    <img src="img/paper-send.svg" alt="logout" class="w-100 h-100 p-1" style="filter: brightness(0) invert(0)">
                  </div>
                </div>
                <p class="mb-0 fw-semibold text-base py-2" style="color: #005256;">SEND</p>
              </div>
            </button>
            <div class="me-auto d-flex flex-column align-items-start" style="gap: .5em">
              <div>
                <input type="file" name="import-certificate" id="import_certificate" class="d-none" disabled>
                <label for="import_certificate" class="d-block bg-white" style="color: #005256; border: 1px solid #005256; border-radius: 25px;">
                  <div class="d-flex align-items-stretch w-100">
                    <div class="overflow-hidden d-flex align-items-center justify-content-center ps-3 pe-2" style="border: none;">
                      <div class="my-icons bg-transparent p-0" style="aspect-ratio: 1; outline: none; border: none;">
                        <img src="img/import-icon.svg" alt="import icon" class="w-100 h-100 p-1">
                      </div>
                    </div>
                    <div class="d-block fw-medium mb-0 text-base py-2 ps-2 pe-3" style="color: #005256;">
                      IMPORT CERTIFICATE
                    </div>
                  </div>
                </label>
              </div>
              <div>
                <input type="file" name="import-document" id="import_document" class="d-none" disabled>
                <label for="import_document" class="d-block bg-white" style="color: #005256; border: 1px solid #005256; border-radius: 25px;">
                  <div class="d-flex align-items-stretch w-100">
                    <div class="overflow-hidden d-flex align-items-center justify-content-center ps-3 pe-2" style="border: none;">
                      <div class="my-icons bg-transparent p-0" style="aspect-ratio: 1; outline: none; border: none;">
                        <img src="img/import-icon.svg" alt="import icon" class="w-100 h-100 p-1">
                      </div>
                    </div>
                    <div class="d-block fw-medium mb-0 text-base py-2 ps-2 pe-3" style="color: #005256;">
                      IMPORT DOCUMENT
                    </div>
                  </div>
                </label>
              </div>
            </div>
          </div>
        </section>

        <section class="mb-4">
          <div class="garis" style="border: 2px solid #005256;"></div>
        </section>

        <section class="mb-4">
          <div class="d-flex align-items-center mb-2" style="gap: .5em">
            <input type="radio" name="choose-selected" data-selected="choose-selected" value="scanned" id="sendAll">
            <label for="sendAll" class="fw-normal text-base">
              Send to all participant
            </label>
          </div>
          <div class="d-flex align-items-center mb-2" style="gap: .5em">
            <input type="radio" name="choose-selected" data-selected="choose-selected" value="registered" id="sendAllRegistered">
            <label for="sendAllRegistered" class="fw-normal text-base">
              Send to all registered user
            </label>
          </div>
          <div class="d-flex align-items-center mb-2" style="gap: .5em">
            <input type="checkbox" name="choose-name" data-selected="choose-name" value="sendbyname" id="sendByName">
            <label for="sendByName" class="fw-normal text-base">
              Send by Name
            </label>
          </div>
        </section>

        <section class="mb-4">
          <div class="garis" style="border: 2px solid #005256;"></div>
        </section>
        
        <section>
          <div class="table-responsive">
            <table class="table table-hover table-light align-middle">
              <thead class="align-middle">
                <tr>
                  <th>
                    <p class="text-base mb-0">NO.</p>
                  </th>
                  <th>
                    <div class="my-icons p-1">
                      <input type="checkbox" name="choose_all" class="w-100 h-100" data-checkbox="choose-all" disabled>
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
                    <p class="text-base mb-0">Status Verified</p>
                  </th>
                </tr>
              </thead>
              <tbody class="table-group-divider" style="border-color: #005256;">
                <?php $i = 1; ?>
                <?php foreach($results as $result) : ?>
                <tr>
                  <td>
                    <p class="text-base mb-0"><?= $i ?></p>
                  </td>
                  <td>
                    <div class="my-icons p-1">
                      <input type="checkbox" name="choose_send[]" value="<?= $result['id']?>" class="w-100 h-100" data-checkbox="choose-checkbox" disabled>
                    </div>
                  </td>
                  <td>
                    <div class="d-flex align-items-center" style="gap: .5em">
                      <p class="text-base mb-0"><?= $result['fullname'] ?></p>
                    </div>
                  </td>
                  <td>
                    <p class="text-base mb-0"><?= $result['phone'] ?></p>
                  </td>
                  <td>
                  <p class="text-base mb-0"><?= $result['instansi'] ?></p>
                  </td>
                  <td>
                    <div class="d-flex align-items-center" style="gap: .5em">
                      <p class="text-base mb-0"><?= $result['status'] ?></p>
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
        </section>
      </form>
    </main>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="assets/js/script.js"></script>
    <script>
      const radios = document.querySelectorAll('[data-selected="choose-selected"]');
      const openSelectAllUsers = document.querySelector('[data-selected="choose-name"]');
      const openSelectCore = document.querySelector('[data-checkbox="choose-all"]');
      const openSelectCheckboxes = document.querySelectorAll('[data-checkbox="choose-checkbox"]');

      // handle jika user memilih kategori salah satu radio button
      // maka core checkbox, parent dan child checkbox bisa digunakan
      radios.forEach(function(radio) {
        radio.addEventListener('change', function(e) {
          if(e.target.checked){
            // openSelectAllUsers.setAttribute('disabled', 'disabled');
            openSelectAllUsers.checked = false;
            
            openSelectCore.setAttribute('disabled', 'disabled');
            openSelectCore.checked = false;

            openSelectCheckboxes.forEach(function(cb) {
              cb.setAttribute('disabled', 'disabled');
            });
            openSelectCheckboxes.forEach(function(checkbox) {
              checkbox.checked = false;
            });
          }
        })
      })

      // handle jika user memilih kategori "Send by Name" core checkbox dicentang
      // maka parent dan child checkbox bisa digunakan
      openSelectAllUsers.addEventListener('click', function(e){
        if(e.target.checked){
          openSelectCore.removeAttribute('disabled')
          openSelectCheckboxes.forEach(function(cb) {
            cb.removeAttribute('disabled');
          });
          radios.forEach(function(radio) {
            // radio.setAttribute('disabled', 'disabled');
            radio.checked = false;
          });
        } else {
          openSelectCore.setAttribute('disabled', 'disabled');
          openSelectCheckboxes.forEach(function(cb) {
            cb.setAttribute('disabled', 'disabled');
          });
        }
      });

      // handle parent checkbox jika ingin semua checkbox dicentang 
      openSelectCore.addEventListener('click', function(e){
        if(e.target.checked){
          openSelectCheckboxes.forEach(function(checkbox) {
            checkbox.checked = true;
          });
        } else {
          openSelectCheckboxes.forEach(function(checkbox) {
            checkbox.checked = false;
          });
        }
      });
    </script>
  </body>
</html>