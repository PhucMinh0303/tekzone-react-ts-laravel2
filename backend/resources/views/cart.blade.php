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
@endphp

<section class="orders-page" aria-labelledby="orders-title">
    <div class="orders-heading">
        <div>
            <h1 id="orders-title">Danh sách Khách hàng &amp; Hoá đơn</h1>
            <p>Quản lý đơn mua hàng, thông tin khách hàng và trạng thái giao dịch</p>
        </div>
        <div class="orders-controls">
            <label class="orders-filter">
                <span class="orders-sr-only">Lọc theo trạng thái</span>
                <select id="orders-status">
                    <option value="">Tất cả trạng thái</option>
                    @foreach ($orders->pluck('status')->unique()->sort() as $status)
                        <option value="{{ $status }}">{{ $statusLabels[$status] ?? $status }}</option>
                    @endforeach
                </select>
            </label>
            <div class="orders-view-switch" role="group" aria-label="Kiểu hiển thị">
                <button type="button" class="is-active" data-order-view="table" aria-pressed="true">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"></path></svg> Bảng
                </button>
                <button type="button" data-order-view="cards" aria-pressed="false">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6" height="6"></rect><rect x="14" y="4" width="6" height="6"></rect><rect x="4" y="14" width="6" height="6"></rect><rect x="14" y="14" width="6" height="6"></rect></svg> Thẻ
                </button>
            </div>
        </div>
    </div>

    <div class="orders-table-wrap" id="orders-list">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Khách hàng</th>
                    <th>Liên hệ &amp; địa chỉ</th>
                    <th>Sản phẩm đã mua</th>
                    <th>Thanh toán</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    @php
                        $items = json_decode($order->items, true, 512, JSON_THROW_ON_ERROR);
                        $itemSummary = collect($items)->map(fn ($item) => $item['name'].' (x'.$item['quantity'].')')->join(', ');
                        $itemCount = collect($items)->sum('quantity');
                        $address = collect([$order->address, $order->city])->filter()->join(', ');
                    @endphp
                    <tr class="order-row" data-status="{{ $order->status }}" data-detail-url="{{ route('admin.cart.show', $order->id) }}">
                        <td data-label="Khách hàng">
                            <div class="order-customer">
                                <span class="order-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($order->customer_name, 0, 1)) }}</span>
                                <div><strong>{{ $order->customer_name }}</strong><span class="order-muted"><a class="order-detail-link" href="{{ route('admin.cart.show', $order->id) }}">#TZ{{ $order->id }}</a> · {{ \Illuminate\Support\Carbon::parse($order->created_at)->format('d/m/Y') }}</span></div>
                            </div>
                        </td>
                        <td data-label="Liên hệ &amp; địa chỉ">
                            <span>{{ $order->customer_phone }}</span>
                            <span class="order-muted">{{ collect([$order->customer_email, $address])->filter()->join(' · ') }}</span>
                        </td>
                        <td data-label="Sản phẩm đã mua">
                            <span class="order-products" title="{{ $itemSummary }}">{{ $itemSummary }}</span>
                            <span class="order-muted">{{ $itemCount }} sản phẩm</span>
                        </td>
                        <td data-label="Thanh toán">Chưa ghi nhận</td>
                        <td data-label="Tổng tiền" class="order-total">{{ number_format((float) $order->total, 0, ',', '.') }} ₫</td>
                        <td data-label="Trạng thái"><span class="order-status">{{ $statusLabels[$order->status] ?? $order->status }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p id="orders-empty" class="orders-empty" @if ($orders->isNotEmpty()) hidden @endif>
            {{ $orders->isEmpty() ? 'Chưa có đơn hàng nào.' : 'Không có đơn hàng phù hợp với trạng thái đã chọn.' }}
        </p>
    </div>
</section>

<script>
    (() => {
        const list = document.getElementById('orders-list');
        const filter = document.getElementById('orders-status');
        const rows = Array.from(list.querySelectorAll('.order-row'));
        const empty = document.getElementById('orders-empty');

        rows.forEach((row) => {
            row.addEventListener('click', (event) => {
                if (!event.target.closest('a') && !window.getSelection().toString()) {
                    window.location.assign(row.dataset.detailUrl);
                }
            });
        });

        filter.addEventListener('change', () => {
            let visible = 0;
            rows.forEach((row) => {
                row.hidden = filter.value !== '' && row.dataset.status !== filter.value;
                if (!row.hidden) visible++;
            });
            empty.hidden = visible > 0;
        });

        document.querySelectorAll('[data-order-view]').forEach((button) => {
            button.addEventListener('click', () => {
                list.classList.toggle('orders-card-view', button.dataset.orderView === 'cards');
                document.querySelectorAll('[data-order-view]').forEach((item) => {
                    const active = item === button;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-pressed', String(active));
                });
            });
        });
    })();
</script>
@endsection