# STOLEN YOUTH — Premium Streetwear Store

Interactive MVP of an e-commerce storefront for **Stolen Youth**, a South African streetwear
clothing brand. The end goal is a real **WordPress + WooCommerce** theme deployable to
HostAfrica — not a disconnected React mockup.

## Deliverable

A custom, lightweight WordPress theme (`stolen-youth`) that:

- integrates with WooCommerce for products, variations, stock, cart, checkout and orders;
- ships as a ZIP installable via **Appearance → Themes → Add Theme → Upload Theme**;
- exposes brand settings (WhatsApp number, socials, store info) through the Customizer;
- is fully responsive (desktop / tablet / mobile) and accessible.

## Brand system

| Token  | Role                                                        |
| ------ | ----------------------------------------------------------- |
| Black  | Primary background and visual identity (`#0b0b0c`)          |
| Cream  | Off-white product surfaces and inverted editorial sections  |
| Gold   | Champagne gold (`#c9a24a`) — campaign accents and highlights |
| Red    | Crimson (`#d3202b`) — primary CTAs and sale marks           |

Campaign black and off-white carry the page; gold and crimson are reserved accents. Personality: bold, youthful,
urban, confident, contemporary, slightly rebellious, premium.

Design direction: minimalist premium fashion e-commerce as the foundation, Nike-inspired
product discovery, editorial streetwear campaign layouts. References are inspiration only —
no copying of another brand's identity or exact layout.

## Scope

- **Homepage** — announcement bar, nav (logo, Home, Shop, New Arrivals, Collections, About,
  Contact, search, account, cart count), hero + SHOP NOW, featured collections, New Arrivals,
  Best Sellers, promo banner, brand story, newsletter, footer.
- **Shop** — catalogue with category filter, size filter, price and newest/popularity sorting,
  search, responsive grid, NEW / SALE / BESTSELLER badges.
- **Product** — gallery, name, ZAR price, description, sizes XS–XXL, size + quantity selectors,
  add to cart (blocked without a valid in-stock size), availability, size guide, related products.
- **Cart** — add/remove/update quantities, selected sizes, subtotal, total, estimated delivery,
  continue shopping, proceed to checkout, interactive without unnecessary reloads.
- **Checkout** — name, email, phone, SA delivery address, city, postal code, delivery method,
  order summary, total, payment placeholder. **Clearly labelled DEMO checkout** — no real card
  collection, no fake payment confirmations; structured for a later PayFast / Yoco integration.
- **About** — editorial brand story using placeholder copy until the client supplies the real one.
- **Contact** — floating WhatsApp button with prefilled message and a number configurable from
  theme settings, email placeholder, social links, contact form, FAQ.
- **Policies** — editable delivery, returns, privacy and terms pages.

## South African context

Currency ZAR (R), SA phone formats, SA address fields, courier or configurable shipping plus
optional local collection. Payment and courier integrations are never claimed as active unless
actually configured and tested.

## Repository layout (planned)

```
wp-content/themes/stolen-youth/   # the deliverable theme
  assets/                         # css, js, img, fonts
  inc/                            # customizer, woo hooks, helpers
  template-parts/                 # reusable sections
  woocommerce/                    # template overrides
  front-page.php, archive-product.php, single-product.php, ...
docs/PROMPT.md                    # full project brief
```

## Development stages

1. **UI** — homepage, navigation, product cards, visual identity.
2. **Store functionality** — product detail, sizes, cart, demo checkout.
3. **WordPress integration** — installable theme, WooCommerce compatibility.
4. **Testing** — full customer shopping journey, mobile, console clean.
5. **Client demo** — present the working MVP, collect feedback.
6. **Deployment** — HostAfrica, domain, payments, delivery.

Sample products and demo content are clearly identified as demo. If no local
WordPress/WooCommerce environment is available, the limitation is stated explicitly and a
frontend preview is provided instead of pretending the backend works.

## Getting started

```bash
git clone https://github.com/lukho2011/stolen_youth.git
cd stolen_youth
```

Local development is intended to run through **LocalWP** with the theme placed in
`app/public/wp-content/themes/stolen-youth/`, WooCommerce installed and active, then packaged
as a ZIP for HostAfrica once approved.

## Branching

- `main` — stable, demo-ready state.
- `develop` — integration branch for ongoing work.

## Client inputs still required

Logo (transparent PNG/SVG), product photography, product names/descriptions, prices, sizes and
colours, stock quantities, WhatsApp Business number, Instagram and TikTok links, delivery
charges and courier preference, returns policy, preferred domain, brand story.
