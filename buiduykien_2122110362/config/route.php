<?php
$route = [
    '' => 'pages/home.php',
        
        'contact' => 'pages/contact.php',
        'registration' => 'pages/user/registration.php',
        'login' => 'pages/user/login.php',
        'doLogin' => 'pages/user/doLogin.php',
        'logout' => 'pages/user/logout.php',
        'profile' => 'pages/user/profile.php',
        'product'=> 'pages/product/product.php',
        'product_detail'=> 'pages/product/product_detail.php',
        'search'=> 'pages/product/search.php',
        'category'=> 'pages/product/cat_product.php',

        //cart
        'add_cart'=> 'pages/cart/add_cart.php',
        'delete_cart'=> 'pages/cart/delete_cart.php',
        'list_cart'=> 'pages/cart/list_cart.php',
        'update_cart'=> 'pages/cart/update_cart.php',
        'clear_cart'=> 'pages/cart/clear_cart.php',
        'checkout'=> 'pages/cart/checkout.php',
        'process_order'=> 'pages/cart/process_order.php',



        //category admin
        'list_cat' => 'pages/category/catList.php',
        'cat_add' => 'pages/category/catAdd.php',
        'cat_edit' => 'pages/category/catEdit.php',
        'cat_del' => 'pages/category/catDel.php',
        'cat_trash' => 'pages/category/trash.php',
        'cat_listTrash' => 'pages/category/trash_list.php',
        'cat_restore' => 'pages/category/restore.php',
        //product admin
        'list_product' => 'pages/product/list.php',
        'product_add' => 'pages/product/add.php',
        'product_edit' => 'pages/product/edit.php',
        'product_del' => 'pages/product/del.php',
        'product_trashList' => 'pages/product/trashList.php',
        'product_restore' => 'pages/product/restore.php',
        'product_trash' => 'pages/product/trash.php',
        //user admin
        'admin_login' => 'pages/user/login_test.php',
        'admin_doLogin' => 'pages/user/doLogin.php',
        'admin_logout' => 'pages/user/logout.php',
        'admin_profile' => 'pages/user/profile.php',
        'admin_registration' => 'pages/user/registration.php',
        'list_user' => 'pages/user/Ql_user/list.php',

        //order admin
        'list_order' => 'pages/order/list.php',
        'order_detail' => 'pages/order/detail_order.php',
        'update_status' => 'pages/order/order_update_status.php',


        

    
]
?>