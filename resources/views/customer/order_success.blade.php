<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأكيد الطلب - متجر الأجهزة الكهربائية</title>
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

        .order-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .order-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            margin-bottom: 2rem;
            border: 1px solid #e9ecef;
        }

        .success-header {
            text-align: center;
            background: linear-gradient(135deg, var(--success), #2ecc71);
            color: white;
            padding: 3rem 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
        }

        .product-image {
            width: 100%;
            max-width: 200px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid #e9ecef;
        }

        .order-badge {
            font-size: 0.9em;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
        }

        .info-box {
            background: var(--light-bg);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-right: 4px solid var(--secondary);
        }

        .tracking-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 2rem 0;
        }

        .tracking-steps:before {
            content: '';
            position: absolute;
            top: 20px;
            right: 0;
            left: 0;
            height: 3px;
            background: #e9ecef;
            z-index: 1;
        }

        .tracking-step {
            text-align: center;
            position: relative;
            z-index: 2;
            flex: 1;
        }

        .step-icon {
            width: 45px;
            height: 45px;
            background: white;
            border: 3px solid #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 1.2em;
            transition: all 0.3s ease;
        }

        .tracking-step.active .step-icon {
            background: var(--secondary);
            border-color: var(--secondary);
            color: white;
        }

        .tracking-step.completed .step-icon {
            background: var(--success);
            border-color: var(--success);
            color: white;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        .order-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .detail-item {
            background: var(--light-bg);
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
        }

        .guarantee-badge {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            text-align: center;
            margin: 1.5rem 0;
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
            background: #27ae60;
            /* خط أخضر لجميع الخطوات */
            z-index: 1;
            border-radius: 2px;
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
            background: #27ae60;
            /* خلفية خضراء لجميع الخطوات */
            border: 3px solid #27ae60;
            /* إطار أخضر لجميع الخطوات */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            font-weight: bold;
            font-size: 1.1em;
            color: white;
            /* نص أبيض لجميع الخطوات */
            position: relative;
            z-index: 3;
        }

        .step div:last-child {
            font-weight: 600;
            color: #27ae60;
            /* نص أخضر لجميع الخطوات */
            font-size: 0.9em;
            margin-top: 5px;
        }

        /* الخط المتصل بين الخطوات */
        .step:not(:last-child):after {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            right: -50%;
            height: 3px;
            background: #27ae60;
            /* خط أخضر لجميع الخطوات */
            z-index: 1;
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
            box-shadow: 0 3px 10px rgba(39, 174, 96, 0.3);
        }

        @media (max-width: 768px) {
            .order-container {
                margin: 1rem auto;
                padding: 0 0.5rem;
            }

            .order-card {
                padding: 1.5rem;
            }

            .success-header {
                padding: 2rem 1rem;
            }

            .tracking-steps {
                flex-direction: column;
                gap: 1.5rem;
            }

            .tracking-steps:before {
                display: none;
            }

            .tracking-step {
                display: flex;
                align-items: center;
                text-align: right;
            }

            .step-icon {
                margin: 0 15px 0 0;
                flex-shrink: 0;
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
    <div class="steps-indicator">
        <div class="step completed">
            <div class="step-number">
                <i class="fas fa-check"></i>
            </div>
            <div>اختيار المنتج</div>
        </div>
        <div class="step active">
            <div class="step-number">
                <i class="fas fa-check"></i>
            </div>
            <div>معلومات الشحن</div>
        </div>

        <div class="step">
            <div class="step-number">
                <i class="fas fa-check"></i>
            </div>
            <div>تم تأكيد الطلب</div>
        </div>
    </div>

    <div class="order-container">
        <!-- Success Header -->
        <div class="success-header">
            <div class="success-icon mb-3">
                <i class="fas fa-check-circle fa-4x"></i>
            </div>
            <h1 class="display-5 fw-bold mb-3">تم تأكيد طلبك بنجاح!</h1>
            <p class="lead mb-0">شكراً لثقتك بنا. تم استلام طلبك وسيتم تجهيزه للتوصيل</p>
        </div>

        <div class="row">
            <!-- Order Summary -->
            <div class="col-lg-8">
                <div class="order-card">
                    <h3 class="mb-4 text-primary">
                        <i class="fas fa-box me-2"></i>تفاصيل الطلب
                    </h3>

                    <!-- Product Info -->
                    <div class="row align-items-center mb-4">
                        <div class="col-md-3 text-center">
                            <img src="{{ asset('storage/' . $order->product->image) }}"
                                alt="{{ $order->product->type }} - {{ $order->product->brand }}" class="product-image">
                        </div>
                        <div class="col-md-9">
                            <h4 class="text-primary">{{ $order->product->type }} {{ $order->product->power }} وات</h4>
                            <p class="text-muted mb-3">{{ $order->product->description }}</p>
                            <div class="row">
                                <div class="col-sm-4">
                                    <strong>الماركة:</strong> {{ $order->product->brand }}
                                </div>
                                <div class="col-sm-4">
                                    <strong>الكمية:</strong> {{ $order->quantity }}
                                </div>
                                <div class="col-sm-4">
                                    <strong>سعر القطعة:</strong> <span class="text-success">{{ $order->product->new_price }}
                                        ج.م</span>
                                </div>
                                <div class="col-sm-4">
                                    <strong>السعر الاجمالي:</strong> <span class="text-success">{{ $order->product->new_price * $order->quantity }}
                                        ج.م</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Tracking -->
                    <div class="tracking-section">
                        <h5 class="mb-3"><i class="fas fa-shipping-fast me-2"></i>تتبع الطلب</h5>
                        <div class="tracking-steps">
                            <div class="tracking-step completed">
                                <div class="step-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div>تم التأكيد</div>
                                <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                            </div>
                            <div class="tracking-step active">
                                <div class="step-icon">
                                    <i class="fas fa-cog"></i>
                                </div>
                                <div>قيد التجهيز</div>
                                <small class="text-muted">متوقع: اليوم</small>
                            </div>
                            <div class="tracking-step">
                                <div class="step-icon">
                                    <i class="fas fa-shipping-fast"></i>
                                </div>
                                <div>قيد الشحن</div>
                                <small class="text-muted">غداً</small>
                            </div>
                            <div class="tracking-step">
                                <div class="step-icon">
                                    <i class="fas fa-home"></i>
                                </div>
                                <div>تم التوصيل</div>
                                <small class="text-muted">2-3 أيام</small>
                            </div>
                        </div>
                    </div>

                    <!-- Guarantee -->
                    <div class="guarantee-badge">
                        <i class="fas fa-shield-alt me-2"></i>
                        ضمان لمدة عام شامل ضد عيوب الصناعة - خدمة عملاء متاحة 24/7
                    </div>
                </div>
            </div>

            <!-- Order Details -->
            <div class="col-lg-4">
                <div class="order-card">
                    <h4 class="mb-4 text-primary">
                        <i class="fas fa-receipt me-2"></i>معلومات الطلب
                    </h4>

                    <!-- Order Status -->
                    <div class="info-box text-center">
                        <span class="order-badge bg-success">تم التأكيد</span>
                        <div class="mt-2">
                            <small class="text-muted">رقم الطلب</small>
                            <h5 class="mb-0">{{ $order->id }}</h5>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">تاريخ الطلب</small>
                            <div class="fw-bold">
                                {{ \Carbon\Carbon::parse($order->created_at)->translatedFormat('d l F Y - h:i A') }}
                            </div>
                        </div>
                    </div>

                    <!-- Customer Information -->
                    <div class="info-box">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-user me-2"></i>معلومات العميل
                        </h6>
                        <div class="mb-2">
                            <strong>الاسم:</strong> {{ $order->customer_name }}
                        </div>
                        <div class="mb-2">
                            <strong>الهاتف:</strong> {{ $order->phone }}
                        </div>
                        <div class="mb-2">
                            <strong>الهاتف الاحتياطي:</strong> {{ $order->backup_phone }}
                        </div>
                    </div>

                    <!-- Shipping Information -->
                    <div class="info-box">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-map-marker-alt me-2"></i>عنوان التوصيل
                        </h6>
                        <p class="mb-0">
                            {{ $order->address }}
                        </p>
                    </div>

                    <!-- Order Summary -->
                    <div class="info-box">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-calculator me-2"></i>ملخص الطلب
                        </h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>سعر المنتج:</span>
                            <span>{{ $order->product->old_price }} ج.م</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>رسوم الشحن:</span>
                            <span class="text-success">مجاني</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>الخصم:</span>
                            <span class="text-danger">- {{ $order->product->old_price - $order->product->new_price }}
                                ج.م</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>الكمية:</span>
                            <span class="text-success">{{ $order->quantity }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>المبلغ قبل الخصم:</span>
                            <span class="text-danger">{{ $order->product->old_price * $order->quantity }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>المبلغ الإجمالي:</span>
                            <span class="text-success">{{ $order->product->new_price * $order->quantity }} ج.م</span>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span>وفرت:</span>
                            <span class="text-danger">{{ ($order->product->old_price - $order->product->new_price) * $order->quantity }}
                                ج.م</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary">
                            <i class="fas fa-print me-2"></i>طباعة الفاتورة
                        </button>

                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-shopping-bag me-2"></i>مواصلة التسوق
                        </a>
                    </div>
                </div>

                <!-- Support Information -->
                <div class="order-card mt-4">
                    <h6 class="text-primary mb-3">
                        <i class="fas fa-headset me-2"></i>الدعم والمساعدة
                    </h6>
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-phone-alt fa-2x text-primary mb-2"></i>
                            <div>الخدمة العملاء</div>
                            <strong>16323</strong>
                        </div>
                        <div class="mb-3">
                            <i class="fas fa-envelope fa-2x text-primary mb-2"></i>
                            <div>البريد الإلكتروني</div>
                            <strong>support@store.com</strong>
                        </div>
                        <div>
                            <i class="fas fa-clock fa-2x text-primary mb-2"></i>
                            <div>أوقات العمل</div>
                            <strong>24/7</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Details Grid -->
        <div class="order-card">
            <h4 class="mb-4 text-primary">
                <i class="fas fa-info-circle me-2"></i>تفاصيل إضافية
            </h4>
            <div class="order-details-grid">
                <div class="detail-item">
                    <i class="fas fa-calendar-check fa-2x text-primary mb-2"></i>
                    <div>تاريخ التوصيل المتوقع</div>
                    <strong>{{ \Carbon\Carbon::parse($order->created_at)->addDays(3)->translatedFormat('l d F Y') }}</strong>
                </div>
                <div class="detail-item">
                    <i class="fas fa-clock fa-2x text-primary mb-2"></i>
                    <div>مدة التوصيل</div>
                    <strong>2-3 أيام عمل</strong>
                </div>
                <div class="detail-item">
                    <i class="fas fa-undo fa-2x text-primary mb-2"></i>
                    <div>سياسة الإرجاع</div>
                    <strong>14 يوم للإرجاع</strong>
                </div>
                <div class="detail-item">
                    <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
                    <div>فترة الضمان</div>
                    <strong>12 شهر</strong>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateOrderStatus() {
            const steps = document.querySelectorAll('.tracking-step');

            // أوقات الانتقال بين المراحل (بالميلي ثانية)
            const preparationTime = 12 * 60 * 60 * 1000; // 12 ساعة
            const shippingTime = 24 * 60 * 60 * 1000; // 24 ساعة
            const deliveryTime = 72 * 60 * 60 * 1000; // 72 ساعة

            // وقت بدء الطلب
            const orderStartTime = new Date().getTime();

            function checkStatus() {
                const currentTime = new Date().getTime();
                const elapsedTime = currentTime - orderStartTime;

                // إزالة كل الفئات أولاً
                steps.forEach(step => {
                    step.classList.remove('active', 'completed');
                });

                // الخطوة الأولى مكتملة دائماً (تم التأكيد)
                steps[0].classList.add('completed');

                // الخطوة الثانية نشطة من البداية (قيد التجهيز)
                steps[1].classList.add('active');

                // تحديد المرحلة الحالية بناءً على الوقت المنقضي
                if (elapsedTime >= deliveryTime) {
                    // تم التوصيل (بعد 72 ساعة)
                    steps[1].classList.add('completed');
                    steps[2].classList.add('completed');
                    steps[3].classList.add('completed');
                    console.log('✅ تم التوصيل');
                } else if (elapsedTime >= shippingTime) {
                    // قيد الشحن (بعد 24 ساعة)
                    steps[1].classList.add('completed');
                    steps[2].classList.add('active');
                    console.log('🚚 قيد الشحن');
                } else {
                    // قيد التجهيز (من البداية حتى 24 ساعة)
                    console.log('🔄 قيد التجهيز');
                }
            }

            // التحقق من الحالة فوراً
            checkStatus();

            // التحقق من الحالة كل دقيقة
            setInterval(checkStatus, 60000);

            // مؤقتات للانتقال التلقائي
            setTimeout(() => {
                steps[1].classList.add('completed');
                steps[2].classList.add('active');
                console.log('🚚 تم الانتقال إلى: قيد الشحن');
            }, shippingTime);

            setTimeout(() => {
                steps[2].classList.add('completed');
                steps[3].classList.add('completed');
                console.log('✅ تم الانتقال إلى: تم التوصيل');
            }, deliveryTime);
        }

        // بدء تحديث حالة الطلب
        updateOrderStatus();

        // دالة لعرض الوقت المتبقي لكل مرحلة
        function updateRemainingTime() {
            const orderStartTime = new Date().getTime();
            const shippingTime = 24 * 60 * 60 * 1000;
            const deliveryTime = 72 * 60 * 60 * 1000;

            const currentTime = new Date().getTime();
            const elapsedTime = currentTime - orderStartTime;

            if (elapsedTime < shippingTime) {
                const remaining = shippingTime - elapsedTime;
                const hours = Math.floor(remaining / (1000 * 60 * 60));
                const minutes = Math.floor((remaining % (1000 * 60 * 60)) / (1000 * 60));
                console.log(`⏳ الوقت المتبقي للانتقال إلى قيد الشحن: ${hours} ساعة و ${minutes} دقيقة`);
            } else if (elapsedTime < deliveryTime) {
                const remaining = deliveryTime - elapsedTime;
                const hours = Math.floor(remaining / (1000 * 60 * 60));
                const minutes = Math.floor((remaining % (1000 * 60 * 60)) / (1000 * 60));
                console.log(`⏳ الوقت المتبقي للانتقال إلى تم التوصيل: ${hours} ساعة و ${minutes} دقيقة`);
            } else {
                console.log('✅ الطلب مكتمل - تم التوصيل');
            }
        }

        // تحديث الوقت المتبقي كل ساعة
        setInterval(updateRemainingTime, 60 * 60 * 1000);
        updateRemainingTime();

        // دالة إضافية لعرض الوقت المتبقي (اختياري)




        // محاكاة تحديث حالة الطلب
        // function updateOrderStatus() {
        //         const steps = document.querySelectorAll('.tracking-step');

        //         // أوقات مختصرة للاختبار (ثواني بدلاً من ساعات)
        //         const preparationTime = 30 * 1000; // 30 ثانية للاختبار
        //         const shippingTime = 60 * 1000; // 60 ثانية للاختبار
        //         const deliveryTime = 90 * 1000; // 90 ثانية للاختبار

        //         const orderStartTime = new Date().getTime();

        //         function checkStatus() {
        //             const currentTime = new Date().getTime();
        //             const elapsedTime = currentTime - orderStartTime;

        //             // إعادة تعليم الحالات
        //             steps.forEach(step => step.classList.remove('active', 'completed'));
        //             steps[0].classList.add('completed'); // تم التأكيد

        //             if (elapsedTime >= deliveryTime) {
        //                 steps[1].classList.add('completed');
        //                 steps[2].classList.add('completed');
        //                 steps[3].classList.add('completed');
        //             } else if (elapsedTime >= shippingTime) {
        //                 steps[1].classList.add('completed');
        //                 steps[2].classList.add('active');
        //             } else if (elapsedTime >= preparationTime) {
        //                 steps[1].classList.add('active');
        //             }
        //         }

        //         // التحقق الأولي والتحديث الدوري
        //         checkStatus();
        //         setInterval(checkStatus, 5000);

        //         // إشعارات الانتقال
        //         setTimeout(() => {
        //             console.log('🔄 تم الانتقال إلى: قيد التجهيز');
        //         }, preparationTime);

        //         setTimeout(() => {
        //             console.log('🚚 تم الانتقال إلى: قيد الشحن');
        //         }, shippingTime);

        //         setTimeout(() => {
        //             console.log('✅ تم الانتقال إلى: تم التوصيل');
        //         }, deliveryTime);
        //     }

        //     // بدء النظام
        //     updateOrderStatus();
        // زر طباعة الفاتورة
        document.querySelector('.btn-primary').addEventListener('click', function () {
            window.print();
        });

        // زر مواصلة التسوق
        document.querySelectorAll('.btn-outline-secondary')[1].addEventListener('click', function () {
            window.location.href = 'index.html';
        });
    </script>
</body>

</html>