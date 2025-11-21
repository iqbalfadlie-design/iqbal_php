<?php
$page = (isset($_GET['page']))? $_GET['page']:'';

switch ($page) {
    case 'beranda':
        include 'beranda.php';
        break;


        case 'produk':
            include 'produk.php';
            break;

        case 'profile':
            include 'profile.php';
            break;
            
        case 'cart':
            include 'cart.php';
            break;
        
    
    default:
        include 'beranda.php';
        break;
}
?>