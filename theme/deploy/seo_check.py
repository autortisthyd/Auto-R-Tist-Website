"""Upload theme, then over one SSH session: render pages + robots/llms through the inactive theme (WP-CLI only)."""
import sys, shlex
from pathlib import Path
sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote
HERE = Path(__file__).resolve().parent
OUT = Path(sys.argv[1]); OUT.mkdir(parents=True, exist_ok=True)
hooks = ("WP_CLI::add_wp_hook('pre_option_stylesheet',function(){return 'autortist';});"
         "WP_CLI::add_wp_hook('pre_option_template',function(){return 'autortist';});")
r = Remote()
try:
    root = r.webroot({"domain": "auto-r-tist.com"})
    php, ep, rout = f"{r.home}/.at-render-test.php", f"{r.home}/.at-seo-endpoints.php", f"{r.home}/.at-render"
    r.put(HERE / "render-test.php", php); r.put(HERE / "seo-endpoints.php", ep)
    for page in ["home", "ppf", "post", "blog", "contact", "interior"]:
        print(r.run(f"cd {root} && timeout 120 wp --exec={shlex.quote(hooks)} eval-file {php} {rout} {page} 2>&1 | grep -v SERVER_NAME", check=False).strip())
    for what in ["robots", "/llms.txt", "/llms-full.txt"]:
        (OUT / (what.strip('/').replace('.', '_') + ".out")).write_text(r.run(f"cd {root} && timeout 60 wp --exec={shlex.quote(hooks)} eval-file {ep} {shlex.quote(what)} 2>&1 | grep -v SERVER_NAME", check=False), encoding="utf-8")
    r.run(f"cd {r.home} && tar czf .at-render.tgz -C {rout} .", check=False)
    r.get(f"{r.home}/.at-render.tgz", OUT / "render.tgz")
    r.run(f"rm -rf {rout} {php} {ep} {r.home}/.at-render.tgz")
finally:
    r.ssh.close()
