import { useMemo, useRef, useState } from 'react';
import type { FormEvent } from 'react';
import { Link, Navigate, useLocation, useNavigate } from 'react-router-dom';
import { useCart } from '../../context/CartContext';
import type { DeliveryMethod } from '../../components/cart/CartDelivery';
import { createOrder } from '../../services/orderService';
import './CheckoutPage.css';

interface CheckoutLocationState {
  deliveryMethod?: DeliveryMethod;
  couponCode?: string | null;
}

export default function CheckoutPage() {
  const { cartItems } = useCart();
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const requestId = useRef<string | null>(null);
  const location = useLocation();
  const navigate = useNavigate();
  const state = (location.state as CheckoutLocationState | null) ?? {};
  const selectedItems = useMemo(() => cartItems.filter((item) => item.selected), [cartItems]);
  const subtotal = selectedItems.reduce((sum, item) => sum + item.price * item.quantity, 0);
  const discount = state.couponCode === 'TOPZONE' ? Math.min(100000, subtotal) : 0;

  if (selectedItems.length === 0) {
    return <Navigate to="/cart" replace />;
  }

  const submitOrder = async (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    if (submitting) return;
    const formData = new FormData(event.currentTarget);
    const customer = {
      name: String(formData.get('name') ?? ''),
      phone: String(formData.get('phone') ?? ''),
      address: state.deliveryMethod === 'pickup'
        ? 'Nhận tại cửa hàng TopZone'
        : String(formData.get('address') ?? ''),
    };
    setSubmitting(true);
    setError(null);
    try {
      requestId.current ??= crypto.randomUUID();
      const order = await createOrder({
        request_id: requestId.current,
        customer_name: customer.name,
        customer_phone: customer.phone,
        customer_email: String(formData.get('email') ?? '').trim() || null,
        delivery_method: state.deliveryMethod ?? 'delivery',
        address: customer.address,
        city: String(formData.get('city') ?? ''),
        note: String(formData.get('note') ?? ''),
        coupon_code: state.couponCode ?? null,
        items: selectedItems.map((item) => ({
          product_id: item.id, quantity: item.quantity, storage: item.storage,
          color: item.color, unit_price: item.price,
        })),
      });
      navigate('/order-success', {
        replace: true,
        state: { orderNumber: order.order_number, customer, total: order.total, clearCart: true },
      });
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Không thể tạo đơn hàng. Vui lòng thử lại.');
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <main className="checkout-page">
      <div className="checkout-page__container">
        <Link className="checkout-page__back" to="/cart">‹ Quay lại giỏ hàng</Link>
        <h1>Thông tin đặt hàng</h1>
        <div className="checkout-page__layout">
          <form className="checkout-form" onSubmit={submitOrder}>
            <section className="checkout-card">
              <h2>Thông tin người mua</h2>
              <label>
                Họ và tên
                <input name="name" autoComplete="name" required placeholder="Nhập họ và tên" />
              </label>
              <label>
                Số điện thoại
                <input
                  name="phone"
                  type="tel"
                  autoComplete="tel"
                  pattern="[0-9]{9,11}"
                  required
                  placeholder="Nhập số điện thoại"
                />
              </label>
              <label>
                Email (không bắt buộc)
                <input name="email" type="email" autoComplete="email" maxLength={255} placeholder="Nhập email" />
              </label>
            </section>
            <section className="checkout-card">
              <h2>{state.deliveryMethod === 'pickup' ? 'Nhận hàng tại cửa hàng' : 'Địa chỉ nhận hàng'}</h2>
              {state.deliveryMethod === 'pickup' ? (
                <p className="checkout-form__pickup">TopZone - Thành phố Hồ Chí Minh</p>
              ) : (
                <>
                  <label>
                    Địa chỉ
                    <input name="address" autoComplete="street-address" required placeholder="Số nhà, tên đường" />
                  </label>
                  <div className="checkout-form__row">
                    <label>
                      Tỉnh / Thành phố
                      <select name="city" defaultValue="Thành phố Hồ Chí Minh">
                        <option>Thành phố Hồ Chí Minh</option>
                        <option>Hà Nội</option>
                        <option>Đà Nẵng</option>
                      </select>
                    </label>
                    <label>
                      Ghi chú
                      <input name="note" placeholder="Không bắt buộc" />
                    </label>
                  </div>
                </>
              )}
            </section>
            {error && <p role="alert">{error}</p>}
            <button className="checkout-form__submit" type="submit" disabled={submitting}>
              {submitting ? 'Đang tạo đơn hàng...' : 'Hoàn tất đặt hàng'}
            </button>
          </form>

          <aside className="checkout-card checkout-order">
            <h2>Đơn hàng của bạn</h2>
            {selectedItems.map((item) => (
              <div className="checkout-order__item" key={`${item.id}-${item.storage}-${item.color}`}>
                {item.image && <img src={item.image} alt="" />}
                <div>
                  <strong>{item.name}</strong>
                  <span>{item.storage} / {item.color} · SL: {item.quantity}</span>
                </div>
              </div>
            ))}
            <div className="checkout-order__total">
              <span>Tổng thanh toán</span>
              <strong>{new Intl.NumberFormat('vi-VN').format(subtotal - discount)}đ</strong>
            </div>
          </aside>
        </div>
      </div>
    </main>
  );
}