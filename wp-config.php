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
define( 'DB_NAME', 'law-website' );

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
define( 'AUTH_KEY',         'Xo&)x*.]7<XY:[@cJ#@A9)0>T`420(RYiU`^/4lJbT )i_lC&qB[<HQqmu8#k+RJ' );
define( 'SECURE_AUTH_KEY',  'F;.#.=Y0Ui5C);+bN?cRbf^{TNH;iV{N=ta S?B:AzS^F`Jv.(H6_(&I+vy o:[/' );
define( 'LOGGED_IN_KEY',    'ino<Zgq?40!LR010#q5ol#a*}H7/T:lPAyXE15:8}xdVdXSW:{C:Gu/phTJ37lN;' );
define( 'NONCE_KEY',        '6 fqxduo3)>(K.^0p7al4s1Q|rV6GCGp4HBd<xDu|t6w4f J>k04[o4j.X_M!-bk' );
define( 'AUTH_SALT',        'cXGVUJ-wKZIIwpMA&Co&)4z]lD?z^-UtULt~~KOq?EWRr#^&FU.^QQ~bg@>aBi%o' );
define( 'SECURE_AUTH_SALT', '~OxSrLX^_3D6en5e9V4KaQKme|B*ODY|$oZ^1f8g)X%+_NRFM& #p8?vVlxp]c-Z' );
define( 'LOGGED_IN_SALT',   'xka3@1c5KnKmwhl2zqzkapviK{ hPEj)<G p9xP;aI)+-e[)7lK|fv..;olo!,[!' );
define( 'NONCE_SALT',       '`{|[.}4*Pwl**e5Q+wMaaF05)6qXY{-Yu(:N/Lu5+LoC)Qcz$fsFVuQdY%*_1z]i' );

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
