<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u733509243_y1DMR' );

/** Database username */
define( 'DB_USER', 'u733509243_9DeSS' );

/** Database password */
define( 'DB_PASSWORD', 'z4Z9mHw3JX' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'x~Y=lDw^}fV2^z:}Wk=G2E^m4*+&zh1wh0s1+04$uafF1 5`,J!|?CXh@o8ka}|0' );
define( 'SECURE_AUTH_KEY',   'O*NDquckVsnp:uV6o_7ihvLCD%WhGZp?`Yy,M? hM%6:{T`xzh,7&1fue-((/!b+' );
define( 'LOGGED_IN_KEY',     'mG=)o*qkh4(autrsLEOlE3xPx`^np)PU`$kbiy8}l_Fy!?)$4);TA^64rGfULsTu' );
define( 'NONCE_KEY',         'ZR5Hn`4I:*Vgj?B3l!pQGDw9d3 o-8yV0lju5;RE7x;3[_DsW]38QJtOHnBES:5K' );
define( 'AUTH_SALT',         'T_:OMkJwwF#*dKrJri+Y_KE#GQO<hWy^K[s}xn_={}+9}6`-94N?rMH?z0=hTe`^' );
define( 'SECURE_AUTH_SALT',  '}#r?hH&oi]RjM`l[~%;&wjb3UVQb^>!Po(s%(:/RR8?Y))*M?=0,bIkE;;Ymu-uk' );
define( 'LOGGED_IN_SALT',    '*;R(33FSA+xVdl:<:FgC)_^BgBj/K6MH-`z5Rq-H~%Y+Y4wj}}?eH#}UR;?uHC%V' );
define( 'NONCE_SALT',        '0M=[nxifehh;T+4DWdPm@cik7t=jV=z%no^7# zcG#Kv6=<EPhG<]4l-^?GkQVX7' );
define( 'WP_CACHE_KEY_SALT', '< /VCE}Vw~`>5B0Y4Lw|SMI%,]M$ZKriTT,#VN%-,7ce }!J]gU6#Y3lO5*q]~0<' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'db7fd9b9b0b41f83fb5f8e2f3ff1ca15' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
