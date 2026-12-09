import { FiChevronRight } from 'react-icons/fi';

export type DeliveryMethod = 'delivery' | 'pickup';

interface CartDeliveryProps {
  method: DeliveryMethod;
  onChange: (method: DeliveryMethod) => void;
}

export default function CartDelivery({ method, onChange }: CartDeliveryProps) {
  return (
    <section className="cart-card cart-delivery" aria-label="Hình thức nhận hàng">
      <div className="cart-delivery__options">
        <label>
          <input
            type="radio"
            name="delivery-method"
            checked={method === 'delivery'}
            onChange={() => onChange('delivery')}
          />
          Giao tận nơi
        </label>
        <label>
          <input
            type="radio"
            name="delivery-method"
            checked={method === 'pickup'}
            onChange={() => onChange('pickup')}
          />
          Nhận tại siêu thị
        </label>
      </div>
      <button type="button" className="cart-delivery__location">
        <span>{method === 'delivery' ? 'Thành phố Hồ Chí Minh' : 'Chọn siêu thị nhận hàng'}</span>
        <span className="cart-delivery__hint">
          {method === 'delivery' ? 'Vui lòng cung cấp thông tin nhận hàng' : 'Chọn cửa hàng gần bạn'}
        </span>
        <FiChevronRight aria-hidden="true" />
      </button>
    </section>
  );
}