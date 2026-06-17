    <?php

    $sql_parent = "SELECT * FROM category WHERE trash = ? AND parent = ?";
    $result_parent = $f->getAll($sql_parent, [0, 0]);
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cat=[
        'category_name' => $_POST['catname'],
        'slug' => $_POST['slug'],
        'parent' => $_POST['parent_category']
    ];
    $message = $f->checkExist('category', 'category_name', $cat['category_name']);
            if ($message == 1) {
            $f->addRecord('category', $cat);
            header("Location: " .ADMIN_PATH. "page=list_cat");
            }else{
            echo "<script>alert('".$message."');</script>";
            }
        
    }
   
    ?>



    <div class="container mt-4">
        <h2>Thêm danh mục</h2>

        <form method="post" action="<?= ADMIN_PATH ?>page=cat_add">

            <div class="mb-3">
                <label>Tên danh mục</label>
                <input type="text" class="form-control" name="catname" required>
            </div>

            <div class="mb-3">
                <label>Slug</label>
                <input type="text" class="form-control" name="slug" id="slug" readonly>
            </div>
                    <script>
                    function slugify(text) {
                        return text
                            .toLowerCase()
                            .normalize('NFD')
                            .replace(/[\u0300-\u036f]/g, '')
                            .replace(/đ/g, 'd')
                            .replace(/[^a-z0-9\s-]/g, '')
                            .trim()
                            .replace(/\s+/g, '-')
                            .replace(/-+/g, '-');
                    }

                    document.querySelector('input[name="catname"]').addEventListener('input', function () {
                        document.getElementById('slug').value = slugify(this.value);
                    });
                    </script>


            <div class="mb-3">
                <label>Danh mục cha</label>
                <select name="parent_category" class="form-control">
                    <option value="0">---- Chọn danh mục cha ----</option>

                    <?php
                    // CHỈ LẤY DANH MỤC CHA
                    $sql = "SELECT id, category_name 
                            FROM category 
                            WHERE trash = 0 AND parent = 0";
                    $result = $f->getAll($sql);

                    foreach ($result as $value) {
                        echo "<option value='{$value['id']}'>{$value['category_name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
