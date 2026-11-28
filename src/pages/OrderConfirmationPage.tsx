import React, { useState } from 'react';
import { Check, Package, ArrowRight, UserPlus, ShieldAlert } from 'lucide-react';
import { useStore } from '../context/StoreContext';

export const OrderConfirmationPage: React.FC = () => {
  const { lastOrder, navigate } = useStore();
  const [accountCreated, setAccountCreated] = useState(false);
  const [passwordInput, setPasswordInput] = useState('');

  if (!lastOrder) {
    return (
      <div className="w-full px-4 sm:px-6 md:px-10 lg:px-14 py-28 text-center">
        <h2 className="text-2xl font-light text-[#0A0A0A] mb-3">No Active Confirmation Found</h2>
        <p className="text-xs text-[#71717A] mb-6 font-light">You may browse our collection to start a new order.</p>
        <button
          onClick={() => navigate('collection')}
          className="bg-[#0A0A0A] text-white text-xs uppercase tracking-[0.16em] px-8 py-3.5 hover:bg-[#27272A] transition-colors cursor-pointer"
        >
          Explore Collection
        </button>
      </div>
    );
  }

  const handleCreateAccount = (e: React.FormEvent) => {
    e.preventDefault();
    if (passwordInput) {
      setAccountCreated(true);
    }
  };

  return (
    <div className="w-full bg-[#F8F9FA] text-[#0A0A0A] min-h-screen pb-28">
      {/* Header */}
      <div className="border-b border-[#E5E7EB] bg-white py-14 text-center">
        <div className="max-w-2xl mx-auto px-6 space-y-4">
          <div className="w-14 h-14 rounded-full bg-[#0A0A0A] text-white flex items-center justify-center mx-auto mb-2">
            <Check size={24} strokeWidth={2} />
          </div>

          <span className="text-[11px] uppercase tracking-[0.25em] text-[#71717A] font-medium block">
            ORDER CONFIRMED
          </span>

          <h1 className="text-3xl md:text-4xl text-[#0A0A0A] font-light tracking-tight">
            Thank you for your order
          </h1>

          <p className="text-sm text-[#475569] font-light max-w-md mx-auto">
            Order Reference: <strong className="font-mono text-[#0A0A0A]">{lastOrder.orderNumber}</strong>. A confirmation has been logged for this session.
          </p>

          <div className="inline-block p-2.5 bg-[#F1F3F5] border border-[#E5E7EB] text-[11px] text-[#475569]">
            <span className="font-medium text-[#0A0A0A]">Live Demo Session:</span> Order placed with 7-day doorstep replacement guarantee.
          </div>
        </div>
      </div>

      <div className="max-w-3xl mx-auto px-6 pt-10 space-y-8">
        {/* Order Details Card */}
        <div className="bg-white border border-[#E5E7EB] p-6 md:p-8 space-y-6">
          <div className="flex justify-between items-baseline border-b border-[#E5E7EB] pb-4">
            <div>
              <span className="text-[10px] uppercase tracking-[0.18em] text-[#71717A] block">
                Order Items
              </span>
              <h3 className="text-lg font-light text-[#0A0A0A]">
                {lastOrder.items.length} {lastOrder.items.length === 1 ? 'Item' : 'Items'}
              </h3>
            </div>
            <span className="text-xs text-[#71717A]">{lastOrder.date}</span>
          </div>

          {/* Items */}
          <div className="divide-y divide-[#F1F3F5]">
            {lastOrder.items.map((item, idx) => (
              <div key={idx} className="py-4 flex items-center gap-4">
                <img
                  src={item.image}
                  alt={item.name}
                  className="w-16 h-20 bg-[#F1F3F5] object-cover shrink-0 border border-[#E5E7EB]"
                  referrerPolicy="no-referrer"
                />
                <div className="flex-1">
                  <h4 className="text-sm font-medium text-[#0A0A0A]">{item.name}</h4>
                  <p className="text-xs text-[#71717A] mt-0.5">
                    Shade: {item.colorName} · Size: {item.size}
                  </p>
                  <p className="text-xs text-[#71717A]">Quantity: {item.quantity}</p>
                </div>
                <span className="text-sm font-normal text-[#0A0A0A] tabular-nums">
                  ₹{(item.price * item.quantity).toLocaleString('en-IN')}
                </span>
              </div>
            ))}
          </div>

          {/* Delivery & Payment Information */}
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-[#E5E7EB] pt-6 text-xs text-[#475569]">
            <div>
              <span className="text-[10px] uppercase tracking-[0.16em] text-[#71717A] font-medium block mb-1">
                Delivery Details
              </span>
              <p className="font-medium text-[#0A0A0A]">{lastOrder.deliveryAddress.name}</p>
              <p>{lastOrder.deliveryAddress.street}</p>
              <p>{lastOrder.deliveryAddress.city}, {lastOrder.deliveryAddress.state} {lastOrder.deliveryAddress.pinCode}</p>
              <p className="mt-1">{lastOrder.deliveryAddress.phone}</p>
            </div>

            <div>
              <span className="text-[10px] uppercase tracking-[0.16em] text-[#71717A] font-medium block mb-1">
                Payment & Shipping Summary
              </span>
              <p>Payment Method: <span className="text-[#0A0A0A] font-medium">{lastOrder.paymentMethod}</span></p>
              <p>Delivery: <span className="text-[#0A0A0A] font-medium">Complimentary Global Express</span></p>
              <p className="mt-2 text-sm font-medium text-[#0A0A0A]">
                Total Charged: <span className="tabular-nums text-base">₹{lastOrder.total.toLocaleString('en-IN')}</span>
              </p>
            </div>
          </div>
        </div>

        {/* Optional Invitation to Create Account */}
        <div className="bg-white border border-[#E5E7EB] p-6 md:p-8 space-y-4">
          <div className="flex items-center gap-3">
            <UserPlus size={20} className="text-[#0A0A0A]" />
            <div>
              <h3 className="text-base font-light text-[#0A0A0A]">
                Create a Jabasoo Profile (Optional)
              </h3>
              <p className="text-xs text-[#71717A] font-light">
                Save your measurements, delivery addresses, and trace orders with ease.
              </p>
            </div>
          </div>

          {accountCreated ? (
            <div className="p-3 bg-[#F0FDF4] border border-[#BBF7D0] text-xs text-[#166534] flex items-center gap-2">
              <Check size={14} />
              <span>Demo account registered. You can view this order in your Account area.</span>
            </div>
          ) : (
            <form onSubmit={handleCreateAccount} className="flex flex-col sm:flex-row gap-3 pt-2">
              <input
                type="password"
                placeholder="Choose a demo password"
                value={passwordInput}
                onChange={(e) => setPasswordInput(e.target.value)}
                className="flex-1 border border-[#E5E5E5] px-4 py-2.5 text-xs focus:outline-none focus:border-[#111111]"
              />
              <button
                type="submit"
                className="bg-[#111111] text-white text-xs uppercase tracking-[0.16em] px-6 py-2.5 hover:bg-[#333333]"
              >
                Register Account
              </button>
            </form>
          )}
        </div>

        {/* Navigation Action */}
        <div className="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4">
          <button
            onClick={() => navigate('collection')}
            className="w-full sm:w-auto bg-[#111111] text-white text-xs uppercase tracking-[0.18em] px-8 py-4 hover:bg-[#333333] transition-colors"
          >
            Continue Shopping
          </button>

          <button
            onClick={() => navigate('account')}
            className="text-xs uppercase tracking-[0.16em] text-[#111111] underline hover:text-[#777777]"
          >
            View in Customer Account Area →
          </button>
        </div>
      </div>
    </div>
  );
};
