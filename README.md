# Euroclydon Industries — Landing Page

Marketing landing page for Euroclydon Industries, an Albuquerque IT services firm (managed IT, cybersecurity, network management, custom software). Albuquerque, NM, in business since 1999.

A static, self-contained page with a video hero, interactive service tabs, animated counters, a process strip, pricing, testimonials, an FAQ accordion, scroll-spy navigation, a trailing cursor glow, and a scroll-to-top button. No build step and no external JavaScript libraries.

## Live site

Once GitHub Pages is enabled (see below), the site is served from the repository root:

```
https://<your-username>.github.io/<repo-name>/
```

## What's in here

```
index.html            The page (served by GitHub Pages)
style.css             All styles
main.js               All interactions (vanilla JS)
images/               Logo and favicon
media/                Hero background video (hero.mp4)
.nojekyll             Tells GitHub Pages to serve files as-is
wordpress-theme/      Optional WordPress theme version of the same page
```

The static files at the root are everything the live site needs. `wordpress-theme/` is a separate deliverable for running the page inside WordPress and is **not** used by GitHub Pages.

## Publish to GitHub Pages

You need Git installed (https://git-scm.com/downloads) and a free GitHub account.

### 1. Create the repository on GitHub

Go to https://github.com/new, give it a name (for example `euroclydon-landing-page`), leave it empty (no README, no .gitignore), and create it. Copy the HTTPS URL it shows you.

### 2. Push this folder

Open a terminal in this folder and run:

```bash
git init
git add .
git commit -m "Euroclydon Industries landing page"
git branch -M main
git remote add origin https://github.com/<your-username>/<repo-name>.git
git push -u origin main
```

### 3. Turn on GitHub Pages

In the repository on GitHub: **Settings -> Pages**. Under "Build and deployment", set **Source** to **Deploy from a branch**, pick branch **main** and folder **/ (root)**, then **Save**.

Wait a minute or two. The page goes live at `https://<your-username>.github.io/<repo-name>/`.

## Notes

- The hero video is about 18 MB. That is within GitHub's limits and fine for Pages, but it is the largest asset on the page, so the hero shows its dark overlay first and the video fades in once it loads.
- Everything runs client-side. The contact form is a front-end demo and does not send email yet; wire it to a form service (Formspree, Netlify Forms, or your own endpoint) when you go to production.
- Replace the placeholder social links in the footer with the real Euroclydon profiles before launch.

## Local preview

Just open `index.html` in a browser. For the video and fonts to behave exactly as in production, serve it over HTTP instead:

```bash
# Python 3
python -m http.server 8000
# then visit http://localhost:8000
```
