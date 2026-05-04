export interface Product {
  id: string;
  name: string;
  brand: string;
  price: number;
  originalPrice?: number;
  image: string;
  rating: number;
  specs: Record<string, string>;
  colors: string[];
  category: string;
  subcategory: string;
  isOnSale: boolean;
  isNewArrival: boolean;
  description: string;
}

export interface Category {
  name: string;
  slug: string;
  icon: string; // lucide icon name
  image: string; // category image URL
  subcategories: {name: string;slug: string;}[];
}

export const categories: Category[] = [
{
  name: 'Smartphones',
  slug: 'smartphones',
  icon: 'Smartphone',
  image: 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400&h=400&fit=crop',
  subcategories: [
  { name: 'Android', slug: 'android' },
  { name: 'iOS', slug: 'ios' },
  { name: 'Foldable', slug: 'foldable' }]

},
{
  name: 'Cases & Covers',
  slug: 'cases-covers',
  icon: 'Shield',
  image: 'https://images.unsplash.com/photo-1601593346740-925612772716?w=400&h=400&fit=crop',
  subcategories: [
  { name: 'iPhone Cases', slug: 'iphone-cases' },
  { name: 'Samsung Cases', slug: 'samsung-cases' },
  { name: 'Universal Cases', slug: 'universal-cases' }]

},
{
  name: 'Screen Protectors',
  slug: 'screen-protectors',
  icon: 'Layers',
  image: 'https://images.unsplash.com/photo-1583394838336-acd977736f90?w=400&h=400&fit=crop',
  subcategories: [
  { name: 'Tempered Glass', slug: 'tempered-glass' },
  { name: 'Film Protectors', slug: 'film-protectors' }]

},
{
  name: 'Chargers & Power',
  slug: 'chargers-power',
  icon: 'Zap',
  image: 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=400&h=400&fit=crop',
  subcategories: [
  { name: 'Wall Chargers', slug: 'wall-chargers' },
  { name: 'Wireless Chargers', slug: 'wireless-chargers' },
  { name: 'Power Banks', slug: 'power-banks' },
  { name: 'Cables & Adapters', slug: 'cables-adapters' }]

},
{
  name: 'Headphones & Audio',
  slug: 'headphones-audio',
  icon: 'Headphones',
  image: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop',
  subcategories: [
  { name: 'Wireless Earbuds', slug: 'wireless-earbuds' },
  { name: 'Over-Ear Headphones', slug: 'over-ear' },
  { name: 'Bluetooth Speakers', slug: 'bluetooth-speakers' }]

},
{
  name: 'Tablets & Wearables',
  slug: 'tablets-wearables',
  icon: 'Tablet',
  image: 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=400&h=400&fit=crop',
  subcategories: [
  { name: 'Tablets', slug: 'tablets' },
  { name: 'Smartwatches', slug: 'smartwatches' },
  { name: 'Fitness Trackers', slug: 'fitness-trackers' }]

},
{
  name: 'Spare Parts & Repair',
  slug: 'spare-parts',
  icon: 'Wrench',
  image: 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=400&h=400&fit=crop',
  subcategories: [
  { name: 'Screens & Displays', slug: 'screens-displays' },
  { name: 'Batteries', slug: 'batteries' },
  { name: 'Repair Kits', slug: 'repair-kits' }]

},
{
  name: 'Mobile Gadgets',
  slug: 'mobile-gadgets',
  icon: 'Aperture',
  image: 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop',
  subcategories: [
  { name: 'Phone Holders & Stands', slug: 'holders-stands' },
  { name: 'Selfie Sticks & Stabilizers', slug: 'selfie-stabilizers' },
  { name: 'Car Mounts', slug: 'car-mounts' }]

}];


