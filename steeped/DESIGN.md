---
name: Steeped
description: A small matcha and green-tea shop in olive and rice paper, one product on stone at a time.
colors:
  olive: "#474834"
  deep-olive: "color-mix(in srgb, #474834 72%, #1d1e14)"
  moss: "#5b5c45"
  rice: "#ebe1d4"
  cream: "#e7d8c7"
  oat: "#cabaa6"
  rule: "color-mix(in srgb, #cabaa6 85%, #474834)"
  umber: "#78664b"
  charcoal: "#181816"
typography:
  display:
    fontFamily: "Marcellus, \"Times New Roman\", serif"
    fontSize: "clamp(2.5rem, 5.2vw, 4.75rem)"
    fontWeight: 400
    lineHeight: 1.04
    letterSpacing: "0.08em"
  headline:
    fontFamily: "Marcellus, \"Times New Roman\", serif"
    fontSize: "3.5rem"
    fontWeight: 400
    lineHeight: 1.15
    letterSpacing: "0.14em"
  title:
    fontFamily: "Marcellus, \"Times New Roman\", serif"
    fontSize: "clamp(1.25rem, 2.2vw, 1.625rem)"
    fontWeight: 400
    lineHeight: 1.15
    letterSpacing: "0.2em"
  card-title:
    fontFamily: "Marcellus, \"Times New Roman\", serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.35
    letterSpacing: "0.16em"
  wordmark:
    fontFamily: "Marcellus, \"Times New Roman\", serif"
    fontSize: "1.5rem"
    fontWeight: 400
    lineHeight: 1
    letterSpacing: "0.34em"
  lead:
    fontFamily: "Jost, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 400
    lineHeight: 1.55
  body:
    fontFamily: "Jost, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.0625rem"
    fontWeight: 400
    lineHeight: 1.65
  small:
    fontFamily: "Jost, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.55
  button:
    fontFamily: "Jost, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 500
    letterSpacing: "0.18em"
  label:
    fontFamily: "Jost, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.6875rem"
    fontWeight: 500
    letterSpacing: "0.2em"
rounded:
  sm: "2px"
  full: "50%"
spacing:
  "10": "0.5rem"
  "20": "1rem"
  "30": "1.5rem"
  "40": "clamp(2rem, 4vw, 3rem)"
  "50": "clamp(3rem, 7vw, 6rem)"
  "60": "clamp(4.5rem, 10vw, 8rem)"
  gutter: "clamp(1rem, 4vw, 3rem)"
components:
  button-primary:
    backgroundColor: "{colors.olive}"
    textColor: "{colors.cream}"
    typography: "{typography.button}"
    rounded: "{rounded.sm}"
    padding: "1rem 1.75rem"
  button-primary-hover:
    backgroundColor: "{colors.deep-olive}"
    textColor: "{colors.cream}"
  button-cream:
    backgroundColor: "{colors.cream}"
    textColor: "{colors.olive}"
    typography: "{typography.button}"
    rounded: "{rounded.sm}"
    padding: "1rem 1.75rem"
  button-cream-hover:
    backgroundColor: "{colors.rice}"
    textColor: "{colors.deep-olive}"
  button-card:
    backgroundColor: "transparent"
    textColor: "{colors.olive}"
    typography: "{typography.label}"
    rounded: "{rounded.sm}"
    padding: "0.7rem 1.1rem"
  button-card-hover:
    backgroundColor: "{colors.olive}"
    textColor: "{colors.cream}"
  button-buy:
    backgroundColor: "{colors.olive}"
    textColor: "{colors.cream}"
    typography: "{typography.button}"
    rounded: "{rounded.sm}"
    height: "3.25rem"
  input-field:
    backgroundColor: "color-mix(in srgb, #ebe1d4 60%, #fff)"
    textColor: "{colors.charcoal}"
    rounded: "{rounded.sm}"
  header:
    backgroundColor: "{colors.rice}"
    textColor: "{colors.olive}"
    height: "4.75rem"
  footer:
    backgroundColor: "{colors.deep-olive}"
    textColor: "{colors.cream}"
  category-disc:
    backgroundColor: "{colors.cream}"
    rounded: "{rounded.full}"
    width: "clamp(9rem, 16vw, 13rem)"
---

# Design System: Steeped

## Overview

**Creative North Star: "The Opened Tin"**

