<?php
/**
 * PHẦN CODE BACKEND GỬI EMAIL (DÀNH CHO WORDPRESS)
 * 
 * Hướng dẫn sử dụng:
 * Copy toàn bộ đoạn code này và dán vào file `functions.php` của theme bạn đang dùng
 * (Ví dụ: Hello Elementor child theme -> functions.php)
 * Hoặc dùng plugin "WPCode" tạo một Snippet mới (loại PHP) và dán vào.
 */

// Hook để chạy hàm khi có request AJAX (cho cả user đã login và chưa login)
add_action('wp_ajax_submit_contact_form', 'handle_submit_contact_form');
add_action('wp_ajax_nopriv_submit_contact_form', 'handle_submit_contact_form');

function handle_submit_contact_form() {
    // 1. Lấy dữ liệu và sanitize (lọc bỏ mã độc, chống hack)
    $name    = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';
    $phone   = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';
    $email   = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field($_POST['message']) : '';
    $service = isset($_POST['service']) ? sanitize_text_field($_POST['service']) : 'Chưa chọn';

    // 2. Validate cơ bản
    if (empty($name) || empty($phone) || empty($email) || empty($message)) {
        wp_send_json_error('Vui lòng điền đầy đủ các thông tin bắt buộc (có dấu *)!');
        wp_die();
    }

    // 3. Cấu hình Email nhận (Nơi nhận thông báo khi có người điền Form)
    $to = 'sannietran.06@gmail.com';
    $subject = 'Khách hàng tư vấn mới từ Landing Page: ' . $name;
    
    // Tên dịch vụ hiển thị rõ ràng hơn thay vì mã (ads, seo, media)
    $service_name = $service;
    if ($service == 'tu-van-khoi-nghiep') $service_name = 'Tư vấn khởi nghiệp';
    if ($service == 'tu-van-xay-dung-doanh-nghiep') $service_name = 'Tư vấn xây dựng doanh nghiệp';
    if ($service == 'marketing-online') $service_name = 'Dịch vụ marketing online';
    if ($service == 'cho-thue-phong') $service_name = 'Cho thuê phòng đào tạo & phòng họp';

    // 4. Nội dung Email (Hiển thị dạng bảng HTML cho chuyên nghiệp)
    $body = "
        <h2>Bạn có một yêu cầu tư vấn mới từ Azmedia Landing Page</h2>
        <table style='border-collapse: collapse; width: 100%; max-width: 600px; font-family: sans-serif;'>
            <tr>
                <td style='padding: 10px; border: 1px solid #ddd; font-weight: bold; width: 150px;'>Họ tên:</td>
                <td style='padding: 10px; border: 1px solid #ddd;'>{$name}</td>
            </tr>
            <tr>
                <td style='padding: 10px; border: 1px solid #ddd; font-weight: bold;'>Số điện thoại:</td>
                <td style='padding: 10px; border: 1px solid #ddd; color: #eab308; font-weight: bold;'>{$phone}</td>
            </tr>
            <tr>
                <td style='padding: 10px; border: 1px solid #ddd; font-weight: bold;'>Email:</td>
                <td style='padding: 10px; border: 1px solid #ddd;'>{$email}</td>
            </tr>
            <tr>
                <td style='padding: 10px; border: 1px solid #ddd; font-weight: bold;'>Dịch vụ quan tâm:</td>
                <td style='padding: 10px; border: 1px solid #ddd;'>{$service_name}</td>
            </tr>
            <tr>
                <td style='padding: 10px; border: 1px solid #ddd; font-weight: bold;'>Nội dung:</td>
                <td style='padding: 10px; border: 1px solid #ddd;'>" . nl2br($message) . "</td>
            </tr>
            <tr>
                <td style='padding: 10px; border: 1px solid #ddd; font-weight: bold;'>Thời gian gửi:</td>
                <td style='padding: 10px; border: 1px solid #ddd;'>" . current_time('mysql') . "</td>
            </tr>
        </table>
        <p style='color: #666; font-size: 12px; margin-top: 20px;'>*Email này được gửi tự động từ hệ thống Website Azmedia.</p>
    ";

    // Headers để cho phép gửi mail HTML
    $headers = array('Content-Type: text/html; charset=UTF-8');
    $headers[] = 'From: Azmedia System <no-reply@azmedia.com.vn>';

    // 5. Thực hiện gửi mail cho Admin qua hàm wp_mail()
    $sent_to_admin = wp_mail($to, $subject, $body, $headers);

    // 6. Gửi Email thông báo tự động (Auto-responder) cho Khách hàng
    $customer_subject = "Azmedia - Xác nhận yêu cầu tư vấn thành công!";
    $customer_body = "
        <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px;'>
            <h2 style='color: #eab308;'>Chào {$name},</h2>
            <p>Cảm ơn bạn đã tin tưởng và để lại thông tin liên hệ tại <strong>Azmedia</strong>.</p>
            <p>Hệ thống của chúng tôi đã ghi nhận yêu cầu tư vấn dịch vụ <strong>{$service_name}</strong> của bạn.</p>
            <p>Đội ngũ chuyên gia của Azmedia sẽ nhanh chóng xem xét yêu cầu và liên hệ lại với bạn qua số điện thoại <strong>{$phone}</strong> trong thời gian sớm nhất (thường là trong vòng 24h làm việc).</p>
            <br>
            <p>Chúc bạn một ngày làm việc hiệu quả!</p>
            <hr style='border: 0; border-top: 1px solid #eee; margin: 20px 0;'>
            <p style='font-size: 13px; color: #666;'><strong>Đội ngũ Azmedia</strong><br>Email: admin@azmedia.com.vn</p>
        </div>
    ";
    $customer_headers = array('Content-Type: text/html; charset=UTF-8');
    $customer_headers[] = 'From: Azmedia <admin@azmedia.com.vn>';
    
    // Gửi mail cho khách
    if(!empty($email) && is_email($email)) {
        wp_mail($email, $customer_subject, $customer_body, $customer_headers);
    }

    // 7. Trả về kết quả hiển thị trên Website cho JavaScript xử lý
    if ($sent_to_admin) {
        wp_send_json_success('Cảm ơn bạn! Thông tin đã được gửi đến chuyên gia thành công.');
    } else {
        // Lỗi này xảy ra khi host chặn hàm mail() gốc, yêu cầu cài SMTP
        wp_send_json_error('Lỗi hệ thống gửi mail! (Vui lòng cài đặt Plugin SMTP cho WordPress)');
    }
    
    wp_die(); // Bắt buộc để ngắt kết nối AJAX trong WordPress
}
?>
