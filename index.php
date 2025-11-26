<?php
// Mark that we're serving through index.php (used by content pages to detect inclusion)
define('IN_INDEX', true);
require_once 'header.php';

/* main content container */
?>

<div class="container mt-5 shadow-lg p-4 mb-5 bg-body-tertiary rounded-4">
    <?php
        $page = isset($_GET['p']) ? $_GET['p'] : 'home';

        if($page == 'home') include 'home.php';
        if($page == 'bukutamu') include 'list.php';
        if($page == 'create') include 'create.php';
        if($page == 'edit') include 'edit.php';
    ?>
  </div>

<?php require_once 'footer.php'; ?>
 