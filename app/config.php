<?php
return [
    'site_name'   => 'Phúc Bình Holding',
    'tagline'     => 'Dẫn lối từ vườn đến sức khỏe tế bào',
    'description' => 'Phúc Bình — công nghệ sinh học thực vật Việt Nam. Công nghệ làm giàu khoáng thực vật từ mầm hạt: khoáng vi lượng hữu cơ, 100% nguồn gốc thực vật, dễ hấp thu.',
    'og_image'    => 'assets/phuc-binh-dong-ruong.jpg',
    'timezone'    => 'Asia/Ho_Chi_Minh',

    // Nếu web nằm trong thư mục con của tên miền (vd: tenmien.com/web) thì ghi '/web',
    // đồng thời sửa RewriteBase trong .htaccess. Đặt ở gốc tên miền thì để ''.
    'base'        => '',

    // Email nhận thông báo khi có người gửi form liên hệ (để trống nếu không cần).
    // Cần hosting hỗ trợ hàm mail() của PHP.
    'notify_email' => '',

    'categories'  => ['Tin công ty', 'Sản phẩm', 'Sức khỏe', 'Cộng đồng', 'Sự kiện'],
];
