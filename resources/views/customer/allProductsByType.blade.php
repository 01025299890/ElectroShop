<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    @php
$type = request('type');
if ($type == 'mixer') {
    $type = 'الخلاطات';
} elseif ($type == 'hand_blender') {
    $type = 'الهاند بليندرات';
} elseif ($type == 'food_processor') {
    $type = 'الكبات';
} else {
    $type = 'المنتجات';
}

    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جميع {{ $type }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #1d4ed8;
            --secondary: #6b7280;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --light: #f9fafb;
            --dark: #1f2937;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--gray-100);
            color: var(--gray-800);
            line-height: 1.6;
        }
        .navbar {
            background: linear-gradient(135deg,#2c3e50,  #3498db);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.2);
        }

        .page-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 15px;
            color: white;
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }

        .page-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--gray-200);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--primary);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .products-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative;
            border: 1px solid var(--gray-200);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 1;
        }

        .badge-new {
            background-color: rgba(16, 185, 129, 0.15);
            color: var(--success);
        }

        .badge-offer {
            background-color: rgba(245, 158, 11, 0.15);
            color: var(--warning);
        }

        .badge-bestseller {
            background-color: rgba(239, 68, 68, 0.15);
            color: var(--danger);
        }

        .badge-out-of-stock {
            background-color: rgba(107, 114, 128, 0.15);
            color: var(--gray-600);
        }

        .product-image {
            width: 100%;
            height: 220px;
            object-fit: contain;
            padding: 20px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 1px solid var(--gray-200);
        }

        .product-details {
            padding: 25px;
        }

        .product-brand {
            font-size: 1.1rem;
            color: var(--gray-600);
            margin-bottom: 5px;
        }

        .product-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .product-description {
            color: var(--gray-600);
            margin-bottom: 15px;
            font-size: 0.95rem;
            line-height: 1.5;
            max-height: 70px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .price-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--gray-200);
        }

        .old-price {
            text-decoration: line-through;
            color: var(--gray-500);
            font-size: 1rem;
        }

        .new-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }

        .price-discount {
            background: var(--danger);
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex: 1;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .btn-secondary {
            background-color: var(--gray-200);
            color: var(--gray-700);
        }

        .btn-secondary:hover {
            background-color: var(--gray-300);
        }

        .btn-danger {
            background-color: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background-color: #dc2626;
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .quantity-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
            padding: 10px;
            background: var(--gray-50);
            border-radius: 8px;
        }

        .quantity-label {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .quantity-value {
            font-weight: 700;
            color: var(--gray-800);
        }

        .quantity-low {
            color: var(--danger);
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .empty-state-icon {
            font-size: 4rem;
            color: var(--gray-300);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: var(--gray-600);
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--gray-500);
            max-width: 400px;
            margin: 0 auto;
        }

        @media (max-width: 768px) {
            .products-container {
                grid-template-columns: 1fr;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
            
            .product-actions {
                flex-direction: column;
            }
        }

        .type-badges {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .type-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .type-mixer {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--primary);
        }

        .type-hand_blender {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .type-food_processor {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .filters-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .form-control {
            border: 2px solid var(--gray-300);
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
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
                        <a class="nav-link " href="{{ route('home') }}">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('products.type', ['type' => 'all']) }}">المنتجات</a>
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
    
    <div class="page-container">
        <!-- رأس الصفحة -->
        <div class="page-header">
            <h1><i class="fas fa-blender"></i> جميع {{ $type }}</h1>
            <p>تصفح كافة أنواع وأشكال {{ $type }} المتاحة لدينا</p>
        </div>

        <!-- إحصائيات -->
        <!-- <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="stat-value">{{ count($products) }}</div>
                <div class="stat-label">إجمالي المنتجات</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="stat-value">
                    @php
$brands = $products->pluck('brand')->unique()->count();
                    @endphp
                    {{ $brands }}
                </div>
                <div class="stat-label">ماركة مختلفة</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-fire"></i>
                </div>
                <div class="stat-value">
                    @php
$available = $products->where('stock', '>', 0)->count();
                    @endphp
                    {{ $available }}
                </div>
                <div class="stat-label">متاح في المخزن</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="stat-value">
                    @php
$discounted = $products->where('new_price', '<', 'old_price')->count();
                    @endphp
                    {{ $discounted }}
                </div>
                <div class="stat-label">عروض خاصة</div>
            </div>
        </div> -->

        <!-- فلترة وترتيب -->
        <div class="filters-section">
            <form action="{{ request()->url() }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">الماركة</label>
                    <select name="brand" class="form-select">
                        <option value="">جميع الماركات</option>
                        @foreach($products->pluck('brand')->unique()->sort() as $brand)
                            <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>
                                {{ $brand }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">النوع</label>
                    <select name="type" class="form-select">
                        <option value="">جميع الأنواع</option>
                        <option value="mixer" {{ request('type') == 'mixer' ? 'selected' : '' }}>خلاط</option>
                        <option value="hand_blender" {{ request('type') == 'hand_blender' ? 'selected' : '' }}>هاند بليندر</option>
                        <option value="food_processor" {{ request('type') == 'food_processor' ? 'selected' : '' }}>كبة</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">السعر</label>
                    <select name="price_range" class="form-select">
                        <option value="">جميع الأسعار</option>
                        <option value="0-500" {{ request('price_range') == '0-500' ? 'selected' : '' }}>حتى 500 ج.م</option>
                        <option value="500-1000" {{ request('price_range') == '500-1000' ? 'selected' : '' }}>500 - 1000 ج.م</option>
                        <option value="1000-2000" {{ request('price_range') == '1000-2000' ? 'selected' : '' }}>1000 - 2000 ج.م</option>
                        <option value="2000+" {{ request('price_range') == '2000+' ? 'selected' : '' }}>أكثر من 2000 ج.م</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">الترتيب</label>
                    <select name="sort" class="form-select">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>الأحدث أولاً</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>السعر: من الأقل للأعلى</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>السعر: من الأعلى للأقل</option>
                        <option value="quantity_high" {{ request('sort') == 'quantity_high' ? 'selected' : '' }}>الأكثر كمية</option>
                    </select>
                </div>
                
                <div class="col-12">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> تطبيق الفلتر
                        </button>
                        <a href="{{ request()->url() }}" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> إعادة تعيين
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- شريط البحث -->
        <!-- <div class="filters-section">
            <form action="{{ request()->url() }}" method="GET" class="mb-0">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="ابحث عن منتج بالاسم أو الماركة أو الوصف..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> بحث
                    </button>
                </div>
            </form>
        </div> -->

        <!-- قائمة المنتجات -->
        <div class="products-container">
            @php
// فلترة البيانات بناءً على الطلب
$filteredProducts = $products;

// فلترة حسب الماركة
if (request('brand')) {
    $filteredProducts = $filteredProducts->where('brand', request('brand'));
}

// فلترة حسب النوع
if (request('type')) {
    $filteredProducts = $filteredProducts->where('type', request('type'));
}

// فلترة حسب نطاق السعر
if (request('price_range')) {
    $range = request('price_range');
    if ($range == '0-500') {
        $filteredProducts = $filteredProducts->where('new_price', '<=', 500);
    } elseif ($range == '500-1000') {
        $filteredProducts = $filteredProducts->whereBetween('new_price', [500, 1000]);
    } elseif ($range == '1000-2000') {
        $filteredProducts = $filteredProducts->whereBetween('new_price', [1000, 2000]);
    } elseif ($range == '2000+') {
        $filteredProducts = $filteredProducts->where('new_price', '>', 2000);
    }
}

// البحث النصي
if (request('search')) {
    $search = strtolower(request('search'));
    $filteredProducts = $filteredProducts->filter(function ($product) use ($search) {
        $typeName = $product->type == 'mixer' ? 'خلاط' :
            ($product->type == 'hand_blender' ? 'هاند بليندر' :
                ($product->type == 'food_processor' ? 'كبة' : $product->type));

        return str_contains(strtolower($product->brand), $search) ||
            str_contains(strtolower($product->description), $search) ||
            str_contains(strtolower($typeName), $search);
    });
}

// الترتيب
if (request('sort')) {
    $sort = request('sort');
    if ($sort == 'price_low') {
        $filteredProducts = $filteredProducts->sortBy('new_price');
    } elseif ($sort == 'price_high') {
        $filteredProducts = $filteredProducts->sortByDesc('new_price');
    } elseif ($sort == 'quantity_high') {
        $filteredProducts = $filteredProducts->sortByDesc('stock');
    } else { // newest
        $filteredProducts = $filteredProducts->sortByDesc('created_at');
    }
}

// دالة لترجمة نوع المنتج
function getTypeName($type)
{
    if ($type == 'mixer')
        return 'خلاط';
    if ($type == 'hand_blender')
        return 'هاند بليندر';
    if ($type == 'food_processor')
        return 'كبة';
    return $type;
}

// دالة لحساب نسبة الخصم
function calculateDiscount($oldPrice, $newPrice)
{
    if ($oldPrice > 0 && $newPrice < $oldPrice) {
        return round((($oldPrice - $newPrice) / $oldPrice) * 100);
    }
    return 0;
}

// دالة لتحديد لون الشارة
function getBadgeType($product)
{
    $discount = calculateDiscount($product->old_price, $product->new_price);

    if ($product->stock == 0) {
        return ['type' => 'out-of-stock', 'text' => 'نفذت الكمية'];
    } elseif ($product->stock <= 3) {
        return ['type' => 'offer', 'text' => 'كمية محدودة'];
    } elseif ($discount >= 20) {
        return ['type' => 'offer', 'text' => "خصم {$discount}%"];
    } elseif ($discount > 0) {
        return ['type' => 'new', 'text' => "خصم {$discount}%"];
        // } elseif ($product->stock > 10) {
        //     return ['type' => 'bestseller', 'text' => 'الأكثر مبيعاً'];
    }

    return null;
}

// دالة لتحديد لون نوع المنتج
function getTypeBadge($type)
{
    if ($type == 'mixer')
        return ['class' => 'type-mixer', 'name' => 'خلاط'];
    if ($type == 'hand_blender')
        return ['class' => 'type-hand_blender', 'name' => 'هاند بليندر'];
    if ($type == 'food_processor')
        return ['class' => 'type-food_processor', 'name' => 'كبة'];
    return ['class' => '', 'name' => $type];
}
            @endphp

            @if($filteredProducts->count() > 0)
                @foreach($filteredProducts as $product)
                                @php
        $discount = calculateDiscount($product->old_price, $product->new_price);
        $status = getBadgeType($product);
        $typeBadge = getTypeBadge($product->type);
        $typeName = getTypeName($product->type);
        $isAvailable = $product->stock > 0;
                                @endphp

                                <div class="product-card">
                                    @if($status)
                                        <div class="product-badge badge-{{ $status['type'] }}">{{ $status['text'] }}</div>
                                    @endif

                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="{{ $product->brand }} - {{ $typeName }}" 
                                         class="product-image"
                                         onerror="this.src='https://via.placeholder.com/400x300/E5E7EB/6B7280?text=No+Image'">

                                    <div class="product-details">
                                        <div class="product-brand">{{ $product->brand }}</div>
                                        <h3 class="product-name">{{ $typeName }} - {{ $product->brand }}</h3>

                                        <div class="type-badges">
                                            <span class="type-badge {{ $typeBadge['class'] }}">{{ $typeBadge['name'] }}</span>
                                        </div>

                                        <div class="product-description" title="{{ $product->description }}">
                                            {{ Str::limit($product->description, 100) }}
                                        </div>

                                        <div class="quantity-info">
                                            <span class="quantity-label">الكمية المتاحة:</span>
                                            <span class="quantity-value {{ $product->stock <= 3 ? 'quantity-low' : ''  }}">
                                                {{ $product->stock }} وحدة
                                            </span>
                                        </div>

                                        <div class="price-section">
                                            <div>
                                                @if($product->old_price > $product->new_price)
                                                    <div class="old-price">{{ $product->old_price }} ج.م</div>
                                                @endif
                                                <div class="new-price">{{ $product->new_price }} ج.م</div>
                                            </div>
                                            @if($discount > 0)
                                                <div class="price-discount">خصم {{ $discount }}%</div>
                                            @endif
                                        </div>

                                        <div class="product-actions">
                                            <form action="{{ route('n-product.show', $product->id) }}" method="GET" style="flex: 1;">
                                                <button type="submit" class="btn btn-secondary w-100">
                                                    <i class="fas fa-eye"></i> التفاصيل
                                                </button>
                                            </form>

                                            <!-- @if($isAvailable)
                                                <form action="" method="GET" style="flex: 1;">
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <button type="submit" class="btn btn-primary w-100">
                                                        <i class="fas fa-shopping-cart"></i> أضف للطلبات
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn btn-danger w-100" disabled>
                                                    <i class="fas fa-ban"></i> غير متاح
                                                </button>
                                            @endif -->
                                        </div>
                                    </div>
                                </div>
                @endforeach
                @elseif(request('type') == 'all')
                    @foreach($products as $product)
                                        @php
        $discount = calculateDiscount($product->old_price, $product->new_price);
        $status = getBadgeType($product);
        $typeBadge = getTypeBadge($product->type);
        $typeName = getTypeName($product->type);
        $isAvailable = $product->stock > 0;
                                        @endphp

                                        <div class="product-card">
                                            @if($status)
                                                <div class="product-badge badge-{{ $status['type'] }}">{{ $status['text'] }}</div>
                                            @endif

                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->brand }} - {{ $typeName }}"
                                                class="product-image" onerror="this.src='https://via.placeholder.com/400x300/E5E7EB/6B7280?text=No+Image'">

                                            <div class="product-details">
                                                <div class="product-brand">{{ $product->brand }}</div>
                                                <h3 class="product-name">{{ $typeName }} - {{ $product->brand }}</h3>

                                                <div class="type-badges">
                                                    <span class="type-badge {{ $typeBadge['class'] }}">{{ $typeBadge['name'] }}</span>
                                                </div>

                                                <div class="product-description" title="{{ $product->description }}">
                                                    {{ Str::limit($product->description, 100) }}
                                                </div>

                                                <div class="quantity-info">
                                                    <span class="quantity-label">الكمية المتاحة:</span>
                                                    <span class="quantity-value {{ $product->stock <= 3 ? 'quantity-low' : ''  }}">
                                                        {{ $product->stock }} وحدة
                                                    </span>
                                                </div>

                                                <div class="price-section">
                                                    <div>
                                                        @if($product->old_price > $product->new_price)
                                                            <div class="old-price">{{ $product->old_price }} ج.م</div>
                                                        @endif
                                                        <div class="new-price">{{ $product->new_price }} ج.م</div>
                                                    </div>
                                                    @if($discount > 0)
                                                        <div class="price-discount">خصم {{ $discount }}%</div>
                                                    @endif
                                                </div>

                                                <div class="product-actions">
                                                    <form action="{{ route('n-product.show', $product->id) }}" method="GET" style="flex: 1;">
                                                        <button type="submit" class="btn btn-primary w-100">
                                                            <i class="fas fa-shopping-cart"></i> إضغط هنا للشراء
                                                        </button>
                                                    </form>

                                                    <!-- @if($isAvailable)
                                                        <form action="" method="GET" style="flex: 1;">
                                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                            <button type="submit" class="btn btn-primary w-100">
                                                                <i class="fas fa-shopping-cart"></i> أضف للطلبات
                                                            </button>
                                                        </form>
                                                    @else
                                                        <button class="btn btn-danger w-100" disabled>
                                                            <i class="fas fa-ban"></i> غير متاح
                                                        </button>
                                                    @endif -->
                                                </div>
                                            </div>
                                        </div>
                    @endforeach

                @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-blender"></i>
                    </div>
                    <h3>لا توجد منتجات متطابقة مع البحث</h3>
                    <p>جرب تغيير عوامل التصفية أو البحث بكلمات أخرى</p>
                    <a href="{{ request()->url() }}" class="btn btn-primary mt-3">
                        <i class="fas fa-redo"></i> إعادة تعيين الفلاتر
                    </a>
                </div>
            @endif
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>