const products: Product[] = [
// ===== SMARTPHONES =====
{
  id: '1',
  name: 'iPhone 15 Pro Max',
  brand: 'Apple',
  price: 1199,
  image:
  'https://images.unsplash.com/photo-1696446701796-da61225697cc?w=800&q=80',
  rating: 4.9,
  specs: {
    Screen: '6.7" Super Retina XDR OLED',
    Processor: 'A17 Pro',
    RAM: '8GB',
    Storage: '256GB',
    Battery: '4422 mAh',
    Camera: '48MP + 12MP UW + 12MP Tele (5x)'
  },
  colors: [
  'Natural Titanium',
  'Blue Titanium',
  'White Titanium',
  'Black Titanium'],

  category: 'smartphones',
  subcategory: 'ios',
  isOnSale: false,
  isNewArrival: true,
  description:
  'Forged in titanium and featuring the groundbreaking A17 Pro chip, a customizable Action button, and the most powerful iPhone camera system ever.'
},
{
  id: '2',
  name: 'Samsung Galaxy S24 Ultra',
  brand: 'Samsung',
  price: 1299,
  image:
  'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=800&q=80',
  rating: 4.8,
  specs: {
    Screen: '6.8" Dynamic AMOLED 2X',
    Processor: 'Snapdragon 8 Gen 3',
    RAM: '12GB',
    Storage: '512GB',
    Battery: '5000 mAh',
    Camera: '200MP + 50MP + 12MP + 10MP'
  },
  colors: ['Titanium Gray', 'Titanium Black', 'Titanium Violet'],
  category: 'smartphones',
  subcategory: 'android',
  isOnSale: false,
  isNewArrival: true,
  description:
  'Welcome to the era of mobile AI. With Galaxy S24 Ultra, unleash whole new levels of creativity, productivity and possibility.'
},
{
  id: '3',
  name: 'Google Pixel 8 Pro',
  brand: 'Google',
  price: 899,
  originalPrice: 999,
  image:
  'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=800&q=80',
  rating: 4.7,
  specs: {
    Screen: '6.7" Super Actua LTPO OLED',
    Processor: 'Google Tensor G3',
    RAM: '12GB',
    Storage: '128GB',
    Battery: '5050 mAh',
    Camera: '50MP + 48MP UW + 48MP Tele'
  },
  colors: ['Obsidian', 'Porcelain', 'Bay'],
  category: 'smartphones',
  subcategory: 'android',
  isOnSale: true,
  isNewArrival: false,
  description:
  'The all-pro phone engineered by Google. Super fast, powerful, and secure with the Google Tensor G3 chip.'
},
{
  id: '4',
  name: 'OnePlus 12',
  brand: 'OnePlus',
  price: 799,
  image:
  'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=800&q=80',
  rating: 4.6,
  specs: {
    Screen: '6.82" ProXDR Display',
    Processor: 'Snapdragon 8 Gen 3',
    RAM: '16GB',
    Storage: '512GB',
    Battery: '5400 mAh',
    Camera: '50MP + 64MP Tele + 48MP UW'
  },
  colors: ['Flowy Emerald', 'Silky Black'],
  category: 'smartphones',
  subcategory: 'android',
  isOnSale: false,
  isNewArrival: false,
  description:
  'Smooth Beyond Belief. Uncompromised performance with the latest Snapdragon 8 Gen 3 and up to 16GB of RAM.'
},
{
  id: '5',
  name: 'iPhone 15',
  brand: 'Apple',
  price: 799,
  image:
  'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800&q=80',
  rating: 4.8,
  specs: {
    Screen: '6.1" Super Retina XDR OLED',
    Processor: 'A16 Bionic',
    RAM: '6GB',
    Storage: '128GB',
    Battery: '3349 mAh',
    Camera: '48MP + 12MP UW'
  },
  colors: ['Pink', 'Yellow', 'Green', 'Blue', 'Black'],
  category: 'smartphones',
  subcategory: 'ios',
  isOnSale: false,
  isNewArrival: false,
  description:
  'Dynamic Island stays on top of it all. 48MP Main camera. High-resolution photos. 2x Telephoto.'
},
{
  id: '6',
  name: 'Xiaomi 14 Pro',
  brand: 'Xiaomi',
  price: 849,
  originalPrice: 949,
  image:
  'https://images.unsplash.com/photo-1575311373937-040b8e1fd5b0?w=800&q=80',
  rating: 4.5,
  specs: {
    Screen: '6.73" LTPO AMOLED',
    Processor: 'Snapdragon 8 Gen 3',
    RAM: '12GB',
    Storage: '256GB',
    Battery: '4880 mAh',
    Camera: '50MP + 50MP Tele + 50MP UW'
  },
  colors: ['Black', 'Silver', 'Titanium', 'Green'],
  category: 'smartphones',
  subcategory: 'android',
  isOnSale: true,
  isNewArrival: false,
  description:
  'Leica Summilux optical lens. Light hunter 900 image sensor. All-around liquid display.'
},
{
  id: '7',
  name: 'Samsung Galaxy Z Fold 5',
  brand: 'Samsung',
  price: 1799,
  image:
  'https://images.unsplash.com/photo-1605236453806-6ff36851218e?w=800&q=80',
  rating: 4.6,
  specs: {
    Screen: '7.6" Foldable Dynamic AMOLED 2X',
    Processor: 'Snapdragon 8 Gen 2',
    RAM: '12GB',
    Storage: '512GB',
    Battery: '4400 mAh',
    Camera: '50MP + 10MP Tele + 12MP UW'
  },
  colors: ['Icy Blue', 'Phantom Black', 'Cream'],
  category: 'smartphones',
  subcategory: 'foldable',
  isOnSale: false,
  isNewArrival: false,
  description:
  'The ultimate foldable. Unfold a stunning, immersive 7.6" screen for gaming, cinematic viewing, and PC-style productivity.'
},
{
  id: '8',
  name: 'Samsung Galaxy A54 5G',
  brand: 'Samsung',
  price: 399,
  originalPrice: 449,
  image:
  'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=800&q=80',
  rating: 4.3,
  specs: {
    Screen: '6.4" Super AMOLED',
    Processor: 'Exynos 1380',
    RAM: '6GB',
    Storage: '128GB',
    Battery: '5000 mAh',
    Camera: '50MP + 12MP UW + 5MP Macro'
  },
  colors: ['Awesome Graphite', 'Awesome White', 'Awesome Violet'],
  category: 'smartphones',
  subcategory: 'android',
  isOnSale: true,
  isNewArrival: false,
  description:
  'Capture awesome moments with multi-cameras. Clear display even in bright sunlight.'
},

// ===== CASES & COVERS =====
{
  id: '20',
  name: 'Apple MagSafe Clear Case',
  brand: 'Apple',
  price: 49,
  image:
  'https://images.unsplash.com/photo-1601784551446-20c9e07cdbdb?w=800&q=80',
  rating: 4.5,
  specs: {
    Compatibility: 'iPhone 15 Pro Max',
    Material: 'Polycarbonate + MagSafe',
    Protection: 'Drop tested (1.2m)',
    Weight: '28g'
  },
  colors: ['Clear'],
  category: 'cases-covers',
  subcategory: 'iphone-cases',
  isOnSale: false,
  isNewArrival: true,
  description:
  'Designed by Apple to complement iPhone 15 Pro Max. Built-in magnets align perfectly with MagSafe accessories.'
},
{
  id: '21',
  name: 'Spigen Tough Armor Galaxy S24',
  brand: 'Spigen',
  price: 29,
  originalPrice: 39,
  image:
  'https://images.unsplash.com/photo-1609081219090-a6d81d3085bf?w=800&q=80',
  rating: 4.6,
  specs: {
    Compatibility: 'Samsung Galaxy S24 Ultra',
    Material: 'TPU + Polycarbonate',
    Protection: 'Military-grade drop (MIL-STD-810G)',
    Features: 'Built-in kickstand'
  },
  colors: ['Black', 'Gunmetal'],
  category: 'cases-covers',
  subcategory: 'samsung-cases',
  isOnSale: true,
  isNewArrival: false,
  description:
  'Dual-layer protection with Air Cushion Technology for shock absorption. Integrated kickstand for hands-free viewing.'
},
{
  id: '22',
  name: 'OtterBox Symmetry Universal',
  brand: 'OtterBox',
  price: 39,
  image:
  'https://images.unsplash.com/photo-1586953208270-767889fa9b0e?w=800&q=80',
  rating: 4.4,
  specs: {
    Compatibility: 'Universal (6.1"-6.7")',
    Material: 'Synthetic rubber + Polycarbonate',
    Protection: 'DROP+ 3x tested',
    Features: 'Antimicrobial protection'
  },
  colors: ['Black', 'Blue', 'Pink'],
  category: 'cases-covers',
  subcategory: 'universal-cases',
  isOnSale: false,
  isNewArrival: false,
  description:
  'Slim yet protective. Raised edges guard the screen and camera. Antimicrobial technology inhibits bacterial growth.'
},

// ===== SCREEN PROTECTORS =====
{
  id: '25',
  name: 'Belkin UltraGlass 2 Screen Protector',
  brand: 'Belkin',
  price: 39,
  image:
  'https://images.unsplash.com/photo-1616348436168-de43ad0db179?w=800&q=80',
  rating: 4.7,
  specs: {
    Compatibility: 'iPhone 15 Pro',
    Type: 'Tempered Glass',
    Hardness: '9H',
    Features: 'Anti-fingerprint, Edge-to-edge'
  },
  colors: ['Clear'],
  category: 'screen-protectors',
  subcategory: 'tempered-glass',
  isOnSale: false,
  isNewArrival: true,
  description:
  'Double ion-exchange strengthened glass for superior scratch and drop protection. Easy alignment tray included.'
},
{
  id: '26',
  name: 'amFilm Privacy Screen Protector',
  brand: 'amFilm',
  price: 14,
  originalPrice: 19,
  image:
  'https://images.unsplash.com/photo-1616348436168-de43ad0db179?w=800&q=80',
  rating: 4.3,
  specs: {
    Compatibility: 'Samsung Galaxy S24',
    Type: 'TPU Film',
    Features: 'Privacy filter, Self-healing',
    Pack: '3-pack'
  },
  colors: ['Matte'],
  category: 'screen-protectors',
  subcategory: 'film-protectors',
  isOnSale: true,
  isNewArrival: false,
  description:
  'Privacy film that darkens the screen when viewed from side angles. Self-healing technology for minor scratches.'
},

// ===== CHARGERS & POWER =====
{
  id: '30',
  name: 'Anker 67W GaN Charger',
  brand: 'Anker',
  price: 45,
  image:
  'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=800&q=80',
  rating: 4.8,
  specs: {
    Output: '67W USB-C PD 3.0',
    Ports: '1x USB-C, 1x USB-A',
    Technology: 'GaN II',
    Compatibility: 'iPhone, Samsung, MacBook Air'
  },
  colors: ['White', 'Black'],
  category: 'chargers-power',
  subcategory: 'wall-chargers',
  isOnSale: false,
  isNewArrival: true,
  description:
  'Ultra-compact GaN charger delivers 67W of power. Charge your phone to 50% in just 20 minutes.'
},
{
  id: '31',
  name: 'Apple MagSafe Wireless Charger',
  brand: 'Apple',
  price: 39,
  image:
  'https://images.unsplash.com/photo-1615526675159-e248c3021d3f?w=800&q=80',
  rating: 4.6,
  specs: {
    Output: '15W (MagSafe), 7.5W (Qi)',
    Type: 'Magnetic Wireless',
    Compatibility: 'iPhone 12 and later',
    Cable: '1m USB-C'
  },
  colors: ['White'],
  category: 'chargers-power',
  subcategory: 'wireless-chargers',
  isOnSale: false,
  isNewArrival: false,
  description:
  'Perfectly aligned magnets attach to your iPhone for faster wireless charging up to 15W.'
},
{
  id: '32',
  name: 'Anker PowerCore 26800mAh',
  brand: 'Anker',
  price: 65,
  originalPrice: 79,
  image:
  'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=800&q=80',
  rating: 4.7,
  specs: {
    Capacity: '26800 mAh',
    Output: '60W USB-C PD',
    Ports: '2x USB-C, 1x USB-A',
    Weight: '480g'
  },
  colors: ['Black'],
  category: 'chargers-power',
  subcategory: 'power-banks',
  isOnSale: true,
  isNewArrival: false,
  description:
  'Massive 26800mAh capacity charges an iPhone 15 over 6 times. 60W USB-C output can even charge laptops.'
},
{
  id: '33',
  name: 'Ugreen USB-C to Lightning Cable 2m',
  brand: 'Ugreen',
  price: 15,
  image:
  'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=800&q=80',
  rating: 4.5,
  specs: {
    Type: 'USB-C to Lightning',
    Length: '2 meters',
    Speed: 'USB 2.0 (480Mbps)',
    Rating: 'MFi Certified, 3A fast charge'
  },
  colors: ['White', 'Black'],
  category: 'chargers-power',
  subcategory: 'cables-adapters',
  isOnSale: false,
  isNewArrival: false,
  description:
  'Apple MFi certified cable for reliable fast charging and data sync. Braided nylon for extra durability.'
},

// ===== HEADPHONES & AUDIO =====
{
  id: '40',
  name: 'Apple AirPods Pro 2',
  brand: 'Apple',
  price: 249,
  image:
  'https://images.unsplash.com/photo-1606220588913-b3aacb4d2f46?w=800&q=80',
  rating: 4.9,
  specs: {
    Type: 'True Wireless Earbuds',
    ANC: 'Active Noise Cancellation',
    Battery: '6h (30h with case)',
    Chip: 'H2',
    Connectivity: 'Bluetooth 5.3'
  },
  colors: ['White'],
  category: 'headphones-audio',
  subcategory: 'wireless-earbuds',
  isOnSale: false,
  isNewArrival: true,
  description:
  'Rebuilt from the sound up. Featuring the Apple H2 chip, 2x more Active Noise Cancellation, and Adaptive Transparency.'
},
{
  id: '41',
  name: 'Sony WH-1000XM5',
  brand: 'Sony',
  price: 349,
  originalPrice: 399,
  image:
  'https://images.unsplash.com/photo-1618366712010-f4ae9c647dcb?w=800&q=80',
  rating: 4.8,
  specs: {
    Type: 'Over-Ear Wireless',
    ANC: 'Industry-leading ANC',
    Battery: '30 hours',
    Driver: '30mm',
    Connectivity: 'Bluetooth 5.2, LDAC'
  },
  colors: ['Black', 'Silver', 'Midnight Blue'],
  category: 'headphones-audio',
  subcategory: 'over-ear',
  isOnSale: true,
  isNewArrival: false,
  description:
  'Industry-leading noise cancellation with Auto NC Optimizer. Crystal clear hands-free calling with 4 beamforming microphones.'
},
{
  id: '42',
  name: 'JBL Charge 5 Bluetooth Speaker',
  brand: 'JBL',
  price: 179,
  image:
  'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800&q=80',
  rating: 4.7,
  specs: {
    Type: 'Portable Bluetooth Speaker',
    Battery: '20 hours',
    Waterproof: 'IP67',
    Output: '40W',
    Features: 'Powerbank function, PartyBoost'
  },
  colors: ['Black', 'Blue', 'Red', 'Teal'],
  category: 'headphones-audio',
  subcategory: 'bluetooth-speakers',
  isOnSale: false,
  isNewArrival: false,
  description:
  'Bold JBL Original Pro Sound with deep bass. IP67 waterproof and dustproof. Built-in powerbank to charge your devices.'
},
{
  id: '43',
  name: 'Samsung Galaxy Buds3 Pro',
  brand: 'Samsung',
  price: 229,
  image:
  'https://images.unsplash.com/photo-1590658268037-6bf12f032f55?w=800&q=80',
  rating: 4.6,
  specs: {
    Type: 'True Wireless Earbuds',
    ANC: 'Intelligent ANC',
    Battery: '7h (29h with case)',
    Driver: '10.5mm dynamic + 6.1mm planar',
    Connectivity: 'Bluetooth 5.4'
  },
  colors: ['White', 'Silver'],
  category: 'headphones-audio',
  subcategory: 'wireless-earbuds',
  isOnSale: false,
  isNewArrival: true,
  description:
  'Blade lights design with 2-way speakers for Hi-Fi 360 Audio. Galaxy AI-powered interpreter and adaptive noise control.'
},

// ===== TABLETS & WEARABLES =====
{
  id: '50',
  name: 'iPad Air M2',
  brand: 'Apple',
  price: 599,
  image:
  'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=800&q=80',
  rating: 4.8,
  specs: {
    Screen: '11" Liquid Retina',
    Chip: 'Apple M2',
    Storage: '128GB',
    Battery: '10 hours',
    Connectivity: 'Wi-Fi 6E, Bluetooth 5.3'
  },
  colors: ['Space Gray', 'Starlight', 'Purple', 'Blue'],
  category: 'tablets-wearables',
  subcategory: 'tablets',
  isOnSale: false,
  isNewArrival: true,
  description:
  'Supercharged by the M2 chip. A stunning 11-inch Liquid Retina display. Works with Apple Pencil and Magic Keyboard.'
},
{
  id: '51',
  name: 'Apple Watch Series 9',
  brand: 'Apple',
  price: 399,
  image:
  'https://images.unsplash.com/photo-1546868871-af0de0ae72be?w=800&q=80',
  rating: 4.7,
  specs: {
    Display: '45mm Always-On Retina',
    Chip: 'S9 SiP',
    Battery: '18 hours',
    Sensors: 'Heart rate, SpO2, Temperature',
    Water: '50m water resistant'
  },
  colors: ['Midnight', 'Starlight', 'Silver', 'Pink'],
  category: 'tablets-wearables',
  subcategory: 'smartwatches',
  isOnSale: false,
  isNewArrival: true,
  description:
  'The most powerful Apple Watch. Double Tap gesture, brighter display, and precision finding for iPhone.'
},
{
  id: '52',
  name: 'Samsung Galaxy Tab S9',
  brand: 'Samsung',
  price: 799,
  originalPrice: 849,
  image:
  'https://images.unsplash.com/photo-1561154464-82e9aab32f4d?w=800&q=80',
  rating: 4.6,
  specs: {
    Screen: '11" Dynamic AMOLED 2X',
    Processor: 'Snapdragon 8 Gen 2',
    Storage: '256GB',
    Battery: '8400 mAh',
    Features: 'S Pen included, IP68'
  },
  colors: ['Graphite', 'Beige'],
  category: 'tablets-wearables',
  subcategory: 'tablets',
  isOnSale: true,
  isNewArrival: false,
  description:
  'Galaxy Tab S9 brings the Dynamic AMOLED 2X display with Vision Booster. S Pen included for creative freedom.'
},
{
  id: '53',
  name: 'Fitbit Charge 6',
  brand: 'Fitbit',
  price: 159,
  image:
  'https://images.unsplash.com/photo-1575311373937-040b8e1fd5b0?w=800&q=80',
  rating: 4.4,
  specs: {
    Display: '1.04" AMOLED',
    Battery: '7 days',
    Sensors: 'Heart rate, SpO2, EDA, Skin temp',
    GPS: 'Built-in GPS',
    Water: '50m water resistant'
  },
  colors: ['Black', 'Coral', 'Porcelain'],
  category: 'tablets-wearables',
  subcategory: 'fitness-trackers',
  isOnSale: false,
  isNewArrival: false,
  description:
  'Advanced health and fitness tracker with Google integration. Built-in GPS, heart rate zones, and Daily Readiness Score.'
},

// ===== SPARE PARTS & REPAIR =====
{
  id: '60',
  name: 'iPhone 14 Pro OLED Screen Assembly',
  brand: 'Generic',
  price: 129,
  image:
  'https://images.unsplash.com/photo-1621330396173-e41b1cafd17f?w=800&q=80',
  rating: 4.2,
  specs: {
    Compatibility: 'iPhone 14 Pro',
    Type: 'OLED Display Assembly',
    Includes: 'Screen + Digitizer + Frame',
    Quality: 'OEM Grade A'
  },
  colors: ['Black'],
  category: 'spare-parts',
  subcategory: 'screens-displays',
  isOnSale: false,
  isNewArrival: false,
  description:
  'OEM-grade OLED display replacement for iPhone 14 Pro. Pre-assembled with digitizer and frame for easier installation.'
},
{
  id: '61',
  name: 'Samsung Galaxy S23 Battery Replacement',
  brand: 'Generic',
  price: 29,
  image:
  'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=800&q=80',
  rating: 4.1,
  specs: {
    Compatibility: 'Samsung Galaxy S23',
    Capacity: '3900 mAh',
    Type: 'Li-Ion',
    Includes: 'Battery + adhesive strips'
  },
  colors: ['Black'],
  category: 'spare-parts',
  subcategory: 'batteries',
  isOnSale: false,
  isNewArrival: false,
  description:
  'High-quality replacement battery for Samsung Galaxy S23. Matches OEM specifications for capacity and performance.'
},
{
  id: '62',
  name: 'iFixit Pro Tech Toolkit',
  brand: 'iFixit',
  price: 74,
  originalPrice: 84,
  image:
  'https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=800&q=80',
  rating: 4.8,
  specs: {
    Pieces: '64 precision bits',
    Tools: 'Spudger, tweezers, suction cup, opening picks',
    Case: 'Zippered canvas roll',
    Warranty: 'Lifetime'
  },
  colors: ['Blue'],
  category: 'spare-parts',
  subcategory: 'repair-kits',
  isOnSale: true,
  isNewArrival: false,
  description:
  'The gold standard in electronics repair. 64 precision bits handle any phone, tablet, or laptop repair job.'
},

// ===== MOBILE GADGETS =====
{
  id: '70',
  name: 'MagSafe Car Mount Pro',
  brand: 'Belkin',
  price: 39,
  image:
  'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=800&q=80',
  rating: 4.5,
  specs: {
    Type: 'Magnetic Car Mount',
    Compatibility: 'MagSafe iPhones',
    Mount: 'Air vent clip',
    Rotation: '360° adjustable'
  },
  colors: ['Black'],
  category: 'mobile-gadgets',
  subcategory: 'car-mounts',
  isOnSale: false,
  isNewArrival: true,
  description:
  'Strong magnetic mount snaps your MagSafe iPhone into place. One-handed operation with 360° rotation.'
},
{
  id: '71',
  name: 'DJI OM 6 Smartphone Gimbal',
  brand: 'DJI',
  price: 159,
  originalPrice: 179,
  image:
  'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=800&q=80',
  rating: 4.7,
  specs: {
    Type: '3-Axis Gimbal Stabilizer',
    Battery: '6.4 hours',
    Features: 'ActiveTrack 5.0, Gesture Control',
    Weight: '309g',
    Compatibility: 'Phones up to 290g'
  },
  colors: ['Platinum Gray'],
  category: 'mobile-gadgets',
  subcategory: 'selfie-stabilizers',
  isOnSale: true,
  isNewArrival: false,
  description:
  'Professional-grade 3-axis stabilization for cinematic smartphone videos. Built-in extension rod and magnetic phone clamp.'
},
{
  id: '72',
  name: 'Lamicall Adjustable Phone Stand',
  brand: 'Lamicall',
  price: 15,
  image:
  'https://images.unsplash.com/photo-1586953208270-767889fa9b0e?w=800&q=80',
  rating: 4.6,
  specs: {
    Type: 'Desktop Phone Stand',
    Material: 'Aluminum Alloy',
    Compatibility: 'All phones 4"-8"',
    Angle: 'Adjustable 0°-100°'
  },
  colors: ['Silver', 'Black', 'Rose Gold'],
  category: 'mobile-gadgets',
  subcategory: 'holders-stands',
  isOnSale: false,
  isNewArrival: false,
  description:
  'Premium aluminum alloy desk stand with adjustable viewing angle. Anti-slip silicone pads protect your device.'
}];


