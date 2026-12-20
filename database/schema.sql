
CREATE DATABASE tour_booking
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE tour_booking;

-- 1. Bảng danh mục
CREATE TABLE category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50) NOT NULL,
    description TEXT
);

-- 2. Bảng tour
CREATE TABLE tour (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    tour_name VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    services TEXT,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    FOREIGN KEY (category_id) REFERENCES category(id)
);

-- 3. Bảng lịch khởi hành
CREATE TABLE departure (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tour_id INT NOT NULL,
    departure_date DATE NOT NULL,
    price DECIMAL(12, 0) NOT NULL,
    available_seats INT NOT NULL DEFAULT 0,
    meeting_point VARCHAR(100) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'open',
    FOREIGN KEY (tour_id) REFERENCES tour(id)
);

-- 4. Bảng người dùng
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone_number VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'customer',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 5. Bảng đặt tour
CREATE TABLE booking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    departure_id INT NOT NULL,
    quantity INT NOT NULL,
    total_amount DECIMAL(12, 0) NOT NULL,
    note TEXT,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (departure_id) REFERENCES departure(id)
);

-- 6. Bảng lịch trình tour
CREATE TABLE itinerary (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tour_id INT NOT NULL,
    day_number INT NOT NULL,
    time_of_day VARCHAR(50) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    FOREIGN KEY (tour_id) REFERENCES tour(id)
);

INSERT INTO category (category_name, description) VALUES
('Lịch sử - Chiến tranh', 'Các di tích lịch sử và địa danh cách mạng tại Quảng Trị'),
('Biển - Đảo', 'Các địa điểm du lịch biển và đảo tại Quảng Trị'),
('Tâm linh', 'Các địa điểm hành hương và du lịch tâm linh'),
('Sinh thái - Thiên nhiên', 'Các địa điểm khám phá thiên nhiên và cảnh quan');

INSERT INTO tour (
    category_id,
    tour_name,
    location,
    duration,
    services,
    description,
    image
) VALUES

-- KHE SANH - HƯỚNG HÓA
(1, 'Khám phá Khe Sanh',
 'Khe Sanh, Hướng Hóa',
 '1 ngày',
 'Hướng dẫn viên, xe đưa đón, nước uống',
 'Khám phá vùng đất Khe Sanh gắn liền với lịch sử và cảnh quan núi rừng miền Tây Quảng Trị.',
 'images/tours/khe-sanh.jpg'),

(1, 'Di tích sân bay Tà Cơn',
 'Tân Hợp, Hướng Hóa',
 '1 ngày',
 'Hướng dẫn viên, vé tham quan',
 'Tìm hiểu lịch sử sân bay Tà Cơn và những dấu ấn của chiến trường Khe Sanh.',
 'tours/san-bay-ta-con.svg'),

(1, 'Săn mây điện gió AMACAO',
 'Khe Sanh, Hướng Hóa',
 'Nửa ngày',
 'Hướng dẫn viên, xe đưa đón',
 'Săn mây và ngắm những trụ điện gió giữa núi rừng Khe Sanh.',
 'tours/san-may-amacao.svg'),

(4, 'Rừng Phong Hương',
 'Hướng Hóa, Quảng Trị',
 '1 ngày',
 'Xe đưa đón, hướng dẫn viên',
 'Khám phá rừng Phong Hương và cảnh sắc thiên nhiên miền Tây Quảng Trị.',
 'tours/rung-phong-huong.svg'),

-- CÁC ĐỊA ĐIỂM LỊCH SỬ
(1, 'Thành cổ Quảng Trị',
 'Quảng Trị',
 '1 ngày',
 'Hướng dẫn viên, nước uống',
 'Tham quan di tích Thành cổ Quảng Trị, tìm hiểu lịch sử đấu tranh bảo vệ Tổ quốc.',
 'tours/thanh-co-quang-tri.svg'),

(1, 'Địa đạo Vịnh Mốc',
 'Vĩnh Linh, Quảng Trị',
 'Nửa ngày',
 'Hướng dẫn viên, vé tham quan',
 'Khám phá hệ thống địa đạo Vịnh Mốc và cuộc sống của người dân trong thời kỳ chiến tranh.',
 'tours/dia-dao-vinh-moc.jpg'),

(1, 'Cầu Hiền Lương - Sông Bến Hải',
 'Vĩnh Linh, Quảng Trị',
 'Nửa ngày',
 'Hướng dẫn viên, xe đưa đón',
 'Tham quan di tích đôi bờ Hiền Lương - Bến Hải, tìm hiểu lịch sử chia cắt đất nước.',
 'tours/cau-hien-luong.jpg'),

