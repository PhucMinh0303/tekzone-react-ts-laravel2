const promotions = [
  'Phiếu mua hàng Apple Watch trị giá 1.500.000đ',
  'Phiếu mua hàng MacBook Air, MacBook Pro, iMac trị giá 1.500.000đ',
  'Phiếu mua hàng Apple Watch SE trị giá 800.000đ',
  'Phiếu mua hàng MacBook Neo trị giá 1.000.000đ',
  'Phiếu mua hàng sim data trị giá 500.000đ',
  'Phiếu mua hàng AirPods trị giá 500.000đ',
];

export default function ProductPromotion() {
  return (
    <section className="product-detail__panel">
      <h2>Khuyến mãi</h2>
      <p className="product-detail__panel-note">Thông tin khuyến mãi minh họa</p>
      <ul className="product-detail__promotions">
        {promotions.map((promotion) => <li key={promotion}>{promotion}</li>)}
      </ul>
    </section>
  );
}