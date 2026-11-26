# Stolen Youth — Project Brief

Source: client-facing planning notes for the **Stolen Youth — Premium Streetwear E-Commerce Store**
MVP. This file is the canonical brief for the build; the README holds the short version.

Act as a senior UI/UX designer, e-commerce architect and experienced WordPress/WooCommerce
developer.

Build an interactive MVP for a South African streetwear clothing brand called **STOLEN YOUTH**:
a professional, modern, visually impressive and functional online clothing store that can
eventually become the brand's real production website. Do not build a generic clothing store
template. Give Stolen Youth a recognisable visual identity.

## 1. Brand identity

- Industry: Streetwear / Fashion / Clothing
- Black — primary background and visual identity
- White — text, contrast and clean surfaces
- Red — important buttons, sale indicators and highlights
- Yellow — secondary accents, promotional elements and campaign highlights

Personality: bold, youthful, urban, confident, contemporary, slightly rebellious, premium
streetwear.

Use strong typography, editorial layouts, high-quality fashion photography, asymmetrical
compositions where appropriate and carefully controlled animations. The site must look like a
professionally established streetwear label, not a basic online shop.

Inspect all supplied assets before designing. Use supplied brand imagery and logos where
available. Never invent a logo or misrepresent the supplied brand assets. If images are missing,
use clearly replaceable sample fashion imagery.

## 2. UI/UX design direction

Combine premium minimalist fashion e-commerce, Nike-inspired product discovery and shopping
experience, editorial streetwear campaign layouts and modern fashion lookbooks. References are
for inspiration only — do not copy another company's branding or exact layouts.

Requirements: responsive desktop/tablet/mobile layouts, modern typography with strong hierarchy,
consistent spacing and alignment, smooth hover interactions, subtle transitions, professional
product cards, clear shopping and navigation, accessible contrast and readable text.

Avoid excessive animations, unnecessary gradients, cluttered layouts and generic template
aesthetics.

## 3. Site structure

**A. Homepage** — announcement bar; navigation with wordmark/logo, Home, Shop, New Arrivals,
Collections, About Us, Contact, search icon, account icon, shopping cart with item count; large
hero with campaign image, bold headline and SHOP NOW CTA; featured collections; New Arrivals
products; Best Sellers; promotional banner using red/yellow; brand story; newsletter; footer with
social links, contact details, policies and navigation.

**B. Shop** — full catalogue across T-shirts, Hoodies, Sweatshirts, Pants, Shorts, Accessories,
New Arrivals, Sale. Filtering by category and size, sorting by price and newest/popular, product
search, responsive grid, NEW / SALE / BESTSELLER badges.

**C. Product details** — multiple images, name, price in ZAR, description, sizes XS–XXL, size
selection, quantity selector, add to cart, availability indicator, related products, size guide.
No add-to-cart without selecting an available size. Variations carry independent stock where
supported.

**D. Cart** — add, remove, update quantities, display selected sizes, subtotal, total, estimated
delivery where configured, continue shopping, proceed to checkout. Updates interactively without
unnecessary reloads.

**E. Checkout** — name and surname, email, phone, delivery address, city and postal code,
delivery method, order summary, total, payment method placeholder. For the MVP implement a
clearly labelled **DEMO checkout**: do not collect real card information or pretend a payment has
been processed. Structure it so a real South African gateway can be integrated later.

**F. About Us** — compelling brand story page using editorial photography and typography. Do not
invent the founder's story or brand history; use editable placeholder content until the client
supplies the real story.

**G. Contact** — WhatsApp contact button (configurable South African number in international
format), email placeholder, social media links, contact form, FAQ.

## 4. WordPress and WooCommerce architecture

This project is intended to become a real WordPress + WooCommerce site hosted on HostAfrica. Do
not build a disconnected React application that cannot be integrated into WordPress.

Build a custom, lightweight, responsive WordPress theme integrated with WooCommerce using
WordPress PHP theme architecture, HTML5, CSS3, vanilla JavaScript, WooCommerce hooks and
template overrides, and the WordPress Customizer or theme settings for configurable brand
information. Use native WordPress/WooCommerce functionality wherever possible so the business
owner can manage the store without editing code. The theme must install as a ZIP via
Appearance → Themes → Add Theme. Keep the code modular, well documented and easy to maintain.

## 5. Administration

The store owner must eventually be able to add products, upload photographs, change prices,
create categories, add sizes and variations, manage stock, view orders, update order statuses,
manage discount codes and edit basic store information — all through the native WooCommerce
dashboard rather than a bespoke admin system.

## 6. South African e-commerce requirements

Currency ZAR (R); South African phone formats; country South Africa; address fields suitable for
SA addresses; prepare for PayFast, Yoco or another supported SA gateway; prepare for local
courier integration or configurable shipping methods; support local collection if enabled;
include editable delivery, returns, privacy and terms pages. Never claim payment or courier
integrations are active unless configured and tested.

