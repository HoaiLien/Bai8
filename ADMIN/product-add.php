
<meta charset="utf-8">

<?php
    // include 'header.php';
    require_once('../model/connect.php');
    error_reporting(2);

    if (isset($_GET['notimage'])) {
        $noimage = 'Vui lòng chọn hình ảnh hợp lệ!';
    } else {
        $noimage = '';
    }
?>

<style>
    /* ===== TỔNG THỂ ===== */
    #page-wrapper {
        background: #fff8fa;
        min-height: 100vh;
        padding: 35px 25px;
    }

    .container-fluid {
        max-width: 1150px;
        margin: auto;
    }

    /* ===== TIÊU ĐỀ ===== */
    .page-header {
        border: none;
        margin: 0 0 8px;
        padding: 0;
        color: #493640;
        font-size: 28px;
        font-weight: 700;
    }

    .page-subtitle {
        color: #a18b95;
        font-size: 14px;
        margin-bottom: 28px;
    }

    /* ===== KHUNG FORM ===== */
    .product-form-card {
        background: #ffffff;
        border: 1px solid #f5e5eb;
        border-radius: 16px;
        padding: 35px 40px;
        box-shadow: 0 8px 30px rgba(173, 104, 130, 0.07);
    }

    /* ===== TIÊU ĐỀ NHÓM ===== */
    .form-section-title {
        color: #493640;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 23px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f5e9ed;
    }

    .form-section-title span {
        display: inline-block;
        width: 4px;
        height: 19px;
        background: #e88baa;
        border-radius: 5px;
        margin-right: 9px;
        vertical-align: middle;
    }

    /* ===== FORM GROUP ===== */
    #page-wrapper .form-group {
        margin-bottom: 23px;
    }

    #page-wrapper .form-group label {
        display: block;
        color: #604b56;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .required {
        color: #e4779b;
    }

    /* ===== INPUT ===== */
    #page-wrapper .form-control {
        height: 46px;
        border: 1px solid #eadde3;
        border-radius: 9px;
        background: #fff;
        padding: 10px 14px;
        font-size: 13px;
        color: #493640;
        box-shadow: none;
        transition: all 0.25s ease;
    }

    #page-wrapper .form-control::placeholder {
        color: #c1afb7;
    }

    #page-wrapper .form-control:focus {
        border-color: #e88baa;
        box-shadow: 0 0 0 3px rgba(232, 139, 170, 0.13);
    }

    #page-wrapper textarea.form-control {
        height: auto;
        min-height: 120px;
        resize: vertical;
    }

    /* ===== INPUT FILE ===== */
    #page-wrapper input[type="file"] {
        height: auto;
        padding: 12px;
        background: #fff8fa;
        border: 1px dashed #e7a5ba;
        cursor: pointer;
    }

    #page-wrapper input[type="file"]::file-selector-button {
        background: #fce7ef;
        color: #b95379;
        border: none;
        border-radius: 6px;
        padding: 8px 13px;
        margin-right: 12px;
        cursor: pointer;
    }

    /* ===== GỢI Ý ===== */
    .form-hint {
        color: #b29da7;
        font-size: 12px;
        margin-top: 7px;
    }

    .error-message {
        display: block;
        color: #dc3545;
        font-size: 13px;
        margin-top: 8px;
    }

    /* ===== HAI CỘT GIÁ ===== */
    .price-row {
        margin-left: -10px;
        margin-right: -10px;
    }

    .price-row > div {
        padding-left: 10px;
        padding-right: 10px;
    }

    /* ===== ĐƯỜNG PHÂN CÁCH ===== */
    .form-divider {
        border: none;
        border-top: 1px solid #f5e9ed;
        margin: 10px 0 25px;
    }

    /* ===== NÚT ===== */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding-top: 23px;
        border-top: 1px solid #f5e9ed;
        margin-top: 10px;
    }

    .btn-custom {
        min-width: 145px;
        height: 45px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .btn-add {
        background: #df82a3;
        border: 1px solid #df82a3;
        color: #fff;
    }

    .btn-add:hover {
        background: #cb6e90;
        border-color: #cb6e90;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 13px rgba(203, 110, 144, 0.22);
    }

    .btn-reset {
        background: #fff;
        border: 1px solid #e9dce2;
        color: #8d7581;
    }

    .btn-reset:hover {
        background: #fff3f7;
        border-color: #e6a1b8;
        color: #bd6687;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        #page-wrapper {
            padding: 20px 12px;
        }

        .product-form-card {
            padding: 23px 18px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-custom {
            width: 100%;
        }
    }
</style>


<!-- PAGE CONTENT -->
<div id="page-wrapper">

    <div class="container-fluid">

        <!-- TIÊU ĐỀ -->
        <div class="row">
            <div class="col-lg-12">

                <h1 class="page-header">
                    Thêm sản phẩm
                </h1>

                <p class="page-subtitle">
                    Quản lý sản phẩm &nbsp; / &nbsp; Thêm sản phẩm mới
                </p>

            </div>
        </div>


        <!-- FORM -->
        <div class="row">

            <div class="col-lg-12">

                <div class="product-form-card">

                    <form action="productadd-back.php"
                          method="POST"
                          enctype="multipart/form-data">

                        <!-- THÔNG TIN CƠ BẢN -->
                        <div class="form-section-title">
                            <span></span>
                            Thông tin cơ bản
                        </div>


                        <div class="form-group">
                            <label>
                                Tên sản phẩm <span class="required">*</span>
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="txtName"
                                   placeholder="Nhập tên sản phẩm"
                                   required/>
                        </div>


                        <div class="form-group">
                            <label>
                                Danh mục sản phẩm <span class="required">*</span>
                            </label>

                            <select class="form-control" name="category">

                                <?php
                                    $sql = "SELECT * FROM categories";
                                    $result = mysqli_query($conn,$sql);

                                    if($result)
                                    {
                                        while($row = mysqli_fetch_assoc($result))
                                        {
                                ?>

                                    <option value="<?php echo $row['id']; ?>">
                                        <?php echo $row['name']; ?>
                                    </option>

                                <?php
                                        }
                                    }
                                ?>

                            </select>
                        </div>


                        <!-- GIÁ SẢN PHẨM -->
                        <div class="row price-row">

                            <div class="col-md-6 col-sm-6 col-xs-6">

                                <div class="form-group">

                                    <label>
                                        Giá sản phẩm (VNĐ)
                                        <span class="required">*</span>
                                    </label>

                                    <input type="number"
                                           class="form-control"
                                           name="txtPrice"
                                           placeholder="Nhập giá sản phẩm"
                                           min="20000"
                                           required/>

                                </div>

                            </div>


                            <div class="col-md-6 col-sm-6 col-xs-6">

                                <div class="form-group">

                                    <label>
                                        Phần trăm giảm (%)
                                    </label>

                                    <input type="number"
                                           class="form-control"
                                           name="txtSalePrice"
                                           placeholder="Nhập phần trăm giảm giá"
                                           value="0"
                                           min="0"
                                           max="50"/>

                                </div>

                            </div>

                        </div>


                        <div class="form-group">

                            <label>
                                Số lượng sản phẩm
                                <span class="required">*</span>
                            </label>

                            <input type="number"
                                   class="form-control"
                                   name="txtNumber"
                                   placeholder="Nhập số lượng sản phẩm"
                                   required/>

                        </div>


                        <hr class="form-divider">


                        <!-- THÔNG TIN BỔ SUNG -->
                        <div class="form-section-title">
                            <span></span>
                            Hình ảnh và mô tả sản phẩm
                        </div>


                        <div class="form-group">

                            <label>
                                Hình ảnh sản phẩm
                                <span class="required">*</span>
                            </label>

                            <input type="file"
                                   name="FileImage"
                                   accept="image/*"
                                   required>

                            <div class="form-hint">
                                Chọn hình ảnh sản phẩm từ thiết bị của bạn.
                            </div>

                            <span class="error-message">
                                <?php echo $noimage; ?>
                            </span>

                        </div>


                        <div class="form-group">

                            <label>
                                Từ khóa tìm kiếm
                            </label>

                            <input class="form-control"
                                   name="txtKeyword"
                                   placeholder="Nhập từ khóa giúp khách hàng tìm kiếm"/>

                            <div class="form-hint">
                                Nhập những từ khóa liên quan đến sản phẩm.
                            </div>

                        </div>


                        <div class="form-group">

                            <label>
                                Mô tả sản phẩm
                            </label>

                            <textarea class="form-control"
                                      rows="4"
                                      name="txtDescript"
                                      placeholder="Nhập thông tin mô tả sản phẩm..."></textarea>

                        </div>


                        <!-- BUTTON -->
                        <div class="form-actions">

                            <button type="reset"
                                    class="btn-custom btn-reset">
                                Thiết lập lại
                            </button>


                            <button type="submit"
                                    name="addProduct"
                                    class="btn-custom btn-add">
                                + Thêm sản phẩm
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
