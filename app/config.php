<?php
return [
    'site_name'   => 'Phúc Bình Holding',
    'tagline'     => 'Dẫn lối từ đồng ruộng đến sức khỏe tế bào',
    'description' => 'Phúc Bình Holding — hệ sinh thái dinh dưỡng công nghệ Quang Sinh, 100% thực vật, thuận tự nhiên. Sản phẩm GAI.A Daily, GAI.A Healthy, GAI.A Kid.',
    'og_image'    => 'assets/he-sinh-thai.jpg',
    'timezone'    => 'Asia/Ho_Chi_Minh',

    // Nếu web nằm trong thư mục con của tên miền (vd: tenmien.com/web) thì ghi '/web',
    // đồng thời sửa RewriteBase trong .htaccess. Đặt ở gốc tên miền thì để ''.
    'base'        => '',

    // Email nhận thông báo khi có người gửi form liên hệ (để trống nếu không cần).
    // Cần hosting hỗ trợ hàm mail() của PHP.
    'notify_email' => '',

    'categories'  => ['Tin công ty', 'Sản phẩm', 'Sức khỏe', 'Cộng đồng', 'Sự kiện'],
];