## 7. WhatsApp integration

Floating WhatsApp button on mobile and desktop, opening a conversation with a configurable
business number, prefilled with e.g. "Hi Stolen Youth, I would like some assistance with an
order." The number is editable from theme settings.

## 8. Functionality and interactions

The MVP must demonstrate this working journey: homepage → Shop → category → product → size →
quantity → add to cart → view/update cart → checkout → demo order confirmation. All navigation
links and buttons must have meaningful functionality. Use clearly labelled sample products and
demo content. Do not create fake payment confirmations.

## 9. Quality assurance

Test mobile responsiveness, navigation, product and size selection, cart calculations, quantity
updates, filtering, checkout validation, the WhatsApp link and WooCommerce compatibility. Avoid
broken links, dead placeholder buttons, console errors and unnecessary dependencies.

## 10. Development workflow

Before implementation: inspect the repository and supplied assets, explain the proposed theme
architecture, create a development plan and identify missing assets or information. Then
implement in manageable stages. Do not generate a static mockup — prioritise a working shopping
experience.

Produce: a complete custom WordPress theme, responsive styling, working interactive components,
sample product data or a documented WooCommerce demo setup, installation instructions and a
README covering theme installation, WooCommerce activation and store configuration.

If no local WordPress/WooCommerce environment is available, explain the limitation and provide a
way to preview the frontend without pretending the WordPress backend is functional.

The result must be a polished, interactive, professional Stolen Youth e-commerce MVP ready for
client demonstration and subsequent WordPress deployment.

## Delivery stages

1. **UI development** — homepage, navigation, product cards, visual identity.
2. **Store functionality** — product details, sizes, cart, checkout.
3. **WordPress integration** — installable theme, WooCommerce compatibility.
4. **Testing** — the customer shopping journey.
5. **Client demonstration** — present the MVP, collect feedback.
6. **Deployment** — HostAfrica, domain, payments and delivery.

A beautiful preview is not automatically a working WooCommerce store: the deliverable must run
inside WordPress with WooCommerce managing real products and orders.

## Local-first workflow (before paying for hosting)

Use **LocalWP** to run WordPress locally: create a site named `stolen-youth`, install WordPress,
open the site folder in the editor, develop the custom theme under
`app/public/wp-content/themes/`, install and activate WooCommerce, install and activate the
custom theme, test the whole shopping experience, package the theme as a ZIP, then deploy to
HostAfrica once approved.

## Deployment checklist (HostAfrica)

1. Register the domain (ideally in the client's own name) — candidates `stolenyouth.co.za`,
   `stolenyouthclothing.co.za`, `stolenyouth.co`; confirm availability and do not purchase before
   client approval.
2. Purchase hosting (WP Starter tier is the investigated starting point; verify current pricing
   and terms at checkout).
3. Install WordPress via the hosting panel installer (HTTPS, blank directory).
4. Log in at `/wp-admin`.
5. Install and activate WooCommerce; set location South Africa, currency ZAR, physical products,
   store email, shipping location.
6. Upload and activate the packaged theme ZIP.
7. Add products as variable products with per-size variations, stock, SKU and images.
8. Configure shipping zones: South Africa, national courier, optional local collection.
9. Configure payments — PayFast, Yoco or Peach Payments, only after the client's merchant account
   is verified.
10. Test mobile, categories, size selection, add to cart, stock, totals, checkout validation,
    shipping cost, payment test mode, WhatsApp number, order notifications, SSL and policies.

## Cost split to communicate to the client

Domain and hosting — client. WordPress and WooCommerce — free. Custom design and development —
development fee. Payment gateway — client, per provider fees. Courier integration — provider
dependent. Premium plugins if needed — client. Hosting promotions (e.g. R90/month) are not the
complete operating cost of an online store.

## Information to obtain from the client

Official logo (transparent PNG or SVG), clothing product photographs, product names and
descriptions, prices, available sizes and colours, stock quantities, WhatsApp Business number,
Instagram and TikTok links, delivery charges and courier preference, returns and exchange policy,
preferred domain, brand story. Establish who owns the domain, hosting, payment gateway and
administrator accounts — ideally the client, with developer access granted.

## Timeline

Days 1–2 design and development; days 3–4 e-commerce functionality; day 5 testing; day 6 client
demonstration; day 7 onwards deployment.

## Final recommendation

Keep two things separate: the website you build (design, frontend, theme, e-commerce) and the
infrastructure the client owns (domain, hosting, payment accounts, courier accounts, business
information). Start with the homepage and product catalogue; once the visual direction is
approved, proceed with the rest of the store. Product photography matters enormously — in
streetwear the clothing is the product.
