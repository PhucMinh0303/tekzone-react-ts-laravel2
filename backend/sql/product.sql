-- Tạo database (nếu chưa có)
CREATE DATABASE IF NOT EXISTS shop_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE shop_db;

-- Tạo bảng sản phẩm
CREATE TABLE san_pham (
    ma_hang_hoa   VARCHAR(20)  NOT NULL PRIMARY KEY COMMENT 'Mã hàng hoá',
    ten_hang_hoa  VARCHAR(255) NOT NULL           COMMENT 'Tên hàng hoá',
    the_loai      ENUM('iphone','mac','ipad','watch','tai_nghe','phu_kien')
                  NOT NULL                        COMMENT 'Thể loại sản phẩm',
    ngay_nhap_hang DATE        NULL               COMMENT 'Ngày nhập hàng',
    ngay_xuat_hang DATE        NULL               COMMENT 'Ngày xuất hàng',
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Bảng quản lý sản phẩm';
