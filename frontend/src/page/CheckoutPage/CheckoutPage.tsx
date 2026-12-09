import { useMemo } from 'react';
import type { FormEvent } from 'react';
import { Link, Navigate, useLocation, useNavigate } from 'react-router-dom';
import { useCart } from '../../context/CartContext';
import type { DeliveryMethod } from '../../components/cart/CartDelivery';
import './CheckoutPage.css';

interface CheckoutLocationState {
  deliveryMethod?: DeliveryMethod;
  discount?: number;
}

export default function CheckoutPage() {
  const { cartItems } = useCart();
  const location = useLocation();
  const navigate = useNavigate();
  const state = (location.state as CheckoutLocationState | null) ?? {};
  const selectedItems = useMemo(() => cartItems.filter((item) => item.selected), [cartItems]);
  const subtotal = selectedItems.reduce((sum, item) => sum + item.price * item.quantity, 0);
  const discount = Math.min(state.discount ?? 0, subtotal);

  if (selectedItems.length === 0) {
    return <Navigate to="/cart" replace />;
  }

  const submitOrder = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    const formData = new FormData(event.currentTarget);
    const customer = {
      name: String(formData.get('name') ?? ''),
      phone: String(formData.get('phone') ?? ''),
      address: state.deliveryMethod === 'pickup'
        ? 'Nhận tại cửa hàng TopZone'
        : String(formData.get('address') ?? ''),
    };
    const orderNumber = `TZ${Date.now().toString().slice(-8)}`;
    navigate('/order-success', {
      replace: true,
      state: {
        orderNumber,
        customer,
        items: selectedItems,
        total: subtotal - discount,
      },
    });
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
            <button className="checkout-form__submit" type="submit">Hoàn tất đặt hàng</button>
          </form>

          <aside className="checkout-card checkout-order">
            <h2>Đơn hàng của bạn</h2>
            {selectedItems.map((item) => (
              <div className="checkout-order__item" key={`${item.id}-${item.storage}-${item.color}`}>
                <img src={item.image} alt="" />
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