<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'B6]m>?/GpW@[0D9n`Cz+^V~O}X[NK(r74y>8pK/1I_2.s%A]jt9`jGK+ioVg/IF{' );
define( 'SECURE_AUTH_KEY',   'Wt$KQ?@%G!`_sLNFm;MP=hD?l.d]#6_ZJrHS&?-t2(f++/iScI8a6BSO2%`?;og0' );
define( 'LOGGED_IN_KEY',     '#)%nMsm5]{W3$diN&2ns6<4i{h@%Mx`+jf]+3$M]%SCzjh_;}gQM.qUwtJ3>rC->' );
define( 'NONCE_KEY',         'Z|r]u;jCAD@w$[w26TEYpcp>;@( P527h-z#m5}D}$Jwf@nFoc#hUFB;+dQO)!GQ' );
define( 'AUTH_SALT',         'I:l6O; rNXswsOC>+=@z}%(~t$Eoa>~e`1E0eHlA$OO0PhxMl_*zsdqQ.teU!I<k' );
define( 'SECURE_AUTH_SALT',  '<}JFBt^wKAhPDIw[?=/7QotekB#YPU6b`2{QN p^D97m8ftSZHp((vFZwg8s)__L' );
define( 'LOGGED_IN_SALT',    '?_~s?cHL;5_NH<&WPG=0_c!/y<>bv39TB<XFTxY~KXSj,y|4RM1S7+Ld9f?P!;~9' );
define( 'NONCE_SALT',        ' 6rp6|}`}!VT:r7R7#hg;!Q:#/sE|r5<(d*7k=SygV~wV{R^}9M&ww-Ru5MHJ9%3' );
define( 'WP_CACHE_KEY_SALT', '{U4|S*<SZ=HH&/Ajf&/Uy]SbU^$i$6=T[fApnlAG5n&#v#Zn+x7~P.=QfSo6]yqO' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
