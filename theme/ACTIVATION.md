# Auto-R-tist theme: status and activation steps

**Status (2026-11-09): LIVE.** The owner activated the theme on 2026-11-09; steps 1-8 were applied the same day as CS-2026-11-09-02 (backup `Backups/2026-11-09_1136_before-CS-2026-11-09-02.sql.gz`), all verified (12 redirects, 17 pages, canonicals, llms.txt, wp-sitemap.xml). Still open: submit wp-sitemap.xml in Search Console/Bing, featured images, client facts below, K5 article links. Owner screens (WP Admin > Autortist) live since CS-2026-11-09-03.

- Theme source: `theme/autortist/` (facts in `inc/site.php`, copy and FAQs in `inc/content.php`)
- Form: Elementor template #1911 is a copy of the live form (fields, phone check, privacy tick, email action → `autortist-whatsapp-mail.php` → BeepMate → WhatsApp 919912299883). Submissions stay in Elementor > Submissions.
- Preview: WP Admin > Appearance > Themes > Auto-R-tist > **Live Preview** (admin only, nothing goes public), or `deploy/preview_fetch.py`, which fetches pages and then removes its temporary plugin.
- Rollback after activation: switch back to Hello Elementor. All old Elementor pages, header and footer are untouched.

## Activation steps (done 2026-11-09, CS-2026-11-09-02)

1. Back up the DB.
2. Rename slugs per CONTENT_SPEC, then add 301s in `.htaccess` (WordPress does not redirect old page slugs):
   - `/paint-protection-film/` → `/best-ppf-in-hyderabad/` (784)
   - `/ceramic-coating/` → `/best-ceramic-coating-in-hyderabad/` (786)
   - `/portfolio/` → `/gallery/` (34)
   - `/about/` → `/about-auto-r-tist-hyderabad/` (36)
   - `/contact/` → `/contact-auto-r-tist/` (40)
3. Service pages (owner's 7 services, 2026-11-04; each uses templates/service.php):
   - publish drafts (slugs = the owner's exact keywords, set 2026-11-07): **1916** Sun Film (`/best-sun-film-for-car-in-hyderabad/`), **1917** Exterior and Interior Car Detailing (`/best-exterior-and-interior-car-detailing-in-hyderabad/`), **1922** Graphene Coating (`/best-graphene-coating-in-hyderabad/`), **1923** Car Rat Mesh (`/car-rat-mesh-in-hyderabad/`), **1924** Alloy Wheel Painting (`/best-alloy-paint-in-hyderabad/`), **2107** Brake Caliper Painting (`/best-caliper-painting-in-hyderabad/`, split from alloy 2026-11-07)
   - 301 `/paint-correction/` (788) → `/best-exterior-and-interior-car-detailing-in-hyderabad/` (paint correction is part of detailing now), then set 788 to draft
   - service photos are openly licensed Commons/Unsplash photos with credits under each; replace with the studio's own photos (set a featured image) when the client has them
   - set to draft and 301: `/process/` → `/services/`, `/clients/` → `/gallery/`, `/brands-we-deal/` → `/about-auto-r-tist-hyderabad/`
4. Publish page **2060** Testimonials (`/car-detailing-reviews-hyderabad/`, templates/testimonials.php, added 2026-11-06): videos uploaded to the page (caption shown under each; portrait = 9:16 reel grid) + YouTube links pasted in its content, one per line, optional `| caption`. Then Google reviews. **Delete sample media 2061, 2062, 2083, 2084, 2085, 2086 first.**
   Publish page 3 (Privacy Policy) and page 1944 (Terms and Conditions). Its content comes from the theme; the client should have it reviewed.
5. SEO is now built into the theme (`inc/seo.php`): titles, descriptions, canonicals, robots, Open Graph, schema, breadcrumbs, robots.txt, sitemap rules, `/llms.txt` and `/llms-full.txt`. Page titles and descriptions are in `AT_META`; articles keep the titles and descriptions already stored in their Yoast fields.
   - **Deactivate Yoast SEO** (do not delete it; its stored data is still read). All in One SEO was already deactivated on 2026-11-06 (it doubled the canonical and meta description on the live site; backup `Backups/*_before-LIVE-SEO-FIX.sql.gz`). The theme already silences both on the front end, so this is clean-up.
   - Delete the physical `public_html/llms.txt` (Yoast generated it; its unconfirmed "Up to 10 years PPF warranty" line was removed on 2026-11-06, along with the same claim in the home page Yoast description). Otherwise the server serves that file instead of the theme's.
   - With Yoast off, the sitemap is WordPress core's `/wp-sitemap.xml` (posts and pages only) and robots.txt points to it automatically. Submit it in Search Console and Bing, and remove the old `sitemap_index.xml` there.
6. Unconfirmed claims ("up to 10-year warranty", "8-12 mil", "9H") are left out of every title and description until the client confirms them in writing.
7. Delete `mu-plugins/seo-studio-details.php`: the theme prints the same AutomotiveBusiness schema on every page, and the plugin's `is_page('contact')` breaks after the slug change.
8. Activate the theme, purge LiteSpeed, then check: form submit arrives on WhatsApp, view-source shows content, and the 301s and sitemap are correct.
   - When `/ceramic-coating/` moves (step 2), also change the `.htaccess` line `^/best-ceramic-studio-in-hyderabad/?$` (CS-2026-11-09-01) to point straight at `/best-ceramic-coating-in-hyderabad/`, so it is one redirect, not a chain.
   - Check every canonical tag and every llms.txt link shows the final address (drafts show `?page_id=` until published). Run PageSpeed Insights on home + one service page.
   - Link the articles to their new service pages with the service keyword (audit 2026-11-09 K5): `/rat-protection-for-cars-in-hyderabad/` → `/car-rat-mesh-in-hyderabad/` ("car rat mesh in Hyderabad"), `/ceramic-coating-benefits-hyderabad/` → `/best-ceramic-coating-in-hyderabad/` ("best ceramic coating in Hyderabad"). Do this as a changeset after publishing, not before (the targets are drafts until then).
9. Gallery = case studies (since 2026-11-06): each car is a child page of the Gallery page (Pages > Add New, Page Attributes > Parent = Gallery; title "Hyundai Creta, full-body PPF", featured image = card photo, excerpt = line under the title, story + photos in the editor, images "Link to: Media file" open in the lightbox). Visitors see only published ones; logged-in editors also see drafts. **Delete the 6 "Sample: …" draft case studies (2065, 2068, 2071, 2074, 2077, 2080) and their media, including the simulated before photos 2087-2092, before go-live.** Before/after: featured image = After; upload the before photo to the same page with "before" in its title or file name. Set a featured image on Home, PPF, Ceramic and About for the hero photos.

## Client facts still missing (theme hides these until filled in `inc/site.php`)

Opening hours, map lat/long, areas served list, Google review link and 5-10 reviews (with permission), 2-3 reel URLs and covers, prices by car size, film and coating brands, warranty terms, year started, team, certifications. Also: Gachibowli vs Kollur wording, and sign-off on the "Best … in Hyderabad" H1s.
