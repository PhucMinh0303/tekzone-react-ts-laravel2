interface ProductInfoProps {
  name: string;
  price: number;
  storage: string;
  storageOptions: string[];
  onStorageChange: (storage: string) => void;
}

export default function ProductInfo({ name, price, storage, storageOptions, onStorageChange }: ProductInfoProps) {
  const nameStorage = storageOptions.find((option) => name.endsWith(option));
  const displayName = nameStorage ? `${name.slice(0, -nameStorage.length)}${storage}` : name;

  return (
    <section className="product-detail__info">
      <h1>{displayName}</h1>
      <p className="product-detail__location">Giá tham khảo tại: Thành phố Hồ Chí Minh</p>
      <p className="product-detail__price">{new Intl.NumberFormat('vi-VN').format(price)}<sup>đ</sup></p>
      {storageOptions.length > 0 && (
      <div className="product-detail__option">
        <h2>Dung lượng</h2>
        <div className="product-detail__storage">
          {storageOptions.map((option) => (
            <button key={option} type="button" className={storage === option ? 'is-active' : ''}
              aria-pressed={storage === option} onClick={() => onStorageChange(option)}>
              {option}
            </button>
          ))}
        </div>
      </div>
      )}
    </section>
  );
}