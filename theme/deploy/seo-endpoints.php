<?php
// CLI check: robots.txt (arg "robots") or an llms path (arg "/llms.txt"), through the inactive theme.
$what = $args[0] ?? 'robots';
if ( 'robots' === $what ) { echo apply_filters( 'robots_txt', '', true ); return; }
$_SERVER['REQUEST_URI'] = $what;
do_action( 'parse_request', $GLOBALS['wp'] ); // the handler prints and exits
