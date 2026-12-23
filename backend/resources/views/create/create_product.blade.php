@extends('layouts.admin')

@section('content')
@php
    $product = $product ?? null;
    $formColors = json_decode(old('colors', json_encode($product?->colors ?? [])), true) ?: [];
    $formSpecifications = old('specification_names', collect($product?->specifications ?? [])->pluck('name')->all());
    $formSpecificationValues = old('specification_values', collect($product?->specifications ?? [])->pluck('value')->all());
@endphp
<div class="product-editor">
    <header class="product-editor-header">
        <div>
            <h1>{{ $product ? 'CHỈNH SỬA SẢN PHẨM' : 'THÊM SẢN PHẨM' }}</h1>
            <p>{{ $product ? 'Cập nhật thông tin chi tiết sản phẩm' : 'Nhập thông tin chi tiết cho sản phẩm mới' }}</p>
        </div>
        <div class="product-editor-header-actions">
            <a class="editor-cancel" href="{{ route('admin.products') }}">Hủy bỏ</a>
            <button class="editor-save" type="submit" form="product-editor-form">{{ $product ? 'Lưu thay đổi' : 'Thêm sản phẩm' }}</button>
        </div>
    </header>

    @if ($errors->any())
        <div class="product-form-errors" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
            <p>Vui lòng chọn lại các tệp hình ảnh hoặc video chưa được lưu.</p>
        </div>
    @endif

    <form id="product-editor-form" class="product-editor-form" method="POST" action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        @if ($product)
            @method('PUT')
        @endif
        <section class="editor-card product-details-card">
            <label class="editor-field product-name-field">
                <span>TÊN SẢN PHẨM</span>
                <input type="text" name="name" value="{{ old('name', $product?->name) }}" placeholder="Ví dụ: Nova Phone X Pro" required>
            </label>
            <label class="editor-field product-category-field">
                <span>THỂ LOẠI</span>
                <select name="category" required>
                    <option value="" disabled @selected(old('category', $product?->category) === null)>Chọn thể loại</option>
                    @foreach ($categories as $category)
                        @php
                            $categoryValue = match ($category->slug) {
                                'tai_nghe_loa' => 'headphone',
                                'phu_kien' => 'accessories',
                                default => $category->slug,
                            };
                            $supported = in_array($categoryValue, \App\Models\Product::CATEGORIES, true);
                        @endphp
                        <option value="{{ $categoryValue }}" @selected(old('category', $product?->category) === $categoryValue) @disabled(! $supported)>{{ $category->name }}{{ $supported ? '' : ' (chưa được hỗ trợ)' }}</option>
                    @endforeach
                </select>
            </label>
            <div class="product-dates-fields">
                <label class="editor-field">
                    <span>NGÀY NHẬP</span>
                    <input type="date" name="ngay_nhap_hang" value="{{ old('ngay_nhap_hang', $product?->ngay_nhap_hang?->format('Y-m-d')) }}">
                </label>
                <label class="editor-field">
                    <span>NGÀY XUẤT</span>
                    <input type="date" name="ngay_xuat_hang" value="{{ old('ngay_xuat_hang', $product?->ngay_xuat_hang?->format('Y-m-d')) }}">
                </label>
            </div>

            <div class="editor-tabs" role="tablist" aria-label="Thông tin sản phẩm">
                <button class="editor-tab is-active" id="specifications-tab" type="button" role="tab" aria-selected="true" aria-controls="specifications-panel">
                    Thông số kỹ thuật
                </button>
                <button class="editor-tab" id="description-tab" type="button" role="tab" aria-selected="false" aria-controls="description-panel">
                    Thông tin sản phẩm
                </button>
            </div>

            <div class="editor-tab-panel" id="specifications-panel" role="tabpanel" aria-labelledby="specifications-tab">
                <div class="editor-section-heading">
                    <span>DANH SÁCH THÔNG SỐ</span>
                    <button class="editor-add-attribute" type="button" id="add-attribute">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                        Thêm Thông Số
                    </button>
                </div>
                <div class="attribute-list" id="attribute-list">
                    @forelse ($formSpecifications as $index => $specificationName)
                        <div class="attribute-row">
                            <input name="specification_names[]" aria-label="Tên thông số" placeholder="Tên thông số (ví dụ: Dung lượng)" value="{{ $specificationName }}" required>
                            <input name="specification_values[]" aria-label="Giá trị thông số" placeholder="Giá trị (ví dụ: 256 GB)" value="{{ $formSpecificationValues[$index] ?? '' }}" required>
                            <button type="button" class="remove-attribute" aria-label="Xóa thông số">×</button>
                        </div>
                    @empty
                        <div class="attribute-empty" id="attribute-empty">
                            <p>Chưa có thông số kỹ thuật nào.</p>
                            <button type="button" id="create-attribute-template">Khởi tạo mẫu thông số</button>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="editor-tab-panel" id="description-panel" role="tabpanel" aria-labelledby="description-tab" hidden>
                <label class="editor-field description-field">
                    <span>MÔ TẢ SẢN PHẨM (WYSIWYG)</span>
                    <div class="rich-editor">
                        <div class="rich-toolbar" role="toolbar" aria-label="Định dạng nội dung">
                            <button type="button" data-command="bold" aria-label="In đậm"><strong>B</strong></button>
                            <button type="button" data-command="italic" aria-label="In nghiêng"><em>I</em></button>
                            <button type="button" data-command="underline" aria-label="Gạch chân"><u>U</u></button>
                            <button type="button" data-command="insertUnorderedList" aria-label="Danh sách">☷</button>
                            <button type="button" data-command="justifyLeft" aria-label="Căn trái">≡</button>
                            <button type="button" data-command="justifyCenter" aria-label="Căn giữa">≡</button>
                            <button type="button" data-command="removeFormat" aria-label="Xóa định dạng">Tx</button>
                            <button type="button" class="insert-media-button" id="insert-description-image" aria-label="Chèn hình ảnh" title="Chèn hình ảnh">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"></rect><circle cx="8.5" cy="9" r="1.5"></circle><path d="m21 15-5-5L5 20"></path></svg>
                            </button>
                            <button type="button" class="insert-media-button" id="insert-description-video" aria-label="Chèn video" title="Chèn video">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="13" height="12" rx="2"></rect><path d="m16 10 5-3v10l-5-3z"></path></svg>
                            </button>
                            <select aria-label="Kiểu đoạn văn">
                                <option>Normal</option>
                                <option>Heading 1</option>
                                <option>Heading 2</option>
                            </select>
                        </div>
                        <input type="file" id="description-image-input" accept="image/*" multiple hidden>
                        <input type="file" id="description-video-input" accept="video/*" hidden>
                        <input type="file" id="description-media-files" name="description_media[]" accept="image/*,video/*" multiple hidden>
                        <div class="rich-content" id="product-description" contenteditable="true" role="textbox" aria-label="Mô tả sản phẩm" aria-multiline="true" data-placeholder="Nhập thông tin giới thiệu chi tiết về sản phẩm..."></div>
                        <textarea id="description-source" hidden>{{ old('description', $product?->description ?? '') }}</textarea>
                        <input type="hidden" name="description" id="description-html">
                    </div>
                </label>
            </div>
        </section>

        <section class="editor-card inventory-card">
            <h2><span class="section-accent accent-green"></span>Giá &amp; Kho hàng</h2>
            <div class="inventory-fields">
                <label class="editor-field">
                    <span>GIÁ BÁN (VND)</span>
                    <div class="price-input"><span>Đ</span><input type="number" name="price" min="0" step="0.01" value="{{ old('price', $product?->price ?? 0) }}" aria-label="Giá bán VND" required></div>
                </label>
                <label class="editor-field">
                    <span>SỐ LƯỢNG TRONG KHO</span>
                    <input type="number" name="stock" min="0" step="1" value="{{ old('stock', $product?->stock ?? 0) }}" required>
                </label>
                <label class="editor-field">
                    <span>TRẠNG THÁI</span>
                    <select name="status">
                        <option value="draft" @selected(old('status', $product?->status ?? 'draft') === 'draft')>Bản nháp</option>
                        <option value="active" @selected(old('status', $product?->status) === 'active')>Đang bán</option>
                        <option value="hidden" @selected(old('status', $product?->status) === 'hidden')>Ẩn</option>
                    </select>
                </label>
            </div>
        </section>

        <section class="editor-card colors-card">
            <div class="dark-card-heading">
                <h2><span class="section-accent accent-blue"></span>Màu sắc</h2>
                <div class="color-adder">
                    <input type="text" id="color-name" placeholder="Nhập tên màu (VD: Titan Tự Nhiên)" aria-label="Tên màu">
                    <input type="color" id="color-value" value="#5145ff" aria-label="Chọn màu">
                    <button type="button" id="add-color" class="color-add-button" aria-label="Thêm màu">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                        Thêm màu
                    </button>
                    <input type="hidden" name="colors" id="color-data" value="{{ json_encode($formColors) }}">
                </div>
            </div>
            <div class="color-options" id="color-options">
                <div class="color-selection-summary" id="color-selection-summary"></div>
                <div class="color-chip-list" id="color-chip-list"></div>
                <p class="color-empty-state" id="color-empty-state">Chưa có màu nào. Chọn màu và nhấn “Thêm màu” để bắt đầu.</p>
            </div>
            <div class="color-images" id="color-images" hidden>
                <div class="color-images-heading">
                    <div><span class="color-images-dot" id="color-images-dot"></span><strong id="color-images-title"></strong> <span id="color-images-count"></span></div>
                    <button type="button" class="color-images-button" id="choose-color-images">Tải ảnh từ máy</button>
                </div>
                <div class="color-images-list">
                    <button type="button" class="color-image-upload" id="add-color-images">
                        <span class="square-add" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"></path></svg></span>
                        <span>THÊM NHIỀU HÌNH ẢNH</span>
                    </button>
                    <div class="color-image-previews" id="color-image-previews"></div>
                </div>
                <input type="file" id="color-image-picker" accept="image/*" multiple hidden>
                <div id="color-image-uploads" hidden></div>
                <p class="color-images-feedback" id="color-images-feedback" role="alert"></p>
            </div>
        </section>

        <section class="editor-card images-card">
            <h2><span class="section-accent accent-purple"></span>Hình ảnh</h2>
            <div class="image-upload-area">
                <label class="image-upload-tile" for="product-images">
                    <span class="square-add" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"></path></svg>
                    </span>
                    <span>THÊM NHIỀU HÌNH ẢNH</span>
                </label>
                <input type="file" id="product-images" name="images[]" accept="image/*" multiple hidden>
                <div class="image-previews" id="image-previews">
                    @foreach ($product?->images ?? [] as $image)
                        <img src="{{ $image }}" alt="Ảnh sản phẩm hiện tại">
                    @endforeach
                </div>
            </div>
        </section>
    </form>

    <p class="editor-feedback" id="editor-feedback" role="status" aria-live="polite"></p>
