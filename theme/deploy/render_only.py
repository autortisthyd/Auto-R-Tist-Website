"""Re-run only stage 1's render test (theme switched for one CLI process only)."""
import sys, shlex
from pathlib import Path
sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote
HERE = Path(__file__).resolve().parent
OUT = Path(sys.argv[1])
cfg = {"domain": "auto-r-tist.com"}
r = Remote()
try:
    root = r.webroot(cfg)
    hooks = ("WP_CLI::add_wp_hook('pre_option_stylesheet',function(){return 'autortist';});"
             "WP_CLI::add_wp_hook('pre_option_template',function(){return 'autortist';});")
    rout, php = f"{r.home}/.at-render", f"{r.home}/.at-render-test.php"
    r.put(HERE / "render-test.php", php)
    r.put(HERE.parent / "autortist" / "style.css", f"{root}/wp-content/themes/autortist/style.css")
    r.put(HERE.parent / "autortist" / "functions.php", f"{root}/wp-content/themes/autortist/functions.php")
    # logo: reuse the one the site already has (theme mods are stored per theme)
    logo = r.wp(cfg, "eval \"echo (int) get_option('theme_mods_hello-elementor')['custom_logo'];\"").strip()
    if logo and logo != "0":
        r.wp(cfg, f"eval \"\$m = get_option('theme_mods_autortist') ?: array(); \$m['custom_logo'] = {int(logo)}; update_option('theme_mods_autortist', \$m);\"")
    print("logo", logo)
    for page in sys.argv[2:] or ["home", "services", "ppf", "ceramic", "gallery", "about", "contact", "post"]:
        print(r.run(f"cd {root} && timeout 120 wp --exec={shlex.quote(hooks)} eval-file {php} {rout} {page} 2>&1 | grep -v SERVER_NAME", check=False).strip())
    r.run(f"cd {r.home} && tar czf .at-render.tgz -C {rout} .", check=False)
    OUT.mkdir(parents=True, exist_ok=True)
    r.get(f"{r.home}/.at-render.tgz", OUT / "render.tgz")
    r.run(f"rm -rf {rout} {php} {r.home}/.at-render.tgz")
    print("active theme:", r.wp(cfg, "option get stylesheet").strip())
finally:
    r.ssh.close()
