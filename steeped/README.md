# Steeped

A WooCommerce store for a fictional matcha and Japanese green tea shop. It has a short catalogue, and every product says how it tastes and how to make it. The home page, shop, category pages, product pages, cart and block checkout all run on a custom block theme.

A portfolio piece by Mark Codog. The shop, products and prices are made up. Checkout runs on a renamed demo payment method that takes no payment, and the footer and checkout both say so.

## What's in here

- `theme/`: the **Steeped** block theme.
  - Tokens live in `theme.json`, layouts in `templates/` (including WooCommerce's archive, product and checkout templates) and `parts/`, home sections in `patterns/`.
  - The product grids are WooCommerce Product Collection blocks, so they stay editable in the Site Editor.
  - The leaf line drawing is one inline SVG, reused through `[steeped_leaf]`.
- `plugin/`: **Steeped Shop**.
  - The round category thumbnails (`[steeped_categories]`).
  - The demo-payment wording.
  - Free shipping replaces the flat rate once an order reaches $50.
- `plugin/setup.php`: store settings, shipping, the demo payment method, three categories and nine products with their photos and brewing guides. `blueprint.json` runs it after installing WooCommerce.
- `IMAGES.md`: where every photograph came from. They were generated with Runway (Nano Banana 3) for this demo, and each file also carries its prompt in its metadata.

## Run it locally

Needs Node only (no PHP, no database):

```sh
./start.sh
```

That boots WordPress Playground at http://127.0.0.1:9402, installs WooCommerce, sets up the shop and logs you in as admin. Theme and plugin edits show on refresh. The database lives in memory, so every start is a fresh shop.

## Put it on a real host

1. Install WooCommerce.
2. Copy `theme/` to `wp-content/themes/steeped` and `plugin/` to `wp-content/plugins/steeped-shop`.
3. Activate both.
4. Run the setup once: `wp eval 'require WP_PLUGIN_DIR . "/steeped-shop/setup.php"; steeped_setup();'`
