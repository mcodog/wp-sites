---
name: Shipshape
description: A black-and-white technical blueprint where every visual is one stippled dot material.
colors:
  paper: "#fcfcfc"
  ink: "#020202"
  carbon: "#272727"
  graphite: "#686868"
  mist: "#c9c9c9"
  band-dim: "#8c8c8c"
  band-dim-heading: "#9a9a9a"
typography:
  display:
    fontFamily: "\"Martian Mono\", ui-monospace, \"SFMono-Regular\", Menlo, monospace"
    fontSize: "3.25rem"
    fontWeight: 500
    lineHeight: 1.15
    letterSpacing: "-0.045em"
  headline:
    fontFamily: "\"Martian Mono\", ui-monospace, \"SFMono-Regular\", Menlo, monospace"
    fontSize: "clamp(1.75rem, 3vw, 3rem)"
    fontWeight: 500
    lineHeight: 1.08
    letterSpacing: "-0.04em"
  title:
    fontFamily: "\"Martian Mono\", ui-monospace, \"SFMono-Regular\", Menlo, monospace"
    fontSize: "1.75rem"
    fontWeight: 500
    lineHeight: 1.15
    letterSpacing: "-0.035em"
  lead:
    fontFamily: "Geist, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 400
    lineHeight: 1.5
  body:
    fontFamily: "Geist, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.0625rem"
    fontWeight: 400
    lineHeight: 1.6
  small:
    fontFamily: "Geist, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.5
  label:
    fontFamily: "\"Martian Mono\", ui-monospace, \"SFMono-Regular\", Menlo, monospace"
    fontSize: "0.6875rem"
    fontWeight: 400
    letterSpacing: "0.04em"
  button:
    fontFamily: "\"Martian Mono\", ui-monospace, \"SFMono-Regular\", Menlo, monospace"
    fontSize: "0.8125rem"
    fontWeight: 500
    letterSpacing: "-0.01em"
rounded:
  none: "0"
spacing:
  "10": "0.5rem"
  "20": "1rem"
  "30": "1.5rem"
  "40": "clamp(2rem, 4vw, 3rem)"
  "50": "clamp(3rem, 7vw, 6rem)"
  "60": "clamp(4.5rem, 11vw, 9rem)"
  gutter: "clamp(1rem, 4vw, 3rem)"
components:
  button-primary:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.paper}"
    typography: "{typography.button}"
    rounded: "{rounded.none}"
    padding: "0.85rem 1.25rem"
  button-primary-hover:
    backgroundColor: "{colors.carbon}"
    textColor: "{colors.paper}"
  button-outline:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    typography: "{typography.button}"
    rounded: "{rounded.none}"
    padding: "0.85rem 1.25rem"
  button-outline-hover:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.paper}"
  button-invert:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    typography: "{typography.button}"
    rounded: "{rounded.none}"
    padding: "0.85rem 1.25rem"
  button-invert-hover:
    backgroundColor: "{colors.mist}"
    textColor: "{colors.ink}"
  nav-cta:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.paper}"
    rounded: "{rounded.none}"
    padding: "0.6rem 0.95rem"
  input:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "0.8rem 0.9rem"
  path-switch-cell:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    padding: "1.1rem 1.25rem 1.25rem"
  path-switch-cell-hover:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.paper}"
  terminal:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.paper}"
    typography: "{typography.label}"
    rounded: "{rounded.none}"
    width: "min(23rem, 82%)"
  error-notice:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.paper}"
    padding: "0.9rem 1rem 0.9rem 2.6rem"
---

# Design System: Shipshape

## Overview

**Creative North Star: "The Lab Notebook Blueprint"**

Shipshape is a technical drawing printed in two inks. Paper and ink carry the whole site; three greys do the work that colour does elsewhere. Every picture is the same material: square dots, stippled into a volume on a canvas, laid out like a numbered plate with a lab-note caption above it ("Fig. 1: A ship, 6,400 points"). The dot material repeats at every scale, from the 3x3 crate mark in the header to the dotted hiring track and the faded dot grid behind the closer.

Composition is ruled, not boxed. Hairline rules (1px Mist) split the page into columns and rows; sections are separated by a rule, not by a background change, except for the ink bands (process, closer, footer), which invert the page. Corners are square everywhere. Type is a mono/grotesque pair: Martian Mono for headlines, labels and buttons, Geist for reading text. Headlines are often two-tone, the second half set in Graphite.

The world refuses colour, photography, gradient fills, rounded cards and drop-shadowed panels. Depth comes from the dots themselves: near dots are larger and darker, far dots small and faint.

**Key Characteristics:**
- Paper and ink, three greys, no hue anywhere.
- One dot material for every figure, diagram, mark and texture.
- Figures carry a mono caption row above them, written like lab notes.
- Hairline rules and square corners; no cards with radius.
- Mono headlines with tight negative tracking; Geist body at 17px.
- Ink bands invert the page for process, closing call and footer.

