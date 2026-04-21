<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إتمام الشراء - متجر الأجهزة الكهربائية</title>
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
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .checkout-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .product-summary {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .checkout-form {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
        }

        .product-image {
            width: 100%;
            height: 200px;
            /* object-fit: cover; */
            border-radius: 10px;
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
            font-size: 1em;
        }

        .new-price {
            color: var(--accent);
            font-weight: bold;
            font-size: 1.5em;
        }

        .discount-badge {
            background: var(--accent);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            border: none;
            border-radius: 10px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 1.1em;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        .section-title {
            color: var(--primary);
            border-bottom: 3px solid var(--secondary);
            padding-bottom: 10px;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .info-box {
            background: var(--light-bg);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            border-right: 4px solid var(--secondary);
        }

        .steps-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }

        .steps-indicator:before {
            content: '';
            position: absolute;
            top: 20px;
            right: 0;
            left: 0;
            height: 2px;
            background: #e9ecef;
            z-index: 1;
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .step-number {
            width: 40px;
            height: 40px;
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .step.active .step-number {
            background: var(--secondary);
            border-color: var(--secondary);
            color: white;
        }

        .step.completed .step-number {
            background: var(--success);
            border-color: var(--success);
            color: white;
        }

        .guarantee-badge {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            padding: 10px 15px;
            border-radius: 10px;
            text-align: center;
            margin-top: 1rem;
        }
        .steps-indicator {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 2rem 0;
    position: relative;
    padding: 0 1rem;
}

.steps-indicator:before {
    content: '';
    position: absolute;
    top: 20px;
    right: 10%;
    left: 10%;
    height: 3px;
    background: #e9ecef;
    z-index: 1;
}

.step {
    text-align: center;
    position: relative;
    z-index: 2;
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.step-number {
    width: 40px;
    height: 40px;
    background: white;
    border: 3px solid #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    font-weight: bold;
    font-size: 1.1em;
    transition: all 0.3s ease;
    position: relative;
    z-index: 3;
}

.step.completed .step-number {
    background: #27ae60;
    border-color: #27ae60;
    color: white;
}

.step.active .step-number {
    background: #3498db;
    border-color: #3498db;
    color: white;
    transform: scale(1.1);
}

.step div:last-child {
    font-weight: 500;
    color: #6c757d;
    font-size: 0.9em;
    margin-top: 5px;
}

.step.active div:last-child {
    color: #3498db;
    font-weight: 600;
}

.step.completed div:last-child {
    color: #27ae60;
}

/* الخط المتصل بين الخطوات */
.step:not(:last-child):after {
    content: '';
    position: absolute;
    top: 20px;
    left: 50%;
    right: -50%;
    height: 3px;
    background: #e9ecef;
    z-index: 1;
}

.step.completed:not(:last-child):after {
    background: #27ae60;
}

/* تصميم متجاوب للشاشات الصغيرة */
@media (max-width: 768px) {
    .steps-indicator {
        flex-direction: column;
        gap: 1.5rem;
        padding: 1rem;
    }

    .steps-indicator:before {
        display: none;
    }

    .step:not(:last-child):after {
        display: none;
    }

    .step {
        flex-direction: row;
        text-align: right;
        width: 100%;
        gap: 1rem;
    }

    .step-number {
        margin-bottom: 0;
        flex-shrink: 0;
    }

    .step div:last-child {
        margin-top: 0;
        flex: 1;
    }
}

/* تأثيرات hover */
.step .step-number {
    transition: all 0.3s ease;
}

.step:hover .step-number {
    transform: scale(1.05);
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
/* تحسين الخط المتصل بين الخطوات */
.steps-indicator:before {
    content: '';
    position: absolute;
    top: 20px;
    right: 20%;
    left: 20%;
    height: 3px;
    background: 
        linear-gradient(to left,
            #27ae60 0%,
            #27ae60 25%,
            #3498db 25%,
            #3498db 50%,
            #e9ecef 50%,
            #e9ecef 100%);
    z-index: 1;
    border-radius: 2px;
}

/* إخفاء الخط الأصلي بين الخطوات */
.step:not(:last-child):after {
    display: none;
}

        @media (max-width: 768px) {
            .checkout-container {
                margin: 1rem auto;
                padding: 0 0.5rem;
            }

            .product-summary,
            .checkout-form {
                padding: 1.5rem;
            }

            .steps-indicator {
                font-size: 0.9em;
            }

            .step-number {
                width: 35px;
                height: 35px;
                font-size: 0.9em;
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
                        <a class="nav-link " href="{{ route('home') }}">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.type', ['type' => 'all']) }}">المنتجات</a>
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

    <div class="checkout-container">
        <!-- Steps Indicator -->
        <div class="steps-indicator">
            <div class="step completed">
                <div class="step-number">
                    <i class="fas fa-check"></i>
                </div>
                <div>اختيار المنتج</div>
            </div>
            <div class="step active">
                <div class="step-number">2</div>
                <div>معلومات الشحن</div>
            </div>
            
            <div class="step">
                <div class="step-number">3</div>
                <div>تم تأكيد الطلب </div>
            </div>
        </div>
        @php
if ($product->type == 'hand_blender') {
    $product->type = 'هاند بليندر';
} elseif ($product->type == 'mixer') {
    $product->type = 'خلاط';
} elseif ($product->type == 'food_processor') {
    $product->type = 'كبة';
}

if ($product->stock > 0) {
    $stockStatus = 'متوفر';
    $color = 'success';
} else {
    $stockStatus = 'غير متوفر';
    $color = 'danger';
}
        @endphp
        <div class="row">
            <!-- Product Summary -->
            <div class="col-lg-5 mb-4">
                <div class="product-summary">
                    <h3 class="section-title">ملخص المنتج</h3>

                    <div class="row">
                        <div class="col-md-5 mb-3" >
                            <img src="{{asset('storage/' . $product->image)}}"
                                alt="{{ $product->type }}-{{ $product->brand }}" class="product-image" >
                        </div>
                        <div class="col-md-7">
                            <h4 class="text-primary">{{ $product->type }}-{{ $product->brand }}</h4>
                            <p class="text-muted mb-3">{{ $product->description }}</p>

                            <div class="price-section">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        @if ($product->old_price > $product->new_price && $product->old_price != $product->new_price)
                                        <span class="old-price me-2 text-danger">{{ $product->old_price }} ج.م</span>
                                        <span class="new-price text-success">{{ $product->new_price }} ج.م</span>
                                        @else
                                        <span class="new-price text-success">{{ $product->new_price }} ج.م</span>
                                        @endif
                                    </div>
                                    @if (round((($product->old_price - $product->new_price) / $product->old_price) * 100) > 0)
                                    <span class="discount-badge">وفر {{ round((($product->old_price - $product->new_price) / $product->old_price) * 100) }}%</span>
                                    @endif
                                </div>
                            </div>

                            <div class="info-box">
                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted">الماركة:</small>
                                        <div class="fw-bold">{{ $product->brand }}</div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">النوع:</small>
                                        <div class="fw-bold">{{ $product->type }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="info-box">
                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted">الحالة:</small>
                                        <div class="fw-bold text-{{ $color }}">{{ $stockStatus }}</div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">التوصيل:</small>
                                        <div class="fw-bold text-success">2-3 أيام</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="guarantee-badge">
                        <i class="fas fa-shield-alt me-2"></i>
                        ضمان لمدة عام شامل ضد عيوب الصناعة
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="product-summary">
                    <h5 class="section-title">ملخص الطلب</h5>
                    <div class="d-flex justify-content-between mb-2">
                        @if ($product->old_price > $product->new_price)
                        <span>سعر المنتج:</span>
                        <span>{{ $product->old_price }} ج.م</span>
                        @else
                        <span>سعر المنتج:</span>
                        <span class="text-success">{{ $product->new_price }} ج.م</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>رسوم الشحن:</span>
                        <span class="text-success">مجاني</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>الخصم:</span>
                        @if ($product->old_price <= $product->new_price)
                        <span class="text-success">لا يوجد</span>
                        @else
                        <span class="text-danger">-{{ $product->old_price - $product->new_price }} ج.م</span>
                        @endif
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>المبلغ الإجمالي:</span>
                        <span class="text-success">{{ $product->new_price }} ج.م</span>
                    </div>
                </div>
            </div>

            <!-- Checkout Form -->
            <div class="col-lg-7">
                <div class="checkout-form">
                    <h3 class="section-title">معلومات الشحن</h3>
                    <p class="text-muted mb-4">يرجى ملء المعلومات التالية لإتمام عملية الشراء</p>

                    <form id="checkoutForm" action="{{ route('customer-order.store') }}" method="POST" >
                        @csrf

                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <!-- الاسم بالكامل -->
                        <div class="form-group">
                            <label for="fullName" class="form-label fw-bold">الاسم بالكامل <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="fullName" name="customer_name"
                                placeholder="أدخل الاسم بالكامل" required>
                            
                        </div>

                        <!-- رقم الموبايل -->
                        <div class="form-group">
                            <label for="phone" class="form-label fw-bold">رقم الموبايل <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">          
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="10XXXXXXXX"
                                    pattern="[0-9]{11}" required>
                            </div>
                            <div class="form-text">رقم الموبايل الأساسي للتواصل</div>
                        </div>

                        <!-- رقم موبايل احتياطي -->
                        <div class="form-group">
                            <label for="backupPhone" class="form-label fw-bold">رقم موبايل احتياطي</label>
                            <div class="input-group">
                                <input type="tel" class="form-control" id="backupPhone" name="backup_phone"
                                    placeholder="10XXXXXXXX (اختياري)" pattern="[0-9]{11}">
                            </div>
                            <div class="form-text">رقم احتياطي للتواصل في حالة عدم الرد على الرقم الأساسي</div>
                        </div>

                        <!-- الكمية المطلوبة -->
                        <div class="form-group">
                            <label for="quantity" class="form-label fw-bold">الكمية المطلوبة <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="quantity" name="quantity" placeholder="أدخل الكمية المطلوبة" min="1"
                                value="1" required>
                            <div class="form-text">أدخل عدد القطع المطلوبة (الحد الأدنى قطعة واحدة)</div>
                        </div>


                        <!-- العنوان بالتفصيل -->
                        <div class="form-group">
                            <label for="address" class="form-label fw-bold">العنوان بالتفصيل <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="address" name="address" rows="4"
                                placeholder="المحافظة - المدينة - الحي - اسم الشارع - رقم العمارة - الشقة - أقرب نقطة دالة"
                                required></textarea>
                            <div class="form-text">يرجى كتابة العنوان بالكامل لتسهيل عملية التوصيل</div>
                        </div>

                        <!-- ملاحظات إضافية -->
                        <div class="form-group">
                            <label for="notes" class="form-label fw-bold">ملاحظات إضافية (اختياري)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"
                                placeholder="أي ملاحظات إضافية بخصوص التوصيل أو الوقت المناسب..."></textarea>
                        </div>

                        <!-- اتفاقية الشروط
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                            <label class="form-check-label" for="agreeTerms">
                                أوافق على <a href="#" class="text-primary">الشروط والأحكام</a>
                                و <a href="#" class="text-primary">سياسة الخصوصية</a>
                            </label>
                        </div> -->

                        <!-- زر إتمام الشراء -->
                        <button type="submit" class="btn btn-primary btn-lg" >
                            <i class="fas fa-lock me-2"></i>تأكيد الطلب
                        </button>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-lock me-1"></i>
                                معلوماتك محمية وآمنة معنا
                            </small>
                        </div>
                    </form>
                </div>

                <!-- معلومات الدعم -->
                <div class="product-summary mt-4">
                    <h5 class="section-title">الدعم والمساعدة</h5>
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <div class="info-box">
                                <i class="fas fa-headset fa-2x text-primary mb-2"></i>
                                <h6>الدعم الفني</h6>
                                <small class="text-muted">16323</small>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="info-box">
                                <i class="fas fa-shipping-fast fa-2x text-primary mb-2"></i>
                                <h6>التوصيل</h6>
                                <small class="text-muted">2-3 أيام عمل</small>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="info-box">
                                <i class="fas fa-undo fa-2x text-primary mb-2"></i>
                                <h6>الإرجاع</h6>
                                <small class="text-muted">14 يوم للإرجاع</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('checkoutForm').addEventListener('submit', function (e) {
            e.preventDefault();

            // التحقق من البيانات
            const fullName = document.getElementById('fullName').value;
            const phone = document.getElementById('phone').value;
            const address = document.getElementById('address').value;

            if (!fullName || !phone || !address  ) {
                alert('يرجى ملء جميع الحقول الإلزامية');
                return;
            }

            // محاكاة عملية الشراء
            // const confirmPurchase = confirm('هل تريد تأكيد عملية الشراء؟');

            if (confirmPurchase) {
                alert('تم تأكيد طلبك بنجاح!');
                this.submit();
            }
        });

        التحقق من صحة رقم الهاتف
        document.getElementById('phone').addEventListener('blur', function () {
            const phone = this.value;
            if (phone && !/^[0-9]{11}$/.test(phone)) {
                alert('يرجى إدخال رقم هاتف صحيح (11 رقم)');
                this.focus();
            }
        });

        document.getElementById('backupPhone').addEventListener('blur', function () {
            const phone = this.value;
            if (phone && !/^[0-9]{11}$/.test(phone)) {
                alert('يرجى إدخال رقم هاتف صحيح (11 رقم)');
                this.focus();
            }
        });
    </script>
</body>

</html>