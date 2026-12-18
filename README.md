# WordPress demos

Two WordPress sites built as portfolio pieces by [Mark Codog](https://www.mcodog.dev). Both businesses are fictional.

| Site | What it shows | Try it live |
|---|---|---|
| [Shipshape](shipshape/) | A software studio's site with three paths for clients, referrers and job seekers. It has a custom block theme, a canvas dot-figure hero, three validated forms that save to the admin, open roles as their own content type, and private CV uploads. | [Open in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/mcodog/wp-sites/main/shipshape/blueprint.web.json) |
| [Steeped](steeped/) | A WooCommerce tea shop with a custom block theme: the catalogue, product pages with brewing guides, cart, and a block checkout with a demo payment method. | [Open in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/mcodog/wp-sites/main/steeped/blueprint.web.json) |

The live links run real WordPress in your browser, and the first load takes a few seconds. Each visit is a fresh install, and you're logged in as admin, so you can open the dashboard and look around: the form submissions and open roles on Shipshape, the products and orders on Steeped. Nothing you do leaves your browser.

## Run one locally

Needs Node only:

```sh
cd shipshape   # or steeped
./start.sh
```

Each folder's README covers its structure and how to install it on a real WordPress host.
