<?php
    $id=$_GET['id'];
    $f->trashRecord('category', $id);
    header("Location: " . ADMIN_PATH . "page=list_cat");
?>