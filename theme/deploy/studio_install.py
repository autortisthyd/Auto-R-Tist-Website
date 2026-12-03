"""Install the autortist-studio theme on auto-r-tist.com WITHOUT activating it, then render-test it.

One SSH connection (Hostinger blocks IPs that open many):
  1. check the active theme is still hello-elementor
  2. sync theme/autortist-studio -> wp-content/themes/autortist-studio (inactive)
  3. php -l every file
  4. render pages through the theme in a CLI-only override (+ rolled-back fixtures), download HTML
Usage: python studio_install.py <out_dir> [nofixtures]
"""
import sys, posixpath, shlex
from pathlib import Path

sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote

HERE = Path(__file__).resolve().parent
THEME = HERE.parent / "autortist-studio"
OUT = Path(sys.argv[1])
fixtures = "nofixtures" not in sys.argv
cfg = {"domain": "auto-r-tist.com"}

r = Remote()
try:
    root = r.webroot(cfg)
    active = r.wp(cfg, "option get stylesheet").strip()
    assert active != "autortist-studio", "theme is active; refusing"
    print("active theme:", active)

    dest = f"{root}/wp-content/themes/autortist-studio"
    r.run(f"mkdir -p {shlex.quote(dest)}")
    local = {p.relative_to(THEME).as_posix() for p in THEME.rglob("*") if p.is_file()}
    remote = set(r.run(f"cd {shlex.quote(dest)} && find . -type f | sed 's#^./##'", check=False).split())
    for rel in sorted(remote - local):  # files deleted locally; paths come from inside dest only
        r.run(f"rm -f {shlex.quote(dest + '/' + rel)}")
    for rel in sorted(local):
        r.run(f"mkdir -p {shlex.quote(posixpath.dirname(dest + '/' + rel))}")
        r.put(THEME / rel, f"{dest}/{rel}")
    print("synced", len(local), "files; removed", sorted(remote - local))

    lint = r.run(f"cd {shlex.quote(dest)} && find . -name '*.php' -exec php -l {{}} \\; 2>&1 | grep -v '^No syntax errors'", check=False).strip()
    print("lint:", lint or "clean")
    if "error" in lint.lower():
        raise SystemExit("PHP lint failed")

    hooks = ("WP_CLI::add_wp_hook('pre_option_stylesheet',function(){return 'autortist-studio';});"
             "WP_CLI::add_wp_hook('pre_option_template',function(){return 'autortist-studio';});")
    rout, php = f"{r.home}/.ats-render", f"{r.home}/.ats-render.php"
    r.put(HERE / "render-studio.php", php)
    extra = " fixtures" if fixtures else ""
    pages = ["home", "services", "ppf", "detailing", "gallery", "gallery-ppf", "testimonials", "about", "contact", "terms", "blog", "post", "project"]
    for page in pages:  # one WP process per page: get_header() is require_once
        print(r.run(f"cd {root} && timeout 120 wp --exec={shlex.quote(hooks)} eval-file {php} {rout} {page}{extra} 2>&1 | grep -v 'SERVER_NAME\|Purged'", check=False).strip())
    r.run(f"cd {r.home} && tar czf .ats-render.tgz -C {rout} .", check=False)
    OUT.mkdir(parents=True, exist_ok=True)
    r.get(f"{r.home}/.ats-render.tgz", OUT / "render.tgz")
    r.run(f"rm -rf {shlex.quote(rout)} {shlex.quote(php)} {shlex.quote(r.home + '/.ats-render.tgz')}")
    print("active theme still:", r.wp(cfg, "option get stylesheet").strip())
finally:
    r.ssh.close()
