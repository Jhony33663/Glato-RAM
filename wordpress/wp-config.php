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
define( 'DB_NAME', 'gelato' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1:3307' );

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
define( 'AUTH_KEY',          '; W2m,EQnxkLLcSi(D[9eXs)NPNQ~GaKpgIRw3Ot9W56~sIXP-[zM:{yJ`9$Tm{q' );
define( 'SECURE_AUTH_KEY',   '7:c@Y(_+a$_x1($v4:hIolLmL}8EqB6[.uY_,g AoQAqkD~a_Hi]M92B*U;:Ht}p' );
define( 'LOGGED_IN_KEY',     ':_hrXO#Yd;&C0C?x)Prm17~j]KEsHev<thEEn)ME~i`gU8B+m+R#]ycE<f@Bfb0N' );
define( 'NONCE_KEY',         'IjEF|ZKK^=3s~R(Hm8xS6He4I9C}bvpHdYIH|m[T2q[B(<lyLfq]teDnreIsT}17' );
define( 'AUTH_SALT',         'ns(:zjb|k9=^r_P[rUzSYS^{TFh(8(2crXK`j:XpFTnag3[(~*4T#l4iuyB.T}cE' );
define( 'SECURE_AUTH_SALT',  'Q;5d,@Bl5W_rys9;4wi>D o9fFHsz;>+/<D3OHD#9)!(+>BJ*IU([Ubi0!u3vA._' );
define( 'LOGGED_IN_SALT',    '&(J$?GV*ix,(AZ@^8<>bI{u$zCq*8IC.cM5>H-%<Q,qsuONJ$dQ!Y}NG04<;M~Vq' );
define( 'NONCE_SALT',        'BxiKM~  -_#3?x[ZWrIKVVg|:9p:KfFLge~aZ6ZTOazU*E]]b^Wl)0.1_jiJ@g2F' );
define( 'WP_CACHE_KEY_SALT', 'O} UqaU>pAdH@lv(wmF$q3;9nD{DqbrTR?Tkt{ue+OfA7P[^,1FAZGnBD&R[zR~=' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
