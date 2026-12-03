"""Upload the autortist-canvas theme to auto-r-tist.com WITHOUT activating it.

One SSH session: refuse if active -> sync files -> php -l -> load the theme in WP-CLI only
(pre_option override inside this CLI process; the site's real theme option is untouched).
Usage: python canvas_install.py
"""
import sys, posixpath, shlex
from pathlib import Path

sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote

SLUG = "autortist-canvas"
THEME = Path(__file__).resolve().parent.parent / SLUG
cfg = {"domain": "auto-r-tist.com"}

r = Remote()
try:
    root = r.webroot(cfg)
    active = r.wp(cfg, "option get stylesheet").strip()
    assert active != SLUG, "theme is active; refusing"
    print("active theme:", active)

    dest = f"{root}/wp-content/themes/{SLUG}"
    r.run(f"mkdir -p {shlex.quote(dest)}")
    local = {p.relative_to(THEME).as_posix() for p in THEME.rglob("*") if p.is_file()}
    remote = set(r.run(f"cd {shlex.quote(dest)} && find . -type f | sed 's#^./##'", check=False).split())
    for rel in sorted(remote - local):  # paths come from inside dest only
        r.run(f"rm -f {shlex.quote(dest + '/' + rel)}")
    for rel in sorted(local):
        r.run(f"mkdir -p {shlex.quote(posixpath.dirname(dest + '/' + rel))}")
        r.put(THEME / rel, f"{dest}/{rel}")
    print("synced", len(local), "files; removed", sorted(remote - local))

    lint = r.run(f"cd {shlex.quote(dest)} && find . -name '*.php' -exec php -l {{}} \\; 2>&1 | grep -v '^No syntax errors'", check=False).strip()
    print("lint:", lint or "clean")

    hooks = (f"WP_CLI::add_wp_hook('pre_option_stylesheet',function(){{return '{SLUG}';}});"
             f"WP_CLI::add_wp_hook('pre_option_template',function(){{return '{SLUG}';}});")
    check = ("echo 'services=',count(ar_services()),' redirects=',count(ar_redirects()),' route_fn=',function_exists('ar_route')?'ok':'missing',PHP_EOL;"
             "echo apply_filters('robots_txt','',true);")
    print(r.run(f"cd {root} && timeout 120 wp --exec={shlex.quote(hooks)} eval {shlex.quote(check)} 2>&1 | grep -v 'SERVER_NAME'", check=False).strip())

    print("themes:\n" + r.wp(cfg, "theme list --fields=name,status,version").strip())
    print("active theme still:", r.wp(cfg, "option get stylesheet").strip())
finally:
    r.ssh.close()
