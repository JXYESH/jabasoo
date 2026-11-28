import React, { useState } from 'react';
import {
  Package,
  MapPin,
  User,
  Check,
  Plus,
  Trash2,
  Edit2,
  Phone,
  Mail,
  ArrowRight
} from 'lucide-react';
import { useStore } from '../context/StoreContext';
import { CustomerAddress } from '../types';

export const AccountPage: React.FC = () => {
  const {
    userProfile,
    updateUserProfile,
    addresses,
    addAddress,
    updateAddress,
    deleteAddress,
    setDefaultAddress,
    orders,
    navigate,
    marketingPrefs,
    updateMarketingPrefs,
  } = useStore();

  const [activeTab, setActiveTab] = useState<'orders' | 'addresses' | 'profile' | 'preferences'>('orders');

  // Profile edit form state
  const [profileForm, setProfileForm] = useState(userProfile);
  const [profileSavedMsg, setProfileSavedMsg] = useState(false);

  // Address modal / form state
  const [showAddressModal, setShowAddressModal] = useState(false);
  const [editingAddressId, setEditingAddressId] = useState<string | null>(null);
  const [addressForm, setAddressForm] = useState({
    name: '',
    phone: '',
    street: '',
    apartment: '',
    city: '',
    state: '',
    pinCode: '',
    isDefault: false,
  });

  const handleSaveProfile = (e: React.FormEvent) => {
    e.preventDefault();
    updateUserProfile(profileForm);
    setProfileSavedMsg(true);
    setTimeout(() => setProfileSavedMsg(false), 3000);
  };

  const openAddAddress = () => {
    setEditingAddressId(null);
    setAddressForm({
      name: userProfile.name,
      phone: userProfile.phone,
      street: '',
      apartment: '',
      city: '',
      state: '',
      pinCode: '',
      isDefault: addresses.length === 0,
    });
    setShowAddressModal(true);
  };

  const openEditAddress = (addr: CustomerAddress) => {
    setEditingAddressId(addr.id);
    setAddressForm({
      name: addr.name,
      phone: addr.phone,
      street: addr.street,
      apartment: addr.apartment || '',
      city: addr.city,
      state: addr.state,
      pinCode: addr.pinCode,
      isDefault: addr.isDefault,
    });
    setShowAddressModal(true);
  };

  const handleSaveAddress = (e: React.FormEvent) => {
    e.preventDefault();
    if (editingAddressId) {
      updateAddress({
        id: editingAddressId,
        ...addressForm,
      });
    } else {
      addAddress(addressForm);
    }
    setShowAddressModal(false);
  };

  return (
    <div className="w-full bg-white text-[#0A0A0A] pb-28">
      {/* Quiet Luxury Minimal Editorial Header */}
      <div className="w-full max-w-5xl mx-auto px-4 sm:px-8 md:px-12 pt-12 md:pt-16 pb-8 border-b border-[#E5E7EB]">
        <div className="flex items-center justify-between text-[11px] uppercase tracking-[0.2em] text-[#71717A] mb-8">
          <nav className="flex items-center gap-2">
            <button onClick={() => navigate('home')} className="hover:text-[#0A0A0A] transition-colors">Home</button>
            <span>/</span>
            <span className="text-[#0A0A0A]">Client Account</span>
          </nav>
          <span>Member Since 2024</span>
        </div>
        
        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-6 pb-2">
          <div className="flex items-center gap-5">
            <div className="w-14 h-14 rounded-full border border-[#E5E7EB] bg-[#F8F9FA] flex items-center justify-center text-xs tracking-widest text-[#0A0A0A] font-light">
              {userProfile.name.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase()}
            </div>
            <div>
              <span className="text-[10px] uppercase tracking-[0.22em] text-[#71717A] block mb-1">
                Jabasoo Member &bull; ID #JB-8921
              </span>
              <h1 className="text-2xl sm:text-3xl font-light tracking-tight text-[#0A0A0A]">
                {userProfile.name}
              </h1>
              <p className="text-xs text-[#71717A] mt-1 font-light">
                {userProfile.email} &bull; {userProfile.phone}
              </p>
            </div>
          </div>
        </div>

        {/* Quiet Minimal Tab Links */}
        <div className="flex items-center gap-8 mt-10 text-xs uppercase tracking-[0.18em] border-t border-[#E5E7EB] pt-4">
          <button
            onClick={() => setActiveTab('orders')}
            className={`pb-2 transition-all cursor-pointer relative whitespace-nowrap ${
              activeTab === 'orders'
                ? 'text-[#0A0A0A] font-medium'
                : 'text-[#71717A] hover:text-[#0A0A0A]'
            }`}
          >
            Orders ({orders.length})
            {activeTab === 'orders' && (
              <span className="absolute -bottom-4 left-0 w-full h-[1.5px] bg-[#0A0A0A]" />
            )}
          </button>
          <button
            onClick={() => setActiveTab('addresses')}
            className={`pb-2 transition-all cursor-pointer relative whitespace-nowrap ${
              activeTab === 'addresses'
                ? 'text-[#0A0A0A] font-medium'
                : 'text-[#71717A] hover:text-[#0A0A0A]'
            }`}
          >
            Saved Addresses ({addresses.length})
            {activeTab === 'addresses' && (
              <span className="absolute -bottom-4 left-0 w-full h-[1.5px] bg-[#0A0A0A]" />
            )}
          </button>
          <button
            onClick={() => setActiveTab('profile')}
            className={`pb-2 transition-all cursor-pointer relative whitespace-nowrap ${
              activeTab === 'profile'
                ? 'text-[#0A0A0A] font-medium'
                : 'text-[#71717A] hover:text-[#0A0A0A]'
            }`}
          >
            Personal Details
            {activeTab === 'profile' && (
              <span className="absolute -bottom-4 left-0 w-full h-[1.5px] bg-[#0A0A0A]" />
            )}
          </button>
          <button
            onClick={() => setActiveTab('preferences')}
            className={`pb-2 transition-all cursor-pointer relative whitespace-nowrap ${
              activeTab === 'preferences'
                ? 'text-[#0A0A0A] font-medium'
                : 'text-[#71717A] hover:text-[#0A0A0A]'
            }`}
          >
            Communication
            {activeTab === 'preferences' && (
              <span className="absolute -bottom-4 left-0 w-full h-[1.5px] bg-[#0A0A0A]" />
            )}
          </button>
        </div>
      </div>

      <div className="w-full max-w-5xl mx-auto px-4 sm:px-8 md:px-12 pt-10">
        
        {/* Tab 1: Orders (Airy hairline division, no heavy borders, pristine luxury whitespace) */}
        {activeTab === 'orders' && (
          <div className="space-y-12">
            {orders.length === 0 ? (
              <div className="py-20 text-center space-y-3">
                <p className="text-sm text-[#71717A] font-light">No order history found.</p>
                <button
                  onClick={() => navigate('collection')}
                  className="text-xs uppercase tracking-[0.16em] underline underline-offset-4 text-[#0A0A0A] hover:text-[#71717A] transition-colors cursor-pointer"
                >
                  Explore Collection
                </button>
              </div>
            ) : (
              orders.map((order) => (
                <div key={order.id} className="pb-10 border-b border-[#E5E7EB] space-y-6">
                  {/* Clean Minimal Order Header */}
                  <div className="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2">
                    <div>
                      <div className="flex items-center gap-3">
                        <span className="text-sm font-medium text-[#0A0A0A]">Order #{order.orderNumber}</span>
                        <span className="text-xs text-[#71717A]">&bull; {order.date}</span>
                      </div>
                      <p className="text-xs text-[#71717A] mt-0.5">
                        Delivered to {order.deliveryAddress?.city}, {order.deliveryAddress?.state} ({order.deliveryAddress?.pinCode})
                      </p>
                    </div>

                    <div className="flex items-center gap-4 text-xs">
                      <span className="text-sm font-medium text-[#0A0A0A] tabular-nums">
                        ₹{order.total.toLocaleString('en-IN')}
                      </span>
                      <span className="text-[11px] uppercase tracking-wider text-[#0A0A0A] font-medium border border-[#E5E7EB] px-2 py-0.5">
                        {order.status}
                      </span>
                    </div>
                  </div>

                  {/* Clean Item Rows */}
                  <div className="space-y-4 pt-1">
                    {order.items.map((item, idx) => (
                      <div key={idx} className="flex items-center justify-between text-xs gap-4">
                        <div className="flex items-center gap-4">
                          <img
                            src={item.image}
                            alt={item.name}
                            className="w-14 h-18 object-cover bg-[#F1F3F5] shrink-0"
                          />
                          <div className="space-y-0.5">
                            <p className="text-sm font-light text-[#0A0A0A]">{item.name}</p>
                            <p className="text-xs text-[#71717A]">
                              Size {item.size} &bull; {item.colorName} &bull; Qty {item.quantity}
                            </p>
                          </div>
                        </div>
                        <span className="text-xs font-light text-[#0A0A0A] tabular-nums shrink-0">
                          ₹{(item.price * item.quantity).toLocaleString('en-IN')}
                        </span>
                      </div>
                    ))}
                  </div>

                  {/* Minimal Tracking Link */}
                  <div className="pt-2 flex items-center justify-between text-xs text-[#71717A]">
                    <span className="font-mono text-[11px]">Tracking: {order.trackingNumber || 'DELHIVERY-9948201'}</span>
                    <button
                      onClick={() => navigate('collection')}
                      className="text-xs uppercase tracking-[0.16em] text-[#0A0A0A] hover:underline underline-offset-4 cursor-pointer"
                    >
                      Reorder Pieces &rarr;
                    </button>
                  </div>
                </div>
              ))
            )}
          </div>
        )}

        {/* Tab 2: Addresses (Quiet luxury 2-column list with hairline separation) */}
        {activeTab === 'addresses' && (
          <div className="space-y-8 max-w-4xl">
            <div className="flex items-baseline justify-between border-b border-[#E5E7EB] pb-3">
              <span className="text-xs text-[#71717A]">Saved delivery destinations</span>
              <button
                onClick={openAddAddress}
                className="text-xs uppercase tracking-[0.16em] text-[#0A0A0A] hover:underline underline-offset-4 transition-colors cursor-pointer"
              >
                + Add New Address
              </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-10">
              {addresses.map((addr) => (
                <div key={addr.id} className="space-y-2 text-xs border-b border-[#E5E7EB] pb-6">
                  <div className="flex items-center justify-between">
                    <span className="font-medium text-sm text-[#0A0A0A]">{addr.name}</span>
                    {addr.isDefault && (
                      <span className="text-[10px] uppercase tracking-wider text-[#71717A] border border-[#E5E7EB] px-2 py-0.5">
                        Default
                      </span>
                    )}
                  </div>
                  <p className="text-[#52525B] leading-relaxed font-light">
                    {addr.street} {addr.apartment && `, ${addr.apartment}`}
                    <br />
                    {addr.city}, {addr.state} {addr.pinCode}
                  </p>
                  <p className="text-[#71717A] font-light">{addr.phone}</p>

                  <div className="flex items-center gap-4 pt-3 text-[11px] text-[#71717A]">
                    <button
                      onClick={() => openEditAddress(addr)}
                      className="hover:text-[#0A0A0A] underline underline-offset-2 transition-colors cursor-pointer"
                    >
                      Edit
                    </button>
                    <button
                      onClick={() => deleteAddress(addr.id)}
                      className="hover:text-[#0A0A0A] underline underline-offset-2 transition-colors cursor-pointer"
                    >
                      Remove
                    </button>
                    {!addr.isDefault && (
                      <button
                        onClick={() => setDefaultAddress(addr.id)}
                        className="hover:text-[#0A0A0A] underline underline-offset-2 transition-colors cursor-pointer"
                      >
                        Set as Default
                      </button>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </div>
        )}

        {/* Tab 3: Profile Details */}
        {activeTab === 'profile' && (
          <div className="max-w-md space-y-6">
            <span className="text-xs text-[#71717A] block">Personal Information</span>

            <form onSubmit={handleSaveProfile} className="space-y-5">
              <div>
                <label className="block text-[11px] uppercase tracking-[0.16em] text-[#71717A] mb-1 font-medium">
                  Full Name
                </label>
                <input
                  type="text"
                  value={profileForm.name}
                  onChange={(e) => setProfileForm({ ...profileForm, name: e.target.value })}
                  className="w-full border-b border-[#E5E7EB] py-2 text-sm text-[#0A0A0A] focus:outline-none focus:border-[#0A0A0A] transition-colors"
                  required
                />
              </div>

              <div>
                <label className="block text-[11px] uppercase tracking-[0.16em] text-[#71717A] mb-1 font-medium">
                  Email Address
                </label>
                <input
                  type="email"
                  value={profileForm.email}
                  onChange={(e) => setProfileForm({ ...profileForm, email: e.target.value })}
                  className="w-full border-b border-[#E5E7EB] py-2 text-sm text-[#0A0A0A] focus:outline-none focus:border-[#0A0A0A] transition-colors"
                  required
                />
              </div>

              <div>
                <label className="block text-[11px] uppercase tracking-[0.16em] text-[#71717A] mb-1 font-medium">
                  Phone Number
                </label>
                <input
                  type="tel"
                  value={profileForm.phone}
                  onChange={(e) => setProfileForm({ ...profileForm, phone: e.target.value })}
                  className="w-full border-b border-[#E5E7EB] py-2 text-sm text-[#0A0A0A] focus:outline-none focus:border-[#0A0A0A] transition-colors"
                />
              </div>

              <div className="pt-4 flex items-center gap-4">
                <button
                  type="submit"
                  className="bg-[#0A0A0A] text-white text-xs uppercase tracking-[0.2em] font-medium px-8 py-3.5 hover:bg-[#27272A] transition-colors cursor-pointer"
                >
                  Save Changes
                </button>
                {profileSavedMsg && (
                  <span className="text-xs text-[#0A0A0A] flex items-center gap-1.5">
                    <Check size={14} /> Saved
                  </span>
                )}
              </div>
            </form>
          </div>
        )}

        {/* Tab 4: Preferences */}
        {activeTab === 'preferences' && (
          <div className="max-w-md space-y-6">
            <span className="text-xs text-[#71717A] block">Communication &amp; Privacy</span>

            <div className="divide-y divide-[#E5E7EB] text-xs">
              <div className="py-4 flex items-center justify-between">
                <div>
                  <p className="font-medium text-[#0A0A0A]">Email Dispatch Tracking</p>
                  <p className="text-[#71717A] mt-0.5 font-light">Direct shipment tracking &amp; order invoices.</p>
                </div>
                <input
                  type="checkbox"
                  checked={marketingPrefs.email}
                  onChange={(e) => updateMarketingPrefs({ email: e.target.checked, sms: marketingPrefs.sms })}
                  className="w-4 h-4 accent-[#0A0A0A] cursor-pointer"
                />
              </div>

              <div className="py-4 flex items-center justify-between">
                <div>
                  <p className="font-medium text-[#0A0A0A]">WhatsApp Delivery Alerts</p>
                  <p className="text-[#71717A] mt-0.5 font-light">Courier out-for-delivery updates.</p>
                </div>
                <input
                  type="checkbox"
                  checked={marketingPrefs.sms}
                  onChange={(e) => updateMarketingPrefs({ email: marketingPrefs.email, sms: e.target.checked })}
                  className="w-4 h-4 accent-[#0A0A0A] cursor-pointer"
                />
              </div>
            </div>
          </div>
        )}

      </div>

      {/* Address Edit/Add Modal */}
      {showAddressModal && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-xs">
          <div className="bg-white max-w-md w-full p-6 sm:p-8 space-y-6 border border-[#E5E7EB] shadow-xl">
            <h3 className="text-lg font-light text-[#0A0A0A]">
              {editingAddressId ? 'Edit Address' : 'Add New Address'}
            </h3>

            <form onSubmit={handleSaveAddress} className="space-y-4 text-xs">
              <div>
                <label className="block text-[#71717A] mb-1 uppercase tracking-wider text-[10px]">Contact Name</label>
                <input
                  type="text"
                  required
                  value={addressForm.name}
                  onChange={(e) => setAddressForm({ ...addressForm, name: e.target.value })}
                  className="w-full border-b border-[#E5E7EB] py-2 text-sm focus:outline-none focus:border-[#0A0A0A]"
                />
              </div>

              <div>
                <label className="block text-[#71717A] mb-1 uppercase tracking-wider text-[10px]">Phone Number</label>
                <input
                  type="tel"
                  required
                  value={addressForm.phone}
                  onChange={(e) => setAddressForm({ ...addressForm, phone: e.target.value })}
                  className="w-full border-b border-[#E5E7EB] py-2 text-sm focus:outline-none focus:border-[#0A0A0A]"
                />
              </div>

              <div>
                <label className="block text-[#71717A] mb-1 uppercase tracking-wider text-[10px]">Street Address</label>
                <input
                  type="text"
                  required
                  value={addressForm.street}
                  onChange={(e) => setAddressForm({ ...addressForm, street: e.target.value })}
                  className="w-full border-b border-[#E5E7EB] py-2 text-sm focus:outline-none focus:border-[#0A0A0A]"
                />
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-[#71717A] mb-1 uppercase tracking-wider text-[10px]">City</label>
                  <input
                    type="text"
                    required
                    value={addressForm.city}
                    onChange={(e) => setAddressForm({ ...addressForm, city: e.target.value })}
                    className="w-full border-b border-[#E5E7EB] py-2 text-sm focus:outline-none focus:border-[#0A0A0A]"
                  />
                </div>
                <div>
                  <label className="block text-[#71717A] mb-1 uppercase tracking-wider text-[10px]">PIN Code</label>
                  <input
                    type="text"
                    required
                    value={addressForm.pinCode}
                    onChange={(e) => setAddressForm({ ...addressForm, pinCode: e.target.value })}
                    className="w-full border-b border-[#E5E7EB] py-2 text-sm font-mono focus:outline-none focus:border-[#0A0A0A]"
                  />
                </div>
              </div>

              <div className="flex items-center gap-2 pt-2">
                <input
                  type="checkbox"
                  id="modal-default"
                  checked={addressForm.isDefault}
                  onChange={(e) => setAddressForm({ ...addressForm, isDefault: e.target.checked })}
                  className="w-4 h-4 accent-[#0A0A0A]"
                />
                <label htmlFor="modal-default" className="text-xs text-[#0A0A0A] cursor-pointer">
                  Set as default shipping address
                </label>
              </div>

              <div className="flex items-center justify-end gap-3 pt-6 border-t border-[#E5E7EB]">
                <button
                  type="button"
                  onClick={() => setShowAddressModal(false)}
                  className="px-4 py-2 text-xs uppercase tracking-wider text-[#71717A] hover:text-[#0A0A0A] cursor-pointer"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  className="bg-[#0A0A0A] text-white px-6 py-2.5 text-xs uppercase tracking-wider font-medium cursor-pointer"
                >
                  Save Address
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};
