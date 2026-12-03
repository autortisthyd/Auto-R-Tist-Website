"""2026-11-07: exact-keyword slugs on the theme's DRAFT service pages, new caliper draft (split from
alloy), sync the INACTIVE theme, render-test. Nothing public changes. One SSH session, DB backup first.
Live pages 784 (PPF) / 786 (ceramic) are renamed only at activation (ACTIVATION.md)."""
import sys, time, shlex, posixpath, re, tarfile
from pathlib import Path
sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote

HERE = Path(__file__).resolve().parent
THEME = HERE.parent / "autortist"
BACKUPS = HERE.parents[1] / "Backups"
OUT = Path(sys.argv[1]) if len(sys.argv) > 1 else HERE / "_render"
cfg = {"domain": "auto-r-tist.com"}
DRAFTS = {  # id: (title, slug)
    1916: ("Sun Film", "best-sun-film-for-car-in-hyderabad"),
    1917: ("Exterior and Interior Car Detailing", "best-exterior-and-interior-car-detailing-in-hyderabad"),
    1923: ("Car Rat Mesh", "car-rat-mesh-in-hyderabad"),
    1924: ("Alloy Wheel Painting", "best-alloy-paint-in-hyderabad"),
    1922: ("Graphene Coating", "best-graphene-coating-in-hyderabad"),  # 2026-11-07, second run
}
CALIPER = ("Brake Caliper Painting", "best-caliper-painting-in-hyderabad")

r = Remote()
try:
    root = r.webroot(cfg)
    wp = lambda a: r.wp(cfg, a).strip()
    stamp = time.strftime("%Y-%m-%d_%H%M")
    dump = f"{r.home}/.at-{stamp}.sql.gz"
    r.run(f"cd {root} && wp db export - 2>/dev/null | gzip > {dump}")
    r.get(dump, BACKUPS / f"{stamp}_before-KEYWORD-SLUGS.sql.gz"); r.run(f"rm -f {dump}")
    print("backup", stamp)

    for pid, (title, slug) in DRAFTS.items():
        status = wp(f"post get {pid} --field=post_status")
        assert status == "draft", (pid, status)  # never rename a published page here
        old = wp(f"post get {pid} --field=post_name")
        wp(f"post update {pid} --post_title={shlex.quote(title)} --post_name={slug}")
        print(pid, old, "->", wp(f"post get {pid} --field=post_name"))
    # --name does not match drafts here (it made a duplicate on 2026-11-07), so look the slug up in the list.
    drafts = wp("post list --post_type=page --post_status=draft --fields=ID,post_name --format=csv").splitlines()
    cid = next((l.split(",")[0] for l in drafts if l.endswith("," + CALIPER[1])), "") or \
        wp(f"post create --post_type=page --post_status=draft --post_title={shlex.quote(CALIPER[0])} --post_name={CALIPER[1]} --porcelain")
    assert wp(f"post get {cid} --field=post_status") == "draft"
    print("caliper", cid, wp(f"post get {cid} --field=post_name"))

    fn = THEME / "functions.php"
    s = fn.read_text(encoding="utf-8")
    s = re.sub(r"'caliper'    => (CALIPER_ID|\d+),", f"'caliper'    => {int(cid)},", s)
    fn.write_text(s, encoding="utf-8", newline="")

    # Sync the inactive theme (as sync_theme.py) and lint.
    dest = root + "/wp-content/themes/autortist"
    assert wp("option get stylesheet") != "autortist"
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

    # Render through the inactive theme (this CLI process only).
    hooks = ("WP_CLI::add_wp_hook('pre_option_stylesheet',function(){return 'autortist';});"
             "WP_CLI::add_wp_hook('pre_option_template',function(){return 'autortist';});")
    rout, php = f"{r.home}/.at-render", f"{r.home}/.at-render-test.php"
    r.put(HERE / "render-test.php", php)
    for page in (sys.argv[2:] or ["home", "services", "ppf", "sunfilm", "detailing", "ratmesh", "alloy", str(cid), "about", "post"]):
        print(r.run(f"cd {root} && timeout 120 wp --exec={shlex.quote(hooks)} eval-file {php} {rout} {page} 2>&1 | grep -v SERVER_NAME", check=False).strip())
    r.run(f"cd {r.home} && tar czf .at-render.tgz -C {rout} .", check=False)
    OUT.mkdir(parents=True, exist_ok=True)
    r.get(f"{r.home}/.at-render.tgz", OUT / "render.tgz")
    r.run(f"rm -rf {rout} {php} {r.home}/.at-render.tgz")
    with tarfile.open(OUT / "render.tgz") as t:
        t.extractall(OUT, filter="data")
    print("active theme:", wp("option get stylesheet"))
finally:
    r.ssh.close()
