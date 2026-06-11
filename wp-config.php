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
define( 'DB_NAME', 'db_wp_kopi_arabica' );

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
define( 'AUTH_KEY',         'Dlp0GDBr9UX&+[W&@jFV9((ez#7 ?Khm~D-0|OiflDR1Yg;3bxP{s`m=LE.gQd(S' );
define( 'SECURE_AUTH_KEY',  'WAmWWlh@8+K_oEev?1>ZAMJYxzCxqK(Y5b_i_z*Ct[5./SOZLzZwpUPAk4uyVelW' );
define( 'LOGGED_IN_KEY',    'n9:U< F6p`}V*1V:,V8b*8>Wu0(-W<_o?lo6/0 U[a.W|$u/mlNFKS@fjN&&z:zf' );
define( 'NONCE_KEY',        'k^]L1nNM79:j=LABHT7d[NU^YN1k7<:aA8vvwLlMhCB*ragt]F_4&sA7d$]}L> f' );
define( 'AUTH_SALT',        '|;  KKoAyB>iP1r_9~XA(S0ggv8_sTAd%yTHCUF(fzKFolF<s~]wvL n#8Y=x|Sv' );
define( 'SECURE_AUTH_SALT', '{nB.iSN;zH<;_:4F)E!R+)[U)3]uYq?zO4Zp.*sm%zI7]_;}+0{O@$.I&]8oy,#z' );
define( 'LOGGED_IN_SALT',   's`oU>T3kSN+} ]*=0b(Ip;u0K=6t+XZ-1[{;)]QCJ8k>7Dbv0Xyix/=O!BM9-:#+' );
define( 'NONCE_SALT',       'FAn3eGm}jDC?c+P MK,%(@$/8l6oN=b{lA|g81=NMth`WrhTk){#R.W+[Rqz{Inv' );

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
