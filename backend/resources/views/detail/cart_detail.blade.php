@extends('layouts.admin')

@section('content')
@php
    $statusLabels = [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'processing' => 'Đang xử lý',
        'shipping' => 'Đang giao',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy',
    ];
    $address = collect([$order->address, $order->city])->filter()->join(', ');
    $itemCount = collect($items)->sum('quantity');
@endphp

<section class="invoice-page" aria-labelledby="invoice-title">
    <header class="invoice-header">
        <div class="invoice-heading">
            <a class="invoice-back" href="{{ route('admin.cart') }}" aria-label="Quay lại danh sách hóa đơn">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
            </a>
            <div>
                <h1 id="invoice-title">HOÁ ĐƠN #TZ{{ $order->id }}</h1>
                <p>Thông tin khách hàng, sản phẩm và trạng thái thanh toán</p>
            </div>
        </div>
        <button class="invoice-print" type="button" onclick="window.print()">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9V3h12v6M6 18H4V9h16v9h-2M6 14h12v7H6zM17 11h.01"></path></svg>
            In / lưu hoá đơn PDF
        </button>
    </header>

    <div class="invoice-content">
        <section class="invoice-card" aria-labelledby="invoice-customer-title">
            <h2 id="invoice-customer-title">Thông tin Khách hàng</h2>
            <dl class="invoice-fields">
                <div><dt>Tên khách hàng</dt><dd>{{ $order->customer_name }}</dd></div>
                <div><dt>Số điện thoại</dt><dd>{{ $order->customer_phone }}</dd></div>
                <div><dt>Email</dt><dd>{{ $order->customer_email ?: 'Chưa cung cấp' }}</dd></div>
                <div><dt>Địa chỉ giao hàng</dt><dd>{{ $address }}</dd></div>
            </dl>
        </section>

        <section class="invoice-card" aria-labelledby="invoice-status-title">
            <h2 id="invoice-status-title">Trạng thái &amp; Thanh toán</h2>
            <dl class="invoice-fields invoice-status-fields">
                <div><dt>Trạng thái đơn hàng</dt><dd>{{ $statusLabels[$order->status] ?? $order->status }}</dd></div>
                <div><dt>Phương thức thanh toán</dt><dd>Chưa ghi nhận</dd></div>
                <div><dt>Tổng tiền (VNĐ)</dt><dd class="invoice-amount">{{ number_format((float) $order->total, 0, ',', '.') }} ₫</dd></div>
            </dl>
        </section>

        <section class="invoice-card" aria-labelledby="invoice-items-title">
            <h2 id="invoice-items-title">Danh sách Sản phẩm trong Hoá đơn</h2>
            <div class="invoice-items">
                @forelse ($items as $item)
                    <div class="invoice-item">
                        <div class="invoice-item-info">
                            <span class="invoice-item-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="M4 7h16l-1 13H5L4 7zm4 0V6a4 4 0 0 1 8 0v1"></path></svg>
                            </span>
                            <div>
                                <strong>{{ $item['name'] }}</strong>
                                <span>Đơn giá: {{ number_format((float) $item['unit_price'], 0, ',', '.') }} ₫</span>
                                @if (! empty($item['storage']) || ! empty($item['color']))
                                    <span>{{ collect([$item['storage'] ?? null, $item['color'] ?? null])->filter()->join(' · ') }}</span>
                                @endif
                            </div>
                        </div>
                        <span class="invoice-quantity" aria-label="Số lượng">{{ $item['quantity'] }}</span>
                        <strong class="invoice-amount">{{ number_format((float) $item['unit_price'] * $item['quantity'], 0, ',', '.') }} ₫</strong>
                    </div>
                @empty
                    <p class="invoice-no-items">Hoá đơn không có sản phẩm.</p>
                @endforelse
            </div>
            <div class="invoice-summary">
                <span>Tổng số lượng: <strong>{{ $itemCount }} sản phẩm</strong></span>
                <span>Tạm tính: <strong>{{ number_format((float) $order->subtotal, 0, ',', '.') }} ₫</strong></span>
                <span>Giảm giá: <strong>{{ number_format((float) $order->discount, 0, ',', '.') }} ₫</strong></span>
                <span>Tổng thanh toán: <strong class="invoice-amount">{{ number_format((float) $order->total, 0, ',', '.') }} ₫</strong></span>
            </div>
        </section>
    </div>
</section>
@endsection