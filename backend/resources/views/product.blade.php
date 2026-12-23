@extends('layouts.admin')

@section('content')
@php
    $categories = [
        'iphone' => 'iPhone',
        'mac' => 'Mac',
        'ipad' => 'iPad',
        'watch' => 'Watch',
        'headphone' => 'Tai nghe, loa',
        'accessories' => 'Phụ kiện',
    ];
@endphp

<div class="products-page">
    <div class="products-toolbar">
        <label class="product-search">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
            <input id="product-search" type="search" placeholder="Search products..." aria-label="Search products">
        </label>
        <a class="product-button product-button-primary" href="{{ route('admin.products.create') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
            Tạo sản phẩm
        </a>
    </div>

    @if (session('success'))
        <div class="product-notice" role="status">{{ session('success') }}</div>
    @endif

    <section class="products-content" aria-labelledby="products-title">
        <div class="products-heading">
            <div>
                <h1 id="products-title">Bảng quản lý sản phẩm</h1>
                <p>Theo dõi sự biến động hàng tồn kho được mô phỏng theo mã sản phẩm, tên sản phẩm, danh mục, ngày nhập và ngày xuất.</p>
            </div>
            <div class="products-actions">
                <button class="product-button" type="button" id="simulate-rows">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h13l-3-3m6 13H7l3 3M5 17l4-4m6-6 4-4M5 7l4 4m6 6 4 4"></path></svg>
                    Simulate Rows
                </button>
                <button class="product-button" type="button" id="export-products">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"></path></svg>
                    Export CSV
                </button>
                <button class="product-button" type="button" id="reset-products">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7v5h-5M4 17v-5h5m-4-2a7 7 0 0 1 12-3l3 3M4 14l3 3a7 7 0 0 0 12-3"></path></svg>
                    Reset
                </button>
                <button class="product-button product-button-dark" type="button" id="add-entry">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                    Add Entry
                </button>
            </div>
        </div>

        <div class="product-categories" role="group" aria-label="Filter products by category">
            <button type="button" class="category-filter is-active" data-category="all">All ({{ $products->count() }})</button>
            @foreach ($categories as $categoryValue => $categoryLabel)
                <button type="button" class="category-filter" data-category="{{ $categoryValue }}">
                    {{ $categoryLabel }} ({{ $products->where('category', $categoryValue)->count() }})
                </button>
            @endforeach
        </div>

        <div class="products-table-wrap">
            <table class="products-table">
                <thead>
                    <tr>
                        <th><button type="button" class="sort-products" data-sort="code">Product Code <span aria-hidden="true">↕</span></button></th>
                        <th><button type="button" class="sort-products" data-sort="name">Product Name <span aria-hidden="true">↕</span></button></th>
                        <th><button type="button" class="sort-products" data-sort="category">Category <span aria-hidden="true">↕</span></button></th>
                        <th><button type="button" class="sort-products" data-sort="entry">Date of Entry <span aria-hidden="true">↕</span></button></th>
                        <th><button type="button" class="sort-products" data-sort="exit">Date of Exit <span aria-hidden="true">↕</span></button></th>
                        <th class="product-actions-heading">Actions</th>
                    </tr>
                </thead>
                <tbody id="products-list">
                    @foreach ($products as $product)
                        @php
                            $productCode = $product->code ?: 'PRD-'.str_pad((string) $product->id, 6, '0', STR_PAD_LEFT);
                            $productCategory = $categories[$product->category] ?? $product->category ?? '—';
                            $entryDate = $product->ngay_nhap_hang?->format('Y-m-d')
                                ?? $product->created_at?->format('Y-m-d')
                                ?? '—';
                            $exitDate = $product->ngay_xuat_hang?->format('Y-m-d') ?? '';
                        @endphp
                        <tr data-category="{{ $product->category }}" data-code="{{ $productCode }}" data-name="{{ $product->name }}" data-entry="{{ $entryDate }}" data-exit="{{ $exitDate }}">
                            <td class="product-code">{{ $productCode }}</td>
                            <td class="product-name">{{ $product->name }}</td>
                            <td>{{ $productCategory }}</td>
                            <td class="product-date">{{ $entryDate }}</td>
                            <td class="product-date">{{ $exitDate ?: '—' }}</td>
                            <td class="product-row-actions">
                                <a class="icon-button edit-product" href="{{ route('admin.products.edit', $product) }}" aria-label="Edit {{ $product->name }}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"></path></svg>
                                </a>
                                <button type="button" class="icon-button delete-product" aria-label="Delete {{ $product->name }}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"></path></svg>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    <tr class="products-empty" id="products-empty" hidden>
                        <td colspan="6">No products match your search.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <dialog class="product-dialog" id="product-dialog">
        <form id="product-form">
            <div class="dialog-heading">
                <h2 id="product-dialog-title">Add product entry</h2>
                <button type="button" class="icon-button close-dialog" aria-label="Close dialog">×</button>
            </div>
            <label>Product code<input name="code" required maxlength="32" placeholder="PRD-NEW"></label>
            <label>Product name<input name="name" required maxlength="120" placeholder="Product name"></label>
            <label>Category
                <select name="category" required>
                    @foreach ($categories as $categoryValue => $categoryLabel)
                        <option value="{{ $categoryValue }}">{{ $categoryLabel }}</option>
                    @endforeach
                </select>
            </label>
            <label>Date of entry<input name="entry" type="date" required value="2026-12-11"></label>
            <div class="dialog-actions">
                <button type="button" class="product-button close-dialog">Cancel</button>
                <button type="submit" class="product-button product-button-primary">Save entry</button>
            </div>
        </form>
    </dialog>

    <dialog class="delete-confirm-dialog" id="delete-confirm-dialog" aria-labelledby="delete-confirm-title" aria-describedby="delete-confirm-description">
        <div class="delete-confirm-content">
            <div class="delete-confirm-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M12 3.5 2.8 20h18.4L12 3.5Z"></path><path d="M12 9v5m0 3h.01"></path></svg>
            </div>
            <div>
                <h2 id="delete-confirm-title">Xoá mục khỏi bảng?</h2>
                <p id="delete-confirm-description">
                    Bạn sắp xóa <strong id="delete-confirm-name"></strong>
                    (<span id="delete-confirm-code"></span>) khỏi bảng quản lý sản phẩm.
                    Hành động này không thể hoàn tác.
                </p>
            </div>
        </div>
        <div class="delete-confirm-actions">
            <button type="button" class="delete-confirm-cancel">Cancel</button>
            <button type="button" class="delete-confirm-submit">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"></path></svg>
                Delete Item
            </button>
        </div>
    </dialog>
