"""Stage 1: install the Auto-R-tist theme on auto-r-tist.com WITHOUT activating it.

One SSH connection (Hostinger blocks IPs that open many). Steps:
  1. DB backup to Autortist/Backups
  2. upload theme -> wp-content/themes/autortist (inactive)
  3. php -l every theme file
  4. copy the live enquiry form into an Elementor template (deploy/form-template.php)
  5. render every page through the theme in a CLI-only override, download HTML
Nothing visitors see changes: the active theme stays hello-elementor.
"""
import sys, time, posixpath, shlex
from pathlib import Path

sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote

HERE = Path(__file__).resolve().parent
THEME = HERE.parent / "autortist"
BACKUPS = HERE.parents[1] / "Backups"
OUT = Path(sys.argv[1]) if len(sys.argv) > 1 else HERE / "render"
cfg = {"domain": "auto-r-tist.com"}
stamp = time.strftime("%Y-%m-%d_%H%M")

r = Remote()
try:
    root = r.webroot(cfg)
    assert "hello-elementor" in r.wp(cfg, "option get stylesheet")

    dump = f"{r.home}/.at-{stamp}.sql.gz"
    r.run(f"cd {root} && wp db export - 2>/dev/null | gzip > {dump}")
    r.get(dump, BACKUPS / f"{stamp}_before-THEME-2026-INSTALL.sql.gz")
    r.run(f"rm -f {dump}")
    print("backup ok")

    dest = f"{root}/wp-content/themes/autortist"
    for p in sorted(THEME.rglob("*")):
        rel = p.relative_to(THEME).as_posix()
        target = posixpath.join(dest, rel)
        if p.is_dir():
            r.run(f"mkdir -p {shlex.quote(target)}")
        else:
            r.run(f"mkdir -p {shlex.quote(posixpath.dirname(target))}")
            r.put(p, target)
    print("upload ok")

    lint = r.run(f"cd {dest} && find . -name '*.php' -exec php -l {{}} \\; 2>&1 | grep -v '^No syntax errors'", check=False)
    print("lint:", lint.strip() or "clean")
    if "error" in lint.lower():
        raise SystemExit("PHP lint failed; theme left inactive")

    print(r.wp_php(cfg, HERE / "form-template.php"))

    hooks = ("WP_CLI::add_wp_hook('pre_option_stylesheet',function(){return 'autortist';});"
             "WP_CLI::add_wp_hook('pre_option_template',function(){return 'autortist';});")
    rout = f"{r.home}/.at-render"
    remote_php = f"{r.home}/.at-render-test.php"
    r.put(HERE / "render-test.php", remote_php)
    print(r.run(f"cd {root} && wp --exec={shlex.quote(hooks)} eval-file {remote_php} {rout} 2>&1", check=False))
    OUT.mkdir(parents=True, exist_ok=True)
    for f in r.sftp.listdir(rout):
        r.get(f"{rout}/{f}", OUT / f)
    r.run(f"rm -rf {rout} {remote_php}")
    print("active theme still:", r.wp(cfg, "option get stylesheet").strip())
finally:
    r.ssh.close()
