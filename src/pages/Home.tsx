import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import {
  ArrowRight,
  ShieldCheck,
  Truck,
  Clock,
  Smartphone,
  BadgeCheck,
  CheckCircle2
} from 'lucide-react';
import { HeroBanner } from '../components/HeroBanner';
import { ProductCard } from '../components/ProductCard';
import {
  Product,
  categories,
  getFeaturedProducts,
  getNewArrivals,
  getDeals
} from '../utils/api';

const SkeletonGrid = ({ count }: { count: number }) => (
  <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    {Array.from({ length: count }).map((_, i) => (
      <div
        key={i}
        className="bg-slate-100 rounded-xl aspect-square animate-pulse"
      />
    ))}
  </div>
);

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
        getDeals()
      ]);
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
      desc: 'On orders over Rs 150,000'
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
    }
  ];

  return (
    <motion.div
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      className="min-h-screen bg-white"
    >
      <HeroBanner />

      {/* Features Bar */}
      <section className="py-20 border-b border-slate-100 bg-gradient-to-br from-slate-50 via-blue-50/30 to-purple-50/30 relative overflow-hidden">
        {/* Background decorative elements */}
        <div className="absolute inset-0 overflow-hidden">
          <div className="absolute top-10 left-10 w-32 h-32 bg-blue-200/20 rounded-full blur-2xl" />
          <div className="absolute bottom-10 right-10 w-40 h-40 bg-purple-200/20 rounded-full blur-2xl" />
          <div className="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-cyan-200/10 rounded-full blur-3xl" />
        </div>

        <div className="w-full px-4 sm:px-6 lg:px-8 relative z-10">
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.8 }}
            className="text-center mb-16"
          >
            <h2 className="text-5xl font-black text-slate-900 mb-4 bg-gradient-to-r from-slate-900 via-blue-900 to-slate-900 bg-clip-text text-transparent">
              Our Services
            </h2>
            <p className="text-xl text-slate-600 max-w-2xl mx-auto">
              Experience excellence in every aspect of your mobile shopping journey
            </p>
          </motion.div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            {features.map((f, i) => (
              <motion.div
                key={i}
                initial={{ opacity: 0, y: 30 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: i * 0.1, duration: 0.6 }}
                whileHover={{ scale: 1.05, y: -10 }}
                className="bg-white/80 backdrop-blur-sm rounded-3xl border border-white/50 p-8 shadow-xl hover:shadow-2xl transition-all duration-500 flex flex-col items-center justify-center text-center h-full group relative overflow-hidden"
              >
                {/* Hover gradient overlay */}
                <div className="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500" />

                {/* Animated background circle */}
                <div className="absolute inset-0 flex items-center justify-center">
                  <div className="w-32 h-32 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500" />
                </div>

                <div className="relative z-10">
                  <motion.div
                    whileHover={{ scale: 1.1, rotate: 5 }}
                    className="text-blue-600 mb-6 group-hover:text-blue-700 transition-colors duration-300"
                  >
                    {f.icon}
                  </motion.div>
                  <h3 className="font-bold text-slate-900 text-xl mb-3 group-hover:text-blue-900 transition-colors duration-300">
                    {f.title}
                  </h3>
                  <p className="text-slate-600 text-base leading-relaxed group-hover:text-slate-700 transition-colors duration-300">
                    {f.desc}
                  </p>
                </div>
              </motion.div>
            ))}
          </div>
        </div>
      </section>

      {/* Shop by Category */}
      <section className="py-24 bg-gradient-to-br from-white via-slate-50/50 to-blue-50/30">
        <div className="w-full px-4 sm:px-6 lg:px-8">
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.8 }}
            className="text-center mb-16"
          >
            <h2 className="text-5xl font-black text-slate-900 mb-4 bg-gradient-to-r from-slate-900 via-blue-900 to-slate-900 bg-clip-text text-transparent">
              Shop by Category
            </h2>
            <p className="text-xl text-slate-600 max-w-2xl mx-auto">
              Browse our complete range of mobile products and premium accessories
            </p>
          </motion.div>

          <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-8 max-w-7xl mx-auto">
            {categories.map((cat, idx) => (
              <motion.div
                key={cat.slug}
                initial={{ opacity: 0, y: 30, scale: 0.9 }}
                whileInView={{ opacity: 1, y: 0, scale: 1 }}
                viewport={{ once: true }}
                transition={{ delay: idx * 0.1, duration: 0.6, ease: "easeOut" }}
                whileHover={{ scale: 1.05, y: -8 }}
                className="group"
              >
                <Link
                  to={`/shop?category=${cat.slug}`}
                  className="flex flex-col items-center justify-center p-8 bg-white rounded-3xl border border-slate-200 shadow-lg hover:shadow-2xl transition-all duration-500 h-full relative overflow-hidden"
                >
                  {/* Hover gradient overlay */}
                  <div className="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-3xl" />

                  {/* Animated background */}
                  <div className="absolute inset-0 bg-gradient-to-br from-blue-50 to-purple-50 opacity-0 group-hover:opacity-30 transition-opacity duration-500 rounded-3xl" />

                  <div className="w-24 h-24 rounded-3xl bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 group-hover:rotate-3 transition-all duration-500 overflow-hidden shadow-lg relative z-10">
                    <img
                      src={cat.image}
                      alt={cat.name}
                      className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                    />
                  </div>

                  <h3 className="font-bold text-slate-900 text-xl text-center mb-2 group-hover:text-blue-900 transition-colors duration-300 relative z-10">
                    {cat.name}
                  </h3>

                  <p className="text-sm text-slate-500 text-center group-hover:text-slate-700 transition-colors duration-300 relative z-10">
                    {cat.subcategories.length} subcategories
                  </p>
                </Link>
              </motion.div>
            ))}
          </div>
        </div>
      </section>

      {/* New Arrivals */}
      <section className="py-24 bg-gradient-to-br from-blue-50/50 via-slate-50 to-purple-50/30 border-t border-slate-100">
        <div className="w-full px-4 sm:px-6 lg:px-8">
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.8 }}
            className="flex justify-between items-end mb-16"
          >
            <div>
              <span className="inline-block py-2 px-4 rounded-full bg-gradient-to-r from-blue-100 to-cyan-100 text-blue-800 text-sm font-bold mb-4 uppercase tracking-wider shadow-sm">
                ✨ Just In
              </span>
              <h2 className="text-5xl font-black text-slate-900 bg-gradient-to-r from-slate-900 via-blue-900 to-slate-900 bg-clip-text text-transparent">
                New Arrivals
              </h2>
              <p className="text-lg text-slate-600 mt-2">Discover the latest in mobile technology</p>
            </div>
            <Link
              to="/shop?filter=new"
              className="hidden sm:flex items-center text-blue-600 font-bold hover:text-blue-700 transition-colors group"
            >
              View All <ArrowRight size={18} className="ml-2 group-hover:translate-x-1 transition-transform" />
            </Link>
          </motion.div>

          {isLoading ? (
            <SkeletonGrid count={4} />
          ) : (
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
              {newArrivals.slice(0, 4).map((product, idx) => (
                <motion.div
                  key={product.id}
                  initial={{ opacity: 0, y: 30, scale: 0.9 }}
                  whileInView={{ opacity: 1, y: 0, scale: 1 }}
                  viewport={{ once: true }}
                  transition={{ delay: idx * 0.1, duration: 0.6, ease: "easeOut" }}
                >
                  <ProductCard product={product} />
                </motion.div>
              ))}
            </div>
          )}
        </div>
      </section>

      {/* Hot Deals */}
      <section className="py-24 bg-gradient-to-br from-red-50/50 via-slate-50 to-orange-50/30">
        <div className="w-full px-4 sm:px-6 lg:px-8">
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.8 }}
            className="flex justify-between items-end mb-16"
          >
            <div>
              <span className="inline-block py-2 px-4 rounded-full bg-gradient-to-r from-red-100 to-pink-100 text-red-800 text-sm font-bold mb-4 uppercase tracking-wider shadow-sm">
                🔥 Limited Time
              </span>
              <h2 className="text-5xl font-black text-slate-900 bg-gradient-to-r from-slate-900 via-red-900 to-slate-900 bg-clip-text text-transparent">
                Hot Deals
              </h2>
              <p className="text-lg text-slate-600 mt-2">Unbeatable prices on premium products</p>
            </div>
            <Link
              to="/shop?filter=deals"
              className="hidden sm:flex items-center text-red-600 font-bold hover:text-red-700 transition-colors group"
            >
              View All <ArrowRight size={18} className="ml-2 group-hover:translate-x-1 transition-transform" />
            </Link>
          </motion.div>

          {isLoading ? (
            <SkeletonGrid count={4} />
          ) : (
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
              {deals.slice(0, 4).map((product, idx) => (
                <motion.div
                  key={product.id}
                  initial={{ opacity: 0, y: 30, scale: 0.9 }}
                  whileInView={{ opacity: 1, y: 0, scale: 1 }}
                  viewport={{ once: true }}
                  transition={{ delay: idx * 0.1, duration: 0.6, ease: "easeOut" }}
                >
                  <ProductCard product={product} />
                </motion.div>
              ))}
            </div>
          )}
        </div>
      </section>

      {/* Featured Products */}
      <section className="py-24 bg-gradient-to-br from-amber-50/50 via-slate-50 to-yellow-50/30 border-t border-slate-100">
        <div className="w-full px-4 sm:px-6 lg:px-8">
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.8 }}
            className="flex justify-between items-end mb-16"
          >
            <div>
              <span className="inline-block py-2 px-4 rounded-full bg-gradient-to-r from-amber-100 to-yellow-100 text-amber-800 text-sm font-bold mb-4 uppercase tracking-wider shadow-sm">
                ⭐ Top Rated
              </span>
              <h2 className="text-5xl font-black text-slate-900 bg-gradient-to-r from-slate-900 via-amber-900 to-slate-900 bg-clip-text text-transparent">
                Featured Products
              </h2>
              <p className="text-lg text-slate-600 mt-2">Our highest-rated products loved by customers</p>
            </div>
            <Link
              to="/shop"
              className="hidden sm:flex items-center text-amber-600 font-bold hover:text-amber-700 transition-colors group"
            >
              View All <ArrowRight size={18} className="ml-2 group-hover:translate-x-1 transition-transform" />
            </Link>
          </motion.div>

          {isLoading ? (
            <SkeletonGrid count={4} />
          ) : (
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
              {featured.slice(0, 4).map((product, idx) => (
                <motion.div
                  key={product.id}
                  initial={{ opacity: 0, y: 30, scale: 0.9 }}
                  whileInView={{ opacity: 1, y: 0, scale: 1 }}
                  viewport={{ once: true }}
                  transition={{ delay: idx * 0.1, duration: 0.6, ease: "easeOut" }}
                >
                  <ProductCard product={product} />
                </motion.div>
              ))}
            </div>
          )}
        </div>
      </section>

      {/* Shop by Brand */}
      <section className="py-24 bg-gradient-to-br from-slate-50 via-gray-50 to-slate-100 border-t border-slate-100">
        <div className="w-full px-4 sm:px-6 lg:px-8">
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.8 }}
            className="text-center mb-16"
          >
            <h2 className="text-5xl font-black text-slate-900 mb-4 bg-gradient-to-r from-slate-900 via-gray-900 to-slate-900 bg-clip-text text-transparent">
              Trusted Brands
            </h2>
            <p className="text-xl text-slate-600 max-w-2xl mx-auto">
              Discover products from the world's most trusted technology brands
            </p>
          </motion.div>

          <div className="flex flex-wrap justify-center gap-8 md:gap-12 max-w-6xl mx-auto">
            {brands.map((brand, idx) => (
              <motion.div
                key={idx}
                initial={{ opacity: 0, scale: 0.8 }}
                whileInView={{ opacity: 1, scale: 1 }}
                viewport={{ once: true }}
                transition={{ delay: idx * 0.1, duration: 0.5 }}
                whileHover={{ scale: 1.05, y: -5 }}
              >
                <Link
                  to={`/shop?brand=${brand.name}`}
                  className="group flex flex-col items-center justify-center w-32 h-32 bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 border border-slate-200 relative overflow-hidden"
                >
                  {/* Hover gradient overlay */}
                  <div className="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-3xl" />

                  <img
                    src={brand.logo}
                    alt={brand.name}
                    className="h-8 object-contain opacity-60 group-hover:opacity-100 transition-all duration-300 filter grayscale group-hover:grayscale-0 group-hover:scale-110"
                  />

                  <span className="mt-3 text-sm font-bold text-slate-600 group-hover:text-slate-900 transition-colors duration-300">
                    {brand.name}
                  </span>
                </Link>
              </motion.div>
            ))}
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900 text-white relative overflow-hidden">
        {/* Background decorative elements */}
        <div className="absolute inset-0 overflow-hidden">
          <div className="absolute top-20 left-20 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl" />
          <div className="absolute bottom-20 right-20 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl" />
          <div className="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-cyan-500/5 rounded-full blur-3xl" />
        </div>

        <div className="relative w-full px-4 sm:px-6 lg:px-8 py-16">
          <div className="max-w-6xl mx-auto">
            <motion.div
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.8 }}
              className="text-center mb-12"
            >
              <div className="flex items-center justify-center gap-3 mb-4">
                <Smartphone className="text-blue-400" size={40} />
                <span className="text-3xl font-black bg-gradient-to-r from-cyan-400 via-blue-400 to-purple-400 bg-clip-text text-transparent">
                  Techmart
                </span>
              </div>
              <p className="text-slate-300 text-lg max-w-2xl mx-auto">
                Your ultimate destination for premium mobile technology, accessories, and expert repair services.
              </p>
            </motion.div>

            <div className="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
              {/* Quick Links */}
              <motion.div
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: 0.1, duration: 0.6 }}
              >
                <h3 className="text-lg font-bold mb-4 text-blue-400">Quick Links</h3>
                <ul className="space-y-2">
                  <li><Link to="/" className="text-slate-300 hover:text-white transition-colors">Home</Link></li>
                  <li><Link to="/shop" className="text-slate-300 hover:text-white transition-colors">Shop</Link></li>
                  <li><Link to="/shop?filter=new" className="text-slate-300 hover:text-white transition-colors">New Arrivals</Link></li>
                  <li><Link to="/shop?filter=deals" className="text-slate-300 hover:text-white transition-colors">Hot Deals</Link></li>
                </ul>
              </motion.div>

              {/* Categories */}
              <motion.div
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: 0.2, duration: 0.6 }}
              >
                <h3 className="text-lg font-bold mb-4 text-blue-400">Categories</h3>
                <ul className="space-y-2">
                  <li><Link to="/shop?category=smartphones" className="text-slate-300 hover:text-white transition-colors">Smartphones</Link></li>
                  <li><Link to="/shop?category=cases-covers" className="text-slate-300 hover:text-white transition-colors">Cases & Covers</Link></li>
                  <li><Link to="/shop?category=headphones-audio" className="text-slate-300 hover:text-white transition-colors">Audio</Link></li>
                  <li><Link to="/shop?category=chargers-power" className="text-slate-300 hover:text-white transition-colors">Accessories</Link></li>
                </ul>
              </motion.div>

              {/* Support */}
              <motion.div
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: 0.3, duration: 0.6 }}
              >
                <h3 className="text-lg font-bold mb-4 text-blue-400">Support</h3>
                <ul className="space-y-2">
                  <li><a href="#" className="text-slate-300 hover:text-white transition-colors">Contact Us</a></li>
                  <li><a href="#" className="text-slate-300 hover:text-white transition-colors">Shipping Info</a></li>
                  <li><a href="#" className="text-slate-300 hover:text-white transition-colors">Returns</a></li>
                  <li><a href="#" className="text-slate-300 hover:text-white transition-colors">FAQ</a></li>
                </ul>
              </motion.div>

              {/* Newsletter */}
              <motion.div
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: 0.4, duration: 0.6 }}
              >
                <h3 className="text-lg font-bold mb-4 text-blue-400">Stay Updated</h3>
                <p className="text-slate-300 mb-4">Get the latest deals and product updates.</p>
                <div className="flex gap-2">
                  <input
                    type="email"
                    placeholder="Your email"
                    className="flex-1 px-3 py-2 bg-slate-800 border border-slate-700 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:border-blue-500"
                  />
                  <button className="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-colors">
                    Subscribe
                  </button>
                </div>
              </motion.div>
            </div>

            <motion.div
              initial={{ opacity: 0 }}
              whileInView={{ opacity: 1 }}
              viewport={{ once: true }}
              transition={{ delay: 0.5, duration: 0.6 }}
              className="border-t border-slate-700 pt-8 text-center"
            >
              <p className="text-slate-400">
                © 2024 Techmart. All rights reserved. | Made with ❤️ for mobile enthusiasts
              </p>
            </motion.div>
          </div>
        </div>
      </footer>
    </motion.div>
  );
};