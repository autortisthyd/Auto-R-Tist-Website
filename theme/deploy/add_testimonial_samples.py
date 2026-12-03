"""Attach two SAMPLE videos to the draft Testimonials page 2060 (16:9 + 9:16 reel), so the layout can be
previewed. Clips = the Mixkit placeholder hero loop (free licence). Delete both in Media before publishing.
2026-11-06. DB backup first, one SSH session. Usage: add_testimonial_samples.py <wide.mp4> <reel.mp4>"""
import sys, time, shlex
from pathlib import Path
sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote
cfg = {"domain": "auto-r-tist.com"}
BACKUPS = Path(__file__).resolve().parents[2] / "Backups"
stamp = time.strftime("%Y-%m-%d_%H%M")
clips = [(Path(sys.argv[1]), "Sample video, 16:9 (replace with a customer video)"),
         (Path(sys.argv[2]), "Sample reel, 9:16 (replace with a customer reel)")]
r = Remote()
try:
    root = r.webroot(cfg)
    dump = f"{r.home}/.at-{stamp}.sql.gz"
    r.run(f"cd {root} && wp db export - 2>/dev/null | gzip > {dump}")
    r.get(dump, BACKUPS / f"{stamp}_before-TESTIMONIAL-SAMPLES.sql.gz"); r.run(f"rm -f {dump}")
    for path, cap in clips:
        tmp = f"{r.home}/{path.name}"
        r.put(path, tmp)
        aid = r.wp(cfg, f"media import {shlex.quote(tmp)} --post_id=2060 --title={shlex.quote(cap)} --caption={shlex.quote(cap)} --porcelain").strip()
        r.run(f"rm -f {shlex.quote(tmp)}")
        print("attached", aid, cap)
finally:
    r.ssh.close()
