<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ request()->routeIs('admin.products.create') ? 'Chỉnh sửa sản phẩm' : 'NovaNews Admin' }}</title>
    @vite('resources/css/admin.css')
</head>
<body class="{{ request()->routeIs('admin.products.create') ? 'product-form-body' : '' }}{{ request()->routeIs('admin.cart.show') ? ' invoice-detail-body' : '' }}">

    @include('partials.sidebar')

    <main class="main-content{{ request()->routeIs('admin.products') ? ' product-main' : '' }}{{ request()->routeIs('admin.products.create') ? ' product-form-main' : '' }}">
        @yield('content')
    </main>

</body>
</html>
