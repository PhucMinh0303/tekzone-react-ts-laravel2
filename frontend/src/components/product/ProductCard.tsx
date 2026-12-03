import React from 'react';
import './ProductCard.css';

export interface Product {
  id: string;
  name: string;
  image: string;
  currentPrice: number;
  oldPrice: number;
  discountPercent: number;
  isNew?: boolean;
  storageOptions?: string[];
  status?: string;
}

interface ProductCardProps {
  product: Product;
}

const ProductCard: React.FC<ProductCardProps> = ({ product }) => {
  const formatPrice = (price: number) => {
    return new Intl.NumberFormat('vi-VN').format(price);
  };

  return (
    <article className="product-card">
      {product.isNew && (
        <span className="product-card__badge">
          Mới
        </span>
      )}

      <div className="product-card__image-wrap">
        <img
          className="product-card__image"
          src={product.image}
          alt={product.name}
        />
      </div>

      <h3 className="product-card__name">{product.name}</h3>

      <div className="product-card__pricing">
        <strong className="product-card__price">{formatPrice(product.currentPrice)}<sup>đ</sup></strong>
        <span className="product-card__old-price">{formatPrice(product.oldPrice)}<sup>đ</sup></span>
        <span className="product-card__discount">-{product.discountPercent}%</span>
      </div>
    </article>
  );
};

export default ProductCard;
