import React from 'react';
import { FiChevronDown, FiFilter } from 'react-icons/fi';
import AppleLogo from '../../assets/image/logo/apple_while_images.png';
import AccessoryBanner from '../../assets/image/banners/hero.png';
import AccessoryProductImage from '../../assets/image/product-type/Phukien_Desk_25.png';
import '../Page.css';

type MacProduct = {
  id: number;
  name: string;
  series: string;
  price: number;
  storageOptions: string[];
  image: string;
};

const products: MacProduct[] = [
  {
    id: 1,
    name: 'iPhone 18 Pro Max',
    series: 'iPhone 18 Series',
    price: 41990000,
    storageOptions: ['256GB', '512GB', '1TB', '2TB'],
    image: AccessoryProductImage,
  },
  {
    id: 2,
    name: 'iPhone 18 Pro',
    series: 'iPhone 18 Series',
    price: 38990000,
    storageOptions: ['256GB', '512GB', '1TB', '2TB'],
    image: AccessoryProductImage,
  },
  {
    id: 3,
    name: 'iPhone Duo',
    series: 'iPhone Duo',
    price: 64990000,
    storageOptions: ['256GB', '512GB', '1TB', '2TB'],
    image: AccessoryProductImage,
  },
];

const categories = [
  'iPhone 18 Series',
  'iPhone Duo',
  'iPhone 17 Series',
  'iPhone Air Series',
  'iPhone 16 Series',
  'iPhone 15 Series',
];

const formatPrice = (price: number) => new Intl.NumberFormat('vi-VN').format(price);

const AccessoryPage: React.FC = () => {
  const [selectedCategory, setSelectedCategory] = React.useState<string | null>(null);
  const [selectedStorage, setSelectedStorage] = React.useState<string | null>(null);
  const [selectedStorages, setSelectedStorages] = React.useState<Record<number, string>>({});
  const [sortOrder, setSortOrder] = React.useState('featured');
  const [isFilterOpen, setIsFilterOpen] = React.useState(false);

  const visibleProducts = products
    .filter((product) => !selectedCategory || product.series === selectedCategory)
    .filter((product) => !selectedStorage || product.storageOptions.includes(selectedStorage))
    .sort((first, second) => {
      if (sortOrder === 'price-ascending') return first.price - second.price;
      if (sortOrder === 'price-descending') return second.price - first.price;
      return first.id - second.id;
    });

  return (
    <main className="tekzone-page">
      <div className="tekzone-page__content">
        <h1 className="tekzone-page__title"><span aria-hidden="true"><img src={AppleLogo} alt="" width={25} height={25} /></span> Phụ kiện</h1>

        <a className="tekzone-page__banner" href="#accessory-products" aria-label="Khám phá Phụ kiện mới">
          <img src={AccessoryBanner} alt="Phụ kiện - Sắm như ý, trả nhẹ ví" />
        </a>

        <div className="tekzone-page__toolbar">
          <div className="tekzone-page__filters">
            <button
              className={`tekzone-page__filter-button${isFilterOpen ? ' is-active' : ''}`}
              type="button"
              aria-expanded={isFilterOpen}
              onClick={() => setIsFilterOpen((isOpen) => !isOpen)}
            >
              <FiFilter aria-hidden="true" />
              Lọc
            </button>
            {categories.map((category) => (
              <button
                className={`tekzone-page__category${selectedCategory === category ? ' is-active' : ''}`}
                key={category}
                type="button"
                aria-pressed={selectedCategory === category}
                onClick={() => setSelectedCategory((current) => current === category ? null : category)}
              >
                {category}
              </button>
            ))}
          </div>

          <div className="tekzone-page__sort">
            <span>Sắp xếp theo:</span>
            <label className="tekzone-page__sort-select">
              <span className="sr-only">Sắp xếp sản phẩm</span>
              <select value={sortOrder} onChange={(event) => setSortOrder(event.target.value)}>
                <option value="featured">Nổi bật</option>
                <option value="price-ascending">Giá thấp</option>
                <option value="price-descending">Giá cao</option>
              </select>
              <FiChevronDown aria-hidden="true" />
            </label>
          </div>

          {isFilterOpen && (
            <div className="tekzone-page__filter-menu">
              <span>Dung lượng</span>
              <button
                type="button"
                className={!selectedStorage ? 'is-active' : ''}
                aria-pressed={!selectedStorage}
                onClick={() => setSelectedStorage(null)}
              >
                Tất cả
              </button>
              {['256GB', '512GB', '1TB', '2TB'].map((storage) => (
                <button
                  type="button"
                  className={selectedStorage === storage ? 'is-active' : ''}
                  aria-pressed={selectedStorage === storage}
                  key={storage}
                  onClick={() => setSelectedStorage((current) => current === storage ? null : storage)}
                >
                  {storage}
                </button>
              ))}
            </div>
          )}
        </div>

        <section className="tekzone-page__products" id="accessory-products" aria-label="Danh sách Phụ kiện">
          {visibleProducts.length > 0 ? visibleProducts.map((product) => (
            <article className="tekzone-product" key={product.id}>
              <span className="tekzone-product__badge">Mới</span>
              <div className="tekzone-product__image">
                <img src={product.image} alt={product.name} />
              </div>
              <div className="tekzone-product__storage" aria-label={`Dung lượng ${product.name}`}>
                {product.storageOptions.map((storage) => (
                  <button
                    className={selectedStorages[product.id] === storage ? 'is-active' : ''}
                    type="button"
                    aria-pressed={selectedStorages[product.id] === storage}
                    key={storage}
                    onClick={() => setSelectedStorages((current) => ({
                      ...current,
                      [product.id]: storage,
                    }))}
                  >
                    {storage}
                  </button>
                ))}
              </div>
              <h2 className="tekzone-product__name">{product.name}</h2>
              <p className="tekzone-product__price">{formatPrice(product.price)}<sup>đ</sup></p>
            </article>
          )) : (
            <p className="tekzone-page__empty">Không tìm thấy sản phẩm phù hợp.</p>
          )}
        </section>
      </div>
    </main>
  );
};

export default AccessoryPage;
