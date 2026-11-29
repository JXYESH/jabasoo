# Jabasoo — Custom WordPress + WooCommerce Theme

Custom WordPress theme recreating the **Homepage**, **Header**, **Minimal Mega Menu**, **Footer**, and **WooCommerce Product Detail Page** from the Jabasoo prototype using native WordPress/WooCommerce PHP templates, compiled Tailwind CSS, and vanilla JavaScript.

---

## Folder Contents

- `wordpress-theme/jabasoo/` — Extracted WordPress theme directory
- `wordpress-theme/jabasoo-theme.zip` — Ready-to-upload installable WordPress theme ZIP

---

## Installation & Setup

1. **Upload the Theme ZIP**
   - In **WordPress Admin → Appearance → Themes → Add New → Upload Theme**, upload `wordpress-theme/jabasoo-theme.zip` and click **Activate**.
2. **Flush Permalinks (Recommended for Product URLs)**
   - Go to **Settings → Permalinks** and click **Save Changes** (no changes needed) so `/product/<slug>/` routes resolve cleanly to `woocommerce/single-product.php`.
3. **Variable Product Setup in WooCommerce**
   - Create attributes containing **Color** (or **Colour**) and **Size** (`XS`, `S`, `M`, `L`, `XL`, etc., or `One Size`) on your variable product (`Used for variations`).
   - Add variations with individual prices, stock quantities, and variation images.
   - Optional custom fields supported for the info drawers: `_jabasoo_composition`, `_jabasoo_fit_info`, `_jabasoo_details`, `_jabasoo_care`, `_jabasoo_certificates`.
   - Optional taxonomy term meta supported on `pa_color`: `color_hex`, `product_attribute_color`, `swatch_color`, or `hex` (common color names also resolve automatically).
4. **Browse & Test**
   - Homepage (`/`) preserves the exact editorial homepage layout.
   - Shop (`/shop/` via **SHOP** or **View All**) lists your published WooCommerce products.
   - Product URLs (`/product/<your-product-slug>/`) render the full Jabasoo sticky split-column Product Detail Page with real variation selection, color gallery switching, stock validation, and native WooCommerce AJAX Add to Cart.
