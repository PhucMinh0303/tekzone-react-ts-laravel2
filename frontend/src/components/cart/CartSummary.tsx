import { Link } from 'react-router-dom';

interface CartSummaryProps {
  subtotal: number;
  discount: number;
  canCheckout: boolean;
  onCheckout: () => void;
}

const formatPrice = (price: number) =>
  `${new Intl.NumberFormat('vi-VN').format(price)}đ`;

export default function CartSummary({
  subtotal,
  discount,
  canCheckout,
  onCheckout,
}: CartSummaryProps) {
  return (
    <section className="cart-card cart-summary" aria-labelledby="cart-summary-title">
      <h2 id="cart-summary-title">Chi tiết thanh toán</h2>
      <div className="cart-summary__row">
        <span>Tổng tiền hàng</span>
        <strong>{formatPrice(subtotal)}</strong>
      </div>
      {discount > 0 && (
        <div className="cart-summary__row cart-summary__discount">
          <span>Giảm giá</span>
          <strong>−{formatPrice(discount)}</strong>
        </div>
      )}
      <div className="cart-summary__row cart-summary__total">
        <span>Tổng thanh toán</span>
        <strong>{formatPrice(Math.max(0, subtotal - discount))}</strong>
      </div>
      {canCheckout ? (
        <button type="button" className="cart-summary__submit" onClick={onCheckout}>
          Đặt mua
        </button>
      ) : (
        <button type="button" className="cart-summary__submit" disabled>
          Đặt mua
        </button>
      )}
      {!canCheckout && subtotal > 0 && (
        <p className="cart-summary__note">Chọn ít nhất một sản phẩm để tiếp tục.</p>
      )}
      {subtotal === 0 && (
        <p className="cart-summary__note"><Link to="/iphone">Tiếp tục mua sắm</Link></p>
      )}
    </section>
  );
}