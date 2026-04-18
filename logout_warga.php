<?php
require 'config.php';
if(!isset($_GET['confirm'])){
    echo "
    <script>
        if(confirm('Apakah Anda yakin ingin logout?')){
            window.location='logout_warga.php?confirm=1';
        } else {
            window.location='dashboard_warga.php';
        }
    </script>
    ";
    exit;
}
session_destroy();
header("Location: login_warga.php");
exit;
