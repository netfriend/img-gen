# AI Image Generator — Puter.js

Generate AI images directly in the browser using [Puter.js](https://puter.com) — free, no API key required.

## Models

- **FLUX Schnell** — fastest, free, no login
- **FLUX 1.1 Pro** — high quality
- **Stable Diffusion XL** — free
- **Stable Diffusion 3 Medium**
- **DALL-E 3**
- **Gemini 2.5 Flash Image**

## Setup

1. PHP 7.4+ with a web server (XAMPP, Apache, Nginx, Laragon)
2. Place the folder under your web root (e.g. `htdocs/tools/img-gen/`)
3. Open `http://localhost/tools/img-gen/` in a browser

No backend dependencies — image generation runs client-side via Puter.js CDN.

## Usage

1. Select a model
2. Enter a prompt (up to 800 characters)
3. Choose aspect ratio
4. Click **Generate Image**

Models marked **FREE** work without a Puter account. Other models may prompt for a free Puter login on first use.
