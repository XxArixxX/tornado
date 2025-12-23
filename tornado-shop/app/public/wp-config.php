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
//define('WPLANG', 'ru_RU');
/** Database username */
define( 'DB_USER', 'root' );
define('WP_HOME', 'http://tornado-shop.local/');
define('WP_SITEURL', 'http://tornado-shop.local/');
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
define( 'AUTH_KEY',          '8QW$,c4e~Fb%K9a#QbD48RilY`#$GNKQ]FC&DsL7:c$!w}a9cNH:EqO[`u`Y)a@x' );
define( 'SECURE_AUTH_KEY',   'Ri>f~#Z*U!JwR]Sbtl08T5MwPv<.D$cS%+k=}^gy(g^W,YBR[Av,e2n7DDFaSf_}' );
define( 'LOGGED_IN_KEY',     ' S+;,lv@Y5z D`0u66CVNE*2w%Rf$A]2;~)HQUTH~N4d_<K.L$:(1w +{>PtQu48' );
define( 'NONCE_KEY',         '3V!xNy|@8.w-)O5vN`Labl+5U` k@-+y8J+|W&W~b+Bu8;SBXyOK%$LR<v 3DEG9' );
define( 'AUTH_SALT',         '[1;*(VXOHZEb-/I_?y~MtWG{v_O^1RB?|k~<p:EgXmou3~-CZ1a@AMv!FR>*6N=D' );
define( 'SECURE_AUTH_SALT',  '&<^C&W5w/$JRxBO=3jYIn,.~;,Btbi$H~F)_mIkW3Ofe9/A[FtPf[?~LD<*~ESC3' );
define( 'LOGGED_IN_SALT',    ',^S^),g*s-k;W2n/wJdPb>JidcAD_Dhkfx6;5OyLFhZ>yIMW5TE~tD|v:rBR:;rO' );
define( 'NONCE_SALT',        ']dG}%(?BXttuN@J+#L>xC&b/BS$w,/7g-Ar[oY]3IblPA@}s]VMEvb(wE6KWj&?B' );
define( 'WP_CACHE_KEY_SALT', 'xVX oEQq]3$qc/Dr@5O#m4j^=$(e6F@_ej3b&R_dm<*Oa)8gki}?T-`E#>G&SDA{' );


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
