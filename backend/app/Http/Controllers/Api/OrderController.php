<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'request_id' => ['required', 'uuid'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'regex:/^[0-9]{9,11}$/'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'delivery_method' => ['required', Rule::in(['delivery', 'pickup'])],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:2000'],
            'coupon_code' => ['nullable', Rule::in(['TOPZONE'])],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.product_id' => ['required', 'string', 'max:20'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'items.*.storage' => ['present', 'nullable', 'string', 'max:255'],
            'items.*.color' => ['present', 'nullable', 'string', 'max:50'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);
        $payload = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        $order = DB::transaction(function () use ($data, $payload) {
            $existing = DB::table('store_orders')->where('request_id', $data['request_id'])->first();
            if ($existing) {
                if ($existing->request_payload !== $payload) {
                    throw ValidationException::withMessages([
                        'order' => 'Yêu cầu này đã được sử dụng cho đơn hàng khác. Vui lòng liên hệ cửa hàng để kiểm tra.',
                    ]);
                }

                return $existing;
            }

            $ids = array_column($data['items'], 'product_id');
            $products = Product::query()->whereIn('ma_hang_hoa', $ids)
                ->orderBy('ma_hang_hoa')->lockForUpdate()->get()->keyBy('id');
            $quantities = [];
            $items = [];
            $subtotal = 0;

            foreach ($data['items'] as $item) {
                $product = $products->get($item['product_id']);
                if (! $product || $product->status !== 'active') {
                    throw ValidationException::withMessages(['items' => 'Sản phẩm không còn được bán. Vui lòng kiểm tra giỏ hàng.']);
                }
                $price = (int) round((float) $product->price * 100);
                if ($price !== (int) round((float) $item['unit_price'] * 100)) {
                    throw ValidationException::withMessages(['items' => "Giá của {$product->name} đã thay đổi. Vui lòng thêm lại sản phẩm vào giỏ hàng."]);
                }
                $storage = collect($product->specifications)->first(
                    fn ($specification) => preg_match('/^(dung lượng|bộ nhớ trong|storage)$/iu', trim($specification['name'] ?? ''))
                );
                $validStorage = $storage['value'] ?? '';
                $colorNames = array_column($product->colors ?? [], 'name');
                if (($item['storage'] ?? '') !== $validStorage ||
                    ($colorNames ? ! in_array($item['color'], $colorNames, true) : ! empty($item['color']))) {
                    throw ValidationException::withMessages(['items' => "Phiên bản của {$product->name} không còn khả dụng."]);
                }
                $quantities[$product->id] = ($quantities[$product->id] ?? 0) + $item['quantity'];
                if ($quantities[$product->id] > $product->stock) {
                    throw ValidationException::withMessages(['items' => "{$product->name} không đủ hàng trong kho."]);
                }
                $subtotal += $price * $item['quantity'];
                $items[] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'unit_price' => $price / 100,
                    'quantity' => $item['quantity'],
                    'storage' => $item['storage'] ?? '',
                    'color' => $item['color'] ?? '',
                ];
            }

            foreach ($quantities as $id => $quantity) {
                $product = $products->get($id);
                $product->stock -= $quantity;
                $product->save();
            }

            $discount = ($data['coupon_code'] ?? null) === 'TOPZONE' ? min(10000000, $subtotal) : 0;
            $id = DB::table('store_orders')->insertGetId([
                'request_id' => $data['request_id'],
                'request_payload' => $payload,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? null,
                'delivery_method' => $data['delivery_method'],
                'address' => $data['address'],
                'city' => $data['city'] ?? null,
                'note' => $data['note'] ?? null,
                'coupon_code' => $data['coupon_code'] ?? null,
                'items' => json_encode($items, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                'subtotal' => $subtotal / 100,
                'discount' => $discount / 100,
                'total' => ($subtotal - $discount) / 100,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return DB::table('store_orders')->where('id', $id)->first();
        });

        return response()->json([
            'order_number' => 'TZ'.$order->id,
            'total' => (float) $order->total,
            'status' => $order->status,
        ], 201);
    }
}
