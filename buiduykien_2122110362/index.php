<?php 
ob_start();

session_start();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Shop Công Nghệ</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="Bootstrap Ecommerce Template" name="keywords">
        <meta content="Bootstrap Ecommerce Template Free Download" name="description">

        <!-- Favicon -->
        <link href="img/favicon.ico" rel="icon">

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700&display=swap" rel="stylesheet">

        <!-- CSS Libraries -->
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
        <link href="lib/slick/slick.css" rel="stylesheet">
        <link href="lib/slick/slick-theme.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        
     <link rel="stylesheet" href="./asset/css/style.css">
     

    </head>
    

    <body>
      
        <?php  
                require ("lib/coreFunction.php");
                $f= new coreFunction(); 
                require ("config/route.php"); 
                require ("config/path.php");
                                
                   $page = $_GET['page'] ?? '';

/* Các page xử lý logic, KHÔNG render HTML */
$logicPages = ['doLogin', 'logout','process_order'];

if (in_array($page, $logicPages)) {
    require $route[$page];
    exit;
}
// $logicPages = ['doLogin', 'logout', 'process_order']; 

// if (in_array($page, $logicPages)) {
//     // Kiểm tra xem key có tồn tại trong route không để tránh lỗi
//     if(isset($route[$page])) {
//         require $route[$page];
//     }
//     exit;
// }

                require ("partial/header.php");
             ?>
    
       
        
       <?php 
            if (!isset($_GET['page'])) {
                $page = "";
            } else {
                $page = $_GET['page'] ?? "";
            }
            foreach($route as $r => $val){
                if($page == $r){
                    require ($val);
                }
                
}
            
?>
        <?php require ("partial/footer.php"); ?>
        
        <!-- Back to Top -->
        <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

        
        <!-- JavaScript Libraries -->
        <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
        <script src="lib/easing/easing.min.js"></script>
        <script src="lib/slick/slick.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        
        <!-- Template Javascript -->
        <script src="js/main.js"></script>
    </body>
</html>
<?php 
ob_end_flush();
?>