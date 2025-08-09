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
define( 'DB_NAME', 'creativestore' );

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
define( 'AUTH_KEY',         'q0~WC[hPrFn}<xV5TJMhxY-ik!|nF-NqQAWZKbeh*}^i_},{F2wDn4EzsB:x%_yF' );
define( 'SECURE_AUTH_KEY',  'A!tR!.c!,{t[{2HLAN>z_Sh9F=ZAiW>,fdBV*;O<N$vX*/FZ-FVS=*r*=>KO*8j4' );
define( 'LOGGED_IN_KEY',    '}mwhT,tsdI`&Y6tFK7[.(e1m?>(bKe+Y{Tk&`qPj(gwu(=>,~tbdAxLds%2Uq0n+' );
define( 'NONCE_KEY',        'c4Qp=<G1B*2y}g8`EA|L@ssIQF8W.WI%>y-|~52-m>alu20(3[Ja]&{}+qu@o=-y' );
define( 'AUTH_SALT',        't~ A1Bq q>vCm)-~VnI}cHLu)<z/+?,{W>{zJEY=?LFsvl_jMa-o}D?$=ASSL4n(' );
define( 'SECURE_AUTH_SALT', ' CGsNH*$!~yt5oK:fZ@q}A;q~8~)=;JLV1jJk@,6P3:*0j2:D}QUFDXFI:3;;]m?' );
define( 'LOGGED_IN_SALT',   'k{,(O+,KJ|T8JdC0gbU<L|acxjD/?le^]A.;33 D:{J`JQhI,+LNnhZn=,qymBRu' );
define( 'NONCE_SALT',       '1j_;tkEVsz2J`e?A_4$3VAn|7K4_DKj&xLDu]_UBME_46NhO^W!XZ,J}2[xqN-Bg' );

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
