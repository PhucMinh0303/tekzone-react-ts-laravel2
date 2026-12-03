import React from 'react';
import HeroBanner from '../components/home/HeroBanner';
import CategorySection from '../components/home/CategorySection';
import ProductSection from '../components/product/ProductSection';
import type { Product } from '../components/product/ProductCard';
import type { NewsItem } from '../components/news/NewsCard';
import TekZoneSection from '../components/news/TekZoneSection'; // Import component TekZoneSection


// Mock Data cho các sản phẩm (Dựa trên hình ảnh)
// Bạn sẽ cần thay thế đường dẫn ảnh thật từ thư mục assets của bạn
const mockWatchProducts: Product[] = [
  { id: 'w1', name: 'Apple Watch Series 12 GPS 42mm viền nhôm dây silcone', image: 'https://via.placeholder.com/150', currentPrice: 9450000, oldPrice: 10990000, discountPercent: 14, isNew: true },
  { id: 'w2', name: 'Apple Watch Series 12 GPS 42mm viền nhôm dây silcone', image: 'https://via.placeholder.com/150', currentPrice: 10590000, oldPrice: 12490000, discountPercent: 15, isNew: true },
  { id: 'w3', name: 'Apple Watch SE 3 GPS + Cellular 44mm viền nhôm dây thể thao', image: 'https://via.placeholder.com/150', currentPrice: 8500000, oldPrice: 9990000, discountPercent: 15, isNew: true },
  { id: 'w4', name: 'Apple Watch Series 12 GPS + Cellular 42mm viền nhôm dây silcone', image: 'https://via.placeholder.com/150', currentPrice: 12490000, oldPrice: 14490000, discountPercent: 14, isNew: true },
];

const mockAudioProducts: Product[] = [
  { id: 'a1', name: 'AirPods 5', image: 'https://via.placeholder.com/150', currentPrice: 3410000, oldPrice: 3790000, discountPercent: 10, isNew: true },
  { id: 'a2', name: 'AirPods 5 sạc không dây', image: 'https://via.placeholder.com/150', currentPrice: 3690000, oldPrice: 4090000, discountPercent: 10, isNew: true },
  { id: 'a3', name: 'Tai nghe Bluetooth Apple AirPods Pro 3 sạc MagSafe', image: 'https://via.placeholder.com/150', currentPrice: 5710000, oldPrice: 6390000, discountPercent: 11, isNew: true },
  { id: 'a4', name: 'EarPods jack cắm USB-C', image: 'https://via.placeholder.com/150', currentPrice: 495000, oldPrice: 550000, discountPercent: 10 },
];

const mockIphoneProducts: Product[] = [
  { id: 'i1', name: 'iPhone 18 Pro Max 256GB', image: 'https://via.placeholder.com/150', currentPrice: 40990000, oldPrice: 42990000, discountPercent: 5, isNew: true },
  { id: 'i2', name: 'iPhone 18 Pro 256GB', image: 'https://via.placeholder.com/150', currentPrice: 37990000, oldPrice: 39990000, discountPercent: 5, isNew: true },
  { id: 'i3', name: 'iPhone 18 Pro Max 512GB', image: 'https://via.placeholder.com/150', currentPrice: 47490000, oldPrice: 48990000, discountPercent: 3, isNew: true },
  { id: 'i4', name: 'iPhone 18 Pro 512GB', image: 'https://via.placeholder.com/150', currentPrice: 44490000, oldPrice: 45990000, discountPercent: 3, isNew: true },
];

const HomePage: React.FC = () => {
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
            {/* Watch Section */}
            <ProductSection
                title="Watch"
                icon={<span></span>}
                products={mockWatchProducts}
            />

            {/* Tai nghe, Loa Section */}
            <ProductSection
                title="Tai nghe, Loa"
                products={mockAudioProducts}
            />

            {/* iPhone Section (Dựa trên ảnh thứ 2) */}
            <ProductSection
                title="iPhone"
                icon={<span></span>}
                products={mockIphoneProducts}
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
