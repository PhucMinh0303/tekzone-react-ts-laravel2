import React from 'react';
import HeroBanner from '../components/home/HeroBanner';
import CategorySection from '../components/home/CategorySection';
import ProductSection from '../components/product/ProductSection';
import type { Product } from '../components/product/ProductCard';
import type { NewsItem } from '../components/news/NewsCard';
import TekZoneSection from '../components/news/TekZoneSection'; // Import component TekZoneSection
import { categoryPath, useProducts } from '../services/productService';
import AppleLogo from '../assets/image/logo/apple_while_images.png';


// Mock Data cho các sản phẩm (Dựa trên hình ảnh)
// Bạn sẽ cần thay thế đường dẫn ảnh thật từ thư mục assets của bạn
const HomePage: React.FC = () => {
  const { products, loading, error } = useProducts();
  const cards = (category: 'iphone' | 'watch' | 'headphone' | 'mac' | 'ipad' | 'accessories'): Product[] => products
    .filter((product) => product.category === category)
    .map((product) => ({
      id: product.id,
      name: product.name,
      image: product.image,
      currentPrice: product.price,
      href: `/${categoryPath[product.category]}/${encodeURIComponent(product.id)}`,
    }));
  return (
    // Background tổng thể màu tối giống hình ảnh
    <div className="min-h-screen bg-[#1a1a1a]">
      <main>
        {/* Banner (Nền trắng) */}
        <div className="bg-white">
            <HeroBanner />
        </div>

        {/* Categories (Nền xám đậm) */}
        <CategorySection />

        {/* Danh sách sản phẩm */}
        <div className="py-4">
            {loading && <p>Đang tải sản phẩm...</p>}
            {error && <p role="alert">{error}</p>}
            {/* iPhone Section (Dựa trên ảnh thứ 2) */}
            <ProductSection
                title="iPhone"
                icon={<img src={AppleLogo} alt="Apple Logo" width={24} height={24} />}
                products={cards('iphone')}
            />
            <ProductSection
                title="Mac"
                icon={<img src={AppleLogo} alt="Apple Logo" width={24} height={24} />}
                products={cards('mac')}
            />
            <ProductSection
                title="iPad"
                icon={<img src={AppleLogo} alt="Apple Logo" width={24} height={24} />}
                products={cards('ipad')}
            />
            {/* Watch Section */}
            <ProductSection
                title="Watch"
                icon={<img src={AppleLogo} alt="Apple Logo" width={24} height={24} />}
                products={cards('watch')}
            />

            {/* Tai nghe, Loa Section */}
            <ProductSection
                title="Tai nghe, Loa"
                icon={<img src={AppleLogo} alt="Apple Logo" width={24} height={24} />}
                products={cards('headphone')}
            />
            <ProductSection
                title="Phụ kiện"
                icon={<img src={AppleLogo} alt="Apple Logo" width={24} height={24} />}
                products={cards('accessories')}
            />



            {/* Mac Section ... */}
            {/* iPad Section ... */}
            {/* Thêm phần TekZone ở đây */}

        </div>
        <TekZoneSection newsList={mockNews} />
      </main>
    </div>
  );
};

const mockNews: NewsItem[] = [
  {
    id: 'n1',
    title: 'Code Dandy\'s World mới nhất tháng 11/2026 cập nhật liên tục',
    image: 'https://via.placeholder.com/400x225/1a1a1a/ffffff?text=Code+Dandy', // Thay bằng ảnh thật
    timeAgo: '1 giờ trước',
    link: '#'
  },
  {
    id: 'n2',
    title: 'Code Rider World mới nhất tháng 11/2026 cập nhật liên tục',
    image: 'https://via.placeholder.com/400x225/1a1a1a/ffffff?text=Code+Rider', // Thay bằng ảnh thật
    timeAgo: '1 giờ trước',
    link: '#'
  },
  {
    id: 'n3',
    title: 'Code Fisch tháng 11/2026 mới nhất cập nhật liên tục, cách nhập code Fisch để nhận quà tặng hấp dẫn',
    image: 'https://via.placeholder.com/400x225/1a1a1a/ffffff?text=Code+Fisch', // Thay bằng ảnh thật
    timeAgo: '1 giờ trước',
    link: '#'
  }
];

export default HomePage;
