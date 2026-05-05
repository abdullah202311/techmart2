import React, { useEffect, useState, useRef } from 'react';
import { Link, useLocation } from 'react-router-dom';
import {
  ShoppingCart,
  Menu,
  X,
  Smartphone,
  ChevronDown,
  Headphones,
  Tablet,
  Wrench,
  Zap,
  Shield,
  Layers,
  Aperture,
  LogIn } from
'lucide-react';
import { useCart } from './CartContext';
import { categories } from '../utils/api';
import { motion, AnimatePresence } from 'framer-motion';
const iconMap: Record<string, React.ReactNode> = {
  Smartphone: <Smartphone size={18} />,
  Shield: <Shield size={18} />,
  Layers: <Layers size={18} />,
  Zap: <Zap size={18} />,
  Headphones: <Headphones size={18} />,
  Tablet: <Tablet size={18} />,
  Wrench: <Wrench size={18} />,
  Aperture: <Aperture size={18} />
};
export const Navbar = () => {
  const { cartCount } = useCart();
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [isCategoryOpen, setIsCategoryOpen] = useState(false);
  const [expandedMobileCategory, setExpandedMobileCategory] = useState<
    string | null>(
    null);
  const location = useLocation();
  const dropdownRef = useRef<HTMLDivElement>(null);
  useEffect(() => {
    setIsMobileMenuOpen(false);
    setIsCategoryOpen(false);
  }, [location.pathname, location.search]);
  useEffect(() => {
    const handleClickOutside = (e: MouseEvent) => {
      if (
      dropdownRef.current &&
      !dropdownRef.current.contains(e.target as Node))
      {
        setIsCategoryOpen(false);
      }
    };
    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);
  const isActive = (path: string) => location.pathname === path;
  return (
    <nav className="bg-slate-900 text-white sticky top-0 z-50 shadow-md">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex justify-between items-center h-24">
          {/* Logo */}
          <Link
            to="/"
            className="flex items-center gap-2 text-2xl font-bold tracking-tight shrink-0">
            
            <Smartphone className="text-blue-500" size={32} />
            <span>
              Tech<span className="text-blue-500">mart</span>
            </span>
          </Link>

          {/* Desktop Navigation */}
          <div className="hidden lg:flex items-center space-x-6">
            <Link
              to="/"
              className={`text-base font-medium transition-colors hover:text-blue-400 ${isActive('/') ? 'text-blue-500' : 'text-slate-300'}`}>
              
              Home
            </Link>

            {/* Categories Dropdown */}
            <div ref={dropdownRef} className="relative">
              <button
                onClick={() => setIsCategoryOpen(!isCategoryOpen)}
                className={`flex items-center gap-1 text-base font-medium transition-colors hover:text-blue-400 ${isCategoryOpen ? 'text-blue-500' : 'text-slate-300'}`}>
                
                Categories{' '}
                <ChevronDown
                  size={14}
                  className={`transition-transform ${isCategoryOpen ? 'rotate-180' : ''}`} />
                
              </button>

              <AnimatePresence>
                {isCategoryOpen &&
                <motion.div
                  initial={{
                    opacity: 0,
                    y: 8
                  }}
                  animate={{
                    opacity: 1,
                    y: 0
                  }}
                  exit={{
                    opacity: 0,
                    y: 8
                  }}
                  transition={{
                    duration: 0.15
                  }}
                  className="absolute top-full left-1/2 -translate-x-1/2 mt-3 w-[640px] bg-white rounded-xl shadow-2xl border border-slate-100 overflow-hidden z-50">
                  
                    <div className="grid grid-cols-2 gap-0 divide-x divide-slate-100">
                      {categories.map((cat) =>
                    <div key={cat.slug} className="p-4">
                          <Link
                        to={`/shop?category=${cat.slug}`}
                        className="flex items-center gap-2 text-slate-900 font-semibold text-base mb-2 hover:text-blue-600 transition-colors">
                        
                            <span className="text-blue-600">
                              {iconMap[cat.icon]}
                            </span>
                            {cat.name}
                          </Link>
                          <div className="space-y-1 ml-7">
                            {cat.subcategories.map((sub) =>
                        <Link
                          key={sub.slug}
                          to={`/shop?category=${cat.slug}&subcategory=${sub.slug}`}
                          className="block text-base text-slate-500 hover:text-blue-600 transition-colors py-0.5">
                          
                                {sub.name}
                              </Link>
                        )}
                          </div>
                        </div>
                    )}
                    </div>
                    <div className="bg-slate-50 px-4 py-3 border-t border-slate-100">
                      <Link
                      to="/shop"
                      className="text-base font-medium text-blue-600 hover:text-blue-700 transition-colors">
                      
                        View All Products →
                      </Link>
                    </div>
                  </motion.div>
                }
              </AnimatePresence>
            </div>

            <Link
              to="/shop?filter=new"
              className={`text-base font-medium transition-colors hover:text-blue-400 text-slate-300`}>
              
              New Arrivals
            </Link>
            <Link
              to="/shop?filter=deals"
              className={`text-base font-medium transition-colors hover:text-blue-400 text-slate-300`}>
              
              Hot Deals
            </Link>
            <Link
              to="/shop"
              className={`text-base font-medium transition-colors hover:text-blue-400 ${isActive('/shop') ? 'text-blue-500' : 'text-slate-300'}`}>
              
              All Products
            </Link>
          </div>

          {/* Cart & Mobile Toggle */}
          <div className="flex items-center gap-3">
            <a
              href="http://127.0.0.1:8000/admin.php"
              target="_blank"
              rel="noopener noreferrer"
              className="p-2 text-slate-300 hover:text-white transition-colors"
              title="Admin Login">
              
              <LogIn size={24} />
            </a>
            <Link
              to="/cart"
              className="relative p-2 text-slate-300 hover:text-white transition-colors">
              
              <ShoppingCart size={24} />
              {cartCount > 0 &&
              <motion.span
                initial={{
                  scale: 0
                }}
                animate={{
                  scale: 1
                }}
                className="absolute top-0 right-0 bg-blue-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center transform translate-x-1 -translate-y-1">
                
                  {cartCount}
                </motion.span>
              }
            </Link>
            <button
              className="lg:hidden p-2 text-slate-300 hover:text-white focus:outline-none"
              onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
              aria-label="Toggle menu">
              
              {isMobileMenuOpen ? <X size={24} /> : <Menu size={24} />}
            </button>
          </div>
        </div>
      </div>

      {/* Mobile Navigation */}
      <AnimatePresence>
        {isMobileMenuOpen &&
        <motion.div
          initial={{
            height: 0,
            opacity: 0
          }}
          animate={{
            height: 'auto',
            opacity: 1
          }}
          exit={{
            height: 0,
            opacity: 0
          }}
          className="lg:hidden bg-slate-800 overflow-hidden border-t border-slate-700">
          
            <div className="px-4 pt-2 pb-4 max-h-[70vh] overflow-y-auto">
              <Link
              to="/"
              className="block px-3 py-2.5 rounded-md text-lg font-medium text-slate-300 hover:bg-slate-700 hover:text-white">
              
                Home
              </Link>
              <Link
              to="/shop?filter=new"
              className="block px-3 py-2.5 rounded-md text-lg font-medium text-slate-300 hover:bg-slate-700 hover:text-white">
              
                New Arrivals
              </Link>
              <Link
              to="/shop?filter=deals"
              className="block px-3 py-2.5 rounded-md text-lg font-medium text-slate-300 hover:bg-slate-700 hover:text-white">
              
                Hot Deals
              </Link>

              <div className="mt-2 border-t border-slate-700 pt-2">
                <p className="px-3 py-2 text-sm font-bold text-slate-500 uppercase tracking-wider">
                  Categories
                </p>
                {categories.map((cat) =>
              <div key={cat.slug}>
                    <button
                  onClick={() =>
                  setExpandedMobileCategory(
                    expandedMobileCategory === cat.slug ? null : cat.slug
                  )
                  }
                  className="w-full flex items-center justify-between px-3 py-2.5 rounded-md text-lg font-medium text-slate-300 hover:bg-slate-700 hover:text-white">
                  
                      <span className="flex items-center gap-2">
                        <span className="text-blue-500">
                          {iconMap[cat.icon]}
                        </span>
                        {cat.name}
                      </span>
                      <ChevronDown
                    size={14}
                    className={`transition-transform ${expandedMobileCategory === cat.slug ? 'rotate-180' : ''}`} />
                  
                    </button>
                    {expandedMobileCategory === cat.slug &&
                <div className="ml-10 mb-2 space-y-1">
                        <Link
                    to={`/shop?category=${cat.slug}`}
                    className="block px-3 py-1.5 text-sm text-slate-400 hover:text-blue-400">
                    
                          All {cat.name}
                        </Link>
                        {cat.subcategories.map((sub) =>
                  <Link
                    key={sub.slug}
                    to={`/shop?category=${cat.slug}&subcategory=${sub.slug}`}
                    className="block px-3 py-1.5 text-sm text-slate-400 hover:text-blue-400">
                    
                            {sub.name}
                          </Link>
                  )}
                      </div>
                }
                  </div>
              )}
              </div>

              <div className="mt-2 border-t border-slate-700 pt-2">
                <Link
                to="/shop"
                className="block px-3 py-2.5 rounded-md text-lg font-medium text-blue-400 hover:bg-slate-700">
                
                  View All Products
                </Link>
                <a
                href="http://127.0.0.1:8000/admin.php"
                target="_blank"
                rel="noopener noreferrer"
                className="flex items-center gap-2 px-3 py-2.5 rounded-md text-lg font-medium text-slate-300 hover:bg-slate-700 hover:text-white">
                
                  <LogIn size={18} />
                  Admin Login
                </a>
              </div>
            </div>
          </motion.div>
        }
      </AnimatePresence>
    </nav>);

};