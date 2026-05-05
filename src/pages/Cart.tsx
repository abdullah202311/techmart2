import React from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { motion, AnimatePresence } from 'framer-motion';
import { Trash2, Minus, Plus, ArrowRight, ShoppingBag } from 'lucide-react';
import { useCart } from '../components/CartContext';
import { formatCurrency } from '../utils/currency';
export const Cart = () => {
  const { items, removeFromCart, updateQuantity, cartTotal } = useCart();
  const navigate = useNavigate();
  const shippingCost = cartTotal > 100 ? 0 : 15;
  const tax = cartTotal * 0.08;
  const finalTotal = cartTotal + shippingCost + tax;
  if (items.length === 0) {
    return (
      <motion.div
        initial={{
          opacity: 0
        }}
        animate={{
          opacity: 1
        }}
        className="min-h-[70vh] flex flex-col items-center justify-center bg-slate-50 px-4">
        
        <div className="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center text-blue-500 mb-6">
          <ShoppingBag size={48} />
        </div>
        <h2 className="text-3xl font-bold text-slate-900 mb-4">
          Your cart is empty
        </h2>
        <p className="text-slate-500 mb-8 text-center max-w-md">
          Looks like you haven't added any products yet. Discover our latest
          deals across smartphones, accessories, and more.
        </p>
        <Link
          to="/shop"
          className="px-8 py-4 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors shadow-lg shadow-blue-600/30 flex items-center gap-2">
          
          Start Shopping <ArrowRight size={20} />
        </Link>
      </motion.div>);

  }
  return (
    <motion.div
      initial={{
        opacity: 0
      }}
      animate={{
        opacity: 1
      }}
      className="min-h-screen bg-slate-50 py-12">
      
      <div className="w-full px-4 sm:px-6 lg:px-8">
        <h1 className="text-5xl font-bold text-slate-900 mb-2">
          Shopping Cart
        </h1>
        <p className="text-lg text-slate-500 mb-8">
          {items.length} item{items.length !== 1 ? 's' : ''} in your cart
        </p>

        <div className="flex flex-col lg:flex-row gap-10">
          {/* Cart Items */}
          <div className="flex-1">
            <div className="bg-white rounded-xl border border-slate-200 overflow-hidden">
              <div className="hidden sm:grid grid-cols-12 gap-4 p-5 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                <div className="col-span-6">Product</div>
                <div className="col-span-3 text-center">Quantity</div>
                <div className="col-span-2 text-right">Total</div>
                <div className="col-span-1"></div>
              </div>

              <div className="divide-y divide-slate-100">
                <AnimatePresence>
                  {items.map((item) =>
                  <motion.div
                    key={`${item.id}-${item.selectedColor}`}
                    layout
                    initial={{
                      opacity: 0,
                      y: 20
                    }}
                    animate={{
                      opacity: 1,
                      y: 0
                    }}
                    exit={{
                      opacity: 0,
                      x: -100
                    }}
                    className="p-5 grid grid-cols-1 sm:grid-cols-12 gap-5 items-center">
                    
                      <div className="sm:col-span-6 flex items-center gap-4">
                        <Link
                        to={`/product/${item.id}`}
                        className="w-20 h-20 shrink-0 bg-slate-50 rounded-lg p-2 border border-slate-100">
                        
                          <img
                          src={item.image}
                          alt={item.name}
                          className="w-full h-full object-contain mix-blend-multiply" />
                        
                        </Link>
                        <div className="min-w-0">
                          <span className="text-xs font-bold text-blue-600 uppercase">
                            {item.brand}
                          </span>
                          <Link
                          to={`/product/${item.id}`}
                          className="block font-semibold text-slate-900 hover:text-blue-600 transition-colors truncate">
                          
                            {item.name}
                          </Link>
                          <p className="text-xs text-slate-500 mt-0.5">
                            {item.selectedColor} · {formatCurrency(item.price)} each
                          </p>
                          <div className="sm:hidden mt-2 font-bold text-slate-900">
                            {formatCurrency(item.price * item.quantity)}
                          </div>
                        </div>
                      </div>

                      <div className="sm:col-span-3 flex justify-start sm:justify-center">
                        <div className="flex items-center border border-slate-200 rounded-lg bg-white h-9 w-24">
                          <button
                          onClick={() =>
                          updateQuantity(
                            item.id,
                            item.selectedColor,
                            item.quantity - 1
                          )
                          }
                          className="w-7 h-full flex items-center justify-center text-slate-500 hover:text-slate-900 hover:bg-slate-50 rounded-l-lg transition-colors">
                          
                            <Minus size={14} />
                          </button>
                          <span className="flex-1 text-center font-medium text-slate-900 text-sm">
                            {item.quantity}
                          </span>
                          <button
                          onClick={() =>
                          updateQuantity(
                            item.id,
                            item.selectedColor,
                            item.quantity + 1
                          )
                          }
                          className="w-7 h-full flex items-center justify-center text-slate-500 hover:text-slate-900 hover:bg-slate-50 rounded-r-lg transition-colors">
                          
                            <Plus size={14} />
                          </button>
                        </div>
                      </div>

                      <div className="hidden sm:block sm:col-span-2 text-right font-bold text-slate-900">
                        {formatCurrency(item.price * item.quantity)}
                      </div>

                      <div className="sm:col-span-1 flex justify-end">
                        <button
                        onClick={() =>
                        removeFromCart(item.id, item.selectedColor)
                        }
                        className="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                        aria-label="Remove item">
                        
                          <Trash2 size={18} />
                        </button>
                      </div>
                    </motion.div>
                  )}
                </AnimatePresence>
              </div>
            </div>
          </div>

          {/* Order Summary */}
          <div className="w-full lg:w-80 shrink-0">
            <div className="bg-white rounded-xl border border-slate-200 p-6 sticky top-24">
              <h2 className="text-lg font-bold text-slate-900 mb-5">
                Order Summary
              </h2>

              <div className="space-y-3 text-sm mb-5">
                <div className="flex justify-between text-slate-600">
                  <span>Subtotal</span>
                  <span className="font-medium text-slate-900">
                    {formatCurrency(cartTotal)}
                  </span>
                </div>
                <div className="flex justify-between text-slate-600">
                  <span>Shipping</span>
                  <span className="font-medium text-slate-900">
                    {shippingCost === 0 ? (
                      <span className="text-green-600">Free</span>
                    ) : (
                      formatCurrency(shippingCost)
                    )}
                  </span>
                </div>
                <div className="flex justify-between text-slate-600">
                  <span>Estimated Tax</span>
                  <span className="font-medium text-slate-900">
                    {formatCurrency(tax)}
                  </span>
                </div>
              </div>

              {shippingCost > 0 &&
              <div className="bg-blue-50 text-blue-700 text-xs font-medium px-3 py-2 rounded-lg mb-4">
                  Add {formatCurrency(100 - cartTotal)} more for free shipping!
                </div>
              }

              <div className="border-t border-slate-100 pt-4 mb-5">
                <div className="flex justify-between">
                  <span className="text-base font-bold text-slate-900">
                    Total
                  </span>
                  <span className="text-xl font-bold text-blue-600">
                    {formatCurrency(finalTotal)}
                  </span>
                </div>
              </div>

              <button
                onClick={() => navigate('/checkout')}
                className="w-full py-4 bg-slate-900 text-white font-semibold rounded-lg hover:bg-slate-800 transition-colors">
                Proceed to Checkout
              </button>

              <div className="mt-4 text-center">
                <Link
                  to="/shop"
                  className="text-sm text-blue-600 font-medium hover:text-blue-700 transition-colors inline-flex items-center gap-1">
                  
                  <ArrowRight size={14} className="rotate-180" /> Continue
                  Shopping
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </motion.div>);

};