<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'ccr' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'I=lg^0D.T&V9OiC@*XR.cadS{hcdBY+Ry#|DSxUui|ZTk1!|.jTEr+H1:4s8tkTw' );
define( 'SECURE_AUTH_KEY',  'FT_XwR4TvAqLP-<%74!o3?NC8.;/p}[X*!Os&_/KGr~ ZC`te?Fn<5W;}XBeYAV0' );
define( 'LOGGED_IN_KEY',    'g4vwCj`!lbZ2E>eG[_)ry)mP(W}n1~Ac|AI%LLlsofL}=bB/<<rC3BqaLY qGvPx' );
define( 'NONCE_KEY',        'QK#ig<~tzxXg%C]GbVHWXvAjvdamfx,Hl?;i*hys)Hs$-@za-.UX;e&4$8fl|[Dv' );
define( 'AUTH_SALT',        'zoLh^2WNUxGH/!!]&,lIxK],Z,C$}ICpVIb1cnDfu]~j87oSn@~q4S0k4Tev6.]?' );
define( 'SECURE_AUTH_SALT', 'xc=Cl/AC=[{Xf{,_,$[W]>F){NLtGQuna&_gY38scUp%?5+ql$sWzi{nno=Omebj' );
define( 'LOGGED_IN_SALT',   '?n%Df|~H K813EA5{Q20Cz^#DHhRE:pk:VK~O< bZCIN)jf>;Y}/dg(Te8]@:xvh' );
define( 'NONCE_SALT',       '/W17dlNS$N?fO33oX:kf3HcSaCPalE<DIM :q3g/b%UnYRl _NbgGdL%jxB6-=|>' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
