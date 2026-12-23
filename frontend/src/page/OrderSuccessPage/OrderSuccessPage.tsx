import { useEffect } from 'react';
import { FiCheckCircle } from 'react-icons/fi';
import { Link, Navigate, useLocation, useNavigate } from 'react-router-dom';
import { useCart } from '../../context/CartContext';
import './OrderSuccessPage.css';

interface OrderSuccessState {
  orderNumber: string;
  customer: {
    name: string;
    phone: string;
    address: string;
  };
  total: number;
  clearCart?: boolean;
}

export default function OrderSuccessPage() {
  const location = useLocation();
  const navigate = useNavigate();
  const { clearSelectedItems } = useCart();
  const order = location.state as OrderSuccessState | null;

  useEffect(() => {
    if (order?.clearCart) {
      clearSelectedItems();
      navigate(location.pathname, { replace: true, state: { ...order, clearCart: false } });
    }
  }, [clearSelectedItems, location.pathname, navigate, order]);

  if (!order?.orderNumber) {
    return <Navigate to="/" replace />;
  }

  return (
    <main className="order-success">
      <section className="order-success__card">
        <FiCheckCircle className="order-success__icon" aria-hidden="true" />
        <h1>Đặt hàng thành công!</h1>
        <p>Đơn hàng đang chờ xử lý; chưa có thanh toán trực tuyến.</p>
        <p>Cảm ơn {order.customer.name} đã mua sắm tại TopZone.</p>
        <div className="order-success__details">
          <div><span>Mã đơn hàng</span><strong>{order.orderNumber}</strong></div>
          <div><span>Số điện thoại</span><strong>{order.customer.phone}</strong></div>
          <div><span>Hình thức nhận hàng</span><strong>{order.customer.address}</strong></div>
          <div>
            <span>Tổng thanh toán</span>
            <strong>{new Intl.NumberFormat('vi-VN').format(order.total)}đ</strong>
          </div>
        </div>
        <Link to="/" className="order-success__home">Tiếp tục mua sắm</Link>
      </section>
    </main>
  );
}