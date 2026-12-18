<?php
require_once('head.inc.php');
require_once('setdefault.inc.php');
require_once('formatter.inc.php');

makeheadstart('Ordforklaring');
makeheadend();
makemenus(-1);

mb_internal_encoding('UTF-8');
?>

    <div class="container">
      <div class="row justify-content-center">

        <div class="col-lg-10 col-xl-9">
          <div class="card mt-4">
            <div class="card-body">
              <h1 class="card-title">Ord­for­kla­ring</h1>

              <?php if (!isset($_GET['ord'])): ?>
                  <p class="card-text bg-warning">Manglende parameter.</p>
              <?php elseif (strstr($_GET['ord'],'/')): ?>
                  <p class="card-text bg-warning">Ulovlig parameter.</p>
              <?php else: ?>
                  <?php
                      $ord = $_GET['ord'][-1]=='.' ? mb_substr($_GET['ord'],0,-1) : $_GET['ord'];
                      $file = 'ordforkl/' . mb_strtolower($ord) . '.txt';
                      if (!file_exists($file))
                          $file = 'ordforkl/' . mb_strtolower($ord) . '.html';
                  ?>
                  <div style="font-size: <?= $_SESSION['fontsize'] ?>%">
                  <?php if (!file_exists($file)): ?>
                      <p class="card-text bg-warning">Ordforklaring findes ikke.</p>
                  <?php else: ?>
                      <?= FormatText::replaceit_ordforkl($file) ?>
                  <?php endif; ?>
                  </div>
              <?php endif; ?>

              <a class="btn btn-secondary" href="#" onclick="window.history.back(); return false;">Tilbage</a>
            </div>
          </div>
        </div>

      </div><!--End of row-->
    </div><!--End of container-->
<?php
endbody();
?>
