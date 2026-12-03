"""Upload the (inactive) theme folder to auto-r-tist.com and PHP-lint it. Nothing public changes.

Uploads every file, deletes remote files that no longer exist locally. One SSH session.
"""
import sys, posixpath, shlex
from pathlib import Path
sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote

THEME = Path(__file__).resolve().parent.parent / "autortist"
r = Remote()
try:
    dest = r.webroot({"domain": "auto-r-tist.com"}) + "/wp-content/themes/autortist"
    local = {p.relative_to(THEME).as_posix() for p in THEME.rglob("*") if p.is_file()}
    remote = set(r.run(f"cd {dest} && find . -type f | sed 's#^./##'").split())
    for rel in sorted(remote - local):
        r.run(f"rm -f {shlex.quote(dest + '/' + rel)}")
    for rel in sorted(local):
        r.run(f"mkdir -p {shlex.quote(posixpath.dirname(dest + '/' + rel))}")
        r.put(THEME / rel, f"{dest}/{rel}")
    print("synced", len(local), "files; removed", sorted(remote - local))
    lint = r.run(f"cd {dest} && find . -name '*.php' -exec php -l {{}} \\; 2>&1 | grep -v '^No syntax errors'", check=False).strip()
    print("lint:", lint or "clean")
    print("active theme:", r.wp({"domain": "auto-r-tist.com"}, "option get stylesheet").strip())
finally:
    r.ssh.close()
