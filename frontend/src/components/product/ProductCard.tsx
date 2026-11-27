import React from 'react';

export interface Product {
  id: string;
  name: string;
  image: string;
  currentPrice: number;
  oldPrice: number;
  discountPercent: number;
  isNew?: boolean;
}

interface ProductCardProps {
  product: Product;
}

const ProductCard: React.FC<ProductCardProps> = ({ product }) => {
  // Hàm format tiền tệ VNĐ
  const formatPrice = (price: number) => {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(price);
  };

  return (
    <div className="bg-[#2a2a2a] rounded-xl p-4 flex flex-col relative group cursor-pointer hover:bg-[#333] transition-colors border border-transparent hover:border-gray-600">
      {/* Nhãn Mới */}
      {product.isNew && (
        <span className="absolute top-3 left-3 bg-yellow-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full z-10">
          Mới
        </span>
      )}

      {/* Ảnh sản phẩm */}
      <div className="h-40 w-full flex items-center justify-center mb-4">
        <img
          src={product.image}
          alt={product.name}
          className="max-h-full max-w-full object-contain transition-transform duration-300 group-hover:scale-105"
        />
      </div>

      {/* Tên sản phẩm */}
      <h3 className="text-white text-sm font-medium mb-2 line-clamp-2 min-h-[40px]">
        {product.name}
      </h3>

      {/* Giá */}
      <div className="mt-auto">
        <div className="flex items-center gap-2 mb-1">
          <span className="text-white font-bold text-base">
            {formatPrice(product.currentPrice)}
          </span>
          <span className="text-gray-500 text-xs line-through">
            {formatPrice(product.oldPrice)}
          </span>
        </div>
        <span className="text-red-500 text-xs font-semibold">
          -{product.discountPercent}%
        </span>
      </div>
    </div>
  );
};

export default ProductCard;
