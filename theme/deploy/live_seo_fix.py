"""Live-site SEO fixes that are safe while hello-elementor is still active (2026-11-06, user OK: "fix all except blogs"):
1. Deactivate All in One SEO (not delete): it and Yoast both printed a canonical + meta description on every page.
   Yoast stays and keeps the titles/descriptions until the autortist theme takes over.
2. Home page Yoast meta description: drop the unconfirmed "Up to 10 years PPF warranty" (use the theme's wording).
3. Physical llms.txt (Yoast-generated): same claim removed; file is replaced by the theme's /llms.txt at activation.
4. Purge LiteSpeed. DB + llms.txt backed up first. Undo: wp plugin activate all-in-one-seo-pack; restore the backups."""
import sys, time, shlex
from pathlib import Path
sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote
cfg = {"domain": "auto-r-tist.com"}
BACKUPS = Path(__file__).resolve().parents[2] / "Backups"
stamp = time.strftime("%Y-%m-%d_%H%M")
DESC = ("Autortist (Auto-R-tist), the best car detailing studio in Hyderabad: PPF, sun film, ceramic and graphene coating "
        "in Kollur, near Gachibowli. Free quote.")
r = Remote()
try:
    root = r.webroot(cfg)
    dump = f"{r.home}/.at-{stamp}.sql.gz"
    r.run(f"cd {root} && wp db export - 2>/dev/null | gzip > {dump}")
    r.get(dump, BACKUPS / f"{stamp}_before-LIVE-SEO-FIX.sql.gz"); r.run(f"rm -f {dump}")
    r.get(f"{root}/llms.txt", BACKUPS / f"{stamp}_llms.txt")
    print(r.wp(cfg, "plugin deactivate all-in-one-seo-pack"))
    front = r.wp(cfg, "option get page_on_front").strip()
    print(r.wp(cfg, f"post meta update {front} _yoast_wpseo_metadesc {shlex.quote(DESC)}"))
    r.run(f"sed -i 's/ Up to 10 years PPF warranty\\\\\\.//' {root}/llms.txt")
    print(r.run(f"grep -c 'warranty' {root}/llms.txt", check=False).strip(), "warranty mentions left in llms.txt")
    print(r.wp(cfg, "litespeed-purge all", check=False))
finally:
    r.ssh.close()
