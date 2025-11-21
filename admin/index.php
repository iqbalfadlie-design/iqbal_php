<?php
session_start();
include '../conf/conf.php';
cek_login();
cek_admin();
include 'header.php';
include 'sidebar.php';
include 'routes.php';
include 'footer.php';

?>