## Colors

Achromatic: paper, ink and a short grey ladder, with two lifted greys reserved for dimmed text on the ink band.

### Primary
- **Ink** (ink): text, solid buttons, the ink bands (process, closer, footer), the terminal panel, selection background, form focus outline. Also the dot colour on paper (figures draw in their element's `currentColor`).

### Neutral
- **Paper** (paper): page background, text and dots on the ink bands, inverted button fill.
- **Carbon** (carbon): hover fill for solid ink buttons, rules on the ink bands (step dividers, footer note rule, terminal bar rule), scrollbar thumb.
- **Graphite** (graphite): quiet text on paper: the grey half of two-tone headlines, captions, labels, meta lines, hints, cross-list items. Also the dotted diagram track. Never used for text on ink; it fails 4.5:1 there.
- **Mist** (mist): every hairline rule on paper, input side borders, link underlines in the jump list; on ink it is the "current" and secondary text colour (step text when active, closer lead, footer copy).
- **Band Dim** (band-dim): process step timing and body text on the ink band when the step is not current.
- **Band Dim Heading** (band-dim-heading): process step headings on the ink band when not current.

### Named Rules
**The Two Inks Rule.** Nothing on the site has a hue. If a state needs emphasis, it inverts (ink fill, paper text) instead of adding colour.

**The Ink Band Contrast Rule.** On ink, dimmed text uses Band Dim or Band Dim Heading, never Graphite. Current or primary text on ink is Mist or Paper.

## Typography

**Display Font:** Martian Mono (with ui-monospace, SFMono-Regular, Menlo, monospace)
**Body Font:** Geist (with ui-sans-serif, system-ui, sans-serif)
**Label/Mono Font:** Martian Mono

**Character:** A wide engineering mono, tracked tight for headlines and opened up in small caps-style uppercase for labels, paired with a quiet grotesque that keeps paragraphs plain and readable.

### Hierarchy
- **Display** (500, fluid 2rem to 3.5rem, 1.15, -0.045em): case study names, the closer headline, single role titles.
- **Headline** (500, clamp(1.75rem, 3vw, 3rem), 1.08, -0.04em): hero and page intro h1s; four short lines, the last part in Graphite.
- **Title** (500, fluid 1.375rem to 2rem, 1.15, -0.035em): section titles (max 22ch, balanced), path headings, process step headings.
- **Lead** (Geist 400, fluid 1.125rem to 1.375rem, 1.5): intro paragraphs, max 40ch. Mono at this size sets role titles in the roles list.
- **Body** (Geist 400, 1.0625rem, 1.6): reading text, 46 to 56ch.
- **Small** (Geist 400, 0.875rem): nav links, meta lines, form notes.
- **Label** (Martian Mono, 0.6875rem, 0.04em, uppercase): figure captions, tags, process timing, fact keys, field labels, footer column heads.
- **Button** (Martian Mono 500, 0.8125rem, -0.01em): every button and "go" link.

### Named Rules
**The Two-Tone Headline Rule.** A headline may split into a statement and a quieter continuation; the continuation drops to its own line in Graphite (Mist on ink). Never a third tone.

**The Label Column Rule.** Small uppercase mono labels sit beside or under what they name (caption row over a figure, timing in a left column, key in a fact row). They never stack above a headline as an eyebrow.

## Layout

Content width 44rem, wide width 84rem, page gutter clamp(1rem, 4vw, 3rem). Sections pad vertically by spacing step 50 and open with a hairline top rule; an intro or ink band followed by a section drops that rule so rules never double.

The recurring grids:
- **Hero and page intros:** two equal columns (intros 1.1fr / 1fr), copy vertically centred left, figure right behind a vertical hairline. The hero fills the viewport below the 4rem sticky header, with the three-cell path switch spanning its bottom edge.
- **Split:** heading column 1fr, rows column 1.55fr; the heading is sticky below the header. Rows are 13rem label column plus text, separated by hairlines. Forms use the same 1fr / 1.55fr split with a sticky aside of facts.
- **Process band:** steps 1.2fr, sticky dotted diagram 1fr; each step is an 8.5rem timing column plus heading and text.
- **Paths:** figure (9 to 15rem) / body / go-button, one hairline per row.
- **Case studies:** 1.25fr / 1fr, alternating figure side.

Breakpoints: at 960px every split collapses to one column, sticky heads go static, the process diagram hides, and the terminal drops into flow below the figure. At 640px rows, forms, spec grids and the hiring track go single column.

## Elevation & Depth

Flat. Surfaces sit on the page and are separated by hairline rules or by inverting to ink. Depth belongs to the dot figures: each point's alpha and size are weighted by depth squared, so near dots are larger and darker and far dots fade to a 0.12 floor.

### Shadow Vocabulary
- **Terminal lift** (`box-shadow: 0 18px 40px -12px rgb(2 2 2 / 0.35)`): only on the deploy-log terminal, where it overlaps the hero figure across the column rule.

### Named Rules
**The Depth Is Dots Rule.** Volume is drawn by dot density, alpha and size, not by shadows or tonal panels. The one shadow belongs to the overlapping terminal and is not a general elevation token.

## Shapes

Square corners throughout (border-radius 0; radius controls are disabled in theme.json). Borders are 1px: Mist hairlines for structure, Ink for buttons and the bottom edge of inputs. Marks and bullets are small squares: 6px ink ticks, 5px active-form squares, numbered 1.1rem ink squares on the hiring track. The arrow is one SVG drawn once and applied as a mask in `currentColor`; it nudges 3px right on hover. Dot textures (header mark, closer grid, sent-form grid, hiring track) are radial dot grids, not imagery.

## Components

### Buttons
Squared, mono, confident.
- **Shape:** square corners (0), 1px ink border.
- **Primary:** ink fill, paper text, 0.85rem 1.25rem padding, optional trailing arrow.
- **Hover / Focus:** fill steps to Carbon over 0.25s; the arrow slides 3px. Focus is a 2px currentColor outline, 3px offset.
- **Outline:** transparent with ink border; inverts to ink fill on hover.
- **Invert (on ink):** paper fill with ink text, hover to Mist; outline variant uses a paper border and inverts to paper.

### Cards / Containers
There are no cards. Content groups are rows between hairlines. The only framed containers are screen figures (1rem padding, Mist hairline frame) and the sent-form confirmation (1px ink border over a faint dot grid).

### Inputs / Fields
- **Style:** paper fill, Mist border on three sides, Ink bottom border, square, 0.8rem 0.9rem padding, 1rem text. Labels are uppercase mono labels; optional marks and hints are Graphite.
- **Hover:** side borders darken to Graphite.
- **Focus:** 2px ink outline at 0 offset, all borders ink.
- **File input:** dashed Graphite border with a mono outline button that inverts on hover.
- **Error:** an ink bar with paper text and a hollow rotated square marker.

### Navigation
Sticky 4rem header on 92% paper with an 8px backdrop blur and a hairline bottom rule. The mark is the 3x3 dot crate with one dot missing plus uppercase mono wordmark. Links are Geist 0.875rem, underlined on hover; the final item is an ink "Start a project" mono button that hovers to Carbon. Mobile opens a full paper overlay with 1.25rem links.

### Dot Figure (signature)
Every figure is a canvas point cloud in the element's text colour. Forms (hull, crate, link, crew, and flat screens) are centred on their own bounding box, then fitted to the frame by their xz sweep radius (width) and y reach plus pitch tilt (height), at 0.92 fill for large figures, 0.82 small, 0.98 flat. Dots are squares; alpha 0.12 + 0.88·depth², size 0.6 to 1.5 times the base dot by depth. Counts: 6,400 large (3,600 under 700px), 2,400 flat screens, 1,100 small. Large figures rotate slowly and the cursor pushes dots within 90px aside, springing back. A caption row in Label type sits above the canvas: figure number and name left, a readout or hint right.

### Path Switch (signature)
Three equal cells along the hero's bottom edge, split by hairlines: a Graphite uppercase key, a one-line description, an arrow bottom-right. Hover or focus inverts the cell to ink and morphs the hero figure to that path's form over 1.1s (quartic ease-out); leaving restores the ship.

### Deploy Log Terminal
An ink panel in 0.6875rem mono, overlapping the hero figure's lower-left edge across the column rule. A Mist uppercase title bar, then lines that type in one by one (520ms apart) when scrolled into view; "ok" chips are paper on ink; a blinking paper caret ends it.

### Process Band
Ink band; steps carry their timing in a left label column. The step being read brightens to Paper and Mist while the others hold Band Dim; a sticky dotted SVG track beside them fills a paper line to the current node.

## Do's and Don'ts

### Do:
- **Do** draw every new visual in the dot material: a canvas point cloud, a dotted SVG line, or a radial dot grid, in `currentColor`.
- **Do** caption figures with a mono label row ("Fig. n: ...") above the canvas.
- **Do** separate content with 1px Mist hairlines and keep corners at 0.
- **Do** invert (ink fill, paper text) for hover and active states instead of introducing colour.
- **Do** use Band Dim (#8c8c8c) or Band Dim Heading (#9a9a9a) for dimmed text on ink.
- **Do** use the shared ease (cubic-bezier(0.22, 1, 0.36, 1)) and honour reduced motion: figures hold still and the log appears at once.

### Don't:
- **Don't** add a hue, a photograph or a gradient fill. A gradient may only act as a mask that fades a dot grid.
- **Don't** put an uppercase label or eyebrow above a headline; timing and categories go in a left column or caption row.
- **Don't** set Graphite text on the ink band.
- **Don't** round corners or wrap content in shadowed cards.
- **Don't** fill a surface with Haze (#efefef); the token remains in theme.json but no surface uses it.
