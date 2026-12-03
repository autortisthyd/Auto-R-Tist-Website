"""2026-11-04: service set = owner's 7. Reuse drafts 1916/1917, create 3 new DRAFTS. Nothing public changes. One SSH session, DB backup first."""
import sys, time, shlex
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
    r.get(dump, BACKUPS / f"{stamp}_before-THEME-2026-SERVICES-V2.sql.gz"); r.run(f"rm -f {dump}")
    for pid, title, slug in [(1916, "Sun Film", "sun-film-for-cars-in-hyderabad"), (1917, "Car Detailing", "car-detailing-in-hyderabad")]:
        status = r.wp(cfg, f"post get {pid} --field=post_status").strip()
        assert status == "draft", (pid, status)
        r.wp(cfg, f"post update {pid} --post_title={shlex.quote(title)} --post_name={slug}")
        print(pid, title)
    for title, slug in [("Graphene Coating", "graphene-coating-in-hyderabad"), ("Rat Mesh Installation", "rat-mesh-for-cars-in-hyderabad"), ("Alloy and Caliper Painting", "alloy-caliper-painting-in-hyderabad")]:
        found = r.wp(cfg, f"post list --post_type=page --post_status=any --name={slug} --field=ID").strip()
        pid = found or r.wp(cfg, f"post create --post_type=page --post_status=draft --post_title={shlex.quote(title)} --post_name={slug} --porcelain").strip()
        print(pid, title)
    print(r.wp(cfg, "post list --post_type=page --post_status=draft --fields=ID,post_name,post_status --format=csv"))
finally:
    r.ssh.close()
