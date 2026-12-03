"""Create the Interior and Full detailing pages as DRAFTS (nothing public changes). One SSH session, DB backup first."""
import sys, time
from pathlib import Path
sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote
HERE = Path(__file__).resolve().parent
BACKUPS = HERE.parents[1] / "Backups"
cfg = {"domain": "auto-r-tist.com"}
stamp = time.strftime("%Y-%m-%d_%H%M")
r = Remote()
try:
    root = r.webroot(cfg)
    dump = f"{r.home}/.at-{stamp}.sql.gz"
    r.run(f"cd {root} && wp db export - 2>/dev/null | gzip > {dump}")
    r.get(dump, BACKUPS / f"{stamp}_before-THEME-2026-SERVICE-PAGES.sql.gz"); r.run(f"rm -f {dump}")
    for title, slug in [("Interior Detailing", "interior-detailing-in-hyderabad"), ("Full Car Detailing", "full-car-detailing-in-hyderabad")]:
        found = r.wp(cfg, f"post list --post_type=page --post_status=any --name={slug} --field=ID").strip()
        pid = found or r.wp(cfg, f"post create --post_type=page --post_status=draft --post_title='{title}' --post_name={slug} --porcelain").strip()
        print(title, pid)
    print(r.wp(cfg, "post list --post_type=page --post_status=any --fields=ID,post_name,post_status --format=csv"))
finally:
    r.ssh.close()
