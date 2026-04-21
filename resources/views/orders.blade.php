<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - الطلبات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .dashboard-header {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray-300);
        }

        .dashboard-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gray-800);
        }

        .orders-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
        }

        .order-card {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            padding: 20px;
            transition: all 0.3s ease;
            border: 1px solid var(--gray-200);
            position: relative;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--gray-200);
        }

        .order-id {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.1rem;
        }

        .order-date {
            color: var(--gray-500);
            font-size: 0.9rem;
        }

        .order-content {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .order-field {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .order-label {
            font-weight: 600;
            color: var(--gray-700);
            min-width: 120px;
        }

        .order-value {
            color: var(--gray-600);
            text-align: left;
            flex: 1;
        }

        .product-info {
            background-color: var(--gray-50);
            padding: 12px;
            border-radius: 8px;
            margin-top: 5px;
        }

        .product-name {
            font-weight: 600;
            color: var(--primary);
        }

        .product-details {
            display: flex;
            justify-content: space-between;
            margin-top: 5px;
        }

        .product-price {
            font-weight: 700;
            color: var(--success);
        }

        .order-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid var(--gray-200);
        }

        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .btn-print {
            background-color: var(--warning);
            color: white;
        }

        .btn-print:hover {
            background-color: #e69008;
        }

        .order-status {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-pending {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .status-completed {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        @media (max-width: 768px) {
            .orders-container {
                grid-template-columns: 1fr;
            }

            .order-field {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }

            .order-label {
                min-width: auto;
            }

            .product-details {
                flex-direction: column;
                gap: 5px;
            }

            .order-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <x-app-layout>
        <div class="dashboard-container">
            <div class="dashboard-header d-flex justify-content-between align-items-center">
                <h1 class="dashboard-title" style="color: var(--primary);">الطلبات</h1>
                
                <div class="bulk-actions d-flex gap-2">
                    @if($orders->count() > 0)
                        <button class="btn btn-warning text-white" onclick="printAllOrders()">
                            🖨️ طباعة الكل
                        </button>
                        
                        @if(!request('trashed'))
                        <form action="#" method="POST" onsubmit="return confirm('هل أنت متأكد من تسليم جميع الطلبات المعروضة؟')">
                            @csrf
                            <button type="submit" class="btn btn-info text-white" style="background-color: #0dcaf0;">
                                ✅ تسليم الكل
                            </button>
                        </form>
                        @endif
                    @endif
                </div>
            </div>

            <div class="actions" style="margin-bottom: 20px;">
                <a href="{{ route('dashboard', ['trashed' => 1]) }}" class="btn btn-success"
                    style="width: 100px; display: inline-block;">
                    تم تسليمه
                </a>

                <a href="{{ route('dashboard') }}" class="btn btn-primary" style="width: 100px; display: inline-block;">
                    قيد الانتظار
                </a>
            </div>
            
            <form action="{{ route('dashboard') }}" method="GET" class="mb-3 d-flex">
                <input type="text" name="search" class="form-control me-2"
                    placeholder="ابحث بالاسم، رقم الهاتف، العنوان..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary" style="border-right-radius:10px; margin-right: 10px;">
                    <i class="fas fa-search"></i> بحث
                </button>
                @if(request('search'))
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary ms-2">إلغاء البحث</a>
                @endif
            </form>

            @if (request('trashed'))
                <a href="{{ route('dashboard', [ 'DeleteAllTrashed' => 1]) }}" class="btn btn-danger"
                    style="width: 100px; display: inline-block; margin-bottom: 20px;">
                   حذف الكل
                </a>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin: 10px;">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="orders-container">
                @foreach($orders as $order)
                    @php
                        if ($order->product->type == 'mixer') {
                            $type = 'خلاط';
                        } elseif ($order->product->type == 'hand_blender') {
                            $type = 'هاند بليندر';
                        } elseif ($order->product->type == 'food_processor') {
                            $type = 'كبة';
                        } else {
                            $type = $order->product->type;
                        }
                        $productName = $type . ' - ' . $order->product->brand;
                    @endphp

                    <div class="order-card">
                        @if (!empty($order->deleted_at))
                            <div class="order-status status-completed">تم التسليم</div>
                        @else
                            <div class="order-status status-pending">قيد الانتظار</div>
                        @endif
                        <br>
                        <div class="order-header">
                            <div class="order-id">طلب #{{ $order->id }}</div>
                            <div class="order-date">{{ $order->created_at->format('Y-m-d H:i') }}</div>
                        </div>
                        <div class="order-content">
                            <div class="order-field">
                                <span class="order-label">اسم العميل:</span>
                                <span class="order-value">{{ $order->customer_name }}</span>
                            </div>
                            <div class="order-field">
                                <span class="order-label">رقم الهاتف:</span>
                                <span class="order-value">{{ $order->phone }}</span>
                            </div>
                            <div class="order-field">
                                <span class="order-label">رقم الهاتف الاحتياطي:</span>
                                <span class="order-value">{{ $order->backup_phone }}</span>
                            </div>
                            <div class="order-field">
                                <span class="order-label">العنوان:</span>
                                <span class="order-value">{{ $order->address }}</span>
                            </div>
                            <div class="order-field">
                                <span class="order-label">المنتج:</span>
                                <div class="order-value">
                                    <div class="product-info">
                                        <div class="product-name">{{ $productName }}</div>
                                        <div class="product-details">
                                            <span>الكمية: {{ $order->quantity }}</span>
                                            <span class="product-price">{{ $order->product->new_price * $order->quantity }} ج.م</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="order-actions">
                            @if (empty($order->deleted_at))
                                <form action="{{ route('customer-order.destroy', $order->id)}}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-primary">تأكيد التسليم</button>
                                </form>
                            @else
                                <form action="{{ route('customer-order.destroy', $order->id)}}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger">حذف</button>
                                </form>
                            @endif
                            <button class="btn btn-print" onclick="printOrder({{ $order->id }})">
                                طباعة
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <script>
            const ordersData = {!! json_encode($orders->map(function ($order) {
                $type = $order->product->type == 'mixer' ? 'خلاط' : ($order->product->type == 'hand_blender' ? 'هاند بليندر' : ($order->product->type == 'food_processor' ? 'كبة' : $order->product->type));
                return [
                    'id' => $order->id,
                    'customerName' => $order->customer_name,
                    'phone' => $order->phone,
                    'backupPhone' => $order->backup_phone ?: '-',
                    'address' => $order->address,
                    'productName' => $type . ' - ' . $order->product->brand,
                    'quantity' => $order->quantity,
                    'price' => $order->product->new_price * $order->quantity . ' ج.م ',
                    'orderDate' => $order->created_at->format('Y-m-d H:i')
                ];
            })->keyBy('id')) !!};

            // دالة لإنشاء قالب الطباعة لطلب واحد
            function getPrintHTML(order) {
                return `
                    <div style="direction:rtl; font-family:Arial; border:2px solid #333; padding:20px; margin-bottom:50px; page-break-after: always;">
                        <h2 style="text-align:center;">فاتورة طلب #${order.id}</h2>
                        <p><strong>التاريخ:</strong> ${order.orderDate}</p>
                        <hr>
                        <p><strong>العميل:</strong> ${order.customerName}</p>
                        <p><strong>الهاتف:</strong> ${order.phone}</p>
                        <p><strong>الهاتف الاحتياطي:</strong> ${order.backupPhone}</p>
                        <p><strong>العنوان:</strong> ${order.address}</p>
                        <div style="background:#f0f0f0; padding:10px; margin-top:10px;">
                            <p><strong>المنتج:</strong> ${order.productName}</p>
                            <p><strong>الكمية:</strong> ${order.quantity}</p>
                            <p><strong>الإجمالي:</strong> ${order.price}</p>
                        </div>
                    </div>`;
            }

            function printOrder(orderId) {
                const order = ordersData[orderId];
                const printWindow = window.open('', '_blank');
                printWindow.document.write('<html><head><title>طباعة</title></head><body onload="window.print(); window.close();">' + getPrintHTML(order) + '</body></html>');
                printWindow.document.close();
            }

            // دالة طباعة الكل المضافة
            function printAllOrders() {
                const printWindow = window.open('', '_blank');
                let allContent = '<html><head><title>طباعة الكل</title></head><body onload="window.print(); window.close();">';
                Object.values(ordersData).forEach(order => {
                    allContent += getPrintHTML(order);
                });
                allContent += '</body></html>';
                printWindow.document.write(allContent);
                printWindow.document.close();
            }
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </x-app-layout>
</body>
</html>