// ===== API Functions =====
// These functions use the PHP/MySQL backend when available and fall back to mock data.

const API_BASE = import.meta.env.VITE_API_BASE_URL || '/api';

const delay = (ms: number) => new Promise((resolve) => setTimeout(resolve, ms));

const buildUrl = (
  path: string,
  params?: Record<string, string | number | boolean>
) => {
  const url = new URL(`${API_BASE}/${path}`, window.location.origin);
  if (params) {
    Object.entries(params).forEach(([key, value]) => {
      if (value !== undefined && value !== null && value !== '') {
        url.searchParams.set(key, String(value));
      }
    });
  }
  return url.toString();
};

const fetchJson = async <T>(path: string, params?: Record<string, string | number | boolean>): Promise<T> => {
  const url = buildUrl(path, params);
  const response = await fetch(url);
  if (!response.ok) {
    throw new Error(`API request failed: ${response.status} ${response.statusText}`);
  }
  return response.json();
};

export const getProducts = async (): Promise<Product[]> => {
  try {
    return await fetchJson<Product[]>('api.php', { resource: 'products' });
  } catch (error) {
    console.warn('Backend unavailable, using mock products.', error);
    await delay(300);
    return products;
  }
};

export const getProductById = async (
  id: string
): Promise<Product | undefined> => {
  try {
    return await fetchJson<Product>('api.php', {
      resource: 'product',
      id,
    });
  } catch (error) {
    console.warn('Backend unavailable, using mock product by id.', error);
    await delay(200);
    return products.find((p) => p.id === id);
  }
};

