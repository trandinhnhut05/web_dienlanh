<?php
namespace app\controllers;

use app\core\view;

class homeController
{
    public function index()
    {
        // Demo dữ liệu sản phẩm (sau này bạn thay bằng DB)
        $products = [
            ['id'=>1,'name'=>'Máy lạnh Daikin Inverter 1HP','price'=>7590000,'old_price'=>8990000,'tag'=>'-16%','img'=>'https://images.unsplash.com/photo-1586201375761-83865001e17b?q=80&w=1200&auto=format&fit=crop'],
            ['id'=>2,'name'=>'Tủ lạnh Panasonic 2 cánh','price'=>11390000,'old_price'=>13390000,'tag'=>'-15%','img'=>'https://images.unsplash.com/photo-1556909212-d5b604d0c90d?q=80&w=1200&auto=format&fit=crop'],
            ['id'=>3,'name'=>'Máy giặt LG Inverter 9kg','price'=>6490000,'old_price'=>8940000,'tag'=>'-28%','img'=>'https://images.unsplash.com/photo-1626806787461-102c1bfaaea1?q=80&w=1200&auto=format&fit=crop'],
            ['id'=>4,'name'=>'Máy lọc nước RO 10 lõi','price'=>3290000,'old_price'=>4590000,'tag'=>'-27%','img'=>'https://images.unsplash.com/photo-1622991376792-36d2c2c4a8cf?q=80&w=1200&auto=format&fit=crop'],
            ['id'=>5,'name'=>'Bình nóng lạnh Ariston 30L','price'=>2790000,'old_price'=>3190000,'tag'=>'-13%','img'=>'https://images.unsplash.com/photo-1580915411954-282cb1b0d780?q=80&w=1200&auto=format&fit=crop'],
            ['id'=>6,'name'=>'Smart TV Samsung 55 inch','price'=>14490000,'old_price'=>37450000,'tag'=>'-62%','img'=>'https://images.unsplash.com/photo-1593784991095-a205069470b6?q=80&w=1200&auto=format&fit=crop'],
            ['id'=>7,'name'=>'Quạt điều hòa Sunhouse','price'=>2390000,'old_price'=>2990000,'tag'=>'-20%','img'=>'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?q=80&w=1200&auto=format&fit=crop'],
            ['id'=>8,'name'=>'Lò vi sóng Sharp 23L','price'=>1590000,'old_price'=>1990000,'tag'=>'-20%','img'=>'https://images.unsplash.com/photo-1615873968403-89e068629265?q=80&w=1200&auto=format&fit=crop'],
        ];

        $posts = [
            ['title'=>'Máy giặt báo lỗi E4: Nguyên nhân & cách khắc phục nhanh', 'date'=>'02/07/2025', 'excerpt'=>'Tổng hợp nguyên nhân phổ biến khiến máy giặt báo lỗi E4 và cách xử lý tại nhà...', 'img'=>'https://images.unsplash.com/photo-1581578731548-c64695cc6952?q=80&w=1200&auto=format&fit=crop'],
            ['title'=>'Lỗi U4 máy giặt Aqua: Cách kiểm tra hiệu quả', 'date'=>'18/02/2025', 'excerpt'=>'Lỗi U4 thường liên quan đến nắp/khóa cửa hoặc cân bằng lồng giặt...', 'img'=>'https://images.unsplash.com/photo-1600566753190-17f0baa2a6d2?q=80&w=1200&auto=format&fit=crop'],
            ['title'=>'Cách vệ sinh máy lạnh tại nhà đúng chuẩn', 'date'=>'10/01/2025', 'excerpt'=>'Hướng dẫn vệ sinh lưới lọc, dàn lạnh, dàn nóng để máy chạy êm và tiết kiệm...', 'img'=>'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?q=80&w=1200&auto=format&fit=crop'],
            ['title'=>'Tủ lạnh kêu to: 7 nguyên nhân hay gặp', 'date'=>'05/12/2024', 'excerpt'=>'Tủ lạnh kêu có thể do quạt gió, block, kê lệch hoặc đóng tuyết...', 'img'=>'https://images.unsplash.com/photo-1584568694244-14fbdf83bd30?q=80&w=1200&auto=format&fit=crop'],
        ];

        view::render('home/index', [
            'pageTitle' => 'Điện Lạnh - Trang chủ',
            'products'  => $products,
            'posts'     => $posts,
        ]);
    }
}
