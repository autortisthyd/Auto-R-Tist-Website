"""Add 6 SAMPLE case studies to the Gallery as DRAFT child pages of page 34 (only logged-in editors see drafts,
so nothing public changes). Card photos = the theme's openly licensed service photos (credit on each page).
Delete them (Pages > filter by "Sample:") once real case studies exist. 2026-11-06. DB backup first.
Re-running skips samples that already exist."""
import sys, time, re, shlex, html
from pathlib import Path
sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote
cfg = {"domain": "auto-r-tist.com"}
THEME = Path(__file__).resolve().parent.parent / "autortist"
BACKUPS = Path(__file__).resolve().parents[2] / "Backups"
credits = {k: (by, lic, src) for k, by, lic, src in re.findall(
    r"'(\w+)'\s*=>\s*array\(\s*'([^']*)',\s*'([^']*)',\s*'([^']*)'\s*\)", (THEME / "inc/content.php").read_text(encoding="utf-8").split("const AT_PHOTOS")[1].split(");")[0])}

SAMPLES = [  # (photo, title, excerpt, what we did)
    ("ppf", "Sample: Hyundai Creta, full-body PPF", "Full-body gloss PPF on a new Creta, three days in the studio.",
     ["Foam wash, clay bar and a light polish", "Gloss PPF cut and wrapped panel by panel, edges tucked", "48-hour cure, then a final inspection under lights"]),
    ("ceramic", "Sample: Toyota Fortuner, ceramic coating", "Two-step paint correction, then a ceramic coating for gloss and easy washing.",
     ["Paint depth checked panel by panel", "Two-step machine polish to remove swirls", "Ceramic coating on paint, glass and wheels"]),
    ("sunfilm", "Sample: Kia Seltos, sun film all round", "Heat-rejecting sun film on every window, within legal light limits.",
     ["Glass deep-cleaned", "Film cut to each window and shrunk to the curve", "Light transmission checked against the legal limit"]),
    ("graphene", "Sample: MG Hector, graphene coating", "Graphene coating for a slick, high-gloss finish with less water spotting.",
     ["Decontamination wash and iron remover", "Single-step polish", "Graphene coating, cured overnight"]),
    ("detailing", "Sample: Honda City, interior and exterior detailing", "Full detail inside and out for a five-year-old City.",
     ["Steam-cleaned seats, roof liner and mats", "Leather cleaned and conditioned", "Exterior foam wash, polish and wax"]),
    ("alloy", "Sample: Volkswagen Virtus, caliper painting", "Brake calipers painted red in heat-resistant paint.",
     ["Wheels off, calipers degreased and masked", "Two coats of heat-resistant caliper paint", "Clear coat and refit"]),
]

def content(url, alt, steps, credit):
    by, lic, src = credit
    li = "".join(f"<li>{html.escape(s)}</li>" for s in steps)
    return (
        "<!-- wp:paragraph --><p><strong>This is a sample case study</strong> to show the layout. Replace it with a real car from the studio: "
        "what the owner wanted, what we found and what we did.</p><!-- /wp:paragraph -->"
        "<!-- wp:heading --><h2 class=\"wp-block-heading\">What we did</h2><!-- /wp:heading -->"
        f"<!-- wp:list --><ul class=\"wp-block-list\">{li}</ul><!-- /wp:list -->"
        f"<!-- wp:image {{\"linkDestination\":\"media\"}} --><figure class=\"wp-block-image\"><a href=\"{url}\"><img src=\"{url}\" alt=\"{html.escape(alt)}\"/></a>"
        f"<figcaption class=\"wp-element-caption\">Sample photo: <a href=\"{html.escape(src)}\">{html.escape(by)}</a>, {html.escape(lic)}. Not our work.</figcaption></figure><!-- /wp:image -->"
    )

stamp = time.strftime("%Y-%m-%d_%H%M")
r = Remote()
try:
    root = r.webroot(cfg)
    dump = f"{r.home}/.at-{stamp}.sql.gz"
    r.run(f"cd {root} && wp db export - 2>/dev/null | gzip > {dump}")
    r.get(dump, BACKUPS / f"{stamp}_before-GALLERY-SAMPLES.sql.gz"); r.run(f"rm -f {dump}")
    existing = r.wp(cfg, "post list --post_type=page --post_parent=34 --post_status=any --field=post_title")
    for order, (photo, title, excerpt, steps) in enumerate(SAMPLES):
        if title in existing:
            print("skip", title); continue
        pid = r.wp(cfg, f"post create --post_type=page --post_status=draft --post_parent=34 --menu_order={order} "
                        f"--post_title={shlex.quote(title)} --post_excerpt={shlex.quote(excerpt)} --porcelain").strip()
        img = f"{root}/wp-content/themes/autortist/assets/img/photos/{photo}.webp"
        aid = r.wp(cfg, f"media import {shlex.quote(img)} --post_id={pid} --featured_image --title={shlex.quote(title)} --alt={shlex.quote(title.replace('Sample: ', ''))} --porcelain").strip()
        url = r.wp(cfg, f"eval 'echo wp_get_attachment_url({int(aid)});'").strip()
        body = content(url, title.replace("Sample: ", ""), steps, credits[photo])
        tmp = f"{r.home}/.at-sample.html"
        r.run(f"cat > {tmp} <<'EOF'\n{body}\nEOF")
        r.wp(cfg, f"post update {pid} {tmp}")
        r.run(f"rm -f {tmp}")
        print("draft", pid, "media", aid, title)
finally:
    r.ssh.close()
