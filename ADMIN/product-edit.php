
<?php
    require_once("../model/connect.php");
    error_reporting(2);

    // Chỉnh sửa sản phẩm
    if (isset($_GET['idProduct']))
    {
        if (isset($_GET['es'])) {
            echo "<script>alert('Bạn đã sửa sản phẩm thành công!');</script>";
        }
        if (isset($_GET['ef'])) {
            echo "<script>alert('Sửa sản phẩm thất bại!');</script>";
        }
    }

    if (isset($_GET['idProduct']))
    {
        $idProduct = $_GET['idProduct'];
        $sql = "SELECT * FROM products WHERE id = " . $idProduct;
        $result = mysqli_query($conn, $sql);
?>

<style>
    /* Tổng thể */
    #page-wrapper {
        background: #fff8fb;
        min-height: 100vh;
        padding: 30px 35px;
        font-family: 'Segoe UI', Arial, sans-serif;
    }

    #page-wrapper .page-header {
        color: #d94f87;
        font-size: 27px;
        font-weight: 700;
        border-bottom: 2px solid #f7d5e3;
        padding-bottom: 18px;
        margin-bottom: 30px;
    }

    /* Khung form */
    .edit-product-form {
        background: #ffffff;
        padding: 35px 40px;
        border-radius: 18px;
        box-shadow: 0 5px 25px rgba(215, 105, 151, 0.10);
        border: 1px solid #f8e3ec;
        max-width: 850px;
        margin-bottom: 40px;
    }

    /* Tiêu đề nhỏ */
    .form-heading {
        color: #d94f87;
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 25px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f8e3ec;
    }

    /* Label */
    .edit-product-form .form-group {
        margin-bottom: 23px;
    }

    .edit-product-form label {
        display: block;
        color: #555;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    /* Input và Select */
    .edit-product-form .form-control {
        height: 44px;
        border: 1px solid #ead8e0;
        border-radius: 9px;
        padding: 10px 14px;
        font-size: 14px;
        color: #444;
        background: #fffafd;
        box-shadow: none;
        transition: all 0.25s ease;
    }

    .edit-product-form textarea.form-control {
        height: auto;
        min-height: 100px;
        resize: vertical;
    }

    .edit-product-form .form-control:focus {
        border-color: #e779a6;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(231, 121, 166, 0.13);
        outline: none;
    }

    /* Ảnh sản phẩm */
    .image-preview {
        margin-top: 12px;
        padding: 10px;
        display: inline-block;
        background: #fff5f9;
        border: 1px solid #f5d6e3;
        border-radius: 12px;
    }

    .image-preview img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        display: block;
    }

    /* Radio */
    .edit-product-form .radio-inline {
        display: inline-flex;
        align-items: center;
        margin-right: 20px;
        padding: 10px 17px;
        background: #fff5f9;
        border: 1px solid #f5d6e3;
        border-radius: 8px;
        color: #555;
        font-weight: 500;
        cursor: pointer;
    }

    .edit-product-form .radio-inline input {
        margin: 0 8px 0 0;
        accent-color: #df6396;
    }

    /* Nút */
    .btn-edit-product {
        background: linear-gradient(135deg, #ed83ad, #d94f87);
        color: #fff !important;
        border: none;
        border-radius: 9px;
        padding: 13px 27px;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.2px;
        box-shadow: 0 4px 12px rgba(217, 79, 135, 0.22);
        transition: all 0.25s ease;
        cursor: pointer;
    }

    .btn-edit-product:hover {
        background: linear-gradient(135deg, #df6d9d, #c83d76);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(217, 79, 135, 0.3);
    }

    /* Chú thích */
    .form-note {
        font-size: 12px;
        color: #999;
        margin-top: 6px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        #page-wrapper {
            padding: 15px;
        }

        .edit-product-form {
            padding: 22px 18px;
        }

        .edit-product-form .radio-inline {
            margin-bottom: 8px;
        }
    }
</style>

<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">✿ Chỉnh sửa sản phẩm</h1>
            </div>

            <div class="col-lg-12">
                <?php
                    if ($result)
                    {
                        while ($row = mysqli_fetch_assoc($result))
                        {
                            $thumImage = "../" . $row['image'];
                ?>

                <form class="edit-product-form"
                    action="productedit-back.php?idProduct=<?php echo $row['id']; ?>"
                    method="POST" enctype="multipart/form-data">

                    <div class="form-heading">Thông tin sản phẩm</div>

                    <div class="form-group">
                        <label>Tên sản phẩm</label>
                        <input type="text" class="form-control"
                            name="txtName"
                            value="<?php echo htmlspecialchars($row['name']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Danh mục sản phẩm</label>
                        <select class="form-control" name="category">
                            <?php
                                $idCategory = $row['category_id'];
                                $sqlCategory = "SELECT * FROM categories WHERE id = $idCategory";
                                $resCategory = mysqli_query($conn, $sqlCategory);

                                while ($rowCa = mysqli_fetch_assoc($resCategory))
                                {
                            ?>
                                <option value="<?php echo $rowCa['id']; ?>" selected>
                                    <?php echo htmlspecialchars($rowCa['name']); ?>
                                </option>
                            <?php
                                }

                                $sqlCate = "SELECT * FROM categories WHERE id != $idCategory";
                                $resCate = mysqli_query($conn, $sqlCate);

                                while ($rowCate = mysqli_fetch_assoc($resCate))
                                {
                            ?>
                                <option value="<?php echo $rowCate['id']; ?>">
                                    <?php echo htmlspecialchars($rowCate['name']); ?>
                                </option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Hình ảnh sản phẩm</label>
                        <input type="file" class="form-control" name="FileImage">
                        <p class="form-note">Chọn ảnh mới nếu bạn muốn thay đổi hình ảnh hiện tại.</p>

                        <div class="image-preview">
                            <img src="<?php echo htmlspecialchars($thumImage); ?>"
                                alt="Ảnh sản phẩm">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Mô tả sản phẩm</label>
                        <textarea class="form-control" rows="3"
                            name="txtDescript"><?php echo htmlspecialchars($row['description']); ?></textarea>
                    </div>

                    <div class="form-heading">Giá và số lượng</div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Giá sản phẩm (VNĐ)</label>
                                <input type="number" class="form-control"
                                    name="txtPrice"
                                    value="<?php echo $row['price']; ?>"
                                    min="0" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phần trăm giảm (%)</label>
                                <input type="number" class="form-control"
                                    name="txtSalePrice"
                                    value="<?php echo $row['saleprice']; ?>"
                                    min="0" max="50">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Số lượng sản phẩm</label>
                        <input type="number" class="form-control"
                            name="txtNumber"
                            value="<?php echo $row['quantity']; ?>"
                            min="0">
                    </div>

                    <div class="form-group">
                        <label>Từ khóa tìm kiếm</label>
                        <input type="text" class="form-control"
                            name="txtKeyword"
                            value="<?php echo htmlspecialchars($row['keyword']); ?>">
                    </div>

                    <div class="form-heading">Trạng thái sản phẩm</div>

                    <div class="form-group">
                        <label>Tình trạng sản phẩm</label>

                        <?php if ($row['status'] == 0) { ?>

                            <label class="radio-inline">
                                <input name="status" value="0" type="radio" checked>
                                Còn hàng
                            </label>

                            <label class="radio-inline">
                                <input name="status" value="1" type="radio">
                                Hết hàng
                            </label>

                        <?php } else { ?>

                            <label class="radio-inline">
                                <input name="status" value="0" type="radio">
                                Còn hàng
                            </label>

                            <label class="radio-inline">
                                <input name="status" value="1" type="radio" checked>
                                Hết hàng
                            </label>

                        <?php } ?>
                    </div>

                    <hr style="border-color:#f5e2eb; margin:30px 0;">

                    <button type="submit" name="editProduct"
                        class="btn btn-edit-product">
                        ✎ Cập nhật sản phẩm
                    </button>

                </form>

                <?php
                        }
                    }
                ?>
            </div>
        </div>
    </div>
</div>

<?php
    }
?>
