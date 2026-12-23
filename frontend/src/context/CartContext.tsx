// context/CartContext.tsx
import { createContext, useCallback, useContext, useEffect, useState } from 'react';
import type { ReactNode } from 'react';

export interface CartItem {
  id: string;
  name: string;
  price: number;
  image: string;
  storage: string;
  color: string;
  quantity: number;
  selected: boolean;
  promotions?: string[];
}

interface CartContextType {
  cartItems: CartItem[];
  cartCount: number; // <-- THÊM MỚI
  addToCart: (item: CartItem) => void;
  removeItem: (id: string, storage: string, color: string) => void;
  updateQuantity: (id: string, storage: string, color: string, delta: number) => void;
  toggleSelect: (id: string, storage: string, color: string) => void;
  setAllSelected: (selected: boolean) => void;
  clearSelectedItems: () => void;
}

const CartContext = createContext<CartContextType | null>(null);

export const CartProvider = ({ children }: { children: ReactNode }) => {
  const [cartItems, setCartItems] = useState<CartItem[]>(() => {
    try {
      const saved = localStorage.getItem('tekzone-cart');
      if (!saved) return [];
      const items: unknown = JSON.parse(saved);
      if (!Array.isArray(items) || !items.every((item) =>
        item && typeof item.id === 'string' && typeof item.name === 'string' &&
        typeof item.image === 'string' && typeof item.storage === 'string' &&
        typeof item.color === 'string' && typeof item.price === 'number' &&
        Number.isFinite(item.price) && item.price >= 0 &&
        Number.isInteger(item.quantity) && item.quantity > 0 && typeof item.selected === 'boolean'
      )) throw new Error('Dữ liệu giỏ hàng không hợp lệ');
      return items;
    } catch (error) {
      console.error('Không thể đọc giỏ hàng:', error);
      return [];
    }
  });

  useEffect(() => {
    try {
      localStorage.setItem('tekzone-cart', JSON.stringify(cartItems));
    } catch (error) {
      console.error('Không thể lưu giỏ hàng:', error);
    }
  }, [cartItems]);

  // 1. Tính tổng số lượng sản phẩm trong giỏ
  const cartCount = cartItems.reduce((total, item) => total + item.quantity, 0);

  const addToCart = (newItem: CartItem) => {
    setCartItems((prev) => {
      const existingIndex = prev.findIndex(
        (item) =>
          item.id === newItem.id &&
          item.storage === newItem.storage &&
          item.color === newItem.color
      );

      if (existingIndex > -1) {
        // Đã có -> tăng số lượng
        const updated = [...prev];
        updated[existingIndex] = {
          ...updated[existingIndex],
          quantity: updated[existingIndex].quantity + newItem.quantity,
        };
        return updated;
      }
      // Chưa có -> thêm mới
      return [...prev, newItem];
    });
  };

  const removeItem = (id: string, storage: string, color: string) => {
    setCartItems((prev) =>
      prev.filter((item) => !(item.id === id && item.storage === storage && item.color === color))
    );
  };

  const updateQuantity = (id: string, storage: string, color: string, delta: number) => {
    setCartItems((prev) =>
      prev.map((item) => {
        if (item.id === id && item.storage === storage && item.color === color) {
          const newQuantity = Math.max(1, item.quantity + delta);
          return { ...item, quantity: newQuantity };
        }
        return item;
      })
    );
  };

  const toggleSelect = (id: string, storage: string, color: string) => {
    setCartItems((prev) =>
      prev.map((item) => {
        if (item.id === id && item.storage === storage && item.color === color) {
          return { ...item, selected: !item.selected };
        }
        return item;
      })
    );
  };

  const setAllSelected = (selected: boolean) => {
    setCartItems((prev) => prev.map((item) => ({ ...item, selected })));
  };

  const clearSelectedItems = useCallback(() => {
    setCartItems((prev) => prev.filter((item) => !item.selected));
  }, []);

  return (
    <CartContext.Provider
      value={{
        cartItems,
        cartCount,
        addToCart,
        removeItem,
        updateQuantity,
        toggleSelect,
        setAllSelected,
        clearSelectedItems,
      }}
    >
      {children}
    </CartContext.Provider>
  );
};

// The provider and its consumer hook intentionally share this context module.
// eslint-disable-next-line react-refresh/only-export-components
export const useCart = () => {
  const context = useContext(CartContext);
  if (!context) throw new Error('useCart must be used within CartProvider');
  return context;
};
