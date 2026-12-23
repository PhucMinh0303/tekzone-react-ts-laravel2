import IPhoneProductImage from '../assets/image/product-type/IP_Desk_26.png';
import MacProductImage from '../assets/image/product-type/Mac_Desk_25.png';
import IPadProductImage from '../assets/image/product-type/Ipad_Desk_25.png';
import WatchProductImage from '../assets/image/product-type/Watch_Desk_26.png';
import AirPodProductImage from '../assets/image/product-type/Speaker_Desk_25.png';
import AccessoryProductImage from '../assets/image/product-type/Phukien_Desk_25.png';
import BurgundyImage from '../assets/image/product/iphone-18-pro-max-thumb-200x200.png';
import BlueImage from '../assets/image/product/iphone-18-256gb-xanh-200x200.png';
import WhiteImage from '../assets/image/product/thumb-650x650.png';
import BlackImage from '../assets/image/product/iphone-18-promax-den-thumb-650x650.png';

export const productColors = [
  { name: 'Đỏ Burgundy', hex: '#850d29' },
  { name: 'Xanh', hex: '#aebdcc' },
  { name: 'Trắng', hex: '#d2d2d2' },
  { name: 'Đen', hex: '#080808' },
] as const;

export type ProductColor = typeof productColors[number]['name'];

export const iphoneProMaxColorImages: Record<ProductColor, string> = {
  'Đỏ Burgundy': BurgundyImage,
  Xanh: BlueImage,
  Trắng: WhiteImage,
  Đen: BlackImage,
};

export interface ProductDetail {
  id: number;
  name: string;
  series: string;
  price: number;
  storageOptions: string[];
  image: string;
}

export const products: ProductDetail[] = [
  {
    id: 1,
    name: 'iPhone 18 Pro Max',
    series: 'iPhone 18 Series',
    price: 41990000,
    storageOptions: ['256GB', '512GB', '1TB', '2TB'],
    image: IPhoneProductImage,
  },
  {
    id: 2,
    name: 'iPhone 18 Pro',
    series: 'iPhone 18 Series',
    price: 38990000,
    storageOptions: ['256GB', '512GB', '1TB', '2TB'],
    image: IPhoneProductImage,
  },
  {
    id: 3,
    name: 'iPhone Duo',
    series: 'iPhone Duo',
    price: 64990000,
    storageOptions: ['256GB', '512GB', '1TB', '2TB'],
    image: IPhoneProductImage,
  },
];

export type ProductCategory = 'iphone' | 'mac' | 'ipad' | 'watch' | 'tai-nghe-loa' | 'phu-kien';

const categoryProducts: Record<ProductCategory, ProductDetail[]> = {
  iphone: products,
  mac: products.map((product) => ({
    ...product,
    image: MacProductImage,
    ...(product.id === 1 && {
      name: 'MacBook Neo 13 inch A18 Pro 8GB/256GB',
      series: 'MacBook Neo 13 inch A18 Pro 8GB/256GB',
    }),
  })),
  ipad: products.map((product) => ({
    ...product,
    image: IPadProductImage,
    series: product.id === 3 ? 'iPad Duo' : product.series,
  })),
  watch: products.map((product) => ({ ...product, image: WatchProductImage })),
  'tai-nghe-loa': products.map((product) => ({ ...product, image: AirPodProductImage })),
  'phu-kien': products.map((product) => ({ ...product, image: AccessoryProductImage })),
};

export function getCategoryProducts(category: ProductCategory): ProductDetail[] {
  return categoryProducts[category];
}
