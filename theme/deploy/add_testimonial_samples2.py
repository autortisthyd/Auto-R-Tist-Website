"""Attach 4 more SAMPLE videos (2x 16:9, 2x 9:16, 8 s, soft tone audio) to draft Testimonials page 2060.
Cut from the Mixkit placeholder hero loop (free licence). Delete them in Media before publishing.
2026-11-06. DB backup first. Usage: add_testimonial_samples2.py <folder with the 4 mp4s>"""
import sys, time, shlex
from pathlib import Path
sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote
cfg = {"domain": "auto-r-tist.com"}
BACKUPS = Path(__file__).resolve().parents[2] / "Backups"
stamp = time.strftime("%Y-%m-%d_%H%M")
d = Path(sys.argv[1])
clips = [
    ("sample-video-16x9-2.mp4", "Sample: Ravi, Hyundai Creta full-body PPF"),
    ("sample-reel-9x16-2.mp4", "Sample: Priya, Kia Seltos sun film"),
    ("sample-video-16x9-3.mp4", "Sample: Arjun, Toyota Fortuner ceramic coating"),
    ("sample-reel-9x16-3.mp4", "Sample: Sneha, MG Hector graphene coating"),
]
r = Remote()
try:
    root = r.webroot(cfg)
    dump = f"{r.home}/.at-{stamp}.sql.gz"
    r.run(f"cd {root} && wp db export - 2>/dev/null | gzip > {dump}")
    r.get(dump, BACKUPS / f"{stamp}_before-TESTIMONIAL-SAMPLES-2.sql.gz"); r.run(f"rm -f {dump}")
    for name, cap in clips:
        tmp = f"{r.home}/{name}"
        r.put(d / name, tmp)
        aid = r.wp(cfg, f"media import {shlex.quote(tmp)} --post_id=2060 --title={shlex.quote(cap + ' (replace)')} --caption={shlex.quote(cap)} --porcelain").strip()
        r.run(f"rm -f {shlex.quote(tmp)}")
        print("attached", aid, cap)
finally:
    r.ssh.close()
