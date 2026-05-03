import React, { useEffect, useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import {
  Star,
  Shield,
  Truck,
  RotateCcw,
  ChevronRight,
  Minus,
  Plus,
  ShoppingCart } from
'lucide-react';
import { Product, getProductById, getProducts, categories } from '../utils/api';
import { useCart } from '../components/CartContext';
import { ProductCard } from '../components/ProductCard';
import { formatCurrency } from '../utils/currency';
export const ProductDetail = () => {
  const { id } = useParams<{
    id: string;
  }>();
  const { addToCart } = useCart();
  const [product, setProduct] = useState<Product | null>(null);
  const [relatedProducts, setRelatedProducts] = useState<Product[]>([]);
  const [isLoading, setIsLoading] = useState(true);
  const [selectedColor, setSelectedColor] = useState('');
  const [quantity, setQuantity] = useState(1);
  const [isAdding, setIsAdding] = useState(false);
  useEffect(() => {
    const fetchData = async () => {
      setIsLoading(true);
      setQuantity(1);
      if (id) {
        const data = await getProductById(id);
        if (data) {
          setProduct(data);
          setSelectedColor(data.colors[0]);
          const all = await getProducts();
          // Related: same category, then same brand, excluding current
          const related = all.
          filter((p) => p.id !== data.id).
          sort((a, b) => {
            const aScore =
            (a.category === data.category ? 2 : 0) + (
            a.brand === data.brand ? 1 : 0);
            const bScore =
            (b.category === data.category ? 2 : 0) + (
            b.brand === data.brand ? 1 : 0);
            return bScore - aScore;
          }).
          slice(0, 4);
          setRelatedProducts(related);
        }
      }
      setIsLoading(false);
      window.scrollTo(0, 0);
    };
    fetchData();
  }, [id]);
  const handleAddToCart = () => {
    if (product && selectedColor) {
      setIsAdding(true);
      addToCart(product, quantity, selectedColor);
      setTimeout(() => setIsAdding(false), 600);
    }
  };
  if (isLoading) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-slate-50">
        <div className="w-12 h-12 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin" />
      </div>);

  }
  if (!product) {
    return (
      <div className="min-h-screen flex flex-col items-center justify-center bg-slate-50 p-4 text-center">
        <h2 className="text-2xl font-bold text-slate-900 mb-4">
          Product Not Found
        </h2>
        <p className="text-slate-500 mb-6">
          The product you are looking for does not exist or has been removed.
        </p>
        <Link
          to="/shop"
          className="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
          
          Back to Shop
        </Link>
      </div>);

  }
  const categoryObj = categories.find((c) => c.slug === product.category);
  const categoryName = categoryObj?.name || product.category;
  const specEntries = Object.entries(product.specs);
  const halfSpecs = Math.ceil(specEntries.length / 2);
  return (
    <motion.div
      initial={{
        opacity: 0
      }}
      animate={{
        opacity: 1
      }}
      className="min-h-screen bg-white py-8">
      
      <div className="w-full px-4 sm:px-6 lg:px-8">
        {/* Breadcrumbs */}
        <nav className="flex items-center text-base text-slate-500 mb-8 flex-wrap gap-y-1">
          <Link to="/" className="hover:text-blue-600 transition-colors">
            Home
          </Link>
          <ChevronRight size={16} className="mx-2 shrink-0" />
          <Link to="/shop" className="hover:text-blue-600 transition-colors">
            Shop
          </Link>
          <ChevronRight size={16} className="mx-2 shrink-0" />
          <Link
            to={`/shop?category=${product.category}`}
            className="hover:text-blue-600 transition-colors">
            
            {categoryName}
          </Link>
          <ChevronRight size={16} className="mx-2 shrink-0" />
          <span className="text-slate-900 font-medium truncate">
            {product.name}
          </span>
        </nav>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-12 mb-20">
          {/* Image */}
          <div className="bg-slate-50 rounded-2xl p-8 flex items-center justify-center relative aspect-square border border-slate-100">
            {product.isOnSale &&
            <div className="absolute top-6 left-6 bg-red-500 text-white text-sm font-bold px-3 py-1 rounded z-10">
                SALE
              </div>
            }
            {product.isNewArrival && !product.isOnSale &&
            <div className="absolute top-6 left-6 bg-blue-600 text-white text-sm font-bold px-3 py-1 rounded z-10">
                NEW
              </div>
            }
            <motion.img
              initial={{
                scale: 0.9,
                opacity: 0
              }}
              animate={{
                scale: 1,
                opacity: 1
              }}
              transition={{
                duration: 0.5
              }}
              src={product.image}
              alt={product.name}
              className="w-full h-full object-contain mix-blend-multiply" />
            
          </div>

          {/* Product Info */}
          <div className="flex flex-col">
            <div className="mb-6">
              <div className="flex items-center gap-2 mb-2">
                <span className="text-base font-bold text-blue-600 uppercase tracking-wider">
                  {product.brand}
                </span>
                <span className="text-slate-300">·</span>
                <Link
                  to={`/shop?category=${product.category}`}
                  className="text-base text-slate-500 hover:text-blue-600 transition-colors">
                  
                  {categoryName}
                </Link>
              </div>
              <h1 className="text-5xl sm:text-6xl font-bold text-slate-900 mb-4">
                {product.name}
              </h1>

              <div className="flex items-center gap-4 mb-4">
                <div className="flex items-center gap-1 bg-yellow-50 px-2 py-1 rounded">
                  <Star className="fill-yellow-400 text-yellow-400" size={16} />
                  <span className="text-base font-bold text-yellow-700">
                    {product.rating}
                  </span>
                </div>
                <span className="text-base text-green-600 font-medium">
                  In Stock
                </span>
              </div>

              <div className="flex items-end gap-3">
                {product.isOnSale && product.originalPrice ?
                <>
                    <span className="text-5xl font-bold text-red-600">
                      {formatCurrency(product.price)}
                    </span>
                    <span className="text-2xl text-slate-400 line-through mb-1">
                      {formatCurrency(product.originalPrice)}
                    </span>
                    <span className="text-base font-semibold text-red-600 bg-red-50 px-2 py-0.5 rounded mb-1">
                      Save {formatCurrency(product.originalPrice - product.price)}
                    </span>
                  </> :

                <span className="text-4xl font-bold text-slate-900">
                    {formatCurrency(product.price)}
                  </span>
                }
              </div>
            </div>

            <p className="text-slate-600 leading-relaxed mb-8">
              {product.description}
            </p>

            {/* Color Selection */}
            {product.colors.length > 0 &&
            <div className="mb-8">
                <h3 className="text-sm font-semibold text-slate-900 mb-3">
                  {product.colors.length > 1 ? 'Color' : 'Option'}:{' '}
                  <span className="text-slate-500 font-normal">
                    {selectedColor}
                  </span>
                </h3>
                <div className="flex flex-wrap gap-3">
                  {product.colors.map((color) =>
                <button
                  key={color}
                  onClick={() => setSelectedColor(color)}
                  className={`px-4 py-2 rounded-lg border text-sm font-medium transition-all ${selectedColor === color ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-slate-200 text-slate-700 hover:border-slate-300 bg-white'}`}>
                  
                      {color}
                    </button>
                )}
                </div>
              </div>
            }

            {/* Actions */}
            <div className="flex flex-col sm:flex-row gap-4 mb-10">
              <div className="flex items-center border border-slate-200 rounded-lg bg-white h-14 w-full sm:w-32 shrink-0">
                <button
                  onClick={() => setQuantity(Math.max(1, quantity - 1))}
                  className="w-10 h-full flex items-center justify-center text-slate-500 hover:text-slate-900 hover:bg-slate-50 rounded-l-lg transition-colors">
                  
                  <Minus size={18} />
                </button>
                <span className="flex-1 text-center font-semibold text-slate-900">
                  {quantity}
                </span>
                <button
                  onClick={() => setQuantity(quantity + 1)}
                  className="w-10 h-full flex items-center justify-center text-slate-500 hover:text-slate-900 hover:bg-slate-50 rounded-r-lg transition-colors">
                  
                  <Plus size={18} />
                </button>
              </div>
              <button
                onClick={handleAddToCart}
                disabled={isAdding}
                className={`flex-1 h-14 flex items-center justify-center gap-2 rounded-lg font-semibold text-white transition-all ${isAdding ? 'bg-green-600' : 'bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-600/30'}`}>
                
                {isAdding ?
                'Added to Cart!' :

                <>
                    <ShoppingCart size={20} /> Add to Cart — {formatCurrency(product.price * quantity)}
                  </>
                }
              </button>
            </div>

            {/* Guarantees */}
            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 border-t border-slate-100 pt-8">
              {[
              {
                icon: <Truck size={20} />,
                label: 'Free Delivery'
              },
              {
                icon: <RotateCcw size={20} />,
                label: '30 Days Return'
              },
              {
                icon: <Shield size={20} />,
                label: '1 Year Warranty'
              }].
              map((g, i) =>
              <div key={i} className="flex items-center gap-3">
                  <div className="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 shrink-0">
                    {g.icon}
                  </div>
                  <span className="text-sm font-medium text-slate-700">
                    {g.label}
                  </span>
                </div>
              )}
            </div>
          </div>
        </div>

        {/* Specifications */}
        {specEntries.length > 0 &&
        <div className="mb-20">
            <h2 className="text-2xl font-bold text-slate-900 mb-6">
              Specifications
            </h2>
            <div className="bg-white border border-slate-200 rounded-xl overflow-hidden">
              <div className="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-200">
                <div className="p-6 flex flex-col gap-4">
                  {specEntries.slice(0, halfSpecs).map(([key, value]) =>
                <div key={key} className="flex justify-between">
                      <span className="text-slate-500">{key}</span>
                      <span className="font-medium text-slate-900 text-right max-w-[60%]">
                        {value}
                      </span>
                    </div>
                )}
                </div>
                <div className="p-6 flex flex-col gap-4">
                  {specEntries.slice(halfSpecs).map(([key, value]) =>
                <div key={key} className="flex justify-between">
                      <span className="text-slate-500">{key}</span>
                      <span className="font-medium text-slate-900 text-right max-w-[60%]">
                        {value}
                      </span>
                    </div>
                )}
                </div>
              </div>
            </div>
          </div>
        }

        {/* Related Products */}
        {relatedProducts.length > 0 &&
        <div className="mb-12">
            <h2 className="text-2xl font-bold text-slate-900 mb-6">
              You Might Also Like
            </h2>
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {relatedProducts.map((p) =>
            <ProductCard key={p.id} product={p} />
            )}
            </div>
          </div>
        }
      </div>
    </motion.div>);

};