const offers = [
  { bank: 'VPBank', detail: 'Trả thẳng giảm 2 triệu' },
  { bank: 'VPBank', detail: 'Trả góp giảm 2 triệu' },
  { bank: 'HSBC', detail: 'Trả thẳng giảm 2 triệu' },
];

export default function ProductPayment() {
  return (
    <section className="product-detail__panel">
      <h2>Khuyến mãi thanh toán</h2>
      <p className="product-detail__panel-note">Ưu đãi minh họa, áp dụng khi thanh toán 1 sản phẩm</p>
      <div className="product-detail__offers">
        {offers.map((offer) => (
          <div className="product-detail__offer" key={`${offer.bank}-${offer.detail}`}>
            <strong>{offer.bank}</strong>
            <span>{offer.detail}</span>
          </div>
        ))}
      </div>
    </section>
  );
}