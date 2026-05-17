# 📘 CẨM NANG HƯỚNG DẪN SỬ DỤNG VÀ VẬN HÀNH WEBSITE AZMEDIA

Tài liệu này hướng dẫn chi tiết cách thức vận hành hệ thống thu thập thông tin khách hàng (Leads), cơ chế lưu trữ dữ liệu tự động vào Google Sheets, và quy trình gửi nhận email tự động của website **AZMedia**.

---

## 🚀 1. TỔNG QUAN HỆ THỐNG THU THẬP KHÁCH HÀNG (LEAD SYSTEM)

Khi khách hàng điền vào **Form liên hệ tư vấn** ở góc dưới cùng bên phải chân trang, hệ thống được lập trình để kích hoạt **chuỗi hành động tự động 3-trong-1** tức thì nhờ công nghệ Google Apps Script làm trung gian:

```mermaid
graph TD
    A[Khách hàng điền Form & nhấn gửi] --> B(Google Apps Script xử lý)
    B --> C[1. Ghi nhận dữ liệu vào Google Sheets]
    B --> D[2. Gửi Email thông báo cho Admin]
    B --> E[3. Gửi Email phản hồi tự động cho Khách hàng]
```

---

## 📊 2. HỆ THỐNG LƯU TRỮ DỮ LIỆU GOOGLE SHEETS

Mỗi khi có khách hàng đăng ký, thông tin của họ sẽ ngay lập tức được điền thêm một hàng mới vào bảng tính Excel trực tuyến của sếp.

