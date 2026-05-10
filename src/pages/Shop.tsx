import React, { useEffect, useState } from 'react';
import { useLocation, Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import { Search, Filter, X, ChevronDown } from 'lucide-react';
import { ProductCard } from '../components/ProductCard';
import { Product, getProducts, categories } from '../utils/api';
export const Shop = () => {
  const location = useLocation();
  const queryParams = new URLSearchParams(location.search);
  const initialBrand = queryParams.get('brand');
  const initialCategory = queryParams.get('category');
  const initialSubcategory = queryParams.get('subcategory');
  const initialFilter = queryParams.get('filter'); // 'new' or 'deals'
  const [allProducts, setAllProducts] = useState<Product[]>([]);
  const [filteredProducts, setFilteredProducts] = useState<Product[]>([]);
  const [allBrands, setAllBrands] = useState<string[]>([]);
  const [isLoading, setIsLoading] = useState(true);
  // Filters
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedBrands, setSelectedBrands] = useState<string[]>(
    initialBrand ? [initialBrand] : []
  );
  const [selectedCategory, setSelectedCategory] = useState<string>(
    initialCategory || ''
  );
  const [selectedSubcategory, setSelectedSubcategory] = useState<string>(
    initialSubcategory || ''
  );
  const [priceRange, setPriceRange] = useState<number>(1000000);
  const [sortBy, setSortBy] = useState('featured');
  const [specialFilter, setSpecialFilter] = useState<string>(
    initialFilter || ''
  );
  const [isMobileFiltersOpen, setIsMobileFiltersOpen] = useState(false);
  const [expandedFilterSections, setExpandedFilterSections] = useState<
    Record<string, boolean>>(
    {
      search: true,
      categories: true,
      brands: true,
      price: true,
      special: true
    });
  // Sync URL params on navigation
  useEffect(() => {
    const params = new URLSearchParams(location.search);
    const brand = params.get('brand');
    const cat = params.get('category');
    const sub = params.get('subcategory');
    const filter = params.get('filter');
    setSelectedBrands(brand ? [brand] : []);
    setSelectedCategory(cat || '');
    setSelectedSubcategory(sub || '');
    setSpecialFilter(filter || '');
  }, [location.search]);
  useEffect(() => {
    const fetchProducts = async () => {
      const data = await getProducts();
      setAllProducts(data);
      setAllBrands([...new Set(data.map((product) => product.brand))].sort());
      setIsLoading(false);
    };
    fetchProducts();
  }, []);
  useEffect(() => {
    let result = [...allProducts];
    // Special filters
    if (specialFilter === 'new') {
      result = result.filter((p) => p.isNewArrival);
    } else if (specialFilter === 'deals') {
      result = result.filter((p) => p.isOnSale);
    }
    // Search
    if (searchQuery) {
      const q = searchQuery.toLowerCase();
      result = result.filter(
        (p) =>
        p.name.toLowerCase().includes(q) ||
        p.brand.toLowerCase().includes(q) ||
        p.description.toLowerCase().includes(q)
      );
    }
    // Category
    if (selectedCategory) {
      result = result.filter((p) => p.category === selectedCategory);
    }
    // Subcategory
    if (selectedSubcategory) {
      result = result.filter((p) => p.subcategory === selectedSubcategory);
    }
    // Brand
    if (selectedBrands.length > 0) {
      result = result.filter((p) => selectedBrands.includes(p.brand));
    }
    // Price
    result = result.filter((p) => p.price <= priceRange);
    // Sort
    switch (sortBy) {
      case 'price-low':
        result.sort((a, b) => a.price - b.price);
        break;
      case 'price-high':
        result.sort((a, b) => b.price - a.price);
        break;
      case 'newest':
        result.sort((a, b) => Number(b.isNewArrival) - Number(a.isNewArrival));
        break;
      case 'rating':
        result.sort((a, b) => b.rating - a.rating);
        break;
    }
    setFilteredProducts(result);
  }, [
  allProducts,
  searchQuery,
  selectedBrands,
  selectedCategory,
  selectedSubcategory,
  priceRange,
  sortBy,
  specialFilter]
  );
  const toggleBrand = (brand: string) => {
    setSelectedBrands((prev) =>
    prev.includes(brand) ? prev.filter((b) => b !== brand) : [...prev, brand]
    );
  };
  const toggleSection = (section: string) => {
    setExpandedFilterSections((prev) => ({
      ...prev,
      [section]: !prev[section]
    }));
  };
  const clearFilters = () => {
    setSelectedBrands([]);
    setSelectedCategory('');
    setSelectedSubcategory('');
    setPriceRange(1000000);
    setSearchQuery('');
    setSortBy('featured');
    setSpecialFilter('');
  };
  const activeFilterCount = [
  selectedBrands.length > 0,
  selectedCategory !== '',
  selectedSubcategory !== '',
  priceRange < 1000000,
  specialFilter !== '',
  searchQuery !== ''].
  filter(Boolean).length;
  const currentCategoryObj = categories.find((c) => c.slug === selectedCategory);
  const pageTitle =
  specialFilter === 'new' ?
  'New Arrivals' :
  specialFilter === 'deals' ?
  'Hot Deals' :
  currentCategoryObj ?
  currentCategoryObj.name :
  'All Products';
  const FilterSection = ({
    title,
    section,
    children




  }: {title: string;section: string;children: React.ReactNode;}) =>
  <div>
      <button
      onClick={() => toggleSection(section)}
      className="flex items-center justify-between w-full mb-3">
      
        <h3 className="text-sm font-semibold text-slate-900 uppercase tracking-wider">
          {title}
        </h3>
        <ChevronDown
        size={14}
        className={`text-slate-400 transition-transform ${expandedFilterSections[section] ? 'rotate-180' : ''}`} />
      
      </button>
      {expandedFilterSections[section] && children}
    </div>;

  const FilterSidebar = () =>
  <div className="space-y-6">
      {/* Search */}
      <FilterSection title="Search" section="search">
        <div className="relative">
          <input
          type="text"
          placeholder="Search products..."
          value={searchQuery}
          onChange={(e) => setSearchQuery(e.target.value)}
          className="w-full pl-9 pr-4 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
        
          <Search
          className="absolute left-3 top-2.5 text-slate-400"
          size={16} />
        
        </div>
      </FilterSection>

      {/* Special Filters */}
      <FilterSection title="Quick Filters" section="special">
        <div className="flex flex-col gap-2">
          <button
          onClick={() =>
          setSpecialFilter(specialFilter === 'new' ? '' : 'new')
          }
          className={`text-left px-3 py-2 rounded-lg text-sm font-medium transition-colors ${specialFilter === 'new' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border border-transparent'}`}>
          
            New Arrivals
          </button>
          <button
          onClick={() =>
          setSpecialFilter(specialFilter === 'deals' ? '' : 'deals')
          }
          className={`text-left px-3 py-2 rounded-lg text-sm font-medium transition-colors ${specialFilter === 'deals' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border border-transparent'}`}>
          
            Hot Deals
          </button>
        </div>
      </FilterSection>

      {/* Categories */}
      <FilterSection title="Categories" section="categories">
        <div className="space-y-1">
          <button
          onClick={() => {
            setSelectedCategory('');
            setSelectedSubcategory('');
          }}
          className={`w-full text-left px-3 py-1.5 rounded text-sm transition-colors ${!selectedCategory ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-50'}`}>
          
            All Categories
          </button>
          {categories.map((cat) =>
        <div key={cat.slug}>
              <button
            onClick={() => {
              setSelectedCategory(
                cat.slug === selectedCategory ? '' : cat.slug
              );
              setSelectedSubcategory('');
            }}
            className={`w-full text-left px-3 py-1.5 rounded text-sm transition-colors ${selectedCategory === cat.slug ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-50'}`}>
            
                {cat.name}
              </button>
              {selectedCategory === cat.slug &&
          <div className="ml-4 mt-1 space-y-0.5">
                  {cat.subcategories.map((sub) =>
            <button
              key={sub.slug}
              onClick={() =>
              setSelectedSubcategory(
                sub.slug === selectedSubcategory ? '' : sub.slug
              )
              }
              className={`w-full text-left px-3 py-1 rounded text-xs transition-colors ${selectedSubcategory === sub.slug ? 'bg-blue-100 text-blue-700 font-medium' : 'text-slate-500 hover:bg-slate-50'}`}>
              
                      {sub.name}
                    </button>
            )}
                </div>
          }
            </div>
        )}
        </div>
      </FilterSection>

      {/* Brands */}
      <FilterSection title="Brands" section="brands">
        <div className="space-y-2 max-h-48 overflow-y-auto">
          {allBrands.map((brand) =>
        <label
          key={brand}
          className="flex items-center gap-2.5 cursor-pointer group">
          
              <div className="relative flex items-center justify-center w-4 h-4 border rounded border-slate-300 group-hover:border-blue-500 transition-colors shrink-0">
                <input
              type="checkbox"
              className="peer sr-only"
              checked={selectedBrands.includes(brand)}
              onChange={() => toggleBrand(brand)} />
            
                <div className="absolute inset-0 bg-blue-600 rounded opacity-0 peer-checked:opacity-100 transition-opacity flex items-center justify-center">
                  <svg
                className="w-2.5 h-2.5 text-white"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                strokeWidth={3}>
                
                    <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  d="M5 13l4 4L19 7" />
                
                  </svg>
                </div>
              </div>
              <span className="text-sm text-slate-600 group-hover:text-slate-900 transition-colors">
                {brand}
              </span>
            </label>
        )}
        </div>
      </FilterSection>

      {/* Price */}
      <FilterSection title="Max Price" section="price">
        <div className="flex justify-between items-center mb-2">
          <span className="text-xs text-slate-400">Rs 0</span>
          <span className="text-sm text-blue-600 font-semibold">
            Rs {priceRange.toLocaleString()}
          </span>
          <span className="text-xs text-slate-400">Rs 1,000,000</span>
        </div>
        <input
        type="range"
        min="0"
        max="1000000"
        step="10000"
        value={priceRange}
        onChange={(e) => setPriceRange(Number(e.target.value))}
        className="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-blue-600" />
      
      </FilterSection>

      {activeFilterCount > 0 &&
    <button
      onClick={clearFilters}
      className="w-full py-2 text-sm font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 transition-colors">
      
          Clear All Filters ({activeFilterCount})
        </button>
    }
    </div>;

  return (
    <motion.div
      initial={{
        opacity: 0
      }}
      animate={{
        opacity: 1
      }}
      className="min-h-screen bg-slate-50 py-8">
      
      <div className="w-full px-4 sm:px-6 lg:px-8">
        {/* Header */}
        <div className="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
          <div>
            <h1 className="text-5xl font-bold text-slate-900">{pageTitle}</h1>
            <p className="text-lg text-slate-500 mt-1">
              {filteredProducts.length} product
              {filteredProducts.length !== 1 ? 's' : ''} found
            </p>
          </div>
          <div className="flex items-center gap-3">
            <button
              className="lg:hidden flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-lg text-slate-700 font-medium text-sm"
              onClick={() => setIsMobileFiltersOpen(true)}>
              
              <Filter size={16} /> Filters{' '}
              {activeFilterCount > 0 &&
              <span className="bg-blue-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                  {activeFilterCount}
                </span>
              }
            </button>
            <div className="flex items-center gap-2 bg-white border border-slate-200 rounded-lg px-3 py-2">
              <span className="text-xs text-slate-500">Sort:</span>
              <select
                value={sortBy}
                onChange={(e) => setSortBy(e.target.value)}
                className="text-sm font-medium text-slate-900 bg-transparent border-none focus:ring-0 cursor-pointer outline-none">
                
                <option value="featured">Featured</option>
                <option value="newest">New Arrivals</option>
                <option value="price-low">Price: Low → High</option>
                <option value="price-high">Price: High → Low</option>
                <option value="rating">Top Rated</option>
              </select>
            </div>
          </div>
        </div>

        <div className="flex flex-col lg:flex-row gap-8">
          {/* Desktop Sidebar */}
          <div className="hidden lg:block w-64 shrink-0">
            <div className="bg-white p-5 rounded-xl border border-slate-100 sticky top-24">
              <FilterSidebar />
            </div>
          </div>

          {/* Mobile Filter Drawer */}
          {isMobileFiltersOpen &&
          <div className="fixed inset-0 z-50 flex lg:hidden">
              <div
              className="fixed inset-0 bg-slate-900/50"
              onClick={() => setIsMobileFiltersOpen(false)} />
            
              <div className="relative w-full max-w-xs bg-white h-full overflow-y-auto p-5 shadow-xl ml-auto">
                <div className="flex items-center justify-between mb-6">
                  <h2 className="text-lg font-bold text-slate-900">Filters</h2>
                  <button
                  onClick={() => setIsMobileFiltersOpen(false)}
                  className="p-2 text-slate-400 hover:text-slate-900">
                  
                    <X size={24} />
                  </button>
                </div>
                <FilterSidebar />
              </div>
            </div>
          }

          {/* Product Grid */}
          <div className="flex-1">
            {isLoading ?
            <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                {[1, 2, 3, 4, 5, 6].map((n) =>
              <div
                key={n}
                className="bg-white rounded-xl aspect-square animate-pulse border border-slate-100" />

              )}
              </div> :
            filteredProducts.length > 0 ?
            <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                {filteredProducts.map((product, idx) =>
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
                  delay: Math.min(idx * 0.03, 0.3)
                }}>
                
                    <ProductCard product={product} />
                  </motion.div>
              )}
              </div> :

            <div className="bg-white rounded-xl border border-slate-100 p-12 text-center">
                <div className="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                  <Search className="text-slate-400" size={24} />
                </div>
                <h3 className="text-xl font-bold text-slate-900 mb-2">
                  No products found
                </h3>
                <p className="text-slate-500 mb-6">
                  Try adjusting your filters or search terms.
                </p>
                <button
                onClick={clearFilters}
                className="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                
                  Clear Filters
                </button>
              </div>
            }
          </div>
        </div>
      </div>
    </motion.div>);

};