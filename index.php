<?php
// CHANGE THIS TO SWITCH VIEWS:
$view = 'client'; // Set to 'client' or 'admin'

if ($view == 'admin') {
    include('source-template/admin_pages/index.php');
} else {
    include('view/index.php');
}
?>