import React, { useEffect, useState, createContext, useContext } from 'react';
import { Product } from '../utils/api';
export interface CartItem extends Product {
  quantity: number;
  selectedColor: string;
}
interface CartContextType {
  items: CartItem[];
  addToCart: (product: Product, quantity: number, selectedColor: string) => void;
  removeFromCart: (id: string, selectedColor: string) => void;
  updateQuantity: (id: string, selectedColor: string, quantity: number) => void;
  cartTotal: number;
  cartCount: number;
}
const CartContext = createContext<CartContextType | undefined>(undefined);
export const CartProvider = ({ children }: {children: ReactNode;}) => {
  const [items, setItems] = useState<CartItem[]>(() => {
    try {
      const savedCart = localStorage.getItem('cart');
      return savedCart ? JSON.parse(savedCart) : [];
    } catch {
      return [];
    }
  });
  useEffect(() => {
    localStorage.setItem('cart', JSON.stringify(items));
  }, [items]);
  const addToCart = (
  product: Product,
  quantity: number,
  selectedColor: string) =>
  {
    setItems((prevItems) => {
      const existingIndex = prevItems.findIndex(
        (item) =>
        item.id === product.id && item.selectedColor === selectedColor
      );
      if (existingIndex >= 0) {
        const newItems = [...prevItems];
        newItems[existingIndex].quantity += quantity;
        return newItems;
      }
      return [
      ...prevItems,
      {
        ...product,
        quantity,
        selectedColor
      }];

    });
  };
  const removeFromCart = (id: string, selectedColor: string) => {
    setItems((prev) =>
    prev.filter(
      (item) => !(item.id === id && item.selectedColor === selectedColor)
    )
    );
  };
  const updateQuantity = (
  id: string,
  selectedColor: string,
  quantity: number) =>
  {
    if (quantity <= 0) {
      removeFromCart(id, selectedColor);
      return;
    }
    setItems((prev) =>
    prev.map((item) =>
    item.id === id && item.selectedColor === selectedColor ?
    {
      ...item,
      quantity
    } :
    item
    )
    );
  };
  const cartTotal = items.reduce((t, i) => t + i.price * i.quantity, 0);
  const cartCount = items.reduce((c, i) => c + i.quantity, 0);
  return (
    <CartContext.Provider
      value={{
        items,
        addToCart,
        removeFromCart,
        updateQuantity,
        cartTotal,
        cartCount
      }}>
      
      {children}
    </CartContext.Provider>);

};
export const useCart = () => {
  const context = useContext(CartContext);
  if (!context) throw new Error('useCart must be used within a CartProvider');
  return context;
};