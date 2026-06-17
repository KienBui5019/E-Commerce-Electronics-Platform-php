<?php
    $id=$_GET['id'];
    $f->restoreRecord('category', $id);
    header("Location: " . ADMIN_PATH . "page=cat_listTrash");
?>