# My Portfolio — WordPress (Docker, free Render deploy)

Modern dark personal blog + portfolio built as a custom WordPress theme
(`wp-content/themes/portfolio-dark`) with demo content seeded automatically
on first boot. Uses SQLite so it runs as a single free container.

## Deploy on Render (free)

1. Create a new **public** GitHub repository and push this folder to it
   (`main` branch).
2. On [render.com](https://render.com) → **New +** → **Blueprint** →
   pick the repository. Render reads `render.yaml` and creates the free
   Docker web service `my-portfolio-a7k3`.
3. Wait for the first build (~3–5 min). Site URL:
   `https://my-portfolio-a7k3.onrender.com`

Alternative: **New +** → **Web Service** → connect repo →
Runtime: Docker, Plan: Free, Health check path: `/`.

## WordPress admin

- URL: `https://my-portfolio-a7k3.onrender.com/wp-admin`
- User: `admin`
- Password: `Portfolio-Admin-2026!` — **change it right after first login**

## Notes

- Free Render instances sleep after ~15 minutes of inactivity; the first
  request after sleeping takes ~30–60 s to wake.
- Render free has an ephemeral filesystem, so content edits/uploads reset on
  redeploy (the theme + demo content re-seed automatically). Attach a paid
  disk or move to a managed host for permanent data.
- Pages seeded: Home, About, Portfolio (CPT archive), Blog, Contact.
- To change the site name/tagline: Settings → General in wp-admin.
