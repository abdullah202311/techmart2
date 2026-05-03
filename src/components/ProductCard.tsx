import React from 'react';
import { Link } from 'react-router-dom';
import { Star, ShoppingCart } from 'lucide-react';
import { Product } from '../utils/api';
import { motion } from 'framer-motion';
interface ProductCardProps {
  product: Product;
}
export const ProductCard = ({ product }: ProductCardProps) => {
  return (
    <motion.div
      whileHover={{
        y: -5
      }}
      className="bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-100 overflow-hidden flex flex-col h-full group">
      
      <Link
        to={`/product/${product.id}`}
        className="relative block aspect-square overflow-hidden bg-slate-50 p-6">
        
        {product.isOnSale &&
        <div className="absolute top-4 left-4 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded z-10">
            SALE
          </div>
        }
        {product.isNewArrival && !product.isOnSale &&
        <div className="absolute top-4 left-4 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded z-10">
            NEW
          </div>
        }
        <motion.img
          initial={false}
          whileHover={{
            scale: 1.05
          }}
          transition={{
            duration: 0.4
          }}
          src={product.image}
          alt={product.name}
          className="w-full h-full object-contain mix-blend-multiply" />
        
      </Link>

      <div className="p-5 flex flex-col flex-grow">
        <div className="text-xs font-semibold text-blue-600 uppercase tracking-wider mb-1">
          {product.brand}
        </div>
        <Link to={`/product/${product.id}`} className="block mb-2">
          <h3 className="font-semibold text-slate-900 text-base leading-tight group-hover:text-blue-600 transition-colors line-clamp-2">
            {product.name}
          </h3>
        </Link>

        <div className="flex items-center gap-1 mb-4">
          <Star className="fill-yellow-400 text-yellow-400" size={14} />
          <span className="text-sm font-medium text-slate-700">
            {product.rating}
          </span>
        </div>

        <div className="mt-auto flex items-center justify-between">
          <div className="flex flex-col">
            {product.isOnSale && product.originalPrice ?
            <>
                <span className="text-xs text-slate-400 line-through">
                  ${product.originalPrice}
                </span>
                <span className="text-lg font-bold text-red-600">
                  ${product.price}
                </span>
              </> :

            <span className="text-lg font-bold text-slate-900">
                ${product.price}
              </span>
            }
          </div>
          <Link
            to={`/product/${product.id}`}
            className="bg-slate-900 text-white p-2.5 rounded-lg hover:bg-blue-600 transition-colors"
            aria-label="View Details">
            
            <ShoppingCart size={18} />
          </Link>
        </div>
      </div>
    </motion.div>);

};
// Legacy alias
export const PhoneCard = ProductCard;