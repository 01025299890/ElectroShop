<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر الأجهزة الكهربائية - الرئيسية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --success: #27ae60;
            --light-bg: #f8f9fa;
        }
        
        body {
            background-color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }
        
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        
        .section-title {
            color: var(--primary);
            position: relative;
            margin-bottom: 3rem;
            text-align: center;
        }
        
        .section-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--secondary);
            margin: 15px auto;
            border-radius: 2px;
        }
        
        .product-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 2rem;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        .product-image {
            height: 250px;
            background: var(--light-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            /* object-fit: cover; */
            transition: transform 0.3s ease;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.1);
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
            margin: 15px 0;
        }
        
        .old-price {
            text-decoration: line-through;
            color: #7f8c8d;
            font-size: 0.9em;
        }
        
        .new-price {
            color: var(--accent);
            font-weight: bold;
            font-size: 1.4em;
        }
        
        .discount-badge {
            background: var(--accent);
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            border: none;
            border-radius: 8px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .category-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            text-align: center;
            padding: 2rem;
            margin-bottom: 3rem;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            color: inherit;
            text-decoration: none;
        }
        
        .category-icon {
            font-size: 3rem;
            color: var(--secondary);
            margin-bottom: 1rem;
        }
        
        .features-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 80px 0;
        }
        
        .feature-box {
            text-align: center;
            padding: 2rem;
            
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: var(--secondary);
            margin-bottom: 1rem;
        }
        
        .footer {
            background: var(--primary);
            color: white;
            padding: 50px 0 20px;
        }
        
        .stock-badge {
            font-size: 0.85em;
            padding: 5px 12px;
            border-radius: 20px;
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 0;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-bolt me-2"></i>متجر الأجهزة الكهربائية
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('home') }}">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.type', [ 'type' => 'all']) }}">المنتجات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">عروض خاصة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">اتصل بنا</a>
                    </li>
                </ul>
                
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h1 class="display-4 fw-bold mb-4">أفضل الأجهزة الكهربائية بأسعار مذهلة</h1>
                    <p class="lead mb-4">اكتشف أحدث العروض والخصومات على جميع أنواع الأجهزة الكهربائية المنزلية</p>
                    <a href="#products" class="btn btn-light btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>تسوق الآن
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">فئات المنتجات</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <a href="#mixers" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-blender"></i>
                        </div>
                        <h4>الخلاطات</h4>
                        <p class="text-muted">خلاطات قوية بسرعات متعددة  </p>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="#hand-blenders" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-fan"></i>
                        </div>
                        <h4>هاند بليندر</h4> 
                        <p class="text-muted">هاند بليندر احترافي للخفق والخلط بسهولة</p>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="#food-processors" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <h4>الكبات</h4>
                        <p class="text-muted">كبات متعددة الاستخدامات لتحضير الطعام</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="products" class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title">المنتجات المميزة</h2>
            
            <!-- Mixers Section -->
            <div style="display: flex; justify-content: space-between; align-items: center; ">
                <h3 id="mixers" class="mb-4 mt-5 text-primary"><i class="fas fa-fan me-2"></i>الخلاطات </h3>
                <a href="{{ route('products.type', ['type' => 'mixer']) }}" style="position: relative; top: 20px; font-size: large;">المزيد</a>
            </div>
            <div class="row">
                
                @foreach ($mixers as $mixer)
                                @php
    if ($mixer->type == 'mixer') {
        $mixer->type = 'خلاط';
    }
                                @endphp


                                <div class="col-lg-4 col-md-6 margin-bottom-4">
                                    <div class="product-card">
                                        <div class="product-image position-relative">
                                            <img src="{{asset('storage/' . $mixer->image)}}" alt="{{ $mixer->type }} - {{ $mixer->brand }}">

                                        </div>
                                        <div class="card-body p-4">
                                            <h5 class="card-title">{{ $mixer->type }} - {{ $mixer->brand }}</h5>
                                            <p class="card-text text-muted" style="height: 100px; overflow: hidden;">{{ $mixer->description }}</p>

                                            <div class="price-section">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        @if ($mixer->old_price > 0 && $mixer->new_price < $mixer->old_price && $mixer->old_price != $mixer->new_price)
                                                        <span class="old-price me-2 text-danger">{{ $mixer->old_price }} ج.م</span>
                                                        @else
                                                        <span class="new-price text-success" >{{ $mixer->new_price }} ج.م</span>
                                                        @endif
                                                        <span class="new-price text-success">{{ $mixer->new_price }} ج.م</span>
                                                    </div>
                                                    @if (round((($mixer->old_price - $mixer->new_price) / $mixer->old_price) * 100) > 0)
                                                    <span class="discount-badge">وفر {{ round((($mixer->old_price - $mixer->new_price) / $mixer->old_price) * 100) }}%</span>

                                                    @endif
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-6">
                                                    <small class="text-muted">الماركة:</small>
                                                    <div class="fw-bold">{{ $mixer->brand }}</div>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted">المخزون:</small>
                                                    <div>
                                                        <span class="badge stock-badge bg-success">{{ $mixer->stock }} متوفر</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <a href="{{ route('n-product.show', $mixer->id) }}" class="btn btn-primary w-100">
                                                <i class="fas fa-cart-plus me-2"></i>إضغط هنا للشراء
                                            </a>
                                        </div>
                                    </div>
                                </div>

                @endforeach
            </div>
            
            <!-- Hand Blenders Section -->
             <div style="display: flex; justify-content: space-between; align-items: center; ">
                 <h3 id="hand-blenders" class="mb-4 mt-5 text-primary"><i class="fas fa-fan me-2"></i>هاند بليندر</h3>
                 <a href="{{ route('products.type', ['type' => 'hand_blender']) }}" style="position: relative; top: 20px; font-size: large;">المزيد</a>
             </div>
            <div class="row">
                <!-- Hand Blender 1 -->
                 @foreach ($hand_blenders as $hand_blender)
                                                     @php
    if ($hand_blender->type == 'hand_blender') {
        $hand_blender->type = 'هاند بليندر';
    }

                                                     @endphp

                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="product-card">
                                                            <div class="product-image position-relative">
                                                                <img src="{{ asset('storage/' . $hand_blender->image) }}" alt="هاند بليندر برو">
                                                            </div>
                                                            <div class="card-body p-4">
                                                                <h5 class="card-title">{{ $hand_blender->type }} - {{ $hand_blender->brand }}</h5>
                                                                <p class="card-text text-muted" style="height: 100px; overflow: hidden;">{{ $hand_blender->description }}</p>

                                                                <div class="price-section">
                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                        <div>
                                                                            @if ($hand_blender->old_price > 0 && $hand_blender->old_price > $hand_blender->new_price && $hand_blender->old_price != $hand_blender->new_price) 

                                                                                <span class="old-price me-2 text-danger">{{ $hand_blender->old_price }} ج.م</span>
                                                                            @else
                                                                            <span class="new-price text-success" >{{ $hand_blender->new_price }} ج.م</span>
                                                                            @endif
                                                                            <span class="new-price text-success">{{ $hand_blender->new_price }} ج.م</span>
                                                                        </div>
                                                                        @if (round((($hand_blender->old_price - $hand_blender->new_price) / $hand_blender->old_price) * 100) > 0)
                                                                        <span class="discount-badge">وفر {{ round((($hand_blender->old_price - $hand_blender->new_price) / $hand_blender->old_price) * 100) }}%</span>

                                                                        @endif
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-3">
                                                                    <div class="col-6">
                                                                        <small class="text-muted">الماركة:</small>
                                                                        <div class="fw-bold">{{ $hand_blender->brand }}</div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <small class="text-muted">المخزون:</small>
                                                                        <div>
                                                                            <span class="badge stock-badge bg-success">{{ $hand_blender->stock }} متوفر</span>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <a href="{{ route('n-product.show', $hand_blender->id) }}" class="btn btn-primary w-100">
                                                                    <i class="fas fa-cart-plus me-2"></i>إضغط هنا للشراء
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                @endforeach
                
                
            </div>
            
            <!-- Food Processors Section -->
            <div style="display: flex; justify-content: space-between; align-items: center; ">
                <h3 id="food-processors" class="mb-4 mt-5 text-primary"><i class="fas fa-fan me-2"></i>الكبات </h3>
                <a href="{{ route('products.type', ['type' => 'food_processor']) }}" style="position: relative; top: 20px; font-size: large;">المزيد</a>
            </div>
            <div class="row">
                <!-- Food Processor 1 -->
                    @foreach ($food_processors as $food_processor)
                                                            @php
    if ($food_processor->type == 'food_processor') {
        $food_processor->type = 'كبة';
    }

                                                            @endphp
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="product-card">
                                                                <div class="product-image position-relative">
                                                                    <img src="{{ asset('storage/' . $food_processor->image) }}" alt="كبة ستانلس ستيل">
                                                                </div>
                                                                <div class="card-body p-4">
                                                                    <h5 class="card-title">{{ $food_processor->type }} - {{ $food_processor->brand }}</h5>
                                                                    <p class="card-text text-muted" style="height: 100px; overflow: hidden;">{{ $food_processor->description }}</p>

                                                                    <div class="price-section">
                                                                        <div class="d-flex justify-content-between align-items-center">
                                                                            <div>
                                                                                @if ($food_processor->old_price > 0 && $food_processor->old_price > $food_processor->new_price && $food_processor->old_price != $food_processor->new_price)

                                                                                    <span class="old-price me-2 text-danger">{{ $food_processor->old_price }} ج.م</span>
                                                                                @else
                                                                                <span class="new-price text-success" >{{ $food_processor->new_price }} ج.م</span>
                                                                                @endif
                                                                            </div>
                                                                            @if (round((($food_processor->old_price - $food_processor->new_price) / $food_processor->old_price) * 100) > 0)
                                                                            <span class="discount-badge">وفر {{ round((($food_processor->old_price - $food_processor->new_price) / $food_processor->old_price) * 100) }}%</span>

                                                                            @endif
                                                                        </div>
                                                                    </div>

                                                                    <div class="row mb-3">
                                                                        <div class="col-6">
                                                                            <small class="text-muted">الماركة:</small>
                                                                            <div class="fw-bold">{{ $food_processor->brand }}</div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <small class="text-muted">المخزون:</small>
                                                                            <div>
                                                                                <span class="badge stock-badge bg-success">{{ $food_processor->stock }} متوفر</span>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <a href="{{ route('n-product.show', $food_processor->id) }}" class="btn btn-primary w-100">
                                                                        <i class="fas fa-cart-plus me-2"></i>إضغط هنا للشراء
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                    @endforeach
                
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <h4>شحن سريع</h4>
                        <p class="text-muted">شحن مجاني وسريع لجميع أنحاء البلاد</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>ضمان الجودة</h4>
                        <p class="text-muted">جميع المنتجات أصلية وبضمان لمدة عام</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4>دعم فني</h4>
                        <p class="text-muted">دعم فني متاح على مدار الساعة</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-undo"></i>
                        </div>
                        <h4>إرجاع سهل</h4>
                        <p class="text-muted">إمكانية الإرجاع خلال 14 يوم من الشراء</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5><i class="fas fa-bolt me-2"></i>متجر الأجهزة الكهربائية</h5>
                    <p>متجرك الموثوق لجميع الأجهزة الكهربائية المنزلية بأسعار تنافسية وجودة عالية.</p>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>روابط سريعة</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light">الرئيسية</a></li>
                        <li><a href="#" class="text-light">المنتجات</a></li>
                        <li><a href="#" class="text-light">عروض خاصة</a></li>
                        <li><a href="#" class="text-light">اتصل بنا</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>وسائل التواصل</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-light"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-whatsapp fa-lg"></i></a>
                    </div>
                </div>
                
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2024 متجر الأجهزة الكهربائية. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>