</div>

<script>
    (() => {
        const table = document.getElementById('products-list');
        const emptyRow = document.getElementById('products-empty');
        const search = document.getElementById('product-search');
        const dialog = document.getElementById('product-dialog');
        const deleteDialog = document.getElementById('delete-confirm-dialog');
        const form = document.getElementById('product-form');
        const initialRows = Array.from(table.querySelectorAll('tr:not(.products-empty)')).map((row) => row.cloneNode(true));
        let selectedCategory = 'all';
        let sortKey = '';
        let sortDirection = 1;
        let editingRow = null;
        let deletingRow = null;

        const updateCategoryCounts = () => {
            document.querySelectorAll('.category-filter').forEach((button) => {
                const category = button.dataset.category;
                const count = category === 'all'
                    ? table.querySelectorAll('tr:not(.products-empty)').length
                    : Array.from(table.querySelectorAll('tr:not(.products-empty)')).filter((row) => row.dataset.category === category).length;
                const labels = { iphone: 'iPhone', ipad: 'iPad', watch: 'Watch', headphone: 'Headphone', accessories: 'Accessories' };
                button.textContent = `${category === 'all' ? 'All' : labels[category]} (${count})`;
            });
        };

        const applyFilters = () => {
            const query = search.value.trim().toLowerCase();
            let visibleCount = 0;
            Array.from(table.querySelectorAll('tr:not(.products-empty)')).forEach((row) => {
                const matchesCategory = selectedCategory === 'all' || row.dataset.category === selectedCategory;
                const matchesSearch = `${row.dataset.code} ${row.dataset.name} ${row.dataset.category}`.toLowerCase().includes(query);
                row.hidden = !(matchesCategory && matchesSearch);
                if (!row.hidden) visibleCount++;
            });
            emptyRow.hidden = visibleCount > 0;
        };

        const createRow = (values) => {
            const row = document.createElement('tr');
            row.dataset.category = values.category;
            row.dataset.code = values.code;
            row.dataset.name = values.name;
            row.dataset.entry = values.entry;
            row.dataset.exit = values.exit || '';
            const code = document.createElement('td');
            code.className = 'product-code';
            code.textContent = values.code;
            const name = document.createElement('td');
            name.className = 'product-name';
            name.textContent = values.name;
            const category = document.createElement('td');
            category.textContent = values.category;
            const entry = document.createElement('td');
            entry.className = 'product-date';
            entry.textContent = values.entry;
            const exit = document.createElement('td');
            exit.className = 'product-date';
            exit.textContent = values.exit || '—';
            const actions = document.createElement('td');
            actions.className = 'product-row-actions';
            actions.innerHTML = '<button type="button" class="icon-button edit-product" aria-label="Edit product"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"></path></svg></button><button type="button" class="icon-button delete-product" aria-label="Delete product"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"></path></svg></button>';
            row.append(code, name, category, entry, exit, actions);
            return row;
        };

        search.addEventListener('input', applyFilters);
        document.querySelectorAll('.category-filter').forEach((button) => {
            button.addEventListener('click', () => {
                selectedCategory = button.dataset.category;
                document.querySelectorAll('.category-filter').forEach((item) => item.classList.toggle('is-active', item === button));
                applyFilters();
            });
        });

        document.querySelectorAll('.sort-products').forEach((button) => {
            button.addEventListener('click', () => {
                const key = button.dataset.sort;
                sortDirection = sortKey === key ? -sortDirection : 1;
                sortKey = key;
                const rows = Array.from(table.querySelectorAll('tr:not(.products-empty)'));
                rows.sort((a, b) => a.dataset[key].localeCompare(b.dataset[key]) * sortDirection);
                rows.forEach((row) => table.insertBefore(row, emptyRow));
            });
        });

        const openDialog = (row = null) => {
            editingRow = row;
            form.reset();
            form.elements.code.value = row ? row.dataset.code : '';
            form.elements.name.value = row ? row.dataset.name : '';
            form.elements.category.value = row ? row.dataset.category : 'iphone';
            form.elements.entry.value = row ? row.dataset.entry : '2026-12-11';
            form.elements.code.readOnly = Boolean(row);
            document.getElementById('product-dialog-title').textContent = row ? 'Edit product entry' : 'Add product entry';
            dialog.showModal();
        };

        document.getElementById('add-entry').addEventListener('click', () => openDialog());
        document.querySelectorAll('.close-dialog').forEach((button) => button.addEventListener('click', () => dialog.close()));
        deleteDialog.querySelector('.delete-confirm-cancel').addEventListener('click', () => deleteDialog.close());
        deleteDialog.addEventListener('close', () => {
            deletingRow = null;
        });
        deleteDialog.querySelector('.delete-confirm-submit').addEventListener('click', () => {
            if (!deletingRow) return;
            deletingRow.remove();
            deletingRow = null;
            deleteDialog.close();
            updateCategoryCounts();
            applyFilters();
        });
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const values = Object.fromEntries(new FormData(form).entries());
            if (editingRow) {
                editingRow.dataset.name = values.name;
                editingRow.dataset.category = values.category;
                editingRow.dataset.entry = values.entry;
                editingRow.children[1].textContent = values.name;
                editingRow.children[2].textContent = values.category;
                editingRow.children[3].textContent = values.entry;
            } else {
                table.insertBefore(createRow({ ...values, exit: '' }), emptyRow);
            }
            updateCategoryCounts();
            dialog.close();
            applyFilters();
        });

        table.addEventListener('click', (event) => {
            const button = event.target.closest('button');
            if (!button) return;
            const row = button.closest('tr');
            if (button.classList.contains('edit-product')) openDialog(row);
            if (button.classList.contains('delete-product')) {
                deletingRow = row;
                document.getElementById('delete-confirm-name').textContent = row.dataset.name;
                document.getElementById('delete-confirm-code').textContent = row.dataset.code;
                deleteDialog.showModal();
            }
        });

        document.getElementById('simulate-rows').addEventListener('click', () => {
            Array.from(table.querySelectorAll('tr:not(.products-empty)')).forEach((row, index) => {
                if (!row.dataset.exit) {
                    const date = new Date(`${row.dataset.entry}T00:00:00`);
                    date.setDate(date.getDate() + 3 + (index % 8));
                    row.dataset.exit = date.toISOString().slice(0, 10);
                    row.children[4].textContent = row.dataset.exit;
                }
            });
        });

        document.getElementById('reset-products').addEventListener('click', () => {
            table.querySelectorAll('tr:not(.products-empty)').forEach((row) => row.remove());
            initialRows.forEach((row) => table.insertBefore(row.cloneNode(true), emptyRow));
            search.value = '';
            selectedCategory = 'all';
            document.querySelectorAll('.category-filter').forEach((button) => button.classList.toggle('is-active', button.dataset.category === 'all'));
            updateCategoryCounts();
            applyFilters();
        });

        document.getElementById('export-products').addEventListener('click', () => {
            const rows = [['Product Code', 'Product Name', 'Category', 'Date of Entry', 'Date of Exit']];
            table.querySelectorAll('tr:not(.products-empty)').forEach((row) => rows.push([
                row.dataset.code, row.dataset.name, row.dataset.category, row.dataset.entry, row.dataset.exit,
            ]));
            const csv = rows.map((row) => row.map((value) => `"${String(value).replaceAll('"', '""')}"`).join(',')).join('\r\n');
            const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
            const link = document.createElement('a');
            link.href = url;
            link.download = 'products.csv';
            link.click();
            URL.revokeObjectURL(url);
        });

        applyFilters();
    })();
</script>
@endsection
