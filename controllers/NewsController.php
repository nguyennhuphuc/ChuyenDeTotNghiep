<?php
// controllers/NewsController.php
require_once __DIR__ . '/../config.php';

class NewsController {
    public function index() {
        $conn = connectDB();

        // Load tất cả tin tức hiển thị (sắp xếp mới nhất trước)
        $query = "SELECT * FROM news WHERE trang_thai = 'HienThi' ORDER BY created_at DESC";
        $result = $conn->query($query);

        $news_list = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $news_list[] = $row;
            }
        }

        $conn->close();

        // Render view và truyền dữ liệu
        require_once __DIR__ . '/../views/news/DanhMucTinTuc.php';
    }
}