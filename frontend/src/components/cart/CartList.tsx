import { FiChevronLeft } from 'react-icons/fi';
import { Link } from 'react-router-dom';
import type { CartItem as CartItemData } from '../../context/CartContext';
import CartItem from './CartItem';
import CartPromotion from './CartPromotion';

interface CartListProps {
  items: CartItemData[];
  onSelectAll: (selected: boolean) => void;
  onSelect: (item: CartItemData) => void;
  onDecrease: (item: CartItemData) => void;
  onIncrease: (item: CartItemData) => void;
  onRemove: (item: CartItemData) => void;
  onClear: () => void;
}

export default function CartList({
  items,
  onSelectAll,
  onSelect,
  onDecrease,
  onIncrease,
  onRemove,
  onClear,
}: CartListProps) {
  const allSelected = items.length > 0 && items.every((item) => item.selected);
  const selectedCount = items.filter((item) => item.selected).length;

  return (
    <section className="cart-card cart-list">
      <div className="cart-list__heading">
        <Link to="/" className="cart-back"><FiChevronLeft aria-hidden="true" /> Giỏ hàng</Link>
        <h2>Danh sách sản phẩm</h2>
        <div className="cart-list__select-all">
          <label>
            <input
              className="cart-checkbox"
              type="checkbox"
              checked={allSelected}
              onChange={(event) => onSelectAll(event.target.checked)}
            />
            Chọn tất cả
          </label>
          <span>Đã chọn: <strong>{selectedCount} sản phẩm</strong></span>
        </div>
      </div>

      {items.length > 0 ? (
        <>
          <div className="cart-list__items">
            {items.map((item) => (
              <div className="cart-list__item-wrap" key={`${item.id}-${item.storage}-${item.color}`}>
                <CartItem
                  item={item}
                  onSelect={() => onSelect(item)}
                  onDecrease={() => onDecrease(item)}
                  onIncrease={() => onIncrease(item)}
                  onRemove={() => onRemove(item)}
                />
                <CartPromotion />
              </div>
            ))}
          </div>
          <button type="button" className="cart-list__clear" onClick={onClear}>
            Xóa tất cả sản phẩm
          </button>
        </>
      ) : (
        <div className="cart-empty">
          <span aria-hidden="true">🛒</span>
          <p>Giỏ hàng của bạn đang trống</p>
          <Link to="/iphone">Tiếp tục mua sắm</Link>
        </div>
      )}
    </section>
  );
}