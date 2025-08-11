# London Luxe Events – Simple, Mobile‑Friendly Website

## What you get
- 3 fully‑responsive pages (Home, Gallery, Contact)
- Header + Footer on every page
- Hamburger side‑nav for mobile
- Easy‑to‑replace **carousel** images (`assets/images/slider/`)
- **Automatic gallery** – just drop or delete files in `assets/images/gallery/`
- Content and contact details are stored in plain text files (`data/content.txt`, `data/contact.txt`) – no HTML editing needed
- WhatsApp button with a pre‑filled, polite inquiry message
- Simple contact form (uses Formspree – replace with your own)

---

## 1. Installation

1. **Upload the whole `event-decor-london/` folder** to your web host (must support PHP).
2. Ensure the folder structure stays exactly as shown.
3. Set the correct permissions for the `assets/images/gallery/` folder (readable by the web server).

---

## 2. Updating Text

### Landing page content
Edit **`data/content.txt`**.  
Use Markdown‑style headings (`#`, `##`) – the tiny JS parser will turn them into `<h1>`, `<h2>`, etc.

### Contact details
Edit **`data/contact.txt`**.  
The format is `Key=Value`. The keys used in the code are:

| Key        | What it fills                         |
|------------|---------------------------------------|
| CompanyName| Company name shown on Contact page   |
| Address    | Physical address                      |
| Phone      | Phone number (displayed & clickable) |
| Email      | Email address                         |
| WhatsApp   | International WhatsApp number (no `+`) |

After saving, refresh any page – the new data appears automatically.

---

## 3. Changing Images

### Carousel (home page)
- Replace `assets/images/slider/slide1.jpg`, `slide2.jpg`, `slide3.jpg` with your own photos.
- Keep the same file names, or rename them **and edit the `<img>` tags in `index.php`** accordingly.

### Gallery
- Add or delete image files (`.jpg`, `.jpeg`, `.png`, `.gif`) inside `assets/images/gallery/`.
- No code changes required; the page reads the folder each time it loads.

---

## 4. WhatsApp Button

The button uses the number from `contact.txt`.  
The default pre‑filled message is:
