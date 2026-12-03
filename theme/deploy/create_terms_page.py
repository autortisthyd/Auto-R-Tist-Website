"""Create the Terms and Conditions page as a DRAFT on auto-r-tist.com (nothing public changes).
2026-11-05, user asked for a T&C page. DB backup first, one SSH session."""
import sys, time
from pathlib import Path
sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote
cfg = {"domain": "auto-r-tist.com"}
BACKUPS = Path(__file__).resolve().parents[2] / "Backups"
stamp = time.strftime("%Y-%m-%d_%H%M")
r = Remote()
try:
    root = r.webroot(cfg)
    dump = f"{r.home}/.at-{stamp}.sql.gz"
    r.run(f"cd {root} && wp db export - 2>/dev/null | gzip > {dump}")
    r.get(dump, BACKUPS / f"{stamp}_before-TERMS-PAGE.sql.gz"); r.run(f"rm -f {dump}")
    slug = "terms-and-conditions"
    found = r.wp(cfg, f"post list --post_type=page --post_status=any --name={slug} --field=ID").strip()
    pid = found or r.wp(cfg, f"post create --post_type=page --post_status=draft --post_title='Terms and Conditions' --post_name={slug} --porcelain").strip()
    print("terms page", pid, r.wp(cfg, f"post get {pid} --field=post_status").strip())
finally:
    r.ssh.close()
