import { FiBox } from 'react-icons/fi';

interface ProductPurchaseProps {
  onBuy: () => void;
  stock: number;
}

export default function ProductPurchase({ onBuy, stock }: ProductPurchaseProps) {
  return (
    <section className="product-detail__purchase" aria-label="Mua sản phẩm">
      <p className="product-detail__availability"><FiBox aria-hidden="true" /> {stock > 0 ? `Còn ${stock} sản phẩm` : 'Hết hàng'}</p>
      <button type="button" className="product-detail__buy" onClick={onBuy} disabled={stock <= 0}>Mua ngay</button>
      <button type="button" className="product-detail__installment" disabled>
        <strong>Mua trả chậm 0%</strong>
        <span>Chưa hỗ trợ đặt hàng trả chậm</span>
      </button>
    </section>
  );
}