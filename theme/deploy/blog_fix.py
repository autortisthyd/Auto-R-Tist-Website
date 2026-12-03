"""Run blog-fix.php on auto-r-tist.com after a DB backup, purge LiteSpeed, check the redirects. 2026-11-06.
Undo: restore Backups/*_before-BLOG-FIX.sql.gz."""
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
    r.get(dump, BACKUPS / f"{stamp}_before-BLOG-FIX.sql.gz"); r.run(f"rm -f {dump}")
    print(r.wp_php(cfg, Path(__file__).parent / "blog-fix.php"))
    print(r.wp(cfg, "litespeed-purge all", check=False))
finally:
    r.ssh.close()
