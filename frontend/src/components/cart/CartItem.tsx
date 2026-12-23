import { FiChevronRight } from 'react-icons/fi';
import type { CartItem as CartItemData } from '../../context/CartContext';
import CartQuantity from './CartQuantity';

interface CartItemProps {
  item: CartItemData;
  onSelect: () => void;
  onDecrease: () => void;
  onIncrease: () => void;
  onRemove: () => void;
}

const formatPrice = (price: number) =>
  `${new Intl.NumberFormat('vi-VN').format(price)}đ`;

export default function CartItem({
  item,
  onSelect,
  onDecrease,
  onIncrease,
  onRemove,
}: CartItemProps) {
  return (
    <article className="cart-item">
      <input
        className="cart-checkbox"
        type="checkbox"
        checked={item.selected}
        onChange={onSelect}
        aria-label={`Chọn ${item.name}`}
      />
      {item.image && <img className="cart-item__image" src={item.image} alt={item.name} />}
      <div className="cart-item__details">
        <h3>{item.name}</h3>
        {(item.storage || item.color) && <button type="button" className="cart-item__variant">
          {[item.storage, item.color].filter(Boolean).join(' / ')}
          <FiChevronRight aria-hidden="true" />
        </button>}
        <strong className="cart-item__price">{formatPrice(item.price)}</strong>
        <CartQuantity
          quantity={item.quantity}
          onDecrease={onDecrease}
          onIncrease={onIncrease}
          onRemove={onRemove}
        />
      </div>
    </article>
  );
}