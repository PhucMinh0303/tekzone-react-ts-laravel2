import { FiGift } from 'react-icons/fi';

const gifts = [
  'Phiếu mua hàng 1,500,000đ mua Apple Watch (S11, S10, Ultra 3)(Mới) tại Topzone, TGDĐ, ĐMX',
  'Phiếu mua hàng Macbook Air, Macbook Pro, iMac trị giá 1,500,000đ',
  'Phiếu mua hàng Apple Watch SE trị giá 800,000đ',
  'Phiếu mua hàng Macbook Neo trị giá 1,000,000đ',
  'Phiếu mua hàng mệnh giá 500,000đ áp dụng mua sim data 1 năm sử dụng',
  'PMH Tai nghe Airpods trị giá 500,000đ',
  'Phiếu mua hàng mua đơn hàng Ốp lưng, Miếng dán từ 500,000đ trị giá 150,000đ',
  'Phiếu mua hàng mua Bảo vệ màn hình, Bảo hành nâng cao NCC PV trị giá 100,000đ',
];

export default function CartPromotion() {
  return (
    <section className="cart-promotions" aria-label="Quà tặng và khuyến mãi">
      <h3><FiGift aria-hidden="true" /> Quà tặng cùng sản phẩm</h3>
      <ul>
        {gifts.map((gift) => (
          <li key={gift}>
            <span>{gift}</span>
            <span className="cart-promotions__quantity">SL: 1</span>
          </li>
        ))}
      </ul>
    </section>
  );
}