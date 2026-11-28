import React from 'react';
import { Bookmark, ShoppingBag, ArrowRight, Trash2, ShieldCheck, Heart } from 'lucide-react';
import { useStore } from '../context/StoreContext';
import { PRODUCTS } from '../data/products';
import { ProductCard } from '../components/ProductCard';

export const WishlistPage: React.FC = () => {
  const { wishlist, toggleBookmark, navigate, addToBag } = useStore();

  const savedProducts = PRODUCTS.filter((p) => wishlist.includes(p.id));

  const handleAddAllToBag = () => {
    savedProducts.forEach((p) => {
      const defaultColor = p.colors[0]?.name || 'Natural';
      const defaultSize = p.availableSizes[0] || 'M';
      addToBag(p.id, defaultColor, defaultSize, 1);
    });
  };

  return (
    <div className="w-full bg-white text-[#0A0A0A] pb-28">
      {/* Page Header */}
      <div className="border-b border-[#E5E7EB] bg-[#F8F9FA]">
        <div className="w-full max-w-6xl mx-auto px-4 sm:px-6 md:px-10 lg:px-14 py-12 md:py-16">
          <nav className="text-xs uppercase tracking-[0.16em] text-[#71717A] mb-3 flex items-center gap-2">
            <button onClick={() => navigate('home')} className="hover:text-[#0A0A0A] transition-colors">Home</button>
            <span>/</span>
            <span className="text-[#0A0A0A] font-medium">Saved Items</span>
          </nav>
          <div className="flex flex-col sm:flex-row sm:items-baseline justify-between gap-4">
            <div>
              <h1 className="text-2xl sm:text-4xl font-light text-[#0A0A0A] tracking-tight">
                My Saved Wishlist
              </h1>
              <p className="text-xs sm:text-sm text-[#71717A] mt-1 font-light">
                Everyday essentials saved for your upcoming orders.
              </p>
            </div>

            {savedProducts.length > 0 && (
              <div className="flex items-center gap-4">
                <span className="text-xs text-[#71717A] tabular-nums">
                  {savedProducts.length} {savedProducts.length === 1 ? 'item saved' : 'items saved'}
                </span>
                <button
                  onClick={handleAddAllToBag}
                  className="bg-[#0A0A0A] text-white text-xs uppercase tracking-[0.16em] font-medium px-5 py-2.5 hover:bg-[#27272A] transition-colors flex items-center gap-2 cursor-pointer shadow-sm"
                >
                  <ShoppingBag size={13} />
                  <span>Move All to Bag</span>
                </button>
              </div>
            )}
          </div>
        </div>
      </div>

      <div className="w-full max-w-6xl mx-auto px-4 sm:px-6 md:px-10 lg:px-14 pt-10">
        {savedProducts.length === 0 ? (
          <div className="py-24 text-center max-w-md mx-auto space-y-4">
            <div className="w-16 h-16 rounded-full bg-[#F4F4F5] border border-[#E5E7EB] flex items-center justify-center mx-auto text-[#71717A]">
              <Heart size={24} strokeWidth={1.5} />
            </div>
            <h3 className="text-xl font-light text-[#0A0A0A]">
              Your wishlist is currently empty
            </h3>
            <p className="text-xs text-[#71717A] leading-relaxed max-w-xs mx-auto">
              Tap the save button on any heavyweight tee, hoodie, or everyday trouser to collect your favorites here.
            </p>
            <button
              onClick={() => navigate('collection')}
              className="bg-[#0A0A0A] text-white text-xs uppercase tracking-[0.2em] font-medium px-8 py-3.5 hover:bg-[#27272A] transition-colors cursor-pointer shadow-sm mt-2"
            >
              Explore Collection
            </button>
          </div>
        ) : (
          <div className="space-y-12">
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
              {savedProducts.map((product) => {
                const defaultColor = product.colors[0]?.name || 'Standard';
                const defaultSize = product.availableSizes[0] || 'M';

                return (
                  <div key={product.id} className="group border border-[#E5E7EB] bg-white rounded-xl overflow-hidden flex flex-col hover:border-[#0A0A0A] transition-all">
                    {/* Image with quick remove */}
                    <div className="relative aspect-[3/4] bg-[#F1F3F5] overflow-hidden">
                      <img
                        src={product.colors[0]?.images[0]}
                        alt={product.name}
                        onClick={() => navigate('product', { id: product.id })}
                        className="w-full h-full object-cover cursor-pointer transition-transform duration-500 group-hover:scale-105"
                        referrerPolicy="no-referrer"
                      />
                      <button
                        onClick={() => toggleBookmark(product.id)}
                        className="absolute top-3 right-3 p-2 bg-white/90 backdrop-blur-sm rounded-full text-[#71717A] hover:text-[#DC2626] transition-colors border border-[#E5E7EB]"
                        title="Remove from saved"
                      >
                        <Trash2 size={14} />
                      </button>
                      <span className="absolute bottom-3 left-3 text-[10px] uppercase tracking-wider px-2 py-0.5 bg-white/90 backdrop-blur-sm text-[#0A0A0A] font-medium border border-[#E5E7EB]">
                        {product.subcategory}
                      </span>
                    </div>

                    {/* Content */}
                    <div className="p-4 flex-1 flex flex-col justify-between space-y-3">
                      <div>
                        <div className="flex items-baseline justify-between gap-2">
                          <h4 
                            onClick={() => navigate('product', { id: product.id })}
                            className="text-sm font-medium text-[#0A0A0A] hover:underline cursor-pointer truncate"
                          >
                            {product.name}
                          </h4>
                          <span className="text-sm font-light text-[#0A0A0A] tabular-nums">
                            ₹{product.price.toLocaleString('en-IN')}
                          </span>
                        </div>
                        <p className="text-[11px] text-[#71717A] line-clamp-1 mt-0.5">
                          {product.composition}
                        </p>
                      </div>

                      {/* Add to bag button */}
                      <button
                        onClick={() => addToBag(product.id, defaultColor, defaultSize, 1)}
                        className="w-full bg-[#0A0A0A] text-white py-2.5 text-xs uppercase tracking-[0.16em] font-medium flex items-center justify-center gap-2 hover:bg-[#27272A] transition-colors cursor-pointer rounded-lg"
                      >
                        <ShoppingBag size={13} />
                        <span>Add to Bag ({defaultSize})</span>
                      </button>
                    </div>
                  </div>
                );
              })}
            </div>

            <div className="pt-8 border-t border-[#E5E7EB] flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-[#71717A]">
              <div className="flex items-center gap-2">
                <ShieldCheck size={14} className="text-[#10B981]" />
                <span>Price protection guaranteed &bull; Prices kept locked in your wishlist</span>
              </div>
              <button
                onClick={() => navigate('collection')}
                className="underline underline-offset-4 text-[#0A0A0A] hover:text-[#71717A] cursor-pointer"
              >
                Continue Browsing All Pieces &rarr;
              </button>
            </div>
          </div>
        )}
      </div>
    </div>
  );
};
