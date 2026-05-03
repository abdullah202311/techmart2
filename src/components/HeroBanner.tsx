import React from 'react';
import { Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import { ArrowRight } from 'lucide-react';
export const HeroBanner = () => {
  return (
    <div className="relative bg-slate-900 overflow-hidden">
      <div className="absolute inset-0">
        <img
          src="https://images.unsplash.com/photo-1616348436168-de43ad0db179?w=1600&q=80"
          alt="Tech background"
          className="w-full h-full object-cover opacity-20" />
        
        <div className="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/80 to-transparent" />
      </div>

      <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div className="md:w-2/3 lg:w-1/2">
          <motion.div
            initial={{
              opacity: 0,
              y: 20
            }}
            animate={{
              opacity: 1,
              y: 0
            }}
            transition={{
              duration: 0.6
            }}>
            
            <span className="inline-block py-1 px-3 rounded-full bg-blue-500/20 text-blue-400 text-sm font-semibold mb-6 border border-blue-500/30">
              Phones · Accessories · Gadgets
            </span>
            <h1 className="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white tracking-tight mb-6 leading-tight">
              Everything Mobile, <br className="hidden md:block" />
              <span className="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-blue-600">
                One Destination
              </span>
            </h1>
            <p className="text-lg text-slate-300 mb-8 leading-relaxed max-w-xl">
              From flagship smartphones to cases, chargers, headphones, and
              repair tools — discover thousands of products with unbeatable
              deals.
            </p>
            <div className="flex flex-col sm:flex-row gap-4">
              <Link
                to="/shop"
                className="inline-flex items-center justify-center px-8 py-4 text-base font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition-colors shadow-lg shadow-blue-600/30">
                
                Shop Now
                <ArrowRight className="ml-2" size={20} />
              </Link>
              <Link
                to="/shop?filter=deals"
                className="inline-flex items-center justify-center px-8 py-4 text-base font-medium rounded-lg text-white bg-slate-800 hover:bg-slate-700 transition-colors border border-slate-700">
                
                View Hot Deals
              </Link>
            </div>
          </motion.div>
        </div>
      </div>
    </div>);

};