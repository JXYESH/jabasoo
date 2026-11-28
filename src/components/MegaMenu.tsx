import React, { useEffect, useRef, useState } from 'react';
import { useStore } from '../context/StoreContext';
import { ArrowRight } from 'lucide-react';

interface MegaMenuProps {
  activeCategory: 'loungewear' | 'accessories' | null;
  onClose: () => void;
}

export const MegaMenu: React.FC<MegaMenuProps> = ({ activeCategory, onClose }) => {
  const { navigate } = useStore();
  const menuRef = useRef<HTMLDivElement>(null);
  const [mountedCategory, setMountedCategory] = useState<'loungewear' | 'accessories' | null>(activeCategory);
  const [isVisible, setIsVisible] = useState(false);
  const [hoveredCategory, setHoveredCategory] = useState<string>('all');

  useEffect(() => {
    if (activeCategory) {
      setMountedCategory(activeCategory);
      setHoveredCategory('all');
      const raf = requestAnimationFrame(() => setIsVisible(true));
      return () => cancelAnimationFrame(raf);
    } else {
      setIsVisible(false);
      const timer = setTimeout(() => {
        setMountedCategory(null);
      }, 250);
      return () => clearTimeout(timer);
    }
  }, [activeCategory]);

  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        onClose();
      }
    };

    const handleClickOutside = (e: MouseEvent) => {
      if (menuRef.current && !menuRef.current.contains(e.target as Node)) {
        onClose();
      }
    };

    if (activeCategory) {
      document.addEventListener('keydown', handleKeyDown);
      document.addEventListener('mousedown', handleClickOutside);
    }
    return () => {
      document.removeEventListener('keydown', handleKeyDown);
      document.removeEventListener('mousedown', handleClickOutside);
    };
  }, [activeCategory, onClose]);

  if (!mountedCategory) return null;

  const isLoungewear = mountedCategory === 'loungewear';

  const categories = isLoungewear
    ? [
        { label: 'All Everyday Wear', cat: 'all' },
        { label: 'Heavyweight Boxy Tees', cat: 'tees' },
        { label: 'Everyday Hoodies & Sweats', cat: 'hoodies' },
        { label: 'Relaxed Casual Trousers', cat: 'trousers' },
        { label: 'Mulmul & Khadi Lounge Sets', cat: 'sets' },
        { label: 'Airy Linen Kaftans', cat: 'dresses' },
      ]
    : [
        { label: 'All Accessories', cat: 'accessories' },
        { label: 'Ahimsa Peace Silk Lounge Wraps', cat: 'accessories' },
        { label: 'Mulmul Herbal Eye Pillows', cat: 'accessories' },
      ];

  // Specific 2-image pairings for each individual category in the list
  const categoryImagesMap: Record<string, Array<{ title: string; price: string; img: string; category: string }>> = {
    all: [
      {
        title: 'Heavyweight Boxy Tee',
        price: '₹999',
        img: '/src/assets/images/indian_oversized_heavy_tee_1794202262499.jpg',
        category: 'tees'
      },
      {
        title: 'French Terry Hoodie',
        price: '₹1,899',
        img: '/src/assets/images/indian_everyday_hoodie_1794202262940.jpg',
        category: 'hoodies'
      }
    ],
    tees: [
      {
        title: 'Washed Charcoal Boxy Tee',
        price: '₹999',
        img: '/src/assets/images/indian_oversized_heavy_tee_1794202262499.jpg',
        category: 'tees'
      },
      {
        title: 'Raw Ecru Everyday Tee',
        price: '₹999',
        img: '/src/assets/images/indian_casual_hero_tshirt_hoodie_1794202260553.jpg',
        category: 'tees'
      }
    ],
    hoodies: [
      {
        title: 'Slouchy French Terry Hoodie',
        price: '₹1,899',
        img: '/src/assets/images/indian_everyday_hoodie_1794202262940.jpg',
        category: 'hoodies'
      },
      {
        title: 'Cozy Half-Zip Fleece Pullover',
        price: '₹1,799',
        img: '/src/assets/images/indian_zip_up_fleece_jacket_1794202263203.jpg',
        category: 'hoodies'
      }
    ],
    trousers: [
      {
        title: 'Relaxed Twill Casual Trousers',
        price: '₹1,599',
        img: '/src/assets/images/indian_relaxed_cotton_trousers_1794202263218.jpg',
        category: 'trousers'
      },
      {
        title: 'Kala Cotton Drawstring Pant',
        price: '₹1,199',
        img: '/src/assets/images/indian_lounge_trousers_1794201756288.jpg',
        category: 'trousers'
      }
    ],
    sets: [
      {
        title: 'Printed Mulmul Co-Ord Set',
        price: '₹1,699',
        img: '/src/assets/images/indian_mulmul_coord_set_1794201738290.jpg',
        category: 'sets'
      },
      {
        title: 'Khadi Short Kurta Tunic Set',
        price: '₹1,299',
        img: '/src/assets/images/indian_cotton_kurta_lounge_1794201737226.jpg',
        category: 'sets'
      }
    ],
    dresses: [
      {
        title: 'Everyday Linen Kaftan Dress',
        price: '₹1,499',
        img: '/src/assets/images/indian_linen_kaftan_lounge_1794201739724.jpg',
        category: 'dresses'
      },
      {
        title: 'Raw Silk Lounge Overlay',
        price: '₹1,799',
        img: '/src/assets/images/indian_silk_overlay_shrug_1794201757646.jpg',
        category: 'dresses'
      }
    ],
    accessories: [
      {
        title: 'Ahimsa Peace Silk Wrap',
        price: '₹5,400',
        img: '/src/assets/images/indian_mulmul_fabric_macro_1794201771293.jpg',
        category: 'accessories'
      },
      {
        title: 'Organic Mulmul Texture',
        price: '₹999',
        img: '/src/assets/images/indian_handloom_fabric_macro_1794201740002.jpg',
        category: 'accessories'
      }
    ]
  };

  const activePreviews = categoryImagesMap[hoveredCategory] || categoryImagesMap.all;

  return (
    <div
      ref={menuRef}
      className={`absolute top-full left-0 w-full bg-white border-b border-[#E5E7EB] shadow-[0_16px_36px_rgba(0,0,0,0.06)] z-40 transform transition-all duration-200 ease-[cubic-bezier(0.16,1,0.3,1)] ${
        isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-2 pointer-events-none'
      }`}
    >
      <div className="w-full px-4 sm:px-8 md:px-14 py-8">
        <div className="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-14 items-start">
          
          {/* LEFT-ALIGNED: Clean text-only links pushed to the far left without boxes or lines */}
          <div className="md:col-span-5 lg:col-span-4 space-y-2.5">
            {categories.map((item) => {
              const isHovered = hoveredCategory === item.cat;
              return (
                <div key={item.cat}>
                  <button
                    onMouseEnter={() => setHoveredCategory(item.cat)}
                    onClick={() => {
                      navigate('collection', { category: item.cat });
                      onClose();
                    }}
                    className={`text-sm tracking-wide transition-colors py-1 block text-left cursor-pointer ${
                      isHovered
                        ? 'text-[#0A0A0A] font-medium underline underline-offset-4'
                        : 'text-[#52525B] hover:text-[#0A0A0A]'
                    }`}
                  >
                    {item.label}
                  </button>
                </div>
              );
            })}
          </div>

          {/* RIGHT: Compact minimal small images that dynamically change with hover */}
          <div className="md:col-span-7 lg:col-span-8 flex items-center justify-end gap-5">
            {activePreviews.map((card, idx) => (
              <button
                key={`${hoveredCategory}-${idx}`}
                onClick={() => {
                  navigate('collection', { category: card.category });
                  onClose();
                }}
                className="group text-left block cursor-pointer w-28 sm:w-32"
              >
                <div className="aspect-[3/4] bg-[#F8F9FA] overflow-hidden mb-2">
                  <img
                    src={card.img}
                    alt={card.title}
                    className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    referrerPolicy="no-referrer"
                  />
                </div>
                <div className="space-y-0.5">
                  <h4 className="text-[11px] font-normal text-[#0A0A0A] truncate">
                    {card.title}
                  </h4>
                  <div className="flex items-center justify-between text-[11px] text-[#71717A]">
                    <span className="tabular-nums">{card.price}</span>
                    <ArrowRight size={10} className="opacity-0 group-hover:opacity-100 transition-opacity text-[#0A0A0A]" />
                  </div>
                </div>
              </button>
            ))}
          </div>

        </div>
      </div>
    </div>
  );
};
