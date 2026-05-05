<?php
    require_once __DIR__ . '/controller/farmerController.php';

    $controller = new farmerController();
    $action = !empty($_GET['a']) ? $_GET['a'] : 'getAll';

    $controller->{$action}();
?>