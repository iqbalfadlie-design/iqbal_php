<?php
//routes
$page = (isset($_GET['page']))? $_GET['page']:'';

switch ($page) {
    case 'dashboard':
        include 'dashboard.php';
        break;
        
    case 'admin':
        include 'admin.php';
        break;

    case 'barang':
        include 'barang.php';
        break;
        
    case 'edit_user':
        include 'edit_user.php';
        break;
        
    
    default:
        include 'dashboard.php';
        break;
}
?>