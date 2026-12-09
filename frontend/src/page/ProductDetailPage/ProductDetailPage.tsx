import React from 'react';
import { Link, useNavigate, useParams, useSearchParams } from 'react-router-dom';
import ProductGallery from '../../components/product-detail/ProductGallery';
import ProductInfo from '../../components/product-detail/ProductInfo';
import ProductVariants from '../../components/product-detail/ProductVariants';
import ProductPromotion from '../../components/product-detail/ProductPromotion';
import ProductPayment from '../../components/product-detail/ProductPayment';
import ProductPurchase from '../../components/product-detail/ProductPurchase';
import { getCategoryProducts } from '../../data/productDetailData';
import type { ProductCategory } from '../../data/productDetailData';
import './ProductDetailPage.css';
import { useCart } from '../../context/CartContext';


export default function ProductDetailPage({ category = 'iphone' }: { category?: ProductCategory }) {
  const { id } = useParams();
  const [searchParams, setSearchParams] = useSearchParams();
  const [color, setColor] = React.useState('Đỏ Burgundy');
  const navigate = useNavigate();
  const { addToCart } = useCart();
  const product = getCategoryProducts(category).find((item) => String(item.id) === id);

  if (!product) {
    return (
      <main className="product-detail product-detail--empty">
        <h1>Không tìm thấy sản phẩm</h1>
        <Link to={`/${category}`}>Quay lại danh sách sản phẩm</Link>
      </main>
    );
  }

  const requestedStorage = searchParams.get('storage');
  const storage = requestedStorage && product.storageOptions.includes(requestedStorage)
    ? requestedStorage
    : product.storageOptions[0];

  const changeStorage = (value: string) => {
    const nextParams = new URLSearchParams(searchParams);
    nextParams.set('storage', value);
    setSearchParams(nextParams, { replace: true });
  };

  const addProductToCart = () => {
    const nameStorage = product.storageOptions.find((option) => product.name.endsWith(option));
    addToCart({
      id: category === 'iphone' ? String(product.id) : `${category}-${product.id}`,
      name: nameStorage ? `${product.name.slice(0, -nameStorage.length)}${storage}` : product.name,
      price: product.price,
      image: product.image,
      storage,
      color,
      quantity: 1,
      selected: true,
    });
    navigate('/cart');
  };

  return (
    <main className="product-detail">
      <div className="product-detail__content">
        <ProductGallery name={product.name} image={product.image} />
        <div className="product-detail__details">
          <ProductInfo name={product.name} price={product.price} storage={storage}
            storageOptions={product.storageOptions} onStorageChange={changeStorage} />
          <ProductVariants color={color} onColorChange={setColor} />
          <ProductPromotion />
          <ProductPayment />
          <ProductPurchase onBuy={addProductToCart} />
        </div>
      </div>
    </main>
  );
}