Steeped reads like lifting the lid on a tea tin: a field of matcha olive, a field of rice-paper cream, and one product at a time sitting on a pale stone plinth in soft daylight. The site alternates between these two fields. Full-bleed olive bands (the hero's left field, the brewing ritual band) give the page its weight, and the rice-paper ground between them holds the products. The footer closes in a deeper olive.

The density is low and the pace is slow. Product cards carry a photo, a name in tracked capitals, a price and one outlined button. There are no badges, sale flashes or star ratings, and the build removes WooCommerce's sale flash in code. Type does most of the decorating: Marcellus in widely spaced capitals for anything that names something, and Jost for anything that explains. The only ornament is a single botanical line drawing, a tea sprig, which sits faintly in the corner of the hero and the footer.

Motion is gentle and slow-settling. One long ease-out curve (`cubic-bezier(0.22, 1, 0.36, 1)`) runs on every transition, at 0.3s for colour and up to 0.9s for photo movement. Reduced motion turns all of it off.

**Key Characteristics:**
- Two fields, olive and rice paper, with cream type and buttons on olive and olive type and buttons on rice.
- Marcellus capitals with 0.08 to 0.34em tracking for every name. Jost for every sentence.
- Product photography on cream: soft daylight still life on pale stone, 4:5 crops.
- Near-square corners (2px) everywhere except the round category thumbnails.
- Hairline rules in an oat-olive mix divide things. Shadows don't.
- A single sprig line drawing at 9 to 16% opacity is the only ornament.

## Colors

A warm, low-chroma palette of one olive and its paper grounds, with umber as a quiet second ink and charcoal reserved for running text.

### Primary
- **Matcha Olive** (`olive`): the brand colour. It covers the hero's left field, the ritual band, headings, links, the wordmark, nav text, primary buttons, the focus ring, selection and every checked control in checkout. One olive does all the work.
- **Deep Olive** (`deep-olive`, a mix of olive 72% with #1d1e14, about #3b3c2b): the footer surface and the hover state of every olive button (primary, buy, checkout, cream-on-olive text). Use it as olive's own shadow, never as a separate colour.

### Secondary
- **Umber** (`umber`): a quiet secondary ink, not an accent. Use it for prices, breadcrumbs, item counts, the shop description, shipping notes, the "Demo checkout" status and the added-to-cart confirmation. Keep it to small text.

### Neutral
- **Rice Paper** (`rice`): the page ground and the sticky header (at 94% with a 10px blur). Also the drawer background.
- **Cream** (`cream`): the ground behind every product photo, the cream button on olive, cream text on olive fields, and the demo notice panel.
- **Oat** (`oat`): field borders (sorting select, quantity, checkout inputs), footer secondary text and labels, and the sprig in the footer.
- **Rule** (`rule`, oat 85% with olive): the hairline (1px) that divides the header, shop toolbar, promises row, product "how to" block and related products.
- **Moss** (`moss`): a palette step defined in theme.json. The shipped CSS doesn't use it yet.
- **Charcoal** (`charcoal`): body text and form values only. Mixed toward rice (78 to 80%) for card excerpts and promise text.

### Named Rules
**The Charcoal Is Ink Rule.** Charcoal colours text and nothing else. It is never a background, a band, a button fill or a hover state. Dark surfaces are olive or deep olive.

**The One Olive Rule.** Olive is the only chromatic colour. Tints and mixes of olive, cream and oat build every surface, rule and button. Don't add a second accent.

**The Deep Hover Rule.** Hovering an olive fill darkens it to deep olive. Hovering a cream fill lightens it to rice with deep-olive text. Hovering an outline fills it solid olive.

## Typography

**Display Font:** Marcellus (with "Times New Roman", serif), weight 400 only
**Body Font:** Jost (with ui-sans-serif, system-ui, sans-serif), variable 100 to 900, used at 400 and 500

**Character:** Marcellus is a flared, inscriptional roman. Set in spaced capitals, it reads like the label on a tin. Jost is a clean geometric sans that stays out of the way for brewing instructions and checkout.

### Hierarchy
- **Display** (Marcellus 400, clamp(2.5rem, 5.2vw, 4.75rem), lh 1.04, 0.08em, uppercase): the hero headline only, kept to about 9ch and balanced.
- **Headline** (Marcellus 400, fluid 2.25 to 4rem, 0.14em, uppercase): shop and category titles, centred. Page titles (cart, checkout) use clamp(2rem, 4vw, 3rem). Product titles use clamp(2rem, 3.6vw, 3rem) at 0.12em. The ritual title uses clamp(1.75rem, 3.4vw, 2.75rem) at 0.12em.
- **Title** (Marcellus 400, clamp(1.25rem, 2.2vw, 1.625rem), 0.2em, uppercase): home section titles and the related-products heading. Checkout step titles and the order summary title use the same face at 0.18em.
- **Card title** (Marcellus 400, 1rem, 0.16em, lh 1.35, uppercase; 0.875rem under 600px): product names in grids, cart lines and the order summary.
- **Wordmark** (Marcellus 400, 1.5rem, 0.34em, uppercase; 1.75rem in the footer; 1.2rem/0.26em on phones): the site title, centred in the header.
- **Lead** (Jost 400, fluid 1.125 to 1.3125rem, lh 1.55): hero subline, ritual lead, product summary, shop description.
- **Body** (Jost 400, 1.0625rem, lh 1.65): running text, with headings at lh 1.15.
- **Small** (Jost 400, 0.875rem): card excerpts, prices, promise text, toolbars.
- **Button** (Jost 500, 0.75rem, 0.18 to 0.2em, uppercase): every filled button.
- **Label** (Jost 500, 0.6875rem, 0.18 to 0.22em, uppercase): nav links, breadcrumbs, "View all", footer column heads, ritual step names, category counts, card buttons.

### Named Rules
**The Names In Capitals Rule.** Anything that names a thing (wordmark, title, product, category, step) is set in uppercase Marcellus, or Jost label capitals at the small sizes. Anything that explains is set in sentence case Jost. Never set a sentence in tracked capitals.

**The Tracking Scales Down Rule.** The smaller the capitals, the wider the tracking: 0.08em on the hero and 0.34em on the wordmark. Small titles run 0.16 to 0.2em and labels 0.18 to 0.22em.

## Layout

The page is a stack of full-bleed bands and contained sections. The wide size is 80rem, the content size 42rem, and side gutters run clamp(1rem, 4vw, 3rem). Section rhythm uses the theme spacing steps: sections pad vertically by step 50 (3 to 6rem), the ritual band by step 60 (4.5 to 8rem), and section heads sit step 40 above their content.

- **Hero:** a two-column grid, 0.82fr olive field to 1fr photo, at least the viewport height minus the 4.75rem header. Below 900px it stacks, with the photo first at 4:4.2.
- **Header:** a sticky three-column grid (nav, centred wordmark, account and cart icons). Checkout swaps in its own header part, with "Back to cart", the wordmark and "Demo checkout", and no shop navigation.
- **Product grids:** three columns, with 3rem rows and 2rem gaps. The home bestsellers use four columns (2.5rem by 1.5rem). Both drop to two columns (four at 1080px, all at 900px), and two columns hold on phones. Related products sit in a 1:2 split, with the title on the left and two cards on the right.
- **Single product:** 1.1fr media to 1fr info. The media column is sticky under the header. The info column is capped at 34rem. Below 900px it stacks.
- **Categories:** auto-fit discs of at least 11rem. On phones they become three equal columns.
- **Promises:** three columns divided by vertical hairlines, stacking with horizontal hairlines below 900px.
- **Footer:** 2fr, 1fr, 1fr, with the brand spanning the full width below 900px.

Breakpoints observed: 1500px (footer sprig), 1360px (hero lead goes to a single line), 1080px, 900px, 600px.

## Elevation & Depth

The system is flat. Depth comes from the change of field (olive band against rice paper), from the photographs' own daylight shadows, and from the hairline rule. One soft ambient shadow exists, and it only appears on hover.

### Shadow Vocabulary
- **Tin lift** (`box-shadow: 0 14px 30px -22px rgb(71 72 52 / 0.55)`): under a product image while its card is hovered. It pairs with the image lift.
- **Disc ring** (`box-shadow: 0 0 0 1px`, oat 70% at rest, olive on hover): a 1px ring around the category thumbnails. It works as a border, not as elevation.
- **Header glass**: the sticky header is rice at 94% with `backdrop-filter: blur(10px)` above a rule. It is the only translucent surface.

### Named Rules
**The Flat At Rest Rule.** Nothing casts a shadow at rest. The one soft, olive-tinted shadow is a response to hover. Don't use hard or offset shadows.

## Shapes

Corners are near-square: 2px on buttons, product images, inputs, selects, the ritual photo, cart thumbnails and notices. The one round form is the category thumbnail, a full circle that crops the product photo at 1.22x scale. Lines are 1px everywhere: rules, field borders, outline buttons and the demo notice's left edge. The sprig drawing uses a 1.1px stroke with round caps.

## Components

### Buttons
Quiet and tracked: small capitals on a solid field, with no icon and no motion beyond a colour change.
- **Shape:** near-square (2px).
- **Primary (olive):** olive fill, cream text, 1rem by 1.75rem. Used for the buy button (full-width flex, 3.25rem tall, beside the quantity field), the place-order button and cart/checkout buttons.
- **Cream (on olive fields):** cream fill, olive text. The only button on the hero and the ritual band.
- **Card button:** a transparent outline (1px, olive at 45%), olive label text at 0.6875rem, padding 0.7rem by 1.1rem. It fills solid olive with cream text on hover.
- **Hover / Focus:** a 0.3s colour transition on the shared ease, following the Deep Hover Rule. The focus ring is 2px solid olive at a 3px offset on every focusable element.

### Cards / Containers (product card)
The signature. Each card is one product on cream, lifted gently.
- **Corner Style:** 2px on the image. The card itself has no box, border or background.
- **Image:** a 4:5 photo on a cream ground, 1.1rem above the text.
- **Body:** the name (card title, olive) and the price (umber, 0.875rem, 0.08em) on one baseline row. Under 600px they stack.
- **Hover (pointer devices):** the photo rises with `translateY(-2.5%)` over 0.9s from an origin of 50% 70%, with no scaling. The tin lift shadow appears underneath. The tasting line (a 16-word excerpt) opens from a zero-height grid row with a fade. Keyboard focus inside the card triggers the same state.
- **Touch devices:** the tasting line always shows. Without `(hover: hover)` the collapse never applies.
- **Whole-card link:** the title link stretches over the card. The add-to-cart button sits above it. Adding to cart shows an inline umber label confirmation, with no modal.

### Category Disc
A round crop of a product photo (clamp(9rem, 16vw, 13rem)) on cream, with a 1px oat ring. The name sits under it in Marcellus capitals and the item count in umber label capitals. On hover the photo scales from 1.22 to 1.3 over 0.8s and the ring turns olive.

### Inputs / Fields
- **Style:** 1px oat border, 2px radius. Shop selects and quantity fields are transparent with olive text. Checkout fields sit on a near-white rice (rice 60% with white) with charcoal values. The select uses an inline olive chevron.
- **Focus:** the border turns olive and gains a 1px olive ring. Hovering a select turns its border olive.
- **Checks and radios:** umber borders at rest, olive when checked. A highlighted radio option gets an inset 1px olive ring.

### Navigation
- **Header nav:** olive label capitals (0.18em) with 1.75rem gaps. Hover and the current page draw a 1px underline from the left over 0.35s, made with a background-size line. Mobile uses the core overlay on rice with 0.9375rem items.
- **Icons:** the account and cart icons are 1.375rem olive line icons. The account avatar is replaced with an olive line icon, and the cart badge is olive with cream.
- **Breadcrumbs:** umber label capitals. They underline on hover.
- **Text links:** olive, underlined at 1px with a 0.22em offset. The underline clears on hover.

### Checkout
Checkout has its own header part and restyles WooCommerce Blocks to match the shop. Step titles, the order summary title, product names and the total label use Marcellus capitals in olive. Buttons and checked controls are olive. Borders are oat. The quantity badges are olive with cream text. The demo-payment note sits on a cream panel with a 1px olive left edge.

### Ritual Steps
A numbered list on the olive band, between cream hairlines at 22%. Each row shows a Marcellus numeral (1.375rem), the step name in cream label capitals, and the instruction in cream at 85%. On phones the numeral moves into an absolute gutter.

### The Sprig
One inline SVG tea sprig with a 1.1px stroke, in currentColor. It sits low right in the hero (cream, 16% opacity, 70% height) and bleeds off the footer's right edge (oat, 12%; 9% below 1500px). It is decorative, hidden from assistive tech, and ignores the pointer.

## Do's and Don'ts

### Do:
- **Do** build dark surfaces from olive (#474834) or deep olive (olive 72% with #1d1e14), and use deep olive for every hover on an olive fill.
- **Do** put every product photo on cream, cropped 4:5, with 2px corners.
- **Do** set names in Marcellus uppercase with 0.08 to 0.34em tracking, and sentences in Jost.
- **Do** divide content with the 1px rule (oat 85% with olive) rather than boxes or shadows.
- **Do** run transitions on `cubic-bezier(0.22, 1, 0.36, 1)`: 0.3s for colour, 0.35 to 0.5s for reveals, 0.8 to 0.9s for photo movement.
- **Do** gate hover-only reveals behind `(hover: hover)` so touch users always see the content.
- **Do** keep product images at the sizes WooCommerce gives them. The theme turns off WordPress's `sizes="auto"` because it made lazy images reload and flash on resize.

### Don't:
- **Don't** use charcoal (#181816) as a background, band, button fill or hover state.
- **Don't** add a second chromatic accent. Umber is for small secondary text only.
- **Don't** use colour gradients. (The nav underline is drawn with a solid single-colour background line, which is allowed.)
- **Don't** add hard or offset shadows, or any shadow at rest.
- **Don't** scale product photos on hover. The tin lifts (translateY -2.5%) and does not zoom. Only the category disc zooms its crop.
- **Don't** add badges, sale flashes, star ratings, countdowns or modals on add to cart.
- **Don't** add ornaments beyond the one sprig drawing.
- **Don't** round corners past 2px, except for the circular category disc.
