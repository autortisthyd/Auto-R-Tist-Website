"""Attach a SAMPLE 'before' photo to each of the 6 sample case studies (draft child pages of Gallery 34).
The befores are the theme photos made dull and dusty on purpose (simulated, not real before shots).
Title starts with "Before" so at_before_image() picks it up. Delete with the samples before go-live.
2026-11-06. DB backup first. Usage: add_gallery_befores.py <folder with before-<photo>.jpg>"""
import sys, time, shlex
from pathlib import Path
sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote
cfg = {"domain": "auto-r-tist.com"}
BACKUPS = Path(__file__).resolve().parents[2] / "Backups"
stamp = time.strftime("%Y-%m-%d_%H%M")
d = Path(sys.argv[1])
PAGES = {  # photo -> sample title (deploy/add_gallery_samples.py)
    "ppf": "Sample: Hyundai Creta, full-body PPF",
    "ceramic": "Sample: Toyota Fortuner, ceramic coating",
    "sunfilm": "Sample: Kia Seltos, sun film all round",
    "graphene": "Sample: MG Hector, graphene coating",
    "detailing": "Sample: Honda City, interior and exterior detailing",
    "alloy": "Sample: Volkswagen Virtus, caliper painting",
}
r = Remote()
try:
    root = r.webroot(cfg)
    dump = f"{r.home}/.at-{stamp}.sql.gz"
    r.run(f"cd {root} && wp db export - 2>/dev/null | gzip > {dump}")
    r.get(dump, BACKUPS / f"{stamp}_before-GALLERY-BEFORES.sql.gz"); r.run(f"rm -f {dump}")
    rows = r.wp(cfg, "post list --post_type=page --post_parent=34 --post_status=any --fields=ID,post_title --format=csv").splitlines()[1:]
    ids = {t.strip('"'): i for i, t in (row.split(",", 1) for row in rows)}
    for photo, title in PAGES.items():
        pid = ids[title]
        tmp = f"{r.home}/before-{photo}.jpg"
        r.put(d / f"before-{photo}.jpg", tmp)
        cap = "Before: " + title.replace("Sample: ", "") + " (sample, simulated)"
        aid = r.wp(cfg, f"media import {shlex.quote(tmp)} --post_id={pid} --title={shlex.quote(cap)} --alt={shlex.quote(cap)} --porcelain").strip()
        r.run(f"rm -f {shlex.quote(tmp)}")
        print("page", pid, "before", aid)
finally:
    r.ssh.close()