export const getProductsByCategory = async (
  categorySlug: string
): Promise<Product[]> => {
  try {
    return await fetchJson<Product[]>('api.php', {
      resource: 'products',
      category: categorySlug,
    });
  } catch (error) {
    console.warn('Backend unavailable, using mock category products.', error);
    await delay(300);
    return products.filter((p) => p.category === categorySlug);
  }
};

export const getProductsBySubcategory = async (
  subcategorySlug: string
): Promise<Product[]> => {
  try {
    return await fetchJson<Product[]>('api.php', {
      resource: 'products',
      subcategory: subcategorySlug,
    });
  } catch (error) {
    console.warn('Backend unavailable, using mock subcategory products.', error);
    await delay(300);
    return products.filter((p) => p.subcategory === subcategorySlug);
  }
};

export const getFeaturedProducts = async (): Promise<Product[]> => {
  try {
    return await fetchJson<Product[]>('api.php', {
      resource: 'products',
      filter: 'featured',
    });
  } catch (error) {
    console.warn('Backend unavailable, using mock featured products.', error);
    await delay(300);
    return products.filter((p) => p.rating >= 4.7).slice(0, 4);
  }
};

export const getNewArrivals = async (): Promise<Product[]> => {
  try {
    return await fetchJson<Product[]>('api.php', {
      resource: 'products',
      filter: 'new',
    });
  } catch (error) {
    console.warn('Backend unavailable, using mock new arrivals.', error);
    await delay(300);
    return products.filter((p) => p.isNewArrival).slice(0, 8);
  }
};

export const getDeals = async (): Promise<Product[]> => {
  try {
    return await fetchJson<Product[]>('api.php', {
      resource: 'products',
      filter: 'deals',
    });
  } catch (error) {
    console.warn('Backend unavailable, using mock deals.', error);
    await delay(300);
    return products.filter((p) => p.isOnSale);
  }
};

export const getBrands = (): string[] => {
  return [...new Set(products.map((p) => p.brand))].sort();
};

export const getCategories = async (): Promise<Category[]> => {
  try {
    return await fetchJson<Category[]>('api.php', {
      resource: 'categories',
    });
  } catch (error) {
    console.warn('Backend unavailable, using mock categories.', error);
    await delay(200);
    return categories;
  }
};

// Legacy aliases for backward compatibility
export type Phone = Product;
export const getPhones = getProducts;
export const getPhoneById = getProductById;
export const getFeaturedPhones = getFeaturedProducts;