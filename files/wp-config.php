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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wordpress' );

/** Database password */
define( 'DB_PASSWORD', 'wordpress' );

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
define( 'AUTH_KEY',         'WNxnj/)erG5gY$tSd)OlFCuPb^U)DlZx`F1&?dm$gt7Y6R?D fcDX6GrKqc;~0Ws' );
define( 'SECURE_AUTH_KEY',  'V<X,T|c)c<_DNFMBQ&rvwykT1?K:NttfywR,7@BmXpy&)S5M?[4b8OwI|trl(>|C' );
define( 'LOGGED_IN_KEY',    '2-aY4q7^]WOI.|uxN+ZeUc4}lG[[^maWcr( ?A$L3dC@l<-K{*X`elPpK(({aL6.' );
define( 'NONCE_KEY',        '2K=IMoB+kG9YlL9-ySdGlu{U~6t~~XZqlRn)c]6laCcH.e^;#Hn[FgrZq:5c6/`t' );
define( 'AUTH_SALT',        'kOHP#dsgyYkJTEMb-H*2(ADtAm|UE7Z171i>VVW8!q1J{Wjx<olkuvs3< KNGTC_' );
define( 'SECURE_AUTH_SALT', 'w=cN;Iglwcv>fkF_;?~yQE#`Z* #~KY)Y_=H/j-8!_*i-zdrsRn`buEd!NUI!~(A' );
define( 'LOGGED_IN_SALT',   'iDC.)L!1bNghD_hq;lPr:U$Y5f]UXh)muWU3kZbe:&*2)y5)Fy(`DYq2gs*@rUEy' );
define( 'NONCE_SALT',       '~`6XyTv+O+VxgsuBaAifSk%&K%|%F+<>t2C+gQo<DMF~z]D$fI@gM,|c{U[ g6e9' );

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