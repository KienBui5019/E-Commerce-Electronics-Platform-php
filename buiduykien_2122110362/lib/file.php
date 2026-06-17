<?php
class Upload {
     public function uploadImage($file, $targetDir)
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $allowExt = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowExt)) {
            return false;
        }

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . '_' . uniqid() . '.' . $ext;

        if (move_uploaded_file($file['tmp_name'], $targetDir . $fileName)) {
            return $fileName;
        }

        return false;
    }

     function doUpload($file){
        

        $target_dir = $_SERVER['DOCUMENT_ROOT'] . "/buiduykien_2122110362/asset/img_avatar/";
        $fileName = time() . '_' . basename($file['name']);
        $target_file = $target_dir . $fileName;

        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Kiểm tra đúng là ảnh
        $check = getimagesize($file['tmp_name']);
        if ($check === false) {
            return false;
        }

        // Kiểm tra định dạng
        if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            return false;
        }

        // Kiểm tra dung lượng (500KB)
        if ($file['size'] > 500000) {
            return false;
        }

        // Upload file
        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            return $fileName; 
        }

        return false;
    }
}
    

?>