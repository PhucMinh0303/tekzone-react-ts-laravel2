import React from 'react';
import { FiChevronLeft, FiChevronRight } from 'react-icons/fi';
import ProductCard from './ProductCard';
import type { Product } from './ProductCard';
import './ProductSection.css';

interface ProductSectionProps {
  title: string;
  icon?: React.ReactNode; // Truyền icon Apple hoặc logo vào đây
  products: Product[];
}

const ProductSection: React.FC<ProductSectionProps> = ({ title, icon, products }) => {
  const railRef = React.useRef<HTMLDivElement>(null);

  const scrollProducts = (direction: -1 | 1) => {
    const rail = railRef.current;
    if (rail) {
      rail.scrollBy({ left: direction * rail.clientWidth * 0.8, behavior: 'smooth' });
    }
  };

  return (
    <section className="product-section" aria-label={title}>
      <div className="product-section__content">
        <div className="product-section__heading">
          {icon && <span className="product-section__icon" aria-hidden="true">{icon}</span>}
          <h2>{title}</h2>
        </div>

        <div className="product-section__carousel">
          <button
            className="product-section__arrow product-section__arrow--previous"
            type="button"
            aria-label={`Sản phẩm ${title} trước đó`}
            onClick={() => scrollProducts(-1)}
          >
            <FiChevronLeft size={20} />
          </button>

          <div className="product-section__rail" ref={railRef}>
            {products.map((product) => (
              <ProductCard key={product.id} product={product} />
            ))}
          </div>

          <button
            className="product-section__arrow product-section__arrow--next"
            type="button"
            aria-label={`Sản phẩm ${title} tiếp theo`}
            onClick={() => scrollProducts(1)}
          >
            <FiChevronRight size={20} />
          </button>
        </div>
      </div>
    </section>
  );
};

export default ProductSection;