</div>

<script>
    (() => {
        const tabs = document.querySelectorAll('.editor-tab');
        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                tabs.forEach((item) => {
                    const active = item === tab;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-selected', String(active));
                    document.getElementById(item.getAttribute('aria-controls')).hidden = !active;
                });
            });
        });

        const attributeList = document.getElementById('attribute-list');
        const addAttribute = () => {
            document.getElementById('attribute-empty')?.remove();
            const row = document.createElement('div');
            row.className = 'attribute-row';
            row.innerHTML = '<input name="specification_names[]" aria-label="Tên thông số" placeholder="Tên thông số (ví dụ: Dung lượng)"><input name="specification_values[]" aria-label="Giá trị thông số" placeholder="Giá trị (ví dụ: 256 GB)"><button type="button" class="remove-attribute" aria-label="Xóa thông số">×</button>';
            attributeList.appendChild(row);
        };
        const createAttributeTemplate = () => {
            addAttribute();
            attributeList.querySelector('[name="specification_names[]"]').value = 'Dung lượng';
        };
        document.getElementById('add-attribute').addEventListener('click', addAttribute);
        attributeList.addEventListener('click', (event) => {
            if (event.target.closest('#create-attribute-template')) {
                createAttributeTemplate();
                return;
            }
            if (event.target.closest('.remove-attribute')) event.target.closest('.attribute-row').remove();
            if (!attributeList.querySelector('.attribute-row')) {
                const empty = document.createElement('div');
                empty.className = 'attribute-empty';
                empty.id = 'attribute-empty';
                empty.innerHTML = '<p>Chưa có thông số kỹ thuật nào.</p><button type="button" id="create-attribute-template">Khởi tạo mẫu thông số</button>';
                attributeList.appendChild(empty);
            }
        });

        const colorData = JSON.parse(document.getElementById('color-data').value || '[]');
        const colorList = document.getElementById('color-chip-list');
        const colorSummary = document.getElementById('color-selection-summary');
        const colorEmptyState = document.getElementById('color-empty-state');
        const colorImages = document.getElementById('color-images');
        const colorImagePicker = document.getElementById('color-image-picker');
        const colorImagePreviews = document.getElementById('color-image-previews');
        const colorImageFeedback = document.getElementById('color-images-feedback');
        const colorFiles = new Map();
        let selectedColorIndex = colorData.length ? 0 : -1;

        const imageCount = (color) => (color.images || []).length + (colorFiles.get(color) || []).length;
        const syncColorData = () => {
            document.getElementById('color-data').value = JSON.stringify(colorData);
            colorEmptyState.hidden = colorData.length > 0;
            colorSummary.hidden = colorData.length === 0;
            if (selectedColorIndex >= colorData.length) {
                selectedColorIndex = colorData.length - 1;
            }
            if (selectedColorIndex < 0 && colorData.length) {
                selectedColorIndex = 0;
            }
            colorSummary.textContent = selectedColorIndex >= 0
                ? `Màu đang chọn: ${colorData[selectedColorIndex].name}`
                : '';
            colorList.querySelectorAll('.color-chip').forEach((item, index) => {
                item.classList.toggle('is-selected', index === selectedColorIndex);
                item.querySelector('.color-chip-hex').textContent = `${colorData[index].hex.toUpperCase()} · ${imageCount(colorData[index])} ẢNH`;
            });
            colorImages.hidden = selectedColorIndex < 0;
            if (selectedColorIndex >= 0) {
                const color = colorData[selectedColorIndex];
                document.getElementById('color-images-title').textContent = `Hình ảnh cho màu: ${color.name}`;
                document.getElementById('color-images-count').textContent = `(${imageCount(color)} ảnh)`;
                document.getElementById('color-images-dot').style.backgroundColor = color.hex;
            }
        };

        const renderColorImages = () => {
            colorImagePreviews.replaceChildren();
            colorImageFeedback.textContent = '';
            if (selectedColorIndex < 0) return;
            const color = colorData[selectedColorIndex];
            const images = (color.images || []).map((url, index) => ({ url, index, saved: true }))
                .concat((colorFiles.get(color) || []).map((item, index) => ({ ...item, index, saved: false })));
            images.forEach((image) => {
                const preview = document.createElement('div');
                preview.className = 'color-image-preview';
                const img = document.createElement('img');
                img.src = image.url;
                img.alt = `Ảnh màu ${color.name}`;
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'remove-color-image';
                remove.setAttribute('aria-label', `Xóa ảnh màu ${color.name}`);
                remove.textContent = '×';
                remove.addEventListener('click', () => {
                    if (image.saved) color.images.splice(image.index, 1);
                    else {
                        URL.revokeObjectURL(image.url);
                        colorFiles.get(color).splice(image.index, 1);
                    }
                    syncColorData();
                    renderColorImages();
                });
                preview.append(img, remove);
                colorImagePreviews.appendChild(preview);
            });
        };

        const renderColor = (colorDataItem, index) => {
            const card = document.createElement('div');
            card.className = 'color-chip';
            card.setAttribute('role', 'group');
            card.setAttribute('tabindex', '0');
            card.setAttribute('aria-label', `Chọn màu ${colorDataItem.name}`);

            const picker = document.createElement('input');
            picker.type = 'color';
            picker.className = 'color-chip-picker';
            picker.value = colorDataItem.hex;
            picker.setAttribute('aria-label', `Mã màu của ${colorDataItem.name}`);

            const details = document.createElement('div');
            details.className = 'color-chip-details';

            const name = document.createElement('input');
            name.type = 'text';
            name.className = 'color-chip-name';
            name.value = colorDataItem.name;
            name.maxLength = 50;
            name.setAttribute('aria-label', `Tên màu ${index + 1}`);

            const hex = document.createElement('span');
            hex.className = 'color-chip-hex';

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'remove-color';
            remove.setAttribute('aria-label', `Xóa màu ${colorDataItem.name}`);
            remove.textContent = '×';

            const updateHex = () => {
                colorDataItem.hex = picker.value.toUpperCase();
                hex.textContent = colorDataItem.hex;
                syncColorData();
            };
            const updateName = () => {
                const colorIndex = colorData.indexOf(colorDataItem);
                colorDataItem.name = name.value.trim() || `Màu ${colorIndex + 1}`;
                card.setAttribute('aria-label', `Chọn màu ${colorDataItem.name}`);
                name.setAttribute('aria-label', `Tên màu ${colorIndex + 1}`);
                remove.setAttribute('aria-label', `Xóa màu ${colorDataItem.name}`);
                syncColorData();
            };
            const selectColor = () => {
                selectedColorIndex = colorData.indexOf(colorDataItem);
                syncColorData();
                renderColorImages();
            };

            picker.addEventListener('input', updateHex);
            picker.addEventListener('focus', selectColor);
            name.addEventListener('focus', selectColor);
            name.addEventListener('input', updateName);
            name.addEventListener('blur', () => {
                name.value = colorDataItem.name;
            });
            remove.addEventListener('click', (event) => {
                event.stopPropagation();
                const removedIndex = colorData.indexOf(colorDataItem);
                (colorFiles.get(colorDataItem) || []).forEach((item) => URL.revokeObjectURL(item.url));
                colorFiles.delete(colorDataItem);
                colorData.splice(removedIndex, 1);
                if (selectedColorIndex === removedIndex) selectedColorIndex = -1;
                else if (selectedColorIndex > removedIndex) selectedColorIndex--;
                card.remove();
                syncColorData();
                renderColorImages();
            });
            card.addEventListener('click', (event) => {
                if (!event.target.closest('input, button')) selectColor();
            });
            card.addEventListener('keydown', (event) => {
                if (event.target === card && (event.key === 'Enter' || event.key === ' ')) {
                    event.preventDefault();
                    selectColor();
                }
            });

            details.append(name, hex);
            card.append(picker, details, remove);
            hex.textContent = colorDataItem.hex.toUpperCase();
            colorList.appendChild(card);
        };

        colorData.forEach(renderColor);
        syncColorData();
        renderColorImages();

        document.getElementById('add-color').addEventListener('click', () => {
            const input = document.getElementById('color-name');
            const color = {
                name: input.value.trim() || `Màu ${colorData.length + 1}`,
                hex: document.getElementById('color-value').value.toUpperCase(),
            };
            colorData.push(color);
            selectedColorIndex = colorData.length - 1;
            renderColor(color, selectedColorIndex);
            syncColorData();
            renderColorImages();
            input.value = '';
        });

        document.getElementById('choose-color-images').addEventListener('click', () => colorImagePicker.click());
        document.getElementById('add-color-images').addEventListener('click', () => colorImagePicker.click());
        colorImagePicker.addEventListener('change', () => {
            const color = colorData[selectedColorIndex];
            const files = Array.from(colorImagePicker.files);
            colorImagePicker.value = '';
            if (!color || !files.length) return;
            if (files.some((file) => !file.type.startsWith('image/') || file.size > 5 * 1024 * 1024)) {
                colorImageFeedback.textContent = 'Vui lòng chọn ảnh hợp lệ, tối đa 5 MB mỗi ảnh.';
                return;
            }
            if (imageCount(color) + files.length > 20) {
                colorImageFeedback.textContent = 'Mỗi màu chỉ được có tối đa 20 ảnh.';
                return;
            }
            const items = colorFiles.get(color) || [];
            files.forEach((file) => items.push({ file, url: URL.createObjectURL(file) }));
            colorFiles.set(color, items);
            syncColorData();
            renderColorImages();
        });

        const productImageFiles = [];
        const productImageUrls = [];
        document.getElementById('product-images').addEventListener('change', (event) => {
            const previews = document.getElementById('image-previews');
            Array.from(event.target.files).forEach((file) => {
                productImageFiles.push(file);
                const image = document.createElement('img');
                image.src = URL.createObjectURL(file);
                productImageUrls.push(image.src);
                image.alt = file.name;
                previews.appendChild(image);
            });
            const transfer = new DataTransfer();
            productImageFiles.forEach((file) => transfer.items.add(file));
            event.target.files = transfer.files;
        });

        const description = document.getElementById('product-description');
        const editorFeedback = document.getElementById('editor-feedback');
        const descriptionSource = document.getElementById('description-source').value;
        if (descriptionSource) {
            const parsedDescription = new DOMParser().parseFromString(descriptionSource, 'text/html');
            const allowedDescriptionTags = new Set(['P', 'BR', 'B', 'STRONG', 'I', 'EM', 'U', 'UL', 'OL', 'LI', 'H1', 'H2', 'H3', 'BLOCKQUOTE', 'A', 'IMG', 'VIDEO']);
            const copySafeNode = (node) => {
                if (node.nodeType === Node.TEXT_NODE) return document.createTextNode(node.textContent);
                if (!(node instanceof Element) || !allowedDescriptionTags.has(node.tagName)) {
                    const fragment = document.createDocumentFragment();
                    node.childNodes?.forEach((child) => fragment.appendChild(copySafeNode(child)));
                    return fragment;
                }

                const safeElement = document.createElement(node.tagName.toLowerCase());
                if (node.tagName === 'IMG' || node.tagName === 'VIDEO') {
                    const source = node.getAttribute('src');
                    try {
                        const mediaUrl = new URL(source, window.location.origin);
                        if (mediaUrl.origin === window.location.origin && mediaUrl.pathname.startsWith('/storage/')) {
                            safeElement.src = mediaUrl.href;
                            safeElement.className = 'description-media';
                            if (node.tagName === 'IMG') safeElement.alt = node.getAttribute('alt') || 'Product image';
                            else safeElement.controls = true;
                        }
                    } catch {
                        return document.createDocumentFragment();
                    }
                } else if (node.tagName === 'A') {
                    const href = node.getAttribute('href') || '';
                    if (/^(https?:\/\/|mailto:|\/(?!\/))/i.test(href)) {
                        safeElement.href = href;
                        safeElement.rel = 'noopener noreferrer';
                    }
                }
                node.childNodes.forEach((child) => safeElement.appendChild(copySafeNode(child)));
                return safeElement;
            };
            parsedDescription.body.childNodes.forEach((node) => description.appendChild(copySafeNode(node)));
        }
        let descriptionSelection = null;
        let nextDescriptionMediaId = 0;
        const descriptionFiles = new Map();
        const mediaUrls = new Set();
        const rememberDescriptionSelection = () => {
            const selection = window.getSelection();
            if (selection && selection.rangeCount && description.contains(selection.anchorNode)) {
                descriptionSelection = selection.getRangeAt(0).cloneRange();
            }
        };
        const restoreDescriptionSelection = () => {
            description.focus();
            const selection = window.getSelection();
            const range = descriptionSelection && description.contains(descriptionSelection.commonAncestorContainer)
                ? descriptionSelection.cloneRange()
                : document.createRange();
            if (!descriptionSelection || !description.contains(descriptionSelection.commonAncestorContainer)) {
                range.selectNodeContents(description);
                range.collapse(false);
            }
            selection.removeAllRanges();
            selection.addRange(range);
            return range;
        };
        const insertMedia = (file, mediaType) => {
            if (!file.type.startsWith(`${mediaType}/`)) {
                editorFeedback.textContent = `Vui lòng chọn tệp ${mediaType === 'image' ? 'hình ảnh' : 'video'} hợp lệ.`;
                return;
            }

            const media = document.createElement(mediaType === 'image' ? 'img' : 'video');
            const mediaUrl = URL.createObjectURL(file);
            const mediaId = String(nextDescriptionMediaId++);
            mediaUrls.add(mediaUrl);
            descriptionFiles.set(mediaId, file);
            media.src = mediaUrl;
            media.className = 'description-media';
            media.dataset.descriptionMediaId = mediaId;

            if (mediaType === 'image') {
                media.alt = file.name;
            } else {
                media.controls = true;
                media.preload = 'metadata';
                media.playsInline = true;
                media.setAttribute('aria-label', file.name);
            }

            const range = restoreDescriptionSelection();
            range.deleteContents();
            range.insertNode(media);
            range.setStartAfter(media);
            range.collapse(true);
            const selection = window.getSelection();
            selection.removeAllRanges();
            selection.addRange(range);
            descriptionSelection = range.cloneRange();
            editorFeedback.textContent = '';
        };

        description.addEventListener('keyup', rememberDescriptionSelection);
        description.addEventListener('mouseup', rememberDescriptionSelection);
        description.addEventListener('input', rememberDescriptionSelection);
        document.querySelectorAll('.rich-toolbar button').forEach((button) => {
            button.addEventListener('mousedown', rememberDescriptionSelection);
        });

        document.querySelectorAll('.rich-toolbar [data-command]').forEach((button) => {
            button.addEventListener('click', () => {
                restoreDescriptionSelection();
                document.execCommand(button.dataset.command, false);
                rememberDescriptionSelection();
            });
        });

        const imageInput = document.getElementById('description-image-input');
        const videoInput = document.getElementById('description-video-input');
        document.getElementById('insert-description-image').addEventListener('click', () => imageInput.click());
        document.getElementById('insert-description-video').addEventListener('click', () => videoInput.click());
        imageInput.addEventListener('change', () => {
            Array.from(imageInput.files).forEach((file) => insertMedia(file, 'image'));
            imageInput.value = '';
        });
        videoInput.addEventListener('change', () => {
            Array.from(videoInput.files).forEach((file) => insertMedia(file, 'video'));
            videoInput.value = '';
        });
        window.addEventListener('beforeunload', () => {
            mediaUrls.forEach((url) => URL.revokeObjectURL(url));
            productImageUrls.forEach((url) => URL.revokeObjectURL(url));
            colorFiles.forEach((items) => items.forEach((item) => URL.revokeObjectURL(item.url)));
        });

        document.getElementById('product-editor-form').addEventListener('submit', () => {
            const colorUploads = document.getElementById('color-image-uploads');
            colorUploads.replaceChildren();
            colorData.forEach((color, index) => {
                const files = colorFiles.get(color) || [];
                if (!files.length) return;
                const input = document.createElement('input');
                input.type = 'file';
                input.name = `color_images[${index}][]`;
                input.multiple = true;
                const transfer = new DataTransfer();
                files.forEach((item) => transfer.items.add(item.file));
                input.files = transfer.files;
                colorUploads.appendChild(input);
            });
            const descriptionCopy = description.cloneNode(true);
            const uploadedDescriptionMedia = [];
            descriptionCopy.querySelectorAll('[data-description-media-id]').forEach((media) => {
                const file = descriptionFiles.get(media.dataset.descriptionMediaId);
                if (!file) return;
                const index = uploadedDescriptionMedia.push(file) - 1;
                media.setAttribute('src', `__DESCRIPTION_MEDIA_${index}__`);
                media.removeAttribute('data-description-media-id');
            });

            const transfer = new DataTransfer();
            uploadedDescriptionMedia.forEach((file) => transfer.items.add(file));
            document.getElementById('description-media-files').files = transfer.files;
            document.getElementById('description-html').value = descriptionCopy.innerHTML;
        });
    })();
</script>
@endsection
