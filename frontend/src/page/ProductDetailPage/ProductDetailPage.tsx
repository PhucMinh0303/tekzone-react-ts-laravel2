import React from 'react';
import { Link, useNavigate, useParams, useSearchParams } from 'react-router-dom';
import ProductGallery from '../../components/product-detail/ProductGallery';
import ProductInfo from '../../components/product-detail/ProductInfo';
import ProductVariants from '../../components/product-detail/ProductVariants';
import ProductPromotion from '../../components/product-detail/ProductPromotion';
import ProductPayment from '../../components/product-detail/ProductPayment';
import ProductPurchase from '../../components/product-detail/ProductPurchase';
import ProductTabs from '../../components/product-detail/ProductTabs';
import { useProduct } from '../../services/productService';
import type { ProductCategory } from '../../services/productService';
import './ProductDetailPage.css';
import { useCart } from '../../context/CartContext';


export default function ProductDetailPage({ category = 'iphone' }: { category?: ProductCategory }) {
  const { id } = useParams();
  const [searchParams, setSearchParams] = useSearchParams();
  const [selectedColor, setColor] = React.useState('');
  const navigate = useNavigate();
  const { addToCart } = useCart();
  const { product, loading, error } = useProduct(id, category);

  if (loading || (product && product.id !== id)) {
    return <main className="product-detail product-detail--empty">Đang tải sản phẩm...</main>;
  }

  if (error) {
    return <main className="product-detail product-detail--empty" role="alert">{error}</main>;
  }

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
    : product.storageOptions[0] ?? '';
  const color = product.colors.find((item) => item.name === selectedColor) ?? product.colors[0];
  const image = color?.images?.[0] ?? product.image;
  const images = [...new Set([...(color?.images ?? []), ...product.images])];
  if (images.length === 0 && image) images.push(image);

  const changeStorage = (value: string) => {
    const nextParams = new URLSearchParams(searchParams);
    nextParams.set('storage', value);
    setSearchParams(nextParams, { replace: true });
  };

  const addProductToCart = () => {
    const nameStorage = product.storageOptions.find((option) => product.name.endsWith(option));
    addToCart({
      id: product.id,
      name: nameStorage ? `${product.name.slice(0, -nameStorage.length)}${storage}` : product.name,
      price: product.price,
      image,
      storage,
      color: color?.name ?? '',
      quantity: 1,
      selected: true,
    });
    navigate('/cart');
  };

  return (
    <main className="product-detail">
      <div className="product-detail__content">
        <ProductGallery key={`${product.id}-${color?.name ?? ''}`} name={product.name} images={images} />
        <div className="product-detail__details">
          <ProductInfo name={product.name} price={product.price} storage={storage}
            storageOptions={product.storageOptions} onStorageChange={changeStorage} />
          <ProductVariants color={color?.name ?? ''} colors={product.colors} onColorChange={setColor} />
          <ProductPromotion />
          <ProductPayment />
          <ProductPurchase onBuy={addProductToCart} stock={product.stock} />
        </div>
      </div>
      <ProductTabs key={`${category}-${product.id}`} product={product} />
    </main>
  );
}
