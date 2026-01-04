<?php

return[

        // Public(khach)
        
        //home
        'GET|/' => 'homeController@index',

        //category & product
        'GET|/danh-muc{slug}'           => 'productController@category',
        'GET|/san-pham{slug}-{id}'      => 'productController@detail',

        // search
        'GET|/tim-kiem'     => 'cartController@search',

        //Cart
        'GET|/gio-hang'     =>'cartController@index',
        'POST|/gio-hang/them' =>'cartController@add',
        'POST|/gio-hang/xoa' => 'cartController@remove',
        'POST|/gio-hang/cap-nhat' => 'cartController@update',

        //checkout / order
        'GET|/thanh-toan'      => 'cartController@checkout',
        'POST|/dat-hang'       => 'cartController@placeOrder',
        'GET|/don-hang/{code}' => 'cartController@orderDetail',

        // Booking service
        'GET|/dat-lich-sua-chua'    => 'bookingController@form',
        'POST|/dat-lich-sua-chua'   => 'bookingController@submit',

        //contact
        'GET|/lien-he'  => 'homeController@contact',
        'POST|/lien-he' => 'homeController@sendContact',

        //Blog /SEo posts
        'GET|/bai-viet'        => 'postController@index',
        'GET|/bai-viet/{slug}' => 'postController@detail',


        /* ===================== AUTH ===================== */
        'GET|/dang-nhap'   => 'authController@loginForm',
        'POST|/dang-nhap'  => 'authController@login',
        'POST|/dang-xuat'  => 'authController@logout',
        'GET|/dang-ky'     => 'authController@registerForm',
        'POST|/dang-ky'    => 'authController@register',


        /* ===================== ADMIN ===================== */

        // Dashboard
        'GET|/admin' => 'admin\\dashboardController@index',

        // Products CRUD
        'GET|/admin/products'              => 'admin\\productController@index',
        'GET|/admin/products/create'       => 'admin\\productController@create',
        'POST|/admin/products/store'       => 'admin\\productController@store',
        'GET|/admin/products/edit/{id}'    => 'admin\\productController@edit',
        'POST|/admin/products/update/{id}' => 'admin\\productController@update',
        'POST|/admin/products/delete/{id}' => 'admin\\productController@delete',

        // Orders
        'GET|/admin/orders'             => 'admin\\orderController@index',
        'GET|/admin/orders/{id}'        => 'admin\\orderController@detail',
        'POST|/admin/orders/update/{id}' => 'admin\\orderController@updateStatus',

        // Bookings
        'GET|/admin/bookings'               => 'admin\\bookingController@index',
        'GET|/admin/bookings/{id}'          => 'admin\\bookingController@detail',
        'POST|/admin/bookings/update/{id}'  => 'admin\\bookingController@updateStatus',

];