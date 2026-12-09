import { FiPlus, FiTrash2 } from 'react-icons/fi';

interface CartQuantityProps {
  quantity: number;
  onDecrease: () => void;
  onIncrease: () => void;
  onRemove: () => void;
}

export default function CartQuantity({
  quantity,
  onDecrease,
  onIncrease,
  onRemove,
}: CartQuantityProps) {
  return (
    <div className="cart-quantity" aria-label="Số lượng sản phẩm">
      <button type="button" onClick={onRemove} aria-label="Xóa sản phẩm">
        <FiTrash2 aria-hidden="true" />
      </button>
      <button
        type="button"
        onClick={onDecrease}
        disabled={quantity <= 1}
        aria-label="Giảm số lượng"
      >
        −
      </button>
      <span aria-live="polite">{quantity}</span>
      <button type="button" onClick={onIncrease} aria-label="Tăng số lượng">
        <FiPlus aria-hidden="true" />
      </button>
    </div>
  );
}