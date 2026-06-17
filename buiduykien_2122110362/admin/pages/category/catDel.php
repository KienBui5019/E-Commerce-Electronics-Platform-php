        <?php
        $id=$_GET['id'];
        $f->delRecord('category', $id);
        header("Location: " . ADMIN_PATH . "page=cat_listTrash");
        ?>