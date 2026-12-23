import React from 'react';
import { FiChevronDown, FiFilter } from 'react-icons/fi';
import { Link } from 'react-router-dom';
import AppleLogo from '../../assets/image/logo/apple_while_images.png';
import AirPodBanner from '../../assets/image/banners/hero_airpod.png';
import { useProducts } from '../../services/productService';
import '../Page.css';

const categories = [
  'AirPods',
  'EarPods',
  'Beats',
  'Harman Kardon',
  'Loa JBL',
  'Loa Sony',
];
const productTypes = ['Tất cả', 'Tai nghe', 'Loa'];

const formatPrice = (price: number) => new Intl.NumberFormat('vi-VN').format(price);

const AirPodPage: React.FC = () => {
  const { products, loading, error } = useProducts('tai-nghe-loa');
  const [selectedProductType, setSelectedProductType] = React.useState('Tất cả');
  const [selectedCategory, setSelectedCategory] = React.useState<string | null>(null);
  const [selectedStorage, setSelectedStorage] = React.useState<string | null>(null);
  const [selectedStorages, setSelectedStorages] = React.useState<Record<string, string>>({});
  const [sortOrder, setSortOrder] = React.useState('featured');
  const [isFilterOpen, setIsFilterOpen] = React.useState(false);

  const visibleProducts = products
    .filter((product) => !selectedCategory || product.name.startsWith(selectedCategory))
    .filter((product) => !selectedStorage || product.storageOptions.includes(selectedStorage))
    .sort((first, second) => {
      if (sortOrder === 'price-ascending') return first.price - second.price;
      if (sortOrder === 'price-descending') return second.price - first.price;
      return 0;
    });

  return (
    <main className="tekzone-page">
      <div className="tekzone-page__content">
        <h1 className="tekzone-page__title"><span aria-hidden="true"><img src={AppleLogo} alt="" width={25} height={25} /></span> AirPods</h1>

        <a className="tekzone-page__banner" href="#airpod-products" aria-label="Khám phá AirPods mới">
          <img src={AirPodBanner} alt="AirPods - Sắm như ý, trả nhẹ ví" />
        </a>

        <div className="tekzone-page__toolbar">
          <div className="tekzone-page__type-tabs" aria-label="Thể loại tai nghe và loa">
            {productTypes.map((productType) => (
              <button
                className={`tekzone-page__type-tab${selectedProductType === productType ? ' is-active' : ''}`}
                key={productType}
                type="button"
                aria-pressed={selectedProductType === productType}
                onClick={() => {
                  setSelectedProductType(productType);
                  setSelectedCategory(null);
                }}
              >
                {productType}
              </button>
            ))}
          </div>

          <div className="tekzone-page__filters tekzone-page__filters--wrap">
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

        <section className="tekzone-page__products" id="mac-products" aria-label="Danh sách Mac">
          {loading ? <p>Đang tải sản phẩm...</p> : error ? <p role="alert">{error}</p> : visibleProducts.length > 0 ? visibleProducts.map((product) => (
            <article className="tekzone-product" key={product.id}>
              <Link className="tekzone-product__link"
                to={`/tai-nghe-loa/${encodeURIComponent(product.id)}?storage=${encodeURIComponent(selectedStorages[product.id] || product.storageOptions[0] || '')}`}
                aria-label={`Xem chi tiết ${product.name}`} />
              <div className="tekzone-product__image">
                {product.image ? <img src={product.image} alt={product.name} /> : <span>Chưa có hình ảnh</span>}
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

export default AirPodPage;
