<?php
/**
 * WordPress base configuration
 * Minimal + safe: no custom cookie paths/domains.
 * Site served at /blog, core files live in /public/blog_wp.
 */

/** Database settings */
define( 'DB_NAME',     'admin_wp_blog' );
define( 'DB_USER',     'admin_wp' );
define( 'DB_PASSWORD', 'Wp@2025!Blog' );
define( 'DB_HOST',     'localhost' );
define( 'DB_CHARSET',  'utf8' );
define( 'DB_COLLATE',  '' );

/** Keys and salts */
define('AUTH_KEY',         'Y||@;yQf3R9p%FnLy>r@Wk1Eee7M#R,Vt?={[SFEj[:}o4_*q`AKd-C5tn~Z<If$');
define('SECURE_AUTH_KEY',  '+z-UmC#J1!8)E&nu9aXy|)E`|nrlcX_zP.N#qJAS@,l_8Mor-I-._G2NN]bI z{4');
define('LOGGED_IN_KEY',    '6>dX:01gcLH+Zp9bQ2/}^+=(elr^f>2&%~yyZ*D+xSTiC`D8]|1WbfE~:g_,SjZs');
define('NONCE_KEY',        'WCS6*|0D H7yH=>DL49fB!`Z8!d$l]@>;cc5(bm;iLJx<}4,]H7n w1LI6W)x_:C');
define('AUTH_SALT',        '-+m>YHU`9#w|.&Q e+{g0`cJ_S2++#ni$vzdr(]a,6BQ,lYd,kCJ;Z|)<h^#xC+R');
define('SECURE_AUTH_SALT', '~!5Bv8i^>w+.dRXV<-.4$3=2A&uhPA<@T3&BUp[%~|R!Xy.EPRXw&bP#e[Glg(TX');
define('LOGGED_IN_SALT',   'buez%Z80@C_~AwkK>wMostJ,UZ8QR?u]H]N$myDa!M@KHBcW*h$9}Jbd~v%xG^vR');
define('NONCE_SALT',       'e)GFQ;z2,ddnvC+UF#`*(8h:z+3>|0FPr?c!Z]W$l+=:8ujPyM C+a*2W&<G4a|g');

/** Table prefix */
$table_prefix = 'wp_';

/**
 * URL / Path model:
 * - Public site URL:
 * - Core files stay in /public/blog_wp (siteurl)
 */
define('WP_HOME',    'https://marketplace.miningwatchdog.com/blog');
define('WP_SITEURL', 'https://marketplace.miningwatchdog.com/public/blog_wp');
$_SERVER['HTTPS'] = 'on'; // keep this line





/** Always use HTTPS in admin; respect proxy/CDN */
define('FORCE_SSL_ADMIN', true);
if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

/** Debug: log to file, show nothing to users */
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
@ini_set('display_errors', 0);
@ini_set('log_errors', 1);
@ini_set('error_log', __DIR__ . '/wp-content/debug.log');

// --- Fix HTTPS detection behind proxy/load balancer ---
if (
    (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
    (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on') ||
    (!empty($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
) {
    $_SERVER['HTTPS'] = 'on';
}
define('FORCE_SSL_ADMIN', true);

$_SERVER['HTTPS'] = 'on';

/* That's all, stop editing! Happy publishing. */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
require_once ABSPATH . 'wp-settings.php';

