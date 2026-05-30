# MotionShelf Slider

MotionShelf Slider is a custom Elementor widget plugin for WordPress that creates a premium animated product carousel using Swiper.js.

It supports:
- Manual slide creation (repeater items)
- WooCommerce product source
- Per-slide card/background styling
- Responsive controls
- Smooth transition effects
- Multiple widget instances on the same page

## Requirements

- WordPress 6.0+
- PHP 7.4+
- Elementor (required)
- WooCommerce (optional, only required for WooCommerce source mode)

## Installation

### Option 1: Upload ZIP in WordPress

1. Download this repository as ZIP.
2. Go to `WP Admin > Plugins > Add New > Upload Plugin`.
3. Upload ZIP and click **Install Now**.
4. Click **Activate**.

### Option 2: Manual Upload

1. Upload plugin folder to:
   `wp-content/plugins/product`
2. Go to `WP Admin > Plugins`.
3. Activate **MotionShelf Slider**.

## Widget Name

`Product Carousel Slider`

In Elementor editor, search for this widget name and drag it into your page.

## Core Features

- Swiper.js powered carousel with custom progress animations
- Manual slides with repeater controls:
  - Image, subtitle, title, price, button/link
  - Card background type (solid/gradient)
  - Scene background type (solid/gradient)
- WooCommerce product query controls:
  - Categories, count, order/orderby
  - Featured and on-sale filters
  - Show/hide image/title/category/price/rating/add-to-cart
  - Link title/image to product page
- WooCommerce palette controls:
  - 10 product color slots
  - Color pattern: repeat or random from palette
- Auto-generated WooCommerce scene background from card color (lighter gradient tone)
- Responsive controls for slides-per-view and spacing
- Optional navigation, pagination, autoplay, mouse drag, keyboard navigation
- Supports multiple carousel widgets on one page without control conflicts

## Elementor Controls Overview

### Content Tab

- Slider Content Source:
  - Manual Slides
  - WooCommerce Products
- Carousel behavior:
  - Slides per view (desktop/tablet/mobile)
  - Item limit
  - Space between
  - Loop
  - Autoplay + delay
  - Speed
  - Nav/pagination toggles
  - Mouse drag
  - Keyboard navigation

### Style Tab

- Typography and color controls for text/buttons/navigation
- Card spacing and radius
- Image sizing/position controls
- Text alignment

## Live Editing in Elementor

The widget includes editor-side reinitialization logic for smoother preview updates:
- Rebuilds safely when widget controls change
- Handles repeater edits better
- Recalculates Swiper layout for more stable centering

If preview looks stale, clear cache and regenerate Elementor CSS.

## WooCommerce Behavior Notes

- If WooCommerce is inactive:
  - Manual mode still works
  - WooCommerce source shows notice instead of breaking
- If no category is selected:
  - Latest products are shown
- Color assignment:
  - Repeat mode cycles through configured palette colors
  - Random mode assigns deterministic color slots from palette

## Folder Structure

```text
product/
├─ assets/
│  ├─ css/
│  │  └─ product-carousel-slider.css
│  └─ js/
│     └─ product-carousel-slider.js
├─ includes/
│  ├─ class-product-carousel-slider-plugin.php
│  └─ widgets/
│     └─ class-product-carousel-slider-widget.php
├─ product-carousel-slider.php
├─ script.txt
└─ README.md
```

## Troubleshooting

1. Widget not visible:
   - Verify Elementor is active.
2. WooCommerce products not loading:
   - Verify WooCommerce is active and products are published.
3. Styles not updating:
   - Go to `Elementor > Tools` and regenerate files/data.
   - Clear all cache plugins/CDN cache.
4. Slide appears off-center on refresh:
   - Clear cache and test again; centering stabilization is included in JS.

## Developer

**Hassan Naqvi**

