<?php
if (!function_exists('site_base')) {
    function site_base() {
        return 'http://localhost/biblioteca_online';
    }
}

if (!function_exists('redirect_to_page')) {
    function redirect_to_page($page) {
        header('Location: ' . site_base() . '/index.php?p=' . $page);
        exit;
    }
}
?>
