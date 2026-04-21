<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منتجات الأجهزة الكهربائية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light-bg: #f8f9fa;
            --dark-bg: #2c3e50;
        }

        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .sidebar {
            background: linear-gradient(180deg, var(--dark-bg), #1a2530);
            color: white;
            min-height: 100vh;
            box-shadow: 3px 0 15px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            transition: all 0.3s ease;
        }

        .sidebar.collapsed {
            transform: translateX(100%);
        }

        .sidebar-header {
            padding: 2rem 1rem;
            text-align: center;
            border-bottom: 1px solid #34495e;
        }

        .sidebar .nav-link {
            color: #bdc3c7;
            padding: 15px 20px;
            margin: 5px 10px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(52, 152, 219, 0.2);
            color: white;
            transform: translateX(-5px);
        }

        .sidebar .nav-link i {
            width: 25px;
            text-align: center;
        }

        .main-content {
            padding: 2rem;
            transition: all 0.3s ease;
        }

        .header-bar {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }

        .product-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .product-image {
            height: 220px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            /* object-fit: cover; */
            width: 100%;
        }

        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 2;
        }

        .price-section {
            background: var(--light-bg);
            padding: 15px;
            border-radius: 10px;
        }

        .old-price {
            text-decoration: line-through;
            color: #7f8c8d;
            font-size: 0.9em;
        }

        .new-price {
            color: green;
            font-weight: bold;
            font-size: 1.3em;
        }

        .discount-badge {
            background: var(--accent);
            color: white;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 0.8em;
        }

        .stock-badge {
            font-size: 0.85em;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .action-buttons .btn {
            border-radius: 0px;
            padding: 8px 15px;
            font-weight: 500;
        }

        .category-filter {
            background: white;
            padding: 1.5rem;
            border-radius: 0px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }

        .stats-card {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            color: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 1rem;
        }

        .mobile-menu-btn {
            display: none;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }

        .overlay.active {
            display: block;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                right: 0;
                width: 280px;
                z-index: 1050;
                transform: translateX(100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                padding: 1rem;
                width: 100%;
            }

            .product-card {
                margin-bottom: 1rem;
            }

            .mobile-menu-btn {
                display: inline-block;
            }

            .col-md-3.sidebar {
                position: fixed;
                height: 100vh;
                overflow-y: auto;
            }
        }

        @media (min-width: 769px) {
            .sidebar {
                transform: translateX(0) !important;
            }

            .overlay {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <x-app-layout>
    
    <!-- Overlay for mobile -->
    <div class="overlay" id="overlay"></div>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 col-md-3 sidebar" id="sidebar">
                <div class="sidebar-header">
                    <h4><i class="fas fa-bolt me-2"></i>المتجر الإلكتروني</h4>
                    <p class="mb-0 text-muted">الأجهزة الكهربائية</p>
                    <button class="btn btn-sm btn-outline-light mt-2 d-md-none" id="closeSidebar">
                        <i class="fas fa-times"></i> إغلاق
                    </button>
                </div>

                <nav class="nav flex-column mt-4">
                    <a class="nav-link {{ request('type') == null ? 'active' : '' }}"
                        href="{{ route('products.index') }}">
                        <i class="fas fa-th-large me-2"></i>جميع المنتجات
                    </a>

                    <a class="nav-link {{ request('type') == 'mixer' ? 'active' : '' }}"
                        href="{{ route('products.index', ['type' => 'mixer']) }}">
                        <i class="fas fa-blender me-2"></i>خلاط
                    </a>

                    <a class="nav-link {{ request('type') == 'hand_blender' ? 'active' : '' }}"
                        href="{{ route('products.index', ['type' => 'hand_blender']) }}">
                        <i class="fas fa-fan me-2"></i>هاند بليندر
                    </a>

                    <a class="nav-link {{ request('type') == 'food_processor' ? 'active' : '' }}"
                        href="{{ route('products.index', ['type' => 'food_processor']) }}">
                        <i class="fas fa-kitchen-set me-2"></i>كبة
                    </a>

                    <a class="nav-link" href="{{ route('products.create') }}">
                        <i class="fas fa-plus-circle me-2"></i>إضافة منتج
                    </a>
                </nav>

                <div class="mt-5 px-3">
                    <div class="stats-card">
                        <h5>إجمالي المنتجات</h5>
                        <h2>{{ count($products) }}</h2>
                    </div>
                    <div class="stats-card" style="background: linear-gradient(135deg, #ae2727ff, #2ecc71);">
                        <h5> إجمالي عدد الكبات</h5>
                        <h2>{{ count($products->where('type', 'food_processor')) }}</h2>
                    </div>
                    <div class="stats-card" style="background: linear-gradient(135deg, #27aeaeff, #2ecc71);">
                        <h5> إجمالي عدد الخلاطات</h5>
                        <h2>{{ count($products->where('type', 'mixer')) }}</h2>
                    </div>

                    <div class="stats-card" style="background: linear-gradient(135deg, #7fae27ff, #2ecc71);">
                        <h5> إجمالي عدد الهاند بليندر</h5>
                        <h2>{{ count($products->where('type', 'hand_blender')) }}</h2>
                        <h1>{{ "عدد الزيايرات:". $todayCount }}</h1>
                        <h1>{{ "عدد زيارات الاسبوع:". $history }}</h1>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-lg-10 col-md-9 main-content">
                <!-- Mobile Menu Button -->
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars me-2"></i>القائمة
                </button>

                <!-- Header -->
                <div class="header-bar">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h3 class="mb-0"><i class="fas fa-boxes me-2"></i>إدارة المنتجات</h3>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <a href="{{ route('products.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>إضافة منتج جديد
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="category-filter">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-0">تصفية حسب النوع:</h5>
                        </div>
                        <div class="col-md-6">
                            <div class="btn-group w-100">
                                <a href="{{ route('products.index') }}"
                                    class="btn btn-outline-primary  {{ request('type') == null ? 'active' : '' }}"
                                    style="border-radius: 0; border-top-right-radius: 10px;border-bottom-right-radius: 10px;">الكل</a>
                                <a href="{{ route('products.index', ['type' => 'mixer']) }}"
                                    class="btn btn-outline-primary {{ request('type') == 'mixer' ? 'active' : '' }}">خلاط</a>
                                <a href="{{ route('products.index', ['type' => 'hand_blender']) }}"
                                    class="btn btn-outline-primary {{ request('type') == 'hand_blender' ? 'active' : '' }}">هاند
                                    بليندر</a>
                                <a href="{{ route('products.index', ['type' => 'food_processor']) }}"
                                    class="btn btn-outline-primary {{ request('type') == 'food_processor' ? 'active' : '' }}"
                                    style="border-radius: 0;border-top-left-radius: 10px;border-bottom-left-radius: 10px;">كبة</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="row">
                    @foreach ($products as $product)
                                                                    @php
    if ($product->type == 'hand_blender') {
        $productType = 'هاند بليندر';
    } elseif ($product->type == 'mixer') {
        $productType = 'خلاط';
    } elseif ($product->type == 'food_processor') {
        $productType = 'كبة';
    }
                                                                    @endphp

                                                                    <!-- Product Card -->
                                                                    <div class="col-xl-4 col-lg-6 col-md-6">
                                                                        <div class="product-card">
                                                                            <img src="{{ asset('storage/' . $product->image) }}" class="product-image position-relative"
                                                                                alt="Product Image" width="100%">

                                                                            <div class="card-body p-4">
                                                                                <div class="d-flex justify-content-between align-items-start mb-3">
                                                                                    <h5 class="card-title mb-0">{{ $productType }} - {{ $product->brand }} </h5>
                                                                                    <span class="badge bg-light text-dark">{{ $productType }}</span>
                                                                                </div>
                                                                                <p class="card-text text-muted mb-3" style="height: 100px; overflow:auto ; text-overflow: ellipsis;">
                                                                                    {{ $product->description }}
                                                                                </p>

                                                                                <div class="price-section mb-3">
                                                                                    <div class="d-flex justify-content-between align-items-center" style="">
                                                                                        <div>
                                                                                            @php
    $discount = 0;

    if ($product->old_price > 0 && $product->new_price < $product->old_price) {
        $discount = round((($product->old_price - $product->new_price) / $product->old_price) * 100);
    }
                                                                                            @endphp
    
                                                                                                   @if ($discount > 0)
                                                                                                    <span class="discount-badge" style="margin-right: 170px;">وفر {{ $discount }}%</span>
                                                                                                   @endif
                                                                                                   <br>
                                                                                                   @if (empty($product->old_price) || $product->new_price == $product->old_price || $product->new_price > $product->old_price || $product->old_price == 0)
                                                                                                    <span class="new-price">{{ $product->new_price }} ج.م</span>
                                                                                                   
                                                                                                   @else
                                                                                            <span class="old-price me-2">{{ $product->old_price }} ج.م</span>
                                                                                            <span class="new-price">{{ $product->new_price }} ج.م</span>
                                                                                                    @endif
                                                                                        </div>


                                                                                    </div>
                                                                                </div>

                                                                                <div class="row mb-3">
                                                                                    <div class="col-6">
                                                                                        <small class="text-muted">الماركة:</small>
                                                                                        <div class="fw-bold">{{ $product->brand }}</div>
                                                                                    </div>
                                                                                    <div class="col-6">
                                                                                        <small class="text-muted">المخزون:</small>
                                                                                        <div>
                                                                                            <span class="badge stock-badge bg-success">{{ $product->stock }}
                                                                                                متوفر</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="action-buttons d-flex gap-2">
                                                                                    <a href="{{ route('products.edit', $product->id) }}"
                                                                                        class="btn btn-primary flex-fill">
                                                                                        <i class="fas fa-edit me-1"></i>تعديل
                                                                                    </a>
                                                                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                                                                        style="display:inline;">
                                                                                        @csrf
                                                                                        @method('DELETE')
                                                                                        <button class="btn btn-outline-danger">
                                                                                            <i class="fas fa-trash"></i>
                                                                                        </button>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <nav class="mt-4">
                    <div class="d-flex justify-content-center">
                        {{ $products->links() }}
                    </div>
                </nav>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // تفعيل التصفية حسب النوع
        document.querySelectorAll('.category-filter .btn').forEach(button => {
            button.addEventListener('click', function () {
                document.querySelectorAll('.category-filter .btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                this.classList.add('active');
            });
        });

        // تفعيل الروابط في السايدبار
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', function () {
                document.querySelectorAll('.sidebar .nav-link').forEach(nav => {
                    nav.classList.remove('active');
                });
                this.classList.add('active');

                // إغلاق السايدبار في الموبايل بعد النقر على رابط
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });

        // التحكم في السايدبار للموبايل
        const sidebar = document.getElementById('sidebar');
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const closeSidebarBtn = document.getElementById('closeSidebar');
        const overlay = document.getElementById('overlay');

        function openSidebar() {
            sidebar.classList.add('show');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        mobileMenuBtn.addEventListener('click', openSidebar);
        closeSidebarBtn.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);

        // إغلاق السايدبار عند تغيير حجم النافذة إلى حجم كبير
        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });
    </script>
    </x-app-layout>
</body>

</html>