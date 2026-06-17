        <?php
        $id=$_GET['id'];
        $f->delRecord('product', $id);
        header("Location: " . ADMIN_PATH . "page=product_trashList");
        ?>