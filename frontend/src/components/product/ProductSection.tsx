import React from 'react';
import { FiChevronLeft, FiChevronRight } from 'react-icons/fi';
import ProductCard, { Product } from './ProductCard';

interface ProductSectionProps {
  title: string;
  icon?: React.ReactNode; // Truyền icon Apple hoặc logo vào đây
  products: Product[];
}

const ProductSection: React.FC<ProductSectionProps> = ({ title, icon, products }) => {
  return (
    <section className="py-8 max-w-[1200px] mx-auto px-4">
      {/* Header của Section */}
      <div className="flex items-center justify-center gap-2 mb-6">
        {icon && <span className="text-2xl">{icon}</span>}
        <h2 className="text-2xl font-bold text-white uppercase">{title}</h2>
      </div>

      {/* Container chứa sản phẩm và nút điều hướng */}
      <div className="relative group">
        {/* Nút Trái */}
        <button className="absolute left-[-20px] top-1/2 -translate-y-1/2 w-8 h-8 bg-[#333] rounded-full flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-gray-600 shadow-md">
          <FiChevronLeft size={20} />
        </button>

        {/* Danh sách sản phẩm (Grid 4 cột trên Desktop) */}
        <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          {products.map((product) => (
            <ProductCard key={product.id} product={product} />
          ))}
        </div>

        {/* Nút Phải */}
        <button className="absolute right-[-20px] top-1/2 -translate-y-1/2 w-8 h-8 bg-[#333] rounded-full flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-gray-600 shadow-md">
          <FiChevronRight size={20} />
        </button>
      </div>
    </section>
  );
};

export default ProductSection;
