# Debashish Debnath — Portfolio (WordPress, Docker, free Render deploy)

Personal portfolio and insights blog for Debashish Debnath — Supply Chain &
Logistics Strategist. Custom WordPress theme (`wp-content/themes/portfolio-dark`)
styled after https://debashishdebnath.vercel.app/ with auto-seeded content and
a SQLite database so it runs as a single free container.

## Deploy on Render (free)

1. Push this folder to GitHub (`main` branch).
2. On [render.com](https://render.com) → **New +** → **Blueprint** → pick the
   repository (uses `render.yaml`), or create a Docker Web Service pointing at it.
3. Site URL: `https://my-portfolio-a7k3.onrender.com`

## WordPress admin

- URL: `https://my-portfolio-a7k3.onrender.com/wp-admin`
- User: `admin`
- Password: `Portfolio-Admin-2026!` — **change it right after first login**

## Content

- Landing page sections: Hero, About, Experience, Skills & Expertise,
  Insights & Articles (latest WP posts), Video Content, Follow Me, Let's Connect.
- Articles are WordPress posts (category + year + excerpt shown on cards).
- Pages seeded: Home, Insights (blog index), About, Contact.

## Notes

- Free Render instances sleep after ~15 minutes of inactivity (first request
  takes ~30–60 s to wake).
- Render free has an ephemeral filesystem, so content edits/uploads reset on
  redeploy; the theme + demo content re-seed automatically.
