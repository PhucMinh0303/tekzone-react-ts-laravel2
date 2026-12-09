import { useState } from 'react';
import { FiChevronDown, FiChevronRight, FiTag } from 'react-icons/fi';

interface CartCouponProps {
  discount: number;
  onApply: (code: string) => boolean;
}

export default function CartCoupon({ discount, onApply }: CartCouponProps) {
  const [isOpen, setIsOpen] = useState(false);
  const [code, setCode] = useState('');
  const [message, setMessage] = useState('');

  const submitCoupon = () => {
    const applied = onApply(code.trim());
    setMessage(applied ? 'Đã áp dụng mã giảm 100.000đ.' : 'Mã không hợp lệ. Vui lòng nhập TOPZONE.');
  };

  return (
    <section className={`cart-card cart-coupon${isOpen ? ' is-open' : ''}`}>
      <button
        className="cart-coupon__toggle"
        type="button"
        onClick={() => setIsOpen((open) => !open)}
        aria-expanded={isOpen}
      >
        <FiTag aria-hidden="true" />
        <span>{discount > 0 ? 'Đã áp dụng mã giảm giá' : 'Mã giảm'}</span>
        {isOpen ? <FiChevronDown aria-hidden="true" /> : <FiChevronRight aria-hidden="true" />}
      </button>
      {isOpen && (
        <div className="cart-coupon__form">
          <label htmlFor="cart-coupon-code">Nhập mã giảm giá</label>
          <div>
            <input
              id="cart-coupon-code"
              value={code}
              onChange={(event) => setCode(event.target.value)}
              placeholder="Nhập TOPZONE"
            />
            <button type="button" onClick={submitCoupon}>Áp dụng</button>
          </div>
          {message && <p role="status">{message}</p>}
        </div>
      )}
    </section>
  );
}