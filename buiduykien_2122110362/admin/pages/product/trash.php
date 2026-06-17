<?php
    $id=$_GET['id'];
    $f->trashRecord('product', $id);
    header("Location: " . ADMIN_PATH . "page=list_product");
?>