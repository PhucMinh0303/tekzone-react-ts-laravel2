import { useEffect, useState } from 'react';

export type ProductCategory = 'iphone' | 'mac' | 'ipad' | 'watch' | 'tai-nghe-loa' | 'phu-kien';

export interface CatalogProduct {
  id: string;
  name: string;
  category: 'iphone' | 'mac' | 'ipad' | 'watch' | 'headphone' | 'accessories';
  price: string | number;
  stock: number;
  description: string | null;
  specifications: { name: string; value: string }[];
  colors: { name: string; hex: string; images?: string[] }[] | null;
  images: string[];
}

export interface ProductDetail extends Omit<CatalogProduct, 'price' | 'colors'> {
  price: number;
  colors: NonNullable<CatalogProduct['colors']>;
  image: string;
  storageOptions: string[];
}

const apiBase = (import.meta.env.VITE_API_BASE_URL || '/api').replace(/\/$/, '');
const apiCategories: Record<ProductCategory, CatalogProduct['category']> = {
  iphone: 'iphone',
  mac: 'mac',
  ipad: 'ipad',
  watch: 'watch',
  'tai-nghe-loa': 'headphone',
  'phu-kien': 'accessories',
};

export const categoryPath: Record<CatalogProduct['category'], ProductCategory> = {
  iphone: 'iphone',
  mac: 'mac',
  ipad: 'ipad',
  watch: 'watch',
  headphone: 'tai-nghe-loa',
  accessories: 'phu-kien',
};

function toProduct(product: CatalogProduct): ProductDetail {
  const storage = product.specifications.find((item) =>
    /^(dung lượng|bộ nhớ trong|storage)$/i.test(item.name.trim())
  );
  return {
    ...product,
    price: Number(product.price),
    colors: product.colors ?? [],
    image: product.images[0] ?? product.colors?.[0]?.images?.[0] ?? '',
    storageOptions: storage ? [storage.value] : [],
  };
}

interface ProductState {
  products: ProductDetail[];
  loading: boolean;
  error: string | null;
}

export function useProducts(category?: ProductCategory): ProductState {
  const [state, setState] = useState<ProductState>({ products: [], loading: true, error: null });

  useEffect(() => {
    const controller = new AbortController();
    fetch(`${apiBase}/catalog/products`, { signal: controller.signal, headers: { Accept: 'application/json' } })
      .then((response) => {
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        return response.json() as Promise<CatalogProduct[]>;
      })
      .then((products) => setState({
        products: products.filter((product) => !category || product.category === apiCategories[category]).map(toProduct),
        loading: false,
        error: null,
      }))
      .catch((error: unknown) => {
        if (!controller.signal.aborted) {
          setState({ products: [], loading: false, error: `Không thể tải sản phẩm: ${String(error)}` });
        }
      });
    return () => controller.abort();
  }, [category]);

  return state;
}

export function useProduct(id: string | undefined, category: ProductCategory) {
  const requestKey = `${category}:${id ?? ''}`;
  const [state, setState] = useState<{ key: string; product: ProductDetail | null; loading: boolean; error: string | null }>({
    key: '', product: null, loading: true, error: null,
  });

  useEffect(() => {
    const controller = new AbortController();
    if (!id) return () => controller.abort();
    fetch(`${apiBase}/catalog/products/${encodeURIComponent(id)}`, {
      signal: controller.signal, headers: { Accept: 'application/json' },
    })
      .then((response) => {
        if (response.status === 404) return null;
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        return response.json() as Promise<CatalogProduct>;
      })
      .then((product) => setState({
        product: product && product.category === apiCategories[category] ? toProduct(product) : null,
        key: requestKey, loading: false, error: null,
      }))
      .catch((error: unknown) => {
        if (!controller.signal.aborted) {
          setState({ key: requestKey, product: null, loading: false, error: `Không thể tải sản phẩm: ${String(error)}` });
        }
      });
    return () => controller.abort();
  }, [id, category, requestKey]);

  return state.key === requestKey ? state : { product: null, loading: true, error: null };
}
