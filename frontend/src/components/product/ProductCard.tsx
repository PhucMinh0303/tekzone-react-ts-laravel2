import React from 'react';
import { Link } from 'react-router-dom';
import './ProductCard.css';

export interface Product {
  id: string;
  name: string;
  image: string;
  currentPrice: number;
  oldPrice?: number;
  discountPercent?: number;
  href?: string;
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
      {product.href && <Link className="product-card__link" to={product.href} aria-label={`Xem chi tiết ${product.name}`} />}
      {product.isNew && (
        <span className="product-card__badge">
          Mới
        </span>
      )}

      <div className="product-card__image-wrap">
        {product.image ? <img
          className="product-card__image"
          src={product.image}
          alt={product.name}
        /> : <span>Chưa có hình ảnh</span>}
      </div>

      <h3 className="product-card__name">{product.name}</h3>

      <div className="product-card__pricing">
        <strong className="product-card__price">{formatPrice(product.currentPrice)}<sup>đ</sup></strong>
        {product.oldPrice != null && <span className="product-card__old-price">{formatPrice(product.oldPrice)}<sup>đ</sup></span>}
        {product.discountPercent != null && <span className="product-card__discount">-{product.discountPercent}%</span>}
      </div>
    </article>
  );
};

export default ProductCard;
