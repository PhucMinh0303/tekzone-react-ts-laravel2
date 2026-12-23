interface OrderRequest {
  request_id: string;
  customer_name: string;
  customer_phone: string;
  customer_email: string | null;
  delivery_method: 'delivery' | 'pickup';
  address: string;
  city: string;
  note: string;
  coupon_code: string | null;
  items: { product_id: string; quantity: number; storage: string; color: string; unit_price: number }[];
}

interface OrderResponse {
  order_number: string;
  total: number;
  status: string;
}

export async function createOrder(order: OrderRequest): Promise<OrderResponse> {
  const apiBase = (import.meta.env.VITE_API_BASE_URL || '/api').replace(/\/$/, '');
  const response = await fetch(`${apiBase}/orders`, {
    method: 'POST',
    headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
    body: JSON.stringify(order),
  });
  if (!response.ok) {
    const body: unknown = await response.json();
    if (typeof body === 'object' && body !== null && 'errors' in body &&
      typeof body.errors === 'object' && body.errors !== null) {
      const message = Object.values(body.errors).flat().find((value): value is string => typeof value === 'string');
      if (message) throw new Error(message);
    }
    throw new Error(`Không thể tạo đơn hàng (HTTP ${response.status}).`);
  }
  const result: unknown = await response.json();
  if (typeof result !== 'object' || result === null ||
    !('order_number' in result) || typeof result.order_number !== 'string' || !result.order_number ||
    !('total' in result) || typeof result.total !== 'number' || !Number.isFinite(result.total) || result.total < 0 ||
    !('status' in result) || result.status !== 'pending') {
    throw new Error('Phản hồi đơn hàng không hợp lệ. Vui lòng liên hệ cửa hàng để kiểm tra trước khi đặt lại.');
  }
  return { order_number: result.order_number, total: result.total, status: result.status };
}