* **Link Google Sheets quản trị**: 
  👉 [Bảng dữ liệu khách hàng AZMedia](https://docs.google.com/spreadsheets/d/1P_3Mog93vzLXT7-PYVUuOITBLIJ9ab69sHTYFRvQBE0/edit?usp=sharing)

### Các trường dữ liệu tự động lưu trữ gồm:
1. **Thời gian (Timestamp)**: Ngày và giờ chính xác khách hàng gửi yêu cầu.
2. **Họ và tên**: Tên khách hàng đăng ký.
3. **Số điện thoại**: Số hotline liên hệ (Được bôi đậm/nổi bật để dễ gọi điện sale).
4. **Email**: Hòm thư liên hệ của khách hàng.
5. **Dịch vụ quan tâm**: Dịch vụ cụ thể khách hàng chọn từ menu (ví dụ: *Marketing online*, *Facebook Ads*, *TikTok Ads*, *Zalo Ads*).
6. **Nội dung yêu cầu**: Chi tiết lời nhắn của khách hàng.

> [!TIP]
> Sếp nên cài đặt ứng dụng **Google Sheets** trên điện thoại di động và bật tính năng thông báo để mỗi khi có khách hàng đăng ký mới, điện thoại sẽ báo rung để sếp gọi điện chốt đơn ngay lập tức!

---

## ✉️ 3. HỆ THỐNG EMAIL TỰ ĐỘNG (MAIL SYSTEM)

Hệ thống email chạy ngầm đằng sau Google Sheet thực hiện song song hai luồng gửi thư cực kỳ chuyên nghiệp:

### Luồng 1: Email thông báo nội bộ cho Admin (Ban Quản Trị)
* **Người nhận**: `sannietran.06@gmail.com` (Địa chỉ email nhận thông tin của sếp).
* **Nội dung thư**: Được định dạng HTML dạng bảng chuyên nghiệp, gọn gàng, hiển thị đầy đủ thông tin khách hàng, số điện thoại và dịch vụ muốn tư vấn để sếp tiện theo dõi ngay trong hộp thư đến.

### Luồng 2: Email phản hồi tự động gửi cho Khách hàng (Auto-Responder)
* **Người nhận**: Email cá nhân khách hàng vừa điền vào Form.
* **Mục đích**: Tạo sự uy tín, chuyên nghiệp vượt trội của thương hiệu AZMedia.
* **Nội dung thư**: 
  > *"Chào [Tên khách hàng], Cảm ơn bạn đã tin tưởng để lại thông tin liên hệ tại AZMedia. Hệ thống đã ghi nhận yêu cầu tư vấn dịch vụ [Tên Dịch Vụ] của bạn. Chuyên gia của AZMedia sẽ nhanh chóng xem xét và gọi lại cho bạn qua số điện thoại [Số điện thoại] trong vòng 24h làm việc..."*

---

## ⚙️ 4. CẤU TRÚC KỸ THUẬT VÀ CÁCH THAY ĐỔI THÔNG TIN

### Kết nối JavaScript:
Trong file [script.js](file:///d:/Antigravity/Cty/landing_page/script.js) (dòng 85), Form được kết nối với Google thông qua link Web App:
```javascript
const scriptURL = 'https://script.google.com/macros/s/AKfycbyWL6unhJWmpaJywTMZ91Hv0jodyg9NaRceTlWo3Zz0TqjigaV7mNFnxGCFaxlESMat0g/exec';
```

### Cách thay đổi Email nhận thông báo của Admin:
Nếu sau này sếp muốn đổi sang một địa chỉ email nhận thông báo khác (ví dụ đổi sang hòm thư công ty `admin@azmedia.com.vn`), sếp thực hiện như sau:
1. Mở bảng tính Google Sheets [tại đây](https://docs.google.com/spreadsheets/d/1P_3Mog93vzLXT7-PYVUuOITBLIJ9ab69sHTYFRvQBE0/edit?usp=sharing).
2. Trên thanh công cụ, chọn **Tiện ích mở rộng** (Extensions) -> **Apps Script**.
3. Trong file mã nguồn hiện ra, tìm dòng chữ `sannietran.06@gmail.com` và sửa thành địa chỉ email mới của sếp.
4. Nhấn nút **Lưu** (icon thẻ nhớ) -> chọn **Triển khai** (Deploy) -> **Quản lý các bản triển khai** (Manage deployments) -> Nhấn **Chỉnh sửa** (Edit) chọn Version mới và nhấn **Triển khai** là xong!

---

## 🧪 5. HƯỚNG DẪN KIỂM TRA CHẠY THỬ (TESTING)

Để kiểm chứng hệ thống hoạt động hoàn hảo, sếp thực hiện test nhanh theo 3 bước:
1. Mở trang web trên trình duyệt, cuộn xuống chân trang đến phần **LIÊN HỆ VỚI CHÚNG TÔI**.
2. Điền đầy đủ thông tin giả định (Ví dụ: Họ tên: *Nguyễn Văn Test*, Số điện thoại: *0901234567*, Chọn dịch vụ: *Facebook ads*), sau đó nhấn **Gửi yêu cầu tư vấn**.
3. Kiểm tra kết quả:
   * Trực tiếp mở [Google Sheet](https://docs.google.com/spreadsheets/d/1P_3Mog93vzLXT7-PYVUuOITBLIJ9ab69sHTYFRvQBE0/edit?usp=sharing) xem hàng dữ liệu mới đã xuất hiện chưa.
   * Mở hộp thư `sannietran.06@gmail.com` để kiểm tra email báo cáo.
   * Kiểm tra hòm thư cá nhân của sếp (đóng vai khách hàng) để xem email phản hồi tự động.

---

## ✍️ 6. HƯỚNG DẪN CHỈNH SỬA NHANH NỘI DUNG TRÊN TRANG (TĨNH)

* **Sửa Hotline & Địa chỉ ở Footer**: Mở file [index.html](file:///d:/Antigravity/Cty/landing_page/index.html) cuộn xuống dòng **484 - 495** để thay đổi số điện thoại và địa chỉ công ty.
* **Sửa tên hoặc chức danh Chuyên gia**: Mở file [index.html](file:///d:/Antigravity/Cty/landing_page/index.html) dòng **284 - 340** để thay đổi thông tin của Chuyên gia Lê Đình Quang và Lê Thành Trực.
* **Sửa mô tả Dịch vụ**: Mở file [index.html](file:///d:/Antigravity/Cty/landing_page/index.html) dòng **357 - 380** để cập nhật lại nội dung 4 dịch vụ cốt lõi.

---

## 🐙 7. HƯỚNG DẪN ĐẨY BÀI LÊN GITHUB ĐỂ NỘP BÀI

Vì máy tính Windows của sếp có thể chưa cài sẵn Git dòng lệnh, tôi đề xuất **3 phương pháp** dễ dàng nhất dưới đây để sếp đẩy toàn bộ dự án lên GitHub và lấy link nộp bài:

### PHƯƠNG PHÁP 1: Kéo & Thả trực tiếp trên Web GitHub (Nhanh nhất - Không cần cài đặt phần mềm!)
Cách này cực kỳ trực quan, dễ thực hiện và **không bao giờ lo bị lỗi dòng lệnh**:

1. **Tạo tài khoản và Đăng nhập**: Truy cập [github.com](https://github.com/) và đăng nhập tài khoản của sếp.
2. **Tạo Repository mới**:
   * Nhấp vào nút **New** (màu xanh lá) ở góc trái hoặc biểu tượng dấu **`+`** ở góc trên bên phải -> Chọn **New repository**.
   * Điền tên dự án vào ô **Repository name** (Ví dụ: `azmedia-landing-page`).
   * Chọn chế độ **Public** (Công khai - Bắt buộc để giáo viên hoặc người nhận có thể xem được link bài làm).
   * **Lưu ý quan trọng**: Không tích chọn bất kỳ ô nào khác (như Add a README file, .gitignore,...) -> Nhấn nút **Create repository** ở dưới cùng.
3. **Kéo thả File để tải lên**:
   * Trang web mới hiện ra, sếp tìm dòng chữ màu xanh: **"uploading an existing file"** và nhấp vào đó.
   * Mở thư mục chứa code trên máy tính của sếp (`d:\Antigravity\Cty\landing_page`).
   * Bôi đen toàn bộ các file: `index.html`, `style.css`, `script.js`, `image.png`, `wordpress-email-logic.php`, `huong_dan_elementor.md`.
   * **Kéo toàn bộ các file này thả trực tiếp vào vùng tải lên** của trình duyệt web.
   * Chờ các file tải lên xong (hiển thị danh sách file), cuộn xuống dưới cùng nhấn nút **Commit changes** (màu xanh lá).
4. **Lấy link nộp bài**: Sau khi commit xong, trình duyệt sẽ hiển thị toàn bộ code của sếp. Sếp chỉ cần **copy đường link URL trên thanh địa chỉ trình duyệt** (Ví dụ: `https://github.com/ten-tai-khoan/azmedia-landing-page`) để đem đi nộp bài!

---

### PHƯƠNG PHÁP 2: Sử dụng phần mềm đồ họa GitHub Desktop (Khuyên dùng - Chuyên nghiệp & Đẹp mắt!)
Nếu sếp muốn quản lý code chuyên nghiệp và làm việc lâu dài:

1. **Tải và cài đặt**: Truy cập [desktop.github.com](https://desktop.github.com/) để tải phần mềm GitHub Desktop miễn phí và cài đặt. Đăng nhập bằng tài khoản GitHub của sếp.
2. **Kéo thư mục dự án vào**:
   * Mở GitHub Desktop lên. Chọn **File** -> **Add Local Repository...** (hoặc nhấn nút tương tự trên màn hình).
   * Nhấp **Choose...** và trỏ đường dẫn đến thư mục `d:\Antigravity\Cty\landing_page`.
   * Phần mềm sẽ báo thư mục này chưa có Git, sếp nhấp vào dòng chữ màu xanh **"create a repository"** để khởi tạo.
   * Điền tên và nhấn **Create Repository**.
3. **Commit & Publish**:
   * Ở cột bên trái, sếp điền một dòng chữ ngắn ở ô *Summary* (ví dụ: *Nộp bài AZMedia*), sau đó nhấn nút **Commit to main** ở dưới cùng góc trái.
   * Cuối cùng, nhấn nút **Publish repository** ở thanh công cụ phía trên để đẩy toàn bộ code lên trang GitHub của sếp!

---

### PHƯƠNG PHÁP 3: Sử dụng Dòng lệnh Git truyền thống (Nếu bài tập yêu cầu bắt buộc gõ lệnh!)
Nếu thầy cô hoặc bài tập yêu cầu sếp thực hiện bằng dòng lệnh, sếp làm như sau:

1. **Tải Git**: Truy cập [git-scm.com](https://git-scm.com/) tải và cài đặt Git cho Windows.
2. **Mở Git Bash**:
   * Mở thư mục dự án `d:\Antigravity\Cty\landing_page` trên máy tính.
   * Nhấp chuột phải vào khoảng trống trong thư mục -> Chọn **Git Bash Here** (hoặc Open Git Bash).
3. **Tạo Repository trên Web**: Tạo một repository trống trên Web GitHub (như bước 1 và 2 của Phương pháp 1) để lấy link Git (Ví dụ: `https://github.com/ten-tai-khoan/azmedia-landing-page.git`).
4. **Gõ các lệnh sau tuần tự**:
   ```bash
   # 1. Khởi tạo Git trong thư mục máy tính
   git init

   # 2. Thêm toàn bộ các file vào danh sách chuẩn bị gửi
   git add .

   # 3. Ghi nhận lịch sử gửi với lời nhắn
   git commit -m "Nop bai landing page AZMedia"

   # 4. Tạo nhánh chính tên là main
   git branch -M main

   # 5. Liên kết thư mục máy tính với Repository trống trên Web GitHub
   git remote add origin https://github.com/ten-tai-khoan/azmedia-landing-page.git

   # 6. Đẩy code lên GitHub (Hệ thống sẽ hiện bảng bắt đăng nhập GitHub lần đầu)
   git push -u origin main
   ```
5. **Lấy link nộp bài**: Link nộp bài chính là địa chỉ repo web GitHub của sếp!

---
*Cẩm nang này được lập ra nhằm giúp AZMedia làm chủ hoàn toàn công nghệ thu thập dữ liệu tự động, bứt phá doanh số vững bền!* 🚀🔥
