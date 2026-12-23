<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index()
    {
        return Product::latest()->get();
    }

    public function catalogIndex()
    {
        return Product::query()->where('status', 'active')->latest()->get()
            ->map(fn (Product $product) => $this->catalogProduct($product));
    }

    public function catalogShow(Product $product)
    {
        abort_unless($product->status === 'active', 404);

        return $this->catalogProduct($product);
    }

    private function catalogProduct(Product $product): array
    {
        $data = $product->toArray();
        $data['images'] = array_map(fn (string $image) => $this->catalogImageUrl($image), $data['images']);
        if (is_array($data['colors'] ?? null)) {
            foreach ($data['colors'] as &$color) {
                if (isset($color['images']) && is_array($color['images'])) {
                    $color['images'] = array_map(fn (string $image) => $this->catalogImageUrl($image), $color['images']);
                }
            }
            unset($color);
        }
        $description = $product->description ?? '';
        $mediaUrls = [];
        preg_match_all('/<(?:img|video)\b[^>]*\bsrc=["\']([^"\']+)["\']/i', $description, $matches);
        foreach ($matches[1] as $source) {
            $path = parse_url($source, PHP_URL_PATH);
            if (is_string($path) && preg_match('~(?:^|/)storage/products/descriptions/([a-zA-Z0-9]+\.(?:jpg|jpeg|png|gif|webp|mp4|mov|webm))$~i', $path, $file)) {
                $mediaUrl = url('storage/products/descriptions/'.$file[1]);
                $description = str_replace($source, $mediaUrl, $description);
                $mediaUrls[] = $mediaUrl;
            }
        }
        $data['description'] = $this->sanitizeDescription(
            $description,
            [],
            $mediaUrls
        );

        return $data;
    }

    private function catalogImageUrl(string $source): string
    {
        $path = parse_url($source, PHP_URL_PATH);
        if (is_string($path) && preg_match('~(?:^|/)storage/products/(images|colors)/([a-zA-Z0-9]+\.(?:jpg|jpeg|png|gif|webp))$~i', $path, $file)) {
            return url('storage/products/'.$file[1].'/'.$file[2]);
        }

        return $source;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => ['required', Rule::in(Product::CATEGORIES)],
            'stock' => 'sometimes|integer|min:0',
            'status' => ['sometimes', Rule::in(['draft', 'active', 'hidden'])],
            'description' => 'nullable|string',
            'specifications' => 'sometimes|array|max:50',
            'specifications.*.name' => 'required|string|max:100',
            'specifications.*.value' => 'required|string|max:255',
            'colors' => 'sometimes|array|max:30',
            'colors.*.name' => 'required|string|max:50',
            'colors.*.hex' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'images' => 'sometimes|array|max:20',
            'images.*' => 'required|string|max:2048',
        ]);

        $product = Product::create(array_merge([
            'code' => $this->productCode(),
            'stock' => 0,
            'status' => 'draft',
            'specifications' => [],
            'colors' => [],
            'images' => [],
        ], $data));

        return $product;
    }

    public function adminIndex()
    {
        return view('product', [
            'products' => Product::latest()->get(),
        ]);
    }

    public function create()
    {
        return view('create.create_product', [
            'categories' => DB::table('the_loai')->orderBy('id')->get(['slug', 'name']),
        ]);
    }

    public function adminStore(Request $request)
    {
        $this->saveAdminProduct($request);

        return redirect()
            ->route('admin.products')
            ->with('success', 'Sản phẩm đã được thêm thành công.');
    }

    public function adminEdit(Product $product)
    {
        return view('create.create_product', [
            'product' => $product,
            'categories' => DB::table('the_loai')->orderBy('id')->get(['slug', 'name']),
        ]);
    }

    public function adminUpdate(Request $request, Product $product)
    {
        $this->saveAdminProduct($request, $product);

        return redirect()
            ->route('admin.products')
            ->with('success', 'Sản phẩm đã được cập nhật thành công.');
    }

    private function saveAdminProduct(Request $request, ?Product $product = null): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(Product::CATEGORIES)],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['draft', 'active', 'hidden'])],
            'ngay_nhap_hang' => ['nullable', 'date_format:Y-m-d'],
            'ngay_xuat_hang' => ['nullable', 'date_format:Y-m-d'],
            'description' => ['nullable', 'string'],
            'specification_names' => ['sometimes', 'array', 'max:50'],
            'specification_names.*' => ['required', 'string', 'max:100'],
            'specification_values' => ['sometimes', 'array', 'max:50'],
            'specification_values.*' => ['required', 'string', 'max:255'],
            'colors' => ['nullable', 'json'],
            'color_images' => ['sometimes', 'array', 'max:30'],
            'color_images.*' => ['array', 'max:20'],
            'color_images.*.*' => ['image', 'max:5120'],
            'images' => ['sometimes', 'array', 'max:20'],
            'images.*' => ['image', 'max:5120'],
            'description_media' => ['sometimes', 'array', 'max:10'],
            'description_media.*' => ['file', 'mimes:jpg,jpeg,png,gif,webp,mp4,mov,webm', 'max:51200'],
        ]);

        $specificationNames = $data['specification_names'] ?? [];
        $specificationValues = $data['specification_values'] ?? [];
        if (\count($specificationNames) !== \count($specificationValues)) {
            throw ValidationException::withMessages([
                'specification_values' => 'Mỗi thông số cần có tên và giá trị tương ứng.',
            ]);
        }

        $colors = json_decode($data['colors'] ?? '[]', true);
        $colors = Validator::make(
            ['colors' => $colors],
            [
                'colors' => ['array', 'max:30'],
                'colors.*.name' => ['required', 'string', 'max:50'],
                'colors.*.hex' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
                'colors.*.images' => ['sometimes', 'array', 'max:20'],
                'colors.*.images.*' => ['required', 'string', 'max:2048'],
            ]
        )->validate()['colors'];

        if (! array_is_list($colors)) {
            throw ValidationException::withMessages([
                'colors' => 'Danh sách màu không hợp lệ.',
            ]);
        }
        $existingColorImages = [];
        foreach ($product?->colors ?? [] as $existingColor) {
            foreach ($existingColor['images'] ?? [] as $image) {
                $existingColorImages[] = $image;
            }
        }
        $colorUploads = $request->file('color_images', []);
        foreach ($colorUploads as $index => $uploads) {
            if (! \is_int($index) || ! \array_key_exists($index, $colors)) {
                throw ValidationException::withMessages([
                    'color_images' => 'Ảnh phải thuộc một màu hợp lệ.',
                ]);
            }
        }
        foreach ($colors as $index => $color) {
            $savedImages = $color['images'] ?? [];
            if (! array_is_list($savedImages) || array_diff($savedImages, $existingColorImages) !== []) {
                throw ValidationException::withMessages([
                    'colors' => 'Ảnh màu đã lưu không hợp lệ.',
                ]);
            }
            if (\count($savedImages) + \count($colorUploads[$index] ?? []) > 20) {
                throw ValidationException::withMessages([
                    'color_images' => 'Mỗi màu chỉ được có tối đa 20 ảnh.',
                ]);
            }
        }

        $specifications = [];
        foreach ($specificationNames as $index => $name) {
            $specifications[] = [
                'name' => $name,
                'value' => $specificationValues[$index],
            ];
        }

        $imageUrls = [];
        if ($product) {
            $imageUrls = $product->getImagesAttribute();
        }
        foreach ($request->file('images', []) as $image) {
            $path = $image->store('products/images', 'public');
            if ($path === false) {
                throw new \RuntimeException('Không thể lưu hình ảnh sản phẩm.');
            }
            $imageUrls[] = url('storage/'.$path);
        }

        foreach ($colorUploads as $index => $uploads) {
            foreach ($uploads as $image) {
                $path = $image->store('products/colors', 'public');
                if ($path === false) {
                    throw new \RuntimeException('Không thể lưu hình ảnh cho màu sản phẩm.');
                }
                $colors[$index]['images'][] = url('storage/'.$path);
            }
        }

        $descriptionMediaUrls = [];
        foreach ($request->file('description_media', []) as $index => $media) {
            $path = $media->store('products/descriptions', 'public');
            if ($path === false) {
                throw new \RuntimeException('Không thể lưu hình ảnh hoặc video trong mô tả.');
            }
            $descriptionMediaUrls[$index] = url('storage/'.$path);
        }

        $existingDescriptionMedia = $product
            ? $this->descriptionMediaUrls($product->getAttribute('description'))
            : [];
        $productData = [
            'name' => $data['name'],
            'category' => $data['category'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'status' => $data['status'],
            'description' => $this->sanitizeDescription(
                $data['description'] ?? '',
                $descriptionMediaUrls,
                $existingDescriptionMedia
            ),
            'specifications' => $specifications,
            'colors' => $colors,
            'images' => $imageUrls,
        ];
        foreach (['ngay_nhap_hang', 'ngay_xuat_hang'] as $dateField) {
            if (\array_key_exists($dateField, $data)) {
                $productData[$dateField] = $data[$dateField];
            }
        }

        if ($product) {
            $product->update($productData);
        } else {
            $productData['code'] = $this->productCode();
            $product = Product::create($productData);
        }
    }

    public function show(Product $product)
    {
        return $product;
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'category' => ['sometimes', Rule::in(Product::CATEGORIES)],
            'stock' => 'sometimes|integer|min:0',
            'status' => ['sometimes', Rule::in(['draft', 'active', 'hidden'])],
            'description' => 'nullable|string',
            'specifications' => 'sometimes|array|max:50',
            'specifications.*.name' => 'required|string|max:100',
            'specifications.*.value' => 'required|string|max:255',
            'colors' => 'sometimes|array|max:30',
            'colors.*.name' => 'required|string|max:50',
            'colors.*.hex' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'images' => 'sometimes|array|max:20',
            'images.*' => 'required|string|max:2048',
        ]);

        $product->update($data);

        return $product;
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->noContent();
    }

    private function productCode(): string
    {
        $lastCode = Product::query()
            ->where('ma_hang_hoa', 'like', 'PRD-%')
            ->orderByDesc('ma_hang_hoa')
            ->value('ma_hang_hoa');
        $sequence = preg_match('/^PRD-(\d+)$/', (string) $lastCode, $matches)
            ? (int) $matches[1]
            : 0;

        do {
            $code = 'PRD-'.str_pad((string) ++$sequence, 6, '0', STR_PAD_LEFT);
        } while (Product::query()->whereKey($code)->exists());

        return $code;
    }

    private function descriptionMediaUrls(mixed $html): array
    {
        if (! \is_string($html) || $html === '') {
            return [];
        }

        preg_match_all('/<(?:img|video)\b[^>]*\bsrc=["\']([^"\']+)["\']/i', $html, $matches);
        $storageUrl = url('storage/');

        return array_values(array_filter(
            $matches[1],
            fn (string $source): bool => str_starts_with($source, $storageUrl)
        ));
    }

    private function sanitizeDescription(string $html, array $mediaUrls, array $existingMediaUrls = []): ?string
    {
        if (trim($html) === '') {
            return null;
        }

        foreach ($mediaUrls as $index => $url) {
            $html = str_replace(
                '__DESCRIPTION_MEDIA_'.$index.'__',
                htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                $html
            );
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorMode = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="product-description-root">'.$html.'</div>',
            LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorMode);

        $root = $document->getElementById('product-description-root');
        if (! $root) {
            return null;
        }

        $this->sanitizeDescriptionChildren($root, array_merge($mediaUrls, $existingMediaUrls));

        $sanitized = '';
        foreach ($root->childNodes as $child) {
            $sanitized .= $document->saveHTML($child);
        }

        return $sanitized;
    }

    private function sanitizeDescriptionChildren(DOMNode $parent, array $mediaUrls): void
    {
        $allowedTags = ['p', 'br', 'b', 'strong', 'i', 'em', 'u', 'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'blockquote', 'a', 'img', 'video'];
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (! $child instanceof DOMElement) {
                if ($child->nodeType !== XML_TEXT_NODE) {
                    $parent->removeChild($child);
                }

                continue;
            }

            $tag = strtolower($child->tagName);
            if (! \in_array($tag, $allowedTags, true)) {
                if (\in_array($tag, ['script', 'style', 'iframe', 'object', 'embed'], true)) {
                    $parent->removeChild($child);

                    continue;
                }
                $this->sanitizeDescriptionChildren($child, $mediaUrls);
                while ($child->firstChild) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);

                continue;
            }

            $this->sanitizeDescriptionChildren($child, $mediaUrls);
            $source = $child->getAttribute('src');
            $href = $child->getAttribute('href');
            while ($child->attributes->length > 0) {
                $child->removeAttributeNode($child->attributes->item(0));
            }

            if ($tag === 'img' || $tag === 'video') {
                if (! \in_array($source, $mediaUrls, true)) {
                    $parent->removeChild($child);

                    continue;
                }
                $child->setAttribute('src', $source);
                $child->setAttribute('class', 'description-media');
                if ($tag === 'img') {
                    $child->setAttribute('alt', 'Product description image');
                } else {
                    $child->setAttribute('controls', 'controls');
                    $child->setAttribute('preload', 'metadata');
                    $child->setAttribute('playsinline', 'playsinline');
                }
            } elseif ($tag === 'a') {
                if (preg_match('/^(https?:\/\/|mailto:|\/(?!\/))/i', $href)) {
                    $child->setAttribute('href', $href);
                    $child->setAttribute('rel', 'noopener noreferrer');
                }
            }
        }
    }
}
