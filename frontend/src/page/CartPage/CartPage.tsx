import { useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import CartCoupon from '../../components/cart/CartCoupon';
import CartDelivery, { type DeliveryMethod } from '../../components/cart/CartDelivery';
import CartList from '../../components/cart/CartList';
import CartSummary from '../../components/cart/CartSummary';
import { useCart } from '../../context/CartContext';
import './CartPage.css';

const COUPON_CODE = 'TOPZONE';
const COUPON_DISCOUNT = 100000;

export default function CartPage() {
  const {
    cartItems,
    removeItem,
    updateQuantity,
    toggleSelect,
    setAllSelected,
    clearSelectedItems,
  } = useCart();
  const [deliveryMethod, setDeliveryMethod] = useState<DeliveryMethod>('delivery');
  const [couponApplied, setCouponApplied] = useState(false);
  const navigate = useNavigate();

  const selectedItems = useMemo(
    () => cartItems.filter((item) => item.selected),
    [cartItems],
  );
  const subtotal = selectedItems.reduce((sum, item) => sum + item.price * item.quantity, 0);
  const discount = couponApplied ? Math.min(COUPON_DISCOUNT, subtotal) : 0;

  const applyCoupon = (code: string) => {
    const valid = code.toUpperCase() === COUPON_CODE && subtotal > 0;
    setCouponApplied(valid);
    return valid;
  };

  const goToCheckout = () => {
    navigate('/checkout', { state: { deliveryMethod, couponCode: couponApplied ? COUPON_CODE : null } });
  };

  return (
    <main className="cart-page">
      <div className="cart-page__layout">
        <CartList
          items={cartItems}
          onSelectAll={setAllSelected}
          onSelect={(item) => toggleSelect(item.id, item.storage, item.color)}
          onDecrease={(item) => updateQuantity(item.id, item.storage, item.color, -1)}
          onIncrease={(item) => updateQuantity(item.id, item.storage, item.color, 1)}
          onRemove={(item) => removeItem(item.id, item.storage, item.color)}
          onClear={clearSelectedItems}
        />
        <aside className="cart-page__sidebar">
          <CartDelivery method={deliveryMethod} onChange={setDeliveryMethod} />
          <CartCoupon discount={discount} onApply={applyCoupon} />
          <CartSummary
            subtotal={subtotal}
            discount={discount}
            canCheckout={selectedItems.length > 0}
            onCheckout={goToCheckout}
          />
        </aside>
      </div>
    </main>
  );
}