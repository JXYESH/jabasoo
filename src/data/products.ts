import { Product } from '../types';

export const ALL_SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL', '4XL', '5XL', '6XL'] as const;

export const PRODUCTS: Product[] = [
  {
    id: 'jab-tee-01',
    name: 'Heavyweight Boxy Drop-Shoulder Tee',
    category: 'apparel',
    subcategory: 'tees',
    price: 999,
    description: 'An everyday essential crafted from 240 GSM dense combed organic cotton. Features a relaxed boxy cut, ribbed crewneck collar, and durable double-needle stitching designed to hold its shape wash after wash.',
    composition: '100% Combed Compact Cotton (240 GSM Heavyweight)',
    fitInfo: 'Relaxed boxy fit with dropped shoulders. True to size for a relaxed drape; size down for a standard fit.',
    details: [
      '240 GSM super-combed bio-washed breathable cotton',
      'Thick 1.25" Lycra ribbed collar that will never sag',
      'Pre-shrunk fabric to prevent shrinking after wash',
      'Zero itchy tags with heat-pressed neck labeling'
    ],
    certificates: [
      'OEKO-TEX® Standard 100 Certified Non-Toxic Dyes',
      'Better Cotton Initiative (BCI) Sourced in India'
    ],
    care: [
      'Machine wash cold with similar colors',
      'Tumble dry low or air dry in shade',
      'Do not iron directly on inner label'
    ],
    sensoryProfile: {
      warmth: 'Breathable All-Season Cotton',
      skinFeel: 'Substantial, Soft & Crisp Cotton Hand',
      weightGsm: '240 GSM Heavyweight Knit',
      fitDrape: 'Modern Boxy Fall'
    },
    pairingProductId: 'jab-trouser-03',
    ritual: 'morning',
    colors: [
      {
        name: 'Washed Charcoal',
        hex: '#373A3E',
        images: [
          '/src/assets/images/indian_oversized_heavy_tee_1794202262499.jpg',
          '/src/assets/images/indian_cotton_fabric_macro_1794202278252.jpg',
          '/src/assets/images/indian_casual_hero_tshirt_hoodie_1794202260553.jpg'
        ]
      },
      {
        name: 'Ecru Chalk',
        hex: '#EBE7DF',
        images: [
          '/src/assets/images/indian_casual_hero_tshirt_hoodie_1794202260553.jpg',
          '/src/assets/images/indian_cotton_fabric_macro_1794202278252.jpg'
        ]
      }
    ],
    availableSizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL', '4XL'],
    isNew: true,
    popularity: 99,
    inStock: true
  },
  {
    id: 'jab-hoodie-02',
    name: 'French Terry Everyday Slouchy Hoodie',
    category: 'apparel',
    subcategory: 'hoodies',
    price: 1899,
    description: 'The definitive daily hoodie built from 360 GSM loopback French terry cotton. Boasts a roomy double-layer hood, deep kangaroo pocket, and relaxed slouchy arms for effortless layering across AC offices and cool evenings.',
    composition: '100% Loopback French Terry Cotton (360 GSM)',
    fitInfo: 'Slightly oversized streetwear silhouette. Generous torso ease with ribbed cuffs and hem.',
    details: [
      '360 GSM loopback interior creates soft air insulation without overheating',
      'Clean double-layered hood without dangling drawstrings for a sleek look',
      'Reinforced bar-tacked kangaroo pocket with subtle side stitching',
      'Heavy 2x2 ribbing on cuffs and bottom band'
    ],
    certificates: [
      'GOTS Certified Organic Indian Cotton',
      'AZO-Free Low-Impact Garment Dyes'
    ],
    care: [
      'Machine wash cold on gentle cycle',
      'Dry flat or tumble dry low'
    ],
    sensoryProfile: {
      warmth: 'Comforting Medium Warmth',
      skinFeel: 'Buttery Smooth Outer with Looped Breathable Interior',
      weightGsm: '360 GSM Loopback Terry',
      fitDrape: 'Cozy Slouchy Silhouette'
    },
    pairingProductId: 'jab-trouser-03',
    ritual: 'evening',
    colors: [
      {
        name: 'Heather Oatmeal',
        hex: '#E0DDD5',
        images: [
          '/src/assets/images/indian_everyday_hoodie_1794202262940.jpg',
          '/src/assets/images/indian_cotton_fabric_macro_1794202278252.jpg'
        ]
      },
      {
        name: 'Washed Black',
        hex: '#1E1E1E',
        images: [
          '/src/assets/images/indian_oversized_heavy_tee_1794202262499.jpg',
          '/src/assets/images/indian_everyday_hoodie_1794202262940.jpg'
        ]
      }
    ],
    availableSizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL', '4XL'],
    isNew: true,
    popularity: 97,
    inStock: true
  },
  {
    id: 'jab-trouser-03',
    name: 'Everyday Relaxed Twill Casual Trousers',
    category: 'apparel',
    subcategory: 'trousers',
    price: 1599,
    description: 'High-waisted relaxed straight-leg casual trousers made with breathable cotton twill. Designed with an elasticated back waistband, front zip fly, and deep utility pockets to transition from work-from-home to casual outings.',
    composition: '98% Indian Combed Cotton Twill, 2% Elastane for all-day flex',
    fitInfo: 'High-rise waist with relaxed straight legs. Ankle length with clean cuffs.',
    details: [
      'Hybrid waistband: clean flat front with stretch elastic at back for zero gap',
      'Deep functional side pockets that securely hold large smartphones',
      'Reinforced belt loops and brass YKK zip closure',
      'Garment enzyme washed for broken-in softness from day one'
    ],
    certificates: [
      'Better Cotton Initiative (BCI)',
      'OEKO-TEX® Tested for Skin Safety'
    ],
    care: [
      'Machine wash cold with like colors',
      'Warm iron if needed'
    ],
    sensoryProfile: {
      warmth: 'All-Day Breathable',
      skinFeel: 'Sturdy Twill with Peach-Soft Finish',
      weightGsm: '230 GSM Stretch Twill',
      fitDrape: 'Structured Straight Fall'
    },
    pairingProductId: 'jab-tee-01',
    ritual: 'morning',
    colors: [
      {
        name: 'Olive Drab',
        hex: '#5E664F',
        images: [
          '/src/assets/images/indian_relaxed_cotton_trousers_1794202263218.jpg',
          '/src/assets/images/indian_casual_hero_tshirt_hoodie_1794202260553.jpg'
        ]
      },
      {
        name: 'Raw Ecru',
        hex: '#E7E2D6',
        images: [
          '/src/assets/images/indian_lounge_trousers_1794201756288.jpg',
          '/src/assets/images/indian_relaxed_cotton_trousers_1794202263218.jpg'
        ]
      }
    ],
    availableSizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL', '4XL', '5XL', '6XL'],
    isNew: true,
    popularity: 98,
    inStock: true
  },
  {
    id: 'jab-sweatshirt-04',
    name: 'Cozy Half-Zip Fleece Pullover',
    category: 'apparel',
    subcategory: 'hoodies',
    price: 1799,
    description: 'A versatile casual pullover with a stand-up collar and an antique brass half zipper. Crafted from plush micro-fleece cotton blend that delivers cloud-like warmth for everyday commutes, chilly airports, and rainy Bangalore days.',
    composition: '80% Premium Cotton, 20% Brushed Micro-Fleece (320 GSM)',
    fitInfo: 'Relaxed slouchy drape. Drops slightly past waist for cozy ease.',
    details: [
      'Smooth antique brass half-zip with fabric chin guard',
      'Elasticized comfort cuffs and hem band',
      'Deep side seam welt pockets for keeping hands warm',
      'Anti-pill treated fleece interior'
    ],
    certificates: [
      'OEKO-TEX® Standard 100 Certified',
      'Ethically Manufactured in Tirupur, Tamil Nadu'
    ],
    care: [
      'Turn inside out before washing',
      'Machine wash gentle in cold water',
      'Air dry flat'
    ],
    sensoryProfile: {
      warmth: 'Plush Insulating Warmth',
      skinFeel: 'Ultra-Soft Brushed Fleece',
      weightGsm: '320 GSM Cotton-Fleece',
      fitDrape: 'Relaxed Boxy Pullover'
    },
    pairingProductId: 'jab-trouser-03',
    ritual: 'evening',
    colors: [
      {
        name: 'Pine Green',
        hex: '#2E4C38',
        images: [
          '/src/assets/images/indian_zip_up_fleece_jacket_1794202263203.jpg',
          '/src/assets/images/indian_cotton_fabric_macro_1794202278252.jpg'
        ]
      },
      {
        name: 'Heather Grey',
        hex: '#9DA1A6',
        images: [
          '/src/assets/images/indian_zip_up_fleece_jacket_1794202263203.jpg'
        ]
      }
    ],
    availableSizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL'],
    popularity: 95,
    inStock: true
  },
  {
    id: 'jab-kurta-05',
    name: 'Casual Khadi Cotton Short Kurta Tunic',
    category: 'loungewear',
    subcategory: 'sets',
    price: 1299,
    description: 'An easy breezy daytime short kurta made from hand-spun breathable Indian Khadi cotton. Features an unrestrictive split neck and roomy sleeves, great for pairing over denim or lounge trousers.',
    composition: '100% Hand-Spun Desi Khadi Cotton',
    fitInfo: 'Easy straight silhouette with side walking vents. Hits mid-thigh.',
    details: [
      'Natural textured slub weave allows instant air circulation',
      'Concealed double side pockets',
      'Mother-of-pearl buttons on collar slit',
      'Pre-washed with organic soapnuts'
    ],
    certificates: [
      'Khadi & Village Industries Commission (KVIC) Certified',
      'Handloom Mark India'
    ],
    care: [
      'Machine wash cold gentle cycle',
      'Dry in shade'
    ],
    sensoryProfile: {
      warmth: 'Lightweight & Summer-Ready',
      skinFeel: 'Natural Slub Texture that softens with use',
      weightGsm: '170 GSM Pure Khadi',
      fitDrape: 'Breezy Straight Tunic'
    },
    pairingProductId: 'jab-trouser-03',
    ritual: 'morning',
    colors: [
      {
        name: 'Natural Ecru',
        hex: '#EFECE6',
        images: [
          '/src/assets/images/indian_cotton_kurta_lounge_1794201737226.jpg',
          '/src/assets/images/indian_handloom_fabric_macro_1794201740002.jpg'
        ]
      }
    ],
    availableSizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL', '4XL'],
    popularity: 93,
    inStock: true
  },
  {
    id: 'jab-coord-06',
    name: 'Relaxed Printed Mulmul Co-Ord Lounge Set',
    category: 'loungewear',
    subcategory: 'sets',
    price: 1699,
    description: 'Two-piece everyday lounge set crafted from featherlight breathable mulmul cotton. Includes a relaxed camp-collar shirt and easy drawstring lounge trousers for effortless all-day wear.',
    composition: '100% Fine Mulmul Muslin Cotton',
    fitInfo: 'Relaxed boxy shirt with wide-leg straight trousers.',
    details: [
      'Soft heritage block prints made with non-toxic dyes',
      'Encased elastic waistband with functional drawcord',
      'Ultralight zero-cling feel for warm weather',
      'Two side pockets on trousers'
    ],
    certificates: [
      'Craftmark Certified Artisanal Print Guild',
      'OEKO-TEX® Safe Dyes'
    ],
    care: [
      'Gentle cold wash with similar colors',
      'Dry flat in shade'
    ],
    sensoryProfile: {
      warmth: 'Cool & Airy',
      skinFeel: 'Gossamer Muslin Softness',
      weightGsm: '135 GSM Featherweight Mulmul',
      fitDrape: 'Fluid Relaxed Column'
    },
    pairingProductId: 'jab-tee-01',
    ritual: 'rest',
    colors: [
      {
        name: 'Muted Earth Prints',
        hex: '#8D7B68',
        images: [
          '/src/assets/images/indian_mulmul_coord_set_1794201738290.jpg',
          '/src/assets/images/indian_handloom_fabric_macro_1794201740002.jpg'
        ]
      }
    ],
    availableSizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL', '4XL', '5XL'],
    isNew: true,
    popularity: 96,
    inStock: true
  },
  {
    id: 'jab-pant-07',
    name: 'Straight-Leg Drawstring Everyday Lounge Pants',
    category: 'loungewear',
    subcategory: 'trousers',
    price: 1199,
    description: 'Casual homewear pants tailored from unbleached cotton with an ultra-comfy stretch waistband. Built for weekend lounging, quick grocery runs, or casual travel.',
    composition: '100% Breathable Indian Combed Cotton (200 GSM)',
    fitInfo: 'Mid-rise with straight relaxed leg. Full-length inseam.',
    details: [
      'Wide ribbed waistband that sits gently on the hips without marking skin',
      'Deep slide-in pockets',
      'Reinforced seam stitching for active daily wear',
      'Breathable all-weather fabric'
    ],
    certificates: [
      'BCI Certified Cotton',
      'Fair Trade Indian Apparel Guild'
    ],
    care: [
      'Regular machine wash in cold or normal water',
      'Tumble dry medium'
    ],
    sensoryProfile: {
      warmth: 'All-Day Comfy',
      skinFeel: 'Soft Breathable Cotton',
      weightGsm: '200 GSM Combed Cotton',
      fitDrape: 'Relaxed Straight Fit'
    },
    pairingProductId: 'jab-tee-01',
    ritual: 'morning',
    colors: [
      {
        name: 'Kala Ecru',
        hex: '#E8E3D9',
        images: [
          '/src/assets/images/indian_lounge_trousers_1794201756288.jpg',
          '/src/assets/images/indian_cotton_fabric_macro_1794202278252.jpg'
        ]
      }
    ],
    availableSizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL', '4XL'],
    popularity: 94,
    inStock: true
  },
  {
    id: 'jab-kaftan-08',
    name: 'Everyday Breathable Linen Kaftan Dress',
    category: 'loungewear',
    subcategory: 'dresses',
    price: 1499,
    description: 'A breezy one-and-done kaftan dress woven with lightweight organic linen and cotton blend. Detailed with subtle minimal stitch embroidery along the neckline for casual everyday elegance.',
    composition: '55% Organic Linen, 45% Cotton',
    fitInfo: 'Generous, breezy one-piece silhouette with dolman sleeves and walking vents.',
    details: [
      'Airy silhouette that provides maximum airflow',
      'Two concealed side pockets',
      'V-neck split placket with subtle thread detailing',
      'Gets softer with every wash'
    ],
    certificates: [
      'OEKO-TEX® Standard 100',
      'Certified Organic Natural Fibers'
    ],
    care: [
      'Machine wash cold on gentle cycle',
      'Hang to dry naturally'
    ],
    sensoryProfile: {
      warmth: 'Featherweight & Breathable',
      skinFeel: 'Airy Linen-Cotton Drape',
      weightGsm: '190 GSM Natural Loom Blend',
      fitDrape: 'Free-Flowing Ease'
    },
    pairingProductId: 'jab-hoodie-02',
    ritual: 'leisure',
    colors: [
      {
        name: 'Raw Chalk',
        hex: '#F4F2EC',
        images: [
          '/src/assets/images/indian_linen_kaftan_lounge_1794201739724.jpg',
          '/src/assets/images/indian_mulmul_fabric_macro_1794201771293.jpg'
        ]
      }
    ],
    availableSizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL'],
    popularity: 92,
    inStock: true
  }
];
