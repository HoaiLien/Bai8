
<?php
    require_once("../model/connect.php");
    error_reporting(2);

    // Thông báo xóa sản phẩm
    if (isset($_GET['ps'])) {
        echo "<script>alert('Bạn đã xóa sản phẩm thành công!');</script>";
    }

    if (isset($_GET['pf'])) {
        echo "<script>alert('Không thể xóa sản phẩm!');</script>";
    }

    // Thông báo thêm sản phẩm
    if (isset($_GET['addps'])) {
        echo "<script>alert('Bạn đã thêm sản phẩm thành công!');</script>";
    }

    if (isset($_GET['addpf'])) {
        echo "<script>alert('Thêm sản phẩm thất bại!');</script>";
    }

    // Lấy danh sách sản phẩm
    $sql = "SELECT * FROM products ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    // Đếm số sản phẩm
    $total = mysqli_num_rows($result);
?>

<style>
    /* Tổng thể */
    #page-wrapper {
        background: #f5f6fa;
        min-height: 100vh;
        padding: 25px;
    }

    .product-container {
        max-width: 1400px;
        margin: auto;
    }

    /* Tiêu đề */
    .product-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .product-title h2 {
        color: #263238;
        font-size: 27px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .product-title p {
        color: #89939e;
        margin: 0;
        font-size: 14px;
    }

    /* Nút thêm */
    .btn-add-product {
        background: #e96b91;
        color: white !important;
        padding: 12px 22px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none !important;
        display: inline-block;
        transition: 0.3s;
    }

    .btn-add-product:hover {
        background: #d94f79;
        color: white;
    }

    /* Thẻ thống kê */
    .product-summary {
        background: white;
        padding: 22px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border-left: 4px solid #e96b91;
    }

    .summary-label {
        color: #89939e;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .summary-number {
        color: #263238;
        font-size: 28px;
        font-weight: bold;
    }

    /* Khu vực bảng */
    .product-card {
        background: white;
        border-radius: 12px;
        padding: 22px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    }

    .product-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .product-card-header h3 {
        font-size: 19px;
        font-weight: 700;
        color: #263238;
        margin: 0;
    }

    /* Tìm kiếm */
    .search-product {
        width: 260px;
        max-width: 100%;
        padding: 10px 14px;
        border: 1px solid #e2e5eb;
        border-radius: 7px;
        outline: none;
        font-size: 14px;
    }

    .search-product:focus {
        border-color: #e96b91;
        box-shadow: 0 0 0 2px rgba(233,107,145,0.1);
    }

    /* Bảng */
    .product-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .product-table thead {
        background: #f8f9fc;
    }

    .product-table th {
        padding: 16px 12px;
        color: #687386;
        font-size: 13px;
        font-weight: 700;
        text-align: center;
        border-bottom: 1px solid #edf0f4;
        white-space: nowrap;
    }

    .product-table td {
        padding: 14px 12px;
        color: #515c6d;
        font-size: 14px;
        text-align: center;
        vertical-align: middle;
        border-bottom: 1px solid #f0f1f5;
    }

    .product-table tbody tr:hover {
        background: #fff8fa;
    }

    /* Hình sản phẩm */
    .product-image {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid #eee;
    }

    .no-image {
        width: 65px;
        height: 65px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f2f3f6;
        color: #a0a7b3;
        border-radius: 9px;
        font-size: 11px;
    }

    /* Giá */
    .product-price {
        color: #e96b91;
        font-weight: 700;
    }

    .sale-label {
        display: inline-block;
        background: #fff0f3;
        color: #e35479;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Nút chỉnh sửa và xóa */
    .action-btn {
        display: inline-flex;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        text-decoration: none !important;
        margin: 0 3px;
        transition: 0.2s;
    }

    .edit-btn {
        background: #eaf2ff;
        color: #4385d8 !important;
    }

    .edit-btn:hover {
        background: #4385d8;
        color: white !important;
    }

    .delete-btn {
        background: #fff0f0;
        color: #e35b65 !important;
    }

    .delete-btn:hover {
        background: #e35b65;
        color: white !important;
    }

    /* Không có sản phẩm */
    .empty-message {
        padding: 40px !important;
        color: #999 !important;
        text-align: center;
    }

    /* Responsive */
    .table-responsive-custom {
        width: 100%;
        overflow-x: auto;
    }

    @media(max-width: 768px) {
        #page-wrapper {
            padding: 12px;
        }

        .product-card {
            padding: 15px;
        }

        .product-header {
            align-items: flex-start;
        }

        .search-product {
            width: 100%;
        }
    }
</style>

<!-- Nội dung trang -->
<div id="page-wrapper">
    <div class="product-container">

        <!-- Tiêu đề -->
        <div class="product-header">

            <div class="product-title">
                <h2>Quản lý sản phẩm</h2>
                <p>Quản lý và theo dõi danh sách sản phẩm của cửa hàng.</p>
            </div>

            <a href="product-add.php" class="btn-add-product">
                <i class="fa fa-plus"></i>
                &nbsp; Thêm sản phẩm
            </a>

        </div>

        <!-- Thống kê -->
        <div class="row">

            <div class="col-md-4 col-sm-6">
                <div class="product-summary">
                    <div class="summary-label">
                        <i class="fa fa-shopping-bag"></i>
                        &nbsp; Tổng số sản phẩm
                    </div>

                    <div class="summary-number">
                        <?php echo $total; ?>
                    </div>
                </div>
            </div>

        </div>

        <!-- Bảng sản phẩm -->
        <div class="product-card">

            <div class="product-card-header">

                <h3>Danh sách sản phẩm</h3>

                <input type="text"
                       id="searchProduct"
                       class="search-product"
                       placeholder="Tìm kiếm sản phẩm...">

            </div>

            <div class="table-responsive-custom">

                <table class="product-table" id="productTable">

                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên sản phẩm</th>
                            <th>Mã danh mục</th>
                            <th>Hình ảnh</th>
                            <th>Giá sản phẩm</th>
                            <th>Giảm giá</th>
                            <th>Chỉnh sửa</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                            if ($result && mysqli_num_rows($result) > 0) {

                                $stt = 1;

                                while ($row = mysqli_fetch_assoc($result)) {

                                    if (empty($row['image'])) {
                                        $thumbImage = "";
                                    } else {
                                        $thumbImage = "../" . $row['image'];
                                    }
                        ?>

                        <tr>

                            <td><?php echo $stt++; ?></td>

                            <td>
                                <strong>
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </strong>
                            </td>

                            <td>
                                <?php echo $row['category_id']; ?>
                            </td>

                            <td>

                                <?php if (!empty($thumbImage)) { ?>

                                    <img src="<?php echo htmlspecialchars($thumbImage); ?>"
                                         class="product-image"
                                         alt="Ảnh sản phẩm">

                                <?php } else { ?>

                                    <span class="no-image">
                                        No image
                                    </span>

                                <?php } ?>

                            </td>

                            <td class="product-price">
                                <?php echo number_format($row['price'], 0, ',', '.'); ?> đ
                            </td>

                            <td>
                                <span class="sale-label">
                                    <?php echo $row['saleprice']; ?>%
                                </span>
                            </td>

                            <td>
                                <a href="product-edit.php?idProduct=<?php echo $row['id']; ?>"
                                   class="action-btn edit-btn"
                                   title="Chỉnh sửa">
                                    <i class="fa fa-pencil"></i>
                                </a>
                            </td>

                            <td>
                                <a href="product-delete.php?idProducts=<?php echo $row['id']; ?>"
                                   class="action-btn delete-btn"
                                   title="Xóa"
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </td>

                        </tr>

                        <?php
                                }
                            } else {
                        ?>

                        <tr>
                            <td colspan="8" class="empty-message">
                                Chưa có sản phẩm nào.
                            </td>
                        </tr>

                        <?php
                            }
                        ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</div>

<!-- Tìm kiếm sản phẩm -->
<script>
    document.getElementById("searchProduct").addEventListener("keyup", function() {

        var keyword = this.value.toLowerCase();

        var rows = document.querySelectorAll("#productTable tbody tr");

        rows.forEach(function(row) {

            var content = row.innerText.toLowerCase();

            if (content.includes(keyword)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }

        });

    });
</script>
