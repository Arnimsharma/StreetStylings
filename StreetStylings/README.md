# TeeStack — PHP T‑Shirt Shop (Demo)

A fully working, self-contained PHP + SQLite e‑commerce starter to sell T‑shirts with size/color variants, cart, and checkout (Cash on Delivery).

## Quick start

1. Upload the contents of this zip to your PHP host (or run locally).
2. Make sure the server has **PHP 8+** with SQLite enabled and write permissions to `/data`.
3. Visit `index.php` — products will auto-seed on first run.
4. Use `admin.php?pass=admin123` to see saved orders.

> Payments are **not processed** (demo uses COD). To add real payments, integrate Razorpay/Stripe in `checkout.php` and `place_order.php`.

## Features
- Product grid with search
- Product detail with **size** and **color** variants
- Session-based cart (add, update, remove)
- Checkout form; orders saved to SQLite
- Minimal dark UI, responsive CSS (no frameworks)
- Simple admin orders list

## Structure
```
/assets
  /images            # placeholder product images
  style.css          # styles
config.php           # DB + helpers; auto-seeds products
index.php            # product listing + search
product.php          # product detail + add to cart
cart.php             # cart view, update/remove
add_to_cart.php      # POST add-to-cart
update_cart.php      # POST update qty
remove_from_cart.php # POST remove line
checkout.php         # checkout form
place_order.php      # persist order
order_success.php    # confirmation page
admin.php            # simple orders viewer (demo password)
/data
  products.json      # initial seed
  db.sqlite          # created at first run
```

## Customize
- Edit `/data/products.json` to change catalog.
- Replace images in `/assets/images/` and update the `image` paths in `products.json`.
- Change currency symbol in `money_fmt()` (config.php).
- Change admin password in `admin.php`.

## Notes
- This is a starter template, kept intentionally simple and readable.
- For production hardenings: input validation, CSRF tokens, header security, prepared CORS/mailers, and real payments.
