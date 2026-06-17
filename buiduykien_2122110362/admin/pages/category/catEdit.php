<?php

$id =$_GET['id'];

$sql_edit = "SELECT * FROM category WHERE id = ?";
$result_edit = $f->getOne($sql_edit, [$id]);

 $sql_parent = "SELECT * FROM category WHERE parent = ? ";
$result_parent = $f->getAll($sql_parent, [0]);


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $catName = $_POST['catname'];
    $slug = $_POST['slug'];
    $parent = $_POST['parent'];
    $status = $_POST['status']; 

    $cat = [
        'category_name' => $catName,
        'slug' => $slug,
        'parent' => $parent,
        'status' => $status, 
    ];

    $old_name=$result_edit['category_name'];
    if($old_name != $cat['category_name']){
        $message = $f->checkExist('category', 'category_name', $cat['category_name']);
    }else{
        $message = 1;
    }
    //     if ($message == 1) {
    //     $f->editRecord('category', $cat,['id' => $id]);
    //     header("Location: " . ADMIN_PATH . "page=list_cat");
    //     }else{
    //     echo "<script>alert('".$message."');</script>";
    // }
    if ($message == 1) {
    // THAY ĐỔI Ở ĐÂY: $id đứng trước, $cat (mảng dữ liệu) đứng sau
    $f->editRecord('category', $id, $cat); 
    
    // Thêm thông báo để hiển thị ở list_cat
    $_SESSION['success'] = "Cập nhật danh mục thành công!";
    
    header("Location: " . ADMIN_PATH . "page=list_cat");
    exit();
}
        
}
?>

<div class="container mt-4">
    <h2>Sửa danh mục</h2>
    <form method="post" action="<?= ADMIN_PATH ?>page=cat_edit&id=<?= $id ?>">

        <div class="mb-3">
            <label>Tên danh mục</label>
            <input  id="catname" type="text" class="form-control" name="catname"
                   value="<?= $result_edit['category_name'] ?>">
        </div>


        
        <div class="mb-3">
            <label>Slug</label>
            <input id="slug" type="text" class="form-control" name="slug"
                   value="<?= $result_edit['slug'] ?>">
        </div>

        <script>
function slugify(text) {
  return text
    .toLowerCase()
    .normalize('NFD')                     // split accented characters
    .replace(/[\u0300-\u036f]/g, '')     // remove accents
    .replace(/đ/g, 'd')                  // Vietnamese đ
    .replace(/[^a-z0-9\s-]/g, '')        // remove special chars
    .trim()
    .replace(/\s+/g, '-')                // replace spaces with -
    .replace(/-+/g, '-');                // collapse multiple -
}

const categoryInput = document.getElementById('catname');
const slugInput = document.getElementById('slug');

categoryInput.addEventListener('input', function () {
  slugInput.value = slugify(this.value);
});
</script>

        <div class="mb-3">
            <label>Danh mục cha</label>
            <select name="parent" class="form-control">
                <option value="0">---Chọn danh mục cha---</option>
                <?php
                foreach ($result_parent as $value) {
                    if($value['id'] == $result_edit['parent']) {
                        echo "<option value='" . $value['id'] . "' selected>" . htmlspecialchars($value['category_name']) . "</option>";
                    } else {
                        echo "<option value='" . $value['id'] . "'>" . htmlspecialchars($value['category_name']) . "</option>";
                    }
                }
                   
                ?>
            </select>
            </div>

        <div class="container mt-4">
            <label>Trạng thái</label>
            <select name="status" class="form-control">
    <?php
    if ($result_edit['status'] == 1) {   
        echo "<option selected value='1'>Hiển thị</option> 
              <option value='0'>Ẩn</option>";
    } else {
        echo "<option value='1'>Hiển thị</option> 
              <option selected value='0'>Ẩn</option>";
    }

    ?>
</select>
        </div>

        <button type="submit" class="btn btn-primary">Sửa Danh Mục</button>
    </form>
</div>
