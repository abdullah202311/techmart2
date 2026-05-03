import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import {
  ArrowRight,
  ShieldCheck,
  Truck,
  Clock,
  Smartphone,
  Shield,
  Layers,
  Zap,
  Headphones,
  Tablet,
  Wrench,
  Aperture,
  BadgeCheck,
  CheckCircle2 } from
'lucide-react';
import { HeroBanner } from '../components/HeroBanner';
import { ProductCard } from '../components/ProductCard';
import {
  Product,
  categories,
  getFeaturedProducts,
  getNewArrivals,
  getDeals } from
'../utils/api';
const iconMap: Record<string, React.ReactNode> = {
  Smartphone: <Smartphone size={24} />,
  Shield: <Shield size={24} />,
  Layers: <Layers size={24} />,
  Zap: <Zap size={24} />,
  Headphones: <Headphones size={24} />,
  Tablet: <Tablet size={24} />,
  Wrench: <Wrench size={24} />,
  Aperture: <Aperture size={24} />
};
export const Home = () => {
  const [featured, setFeatured] = useState<Product[]>([]);
  const [newArrivals, setNewArrivals] = useState<Product[]>([]);
  const [deals, setDeals] = useState<Product[]>([]);
  const [isLoading, setIsLoading] = useState(true);
  useEffect(() => {
    const fetchData = async () => {
      const [f, n, d] = await Promise.all([
      getFeaturedProducts(),
      getNewArrivals(),
      getDeals()]
      );
      setFeatured(f);
      setNewArrivals(n);
      setDeals(d);
      setIsLoading(false);
    };
    fetchData();
  }, []);
  const features = [
  {
    icon: <Truck size={32} />,
    title: 'Free Shipping',
    desc: 'On orders over $100'
  },
  {
    icon: <ShieldCheck size={32} />,
    title: 'Secure Payment',
    desc: '100% secure checkout'
  },
  {
    icon: <Clock size={32} />,
    title: '24/7 Support',
    desc: 'Dedicated support team'
  },
  {
    icon: <BadgeCheck size={32} />,
    title: 'Expert Support',
    desc: 'Professional guidance to help you choose the right product'
  },
  {
    icon: <CheckCircle2 size={32} />,
    title: 'Quality Assurance',
    desc: 'Each device undergoes rigorous testing to meet high standards'
  },
   {
    icon: <BadgeCheck size={32} />,
    title: 'Genuine Products',
    desc: '100% authentic Apple products with authenticity guarantee'
  }
];

  const brands = [
  {
    name: 'Apple',
    logo: 'https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg'
  },
  {
    name: 'Samsung',
    logo: 'https://upload.wikimedia.org/wikipedia/commons/2/24/Samsung_Logo.svg'
  },
  {
    name: 'Google',
    logo: 'https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg'
  },
  {
    name: 'Sony',
    logo: 'https://upload.wikimedia.org/wikipedia/commons/c/ca/Sony_logo.svg'
  },
  {
    name: 'Anker',
    logo: 'https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg'
  }];

  const SkeletonGrid = ({ count }: {count: number;}) =>
  <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      {Array.from({
      length: count
    }).map((_, i) =>
    <div
      key={i}
      className="bg-slate-100 rounded-xl aspect-square animate-pulse" />

    )}
    </div>;

  return (
    <motion.div
      initial={{
        opacity: 0
      }}
      animate={{
        opacity: 1
      }}
      className="min-h-screen bg-white">
      
      <HeroBanner />

      {/* Features Bar */}
      <section className="py-16 border-b border-slate-100 bg-slate-50">
        <div className="w-full px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <h2 className="text-4xl font-bold text-slate-900">Our Services</h2>
          </div>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
            {features.map((f, i) =>
            <motion.div
              key={i}
              whileHover={{
                scale: 1.05,
                y: -8
              }}
              transition={{
                duration: 0.3
              }}
              className="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:shadow-lg transition-shadow flex flex-col items-center justify-center text-center h-full">
              
                <div className="text-blue-600 mb-3">{f.icon}</div>
                <h3 className="font-semibold text-slate-900 text-lg mb-2">{f.title}</h3>
                <p className="text-base text-slate-600">{f.desc}</p>
              </motion.div>
            )}
          </div>
        </div>
      </section>

      {/* Shop by Category */}
      <section className="py-20">
        <div className="w-full px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <h2 className="text-5xl font-bold text-slate-900 mb-2">
              Shop by Category
            </h2>
            <p className="text-lg text-slate-500">
              Browse our complete range of mobile products and accessories.
            </p>
          </div>
          <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            {categories.map((cat, idx) =>
            <motion.div
              key={cat.slug}
              initial={{
                opacity: 0,
                y: 20
              }}
              animate={{
                opacity: 1,
                y: 0
              }}
              transition={{
                delay: idx * 0.05
              }}>
              
                <Link
                to={`/shop?category=${cat.slug}`}
                className="group flex flex-col items-center justify-center p-6 bg-white rounded-xl border border-slate-100 shadow-sm hover:shadow-md hover:border-blue-200 transition-all h-full">
                
                  <div className="w-20 h-20 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors overflow-hidden">
                    <img
                      src={cat.image}
                      alt={cat.name}
                      className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" />
                  </div>
                  <h3 className="font-semibold text-slate-900 text-base text-center">
                    {cat.name}
                  </h3>
                  <p className="text-sm text-slate-400 mt-1">
                    {cat.subcategories.length} subcategories
                  </p>
                </Link>
              </motion.div>
            )}
          </div>
        </div>
      </section>

      {/* New Arrivals */}
      <section className="py-20 bg-slate-50 border-t border-slate-100">
        <div className="w-full px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-end mb-10">
            <div>
              <span className="inline-block py-1 px-3 rounded-full bg-blue-100 text-blue-700 text-xs font-bold mb-3 uppercase tracking-wider">
                Just In
              </span>
              <h2 className="text-5xl font-bold text-slate-900">
                New Arrivals
              </h2>
            </div>
            <Link
              to="/shop?filter=new"
              className="hidden sm:flex items-center text-blue-600 font-medium hover:text-blue-700 transition-colors">
              
              View All <ArrowRight size={16} className="ml-1" />
            </Link>
          </div>
          {isLoading ?
          <SkeletonGrid count={4} /> :

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {newArrivals.slice(0, 4).map((product, idx) =>
            <motion.div
              key={product.id}
              initial={{
                opacity: 0,
                y: 20
              }}
              animate={{
                opacity: 1,
                y: 0
              }}
              transition={{
                delay: idx * 0.1
              }}>
              
                  <ProductCard product={product} />
                </motion.div>
            )}
            </div>
          }
        </div>
      </section>

      {/* Hot Deals */}
      <section className="py-20">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-end mb-10">
            <div>
              <span className="inline-block py-1 px-3 rounded-full bg-red-100 text-red-700 text-xs font-bold mb-3 uppercase tracking-wider">
                Limited Time
              </span>
              <h2 className="text-3xl font-bold text-slate-900">Hot Deals</h2>
            </div>
            <Link
              to="/shop?filter=deals"
              className="hidden sm:flex items-center text-blue-600 font-medium hover:text-blue-700 transition-colors">
              
              View All <ArrowRight size={16} className="ml-1" />
            </Link>
          </div>
          {isLoading ?
          <SkeletonGrid count={4} /> :

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {deals.slice(0, 4).map((product, idx) =>
            <motion.div
              key={product.id}
              initial={{
                opacity: 0,
                y: 20
              }}
              animate={{
                opacity: 1,
                y: 0
              }}
              transition={{
                delay: idx * 0.1
              }}>
              
                  <ProductCard product={product} />
                </motion.div>
            )}
            </div>
          }
        </div>
      </section>

      {/* Featured Products */}
      <section className="py-20 bg-slate-50 border-t border-slate-100">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-end mb-10">
            <div>
              <h2 className="text-3xl font-bold text-slate-900 mb-2">
                Top Rated
              </h2>
              <p className="text-slate-500">
                Our highest-rated products across all categories.
              </p>
            </div>
            <Link
              to="/shop"
              className="hidden sm:flex items-center text-blue-600 font-medium hover:text-blue-700 transition-colors">
              
              View All <ArrowRight size={16} className="ml-1" />
            </Link>
          </div>
          {isLoading ?
          <SkeletonGrid count={4} /> :

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {featured.map((product, idx) =>
            <motion.div
              key={product.id}
              initial={{
                opacity: 0,
                y: 20
              }}
              animate={{
                opacity: 1,
                y: 0
              }}
              transition={{
                delay: idx * 0.1
              }}>
              
                  <ProductCard product={product} />
                </motion.div>
            )}
            </div>
          }
        </div>
      </section>

      {/* Shop by Brand */}
      <section className="py-20 border-t border-slate-100">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <h2 className="text-3xl font-bold text-slate-900 mb-2">
              Shop by Brand
            </h2>
            <p className="text-slate-500">
              Find products from your favorite manufacturers.
            </p>
          </div>
          <div className="flex flex-wrap justify-center gap-6 md:gap-12">
            {brands.map((brand, idx) =>
            <Link
              key={idx}
              to={`/shop?brand=${brand.name}`}
              className="group flex flex-col items-center justify-center w-28 h-28 bg-white rounded-2xl shadow-sm hover:shadow-md transition-all border border-slate-100">
              
                <img
                src={brand.logo}
                alt={brand.name}
                className="h-7 object-contain opacity-50 group-hover:opacity-100 transition-opacity filter grayscale group-hover:grayscale-0" />
              
                <span className="mt-3 text-xs font-medium text-slate-500 group-hover:text-slate-900">
                  {brand.name}
                </span>
              </Link>
            )}
          </div>
        </div>
      </section>
    </motion.div>);

};