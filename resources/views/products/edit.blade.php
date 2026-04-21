<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل منتج </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --success: #27ae60;
            --light-bg: #f8f9fa;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 20px 20px 0 0 !important;
            padding: 2rem;
            text-align: center;
        }

        .form-control,
        .form-select {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 12px 30px;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            border: none;
            border-radius: 12px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .price-input-group {
            position: relative;
        }

        .price-input-group .input-group-text {
            background: var(--light-bg);
            border: 2px solid #e9ecef;
            border-right: none;
            border-radius: 12px 0 0 12px;
        }

        .image-upload-container {
            border: 2px dashed #dee2e6;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .image-upload-container:hover {
            border-color: var(--secondary);
            background: var(--light-bg);
        }

        .image-preview {
            max-width: 200px;
            max-height: 200px;
            border-radius: 12px;
            display: none;
        }

        .stock-badge {
            font-size: 0.9em;
            padding: 5px 10px;
            border-radius: 20px;
        }

        .section-title {
            color: var(--primary);
            border-bottom: 2px solid var(--secondary);
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .card-header h3 {
                font-size: 1.5rem;
            }

            .btn-primary {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="mb-0"><i class="fas fa-plus-circle me-2"></i>تعديل المنتج رقم {{ $product->id }}</h3>
                        <p class="mb-0 mt-2">تعديل بيانات المنتج رقم {{ $product->id }} في متجر الأجهزة الكهربائية</p>
                    </div>

                    <div class="card-body p-4">
                        <form id="productForm" enctype="multipart/form-data" method="post"
                            action="{{ route('products.update', $product->id) }}">
                            @csrf
                            @method('PUT')

                            <!-- قسم المعلومات الأساسية -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="section-title">
                                        <i class="fas fa-info-circle me-2"></i>المعلومات الأساسية
                                    </h5>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="brand" class="form-label">الماركة <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="brand" name="brand" required
                                        placeholder="أدخل اسم الماركة" value="{{ $product->brand }}">
                                </div>
                                @error('brand')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror

                                <div class="col-md-6 mb-3">
                                    <label for="type" class="form-label">نوع الجهاز <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select" id="type" name="type" required >
                                        <option value="hand_blender" {{ $product->type == 'hand_blender' ? 'selected' : '' }}>هاند بليندر</option>
                                        <option value="mixer" {{ $product->type == 'mixer' ? 'selected' : '' }}>خلاط</option>
                                        <option value="food_processor" {{ $product->type == 'food_processor' ? 'selected' : '' }}>كبه</option>
                                    </select>
                                </div>
                                @error('type')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                <div class="col-12 mb-3">
                                    <label for="description" class="form-label">الوصف <span
                                            class="text-danger">*</span></label>
                                    <textarea class="form-control" id="description" name="description" rows="4"
                                        placeholder="أدخل وصف المنتج..." required >{{ $product->description }}</textarea>
                                </div>
                            </div>
                            @error('description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                            <!-- قسم السعر والمخزون -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="section-title">
                                        <i class="fas fa-tags me-2"></i>السعر والمخزون
                                    </h5>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="old_price" class="form-label">السعر القديم</label>
                                    <div class="input-group price-input-group">
                                        <input type="number" class="form-control" id="old_price" name="old_price"
                                        placeholder="0.00" step="0.01" min="0" value="{{ $product->old_price }}" style=" border: 2px solid #e9ecef;border-top-right-radius: 20px; border-bottom-right-radius: 20px;padding: 12px 15px;transition: all 0.3s ease; border-bottom-left-radius:0 ; border-top-left-radius:0 ;">
                                        <span class="input-group-text" style="  border-top-left-radius: 20px; border-bottom-left-radius: 20px">ج.م</span>
                                    </div>
                                </div>
                                @error('old_price')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                <div class="col-md-4 mb-3">
                                    <label for="new_price" class="form-label">السعر الجديد <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group price-input-group">
                                        <input type="number" class="form-control" id="new_price" name="new_price"
                                        placeholder="0.00" step="0.01" min="0" required value="{{ $product->new_price }}" style=" border: 2px solid #e9ecef;border-top-right-radius: 20px; border-bottom-right-radius: 20px;padding: 12px 15px;transition: all 0.3s ease; border-bottom-left-radius:0 ; border-top-left-radius:0 ; " >
                                        <span class="input-group-text" style="  border-top-left-radius: 20px; border-bottom-left-radius: 20px">ج.م</span>
                                    </div>
                                </div>
                                @error('new_price')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                <div class="col-md-4 mb-3">
                                    <label for="stock" class="form-label">الكمية المتاحة <span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="stock" name="stock"
                                        placeholder="أدخل الكمية" min="0" value="{{ $product->stock }}" required>
                                    <div class="mt-2">
                                        <span class="badge stock-badge" id="stockStatus" style="display: none;">
                                            <i class="fas fa-boxes me-1"></i>
                                            <span id="stockText"></span>
                                        </span>
                                    </div>
                                </div>
                                @error('stock')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- قسم صورة المنتج -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="section-title">
                                        <i class="fas fa-image me-2"></i>صورة المنتج
                                    </h5>
                                </div>
                                @error('image')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                <div class="col-12">
                                    <div class="image-upload-container"
                                        onclick="document.getElementById('image').click()">
                                        <input type="file" id="image" name="image" accept="image/*"
                                            style="display: none;" onchange="previewImage(this)">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">انقر لرفع صورة المنتج</h5>
                                        <p class="text-muted mb-0">PNG, JPG, JPEG - الحد الأقصى 5MB</p>
                                    </div>
                                    <div class="text-center mt-3">
                                        <img id="imagePreview" class="image-preview" alt="معاينة الصورة">
                                    </div>
                                </div>
                            </div>

                            <!-- أزرار التحكم -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                                            <i class="fas fa-arrow-right me-2"></i>رجوع
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            تعديل المنتج <i class="fas fa-save ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // معاينة الصورة
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const container = input.closest('.col-12').querySelector('.image-upload-container');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    container.style.display = 'none';
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        // تحديث حالة المخزون
        document.getElementById('stock').addEventListener('input', function () {
            const stock = parseInt(this.value);
            const stockStatus = document.getElementById('stockStatus');
            const stockText = document.getElementById('stockText');

            if (!isNaN(stock)) {
                stockStatus.style.display = 'inline-block';

                if (stock === 0) {
                    stockStatus.className = 'badge stock-badge bg-danger';
                    stockText.innerHTML = 'غير متوفر';
                } else if (stock < 10) {
                    stockStatus.className = 'badge stock-badge bg-warning text-dark';
                    stockText.innerHTML = `كمية محدودة (${stock})`;
                } else {
                    stockStatus.className = 'badge stock-badge bg-success';
                    stockText.innerHTML = `متوفر (${stock})`;
                }
            } else {
                stockStatus.style.display = 'none';
            }
        });


    </script>
</body>

</html>