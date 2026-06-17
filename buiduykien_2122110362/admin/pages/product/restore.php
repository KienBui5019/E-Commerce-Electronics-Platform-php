<?php
    $id=$_GET['id'];
    $f->restoreRecord('product', $id);
    header("Location: " . ADMIN_PATH . "page=product_trashList");
?>