(1, 'Nghĩa trang liệt sĩ Trường Sơn',
 'Cam Lộ, Quảng Trị',
 '1 ngày',
 'Hướng dẫn viên, xe đưa đón',
 'Thăm viếng và tưởng niệm các anh hùng liệt sĩ tại nghĩa trang Trường Sơn.',
 'images/tours/nghia-trang-truong-son.jpg'),

(1, 'Nghĩa trang liệt sĩ Đường 9',
 'Đông Hà, Quảng Trị',
 'Nửa ngày',
 'Hướng dẫn viên, xe đưa đón',
 'Tham quan và tưởng niệm các anh hùng liệt sĩ đã hy sinh trên mặt trận Đường 9.',
 'images/tours/nghia-trang-duong-9.jpg'),

-- ĐỊA ĐIỂM TÂM LINH
(3, 'Thánh địa La Vang',
 'Hải Lăng, Quảng Trị',
 '1 ngày',
 'Hướng dẫn viên, xe đưa đón',
 'Tham quan Trung tâm hành hương Đức Mẹ La Vang.',
 'images/tours/la-vang.jpg'),

-- BIỂN VÀ ĐẢO
(2, 'Biển Cửa Tùng',
 'Vĩnh Linh, Quảng Trị',
 '1 ngày',
 'Xe đưa đón, hướng dẫn viên',
 'Nghỉ dưỡng và khám phá vẻ đẹp của bãi biển Cửa Tùng.',
 'tours/cua-tung.jpg'),

(2, 'Khám phá đảo Cồn Cỏ',
 'Đảo Cồn Cỏ, Quảng Trị',
 '2 ngày 1 đêm',
 'Tàu cao tốc, hướng dẫn viên, lưu trú',
 'Khám phá vẻ đẹp biển đảo Cồn Cỏ với cảnh quan thiên nhiên và hệ sinh thái biển.',
 'tours/con-co.svg'),

(4, 'Thác Tà Puồng',
 'Hướng Phùng, Hướng Hóa',
 '1 ngày',
 'Xe đưa đón, hướng dẫn viên',
 'Khám phá thác Tà Puồng giữa núi rừng Hướng Phùng, tận hưởng không khí trong lành và cảnh quan thiên nhiên.',
 'tours/thac-ta-puong.svg'),

(4, 'Cây cô đơn Hướng Linh',
 'Hướng Linh, Hướng Hóa',
 'Nửa ngày',
 'Xe đưa đón, hướng dẫn viên',
 'Check-in cây cô đơn giữa khung cảnh núi rừng và những cánh đồng điện gió Hướng Linh.',
 'tours/cay-co-don-huong-linh.svg'),

(1, 'Nhà tù Lao Bảo',
 'Lao Bảo, Hướng Hóa',
 'Nửa ngày',
 'Hướng dẫn viên, vé tham quan',
 'Tìm hiểu dấu tích lịch sử tại di tích Nhà tù Lao Bảo.',
 'tours/nha-tu-lao-bao.svg'),

(4, 'Sông Thạch Hãn',
 'Thị xã Quảng Trị',
 'Nửa ngày',
 'Hướng dẫn viên, xe đưa đón',
 'Thăm dòng sông Thạch Hãn, địa danh lịch sử gắn với ký ức và sự tri ân.',
 'tours/song-thach-han.svg'),

(2, 'Biển Cửa Việt',
 'Gio Linh, Quảng Trị',
 '1 ngày',
 'Xe đưa đón, hướng dẫn viên',
 'Nghỉ ngơi và khám phá bãi biển Cửa Việt bên bờ biển Quảng Trị.',
 'tours/cua-viet.svg');

INSERT INTO departure (
    tour_id,
    departure_date,
    price,
    available_seats,
    meeting_point,
    status
) VALUES
(1, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 350000, 10, 'Khe Sanh', 'open'),
(2, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 250000, 10, 'Khe Sanh', 'open'),
(3, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 200000, 10, 'Lao Bảo', 'open'),
(4, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 300000, 10, 'Đakrông', 'open'),
(5, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 350000, 10, 'Đông Hà', 'open'),
(6, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 250000, 10, 'Vĩnh Linh', 'open'),
(7, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 200000, 10, 'Hiền Lương', 'open'),
(8, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 250000, 10, 'Cam Lộ', 'open'),
(9, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 200000, 10, 'Đông Hà', 'open'),
(10, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 150000, 10  , 'Hải Lăng', 'open'),
(11, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 200000, 15, 'Cửa Tùng', 'open'),
(12, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1200000, 15, 'Cảng Cửa Việt', 'open'),
(13, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 300000, 12, 'Hướng Phùng', 'open'),
(14, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 150000, 12, 'Hướng Linh', 'open'),
(15, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 150000, 12, 'Lao Bảo', 'open'),
(16, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 100000, 12, 'Thị xã Quảng Trị', 'open'),
(17, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 200000, 15, 'Cửa Việt', 'open');


