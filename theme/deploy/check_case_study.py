"""Render-check templates/project.php: make a throwaway DRAFT child page of Gallery (34), render it through
the inactive theme, then delete it again. Nothing public changes. Usage: check_case_study.py <out_dir>"""
import sys, shlex, subprocess
from pathlib import Path
sys.path.insert(0, r"D:/Coding/SEO-Projects/.claude/skills/seo-autopilot/scripts")
from common import Remote
cfg = {"domain": "auto-r-tist.com"}
r = Remote()
body = ('<!-- wp:paragraph --><p>Sample story: full-body PPF on a white Creta, two days in the studio.</p><!-- /wp:paragraph -->'
        '<!-- wp:image --><figure class="wp-block-image"><a href="https://auto-r-tist.com/x.webp"><img src="https://auto-r-tist.com/x.webp" alt="Bonnet after PPF"/></a></figure><!-- /wp:image -->')
try:
    print("existing children of 34:", r.wp(cfg, "post list --post_type=page --post_parent=34 --post_status=any --fields=ID,post_title,post_status --format=csv").strip())
    pid = r.wp(cfg, "post create --post_type=page --post_status=draft --post_parent=34 --post_title='Sample case study (temp)' "
                    f"--post_excerpt='Hyundai Creta, full-body PPF' --post_content={shlex.quote(body)} --porcelain").strip()
    print("temp page", pid)
finally:
    r.ssh.close()
try:
    subprocess.run([sys.executable, str(Path(__file__).with_name("render_only.py")), sys.argv[1], pid], check=False)
finally:
    r = Remote()
    try:
        print(r.wp(cfg, f"post delete {pid} --force").strip())
    finally:
        r.ssh.close()
