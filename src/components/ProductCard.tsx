import React from 'react';
import { Link } from 'react-router-dom';
import { Star, ShoppingCart } from 'lucide-react';
import { Product } from '../utils/api';
import { formatCurrency } from '../utils/currency';
import { motion } from 'framer-motion';
interface ProductCardProps {
  product: Product;
}
export const ProductCard = ({ product }: ProductCardProps) => {
  return (
    <motion.div
      whileHover={{
        y: -8,
        scale: 1.02
      }}
      whileTap={{ scale: 0.98 }}
      className="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 border border-slate-100 overflow-hidden flex flex-col h-full group relative">
      
      {/* Gradient overlay on hover */}
      <div className="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-2xl z-10" />
      
      <Link
        to={`/product/${product.id}`}
        className="relative block aspect-square overflow-hidden bg-gradient-to-br from-slate-50 to-slate-100 p-8 z-20">
        
        {product.isOnSale &&
        <motion.div
          initial={{ scale: 0 }}
          animate={{ scale: 1 }}
          className="absolute top-4 left-4 bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs font-black px-3 py-2 rounded-full shadow-lg z-20 animate-pulse">
            🔥 SALE
          </motion.div>
        }
        {product.isNewArrival && !product.isOnSale &&
        <motion.div
          initial={{ scale: 0 }}
          animate={{ scale: 1 }}
          className="absolute top-4 left-4 bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-xs font-black px-3 py-2 rounded-full shadow-lg z-20">
            ✨ NEW
          </motion.div>
        }
        
        <motion.img
          initial={false}
          whileHover={{
            scale: 1.1,
            rotate: 2
          }}
          transition={{
            duration: 0.6,
            ease: "easeOut"
          }}
          src={product.image}
          alt={product.name}
          className="w-full h-full object-contain mix-blend-multiply drop-shadow-sm" />
        
      </Link>

      <div className="p-6 flex flex-col flex-grow relative z-20">
        <div className="text-xs font-bold text-blue-600 uppercase tracking-wider mb-2 bg-blue-50 px-2 py-1 rounded-full w-fit">
          {product.brand}
        </div>
        
        <Link to={`/product/${product.id}`} className="block mb-3">
          <h3 className="font-bold text-slate-900 text-lg leading-tight group-hover:text-blue-600 transition-colors duration-300 line-clamp-2">
            {product.name}
          </h3>
        </Link>

        <div className="flex items-center gap-2 mb-4">
          <div className="flex items-center gap-1 bg-yellow-50 px-2 py-1 rounded-full">
            <Star className="fill-yellow-400 text-yellow-400" size={14} />
            <span className="text-sm font-bold text-yellow-700">
              {product.rating}
            </span>
          </div>
          <span className="text-xs text-slate-500">({Math.floor(Math.random() * 500) + 50} reviews)</span>
        </div>

        <div className="mt-auto flex items-center justify-between">
          <div className="flex flex-col">
            {product.isOnSale && product.originalPrice ?
            <>
                <span className="text-sm text-slate-400 line-through font-medium">
                  {formatCurrency(product.originalPrice)}
                </span>
                <div className="flex items-center gap-2">
                  <span className="text-2xl font-black text-red-600">
                    {formatCurrency(product.price)}
                  </span>
                  <span className="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-full">
                    SAVE {Math.round(((product.originalPrice - product.price) / product.originalPrice) * 100)}%
                  </span>
                </div>
              </> :

            <span className="text-2xl font-black text-slate-900">
                {formatCurrency(product.price)}
              </span>
            }
          </div>
          
          <motion.div
            whileHover={{ scale: 1.05 }}
            whileTap={{ scale: 0.95 }}
            className="flex-1 ml-3"
          >
            <Link
              to={`/product/${product.id}`}
              className="flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-3 rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl font-bold text-sm w-full"
              aria-label="View Details">
              
              <ShoppingCart size={18} />
              <span>View</span>
            </Link>
          </motion.div>
        </div>
      </div>
    </motion.div>);

};
// Legacy alias
export const PhoneCard = ProductCard;