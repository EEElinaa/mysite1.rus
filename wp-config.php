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
define( 'DB_NAME', 'fitnesscenter' );

/** Database username */
define( 'DB_USER', 'admin' );

/** Database password */
define( 'DB_PASSWORD', '1234' );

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
define( 'AUTH_KEY',         '[[k2g[f>xEh[yCTld bHV`1w{a45`pJHkjC`fCL;_fg[D!cPR]3| <4(|YHG<9G7' );
define( 'SECURE_AUTH_KEY',  '*g`R$<ovbV|?XQ_*j` D&l}kW(y4ABwZbjls]24~7?l|$I~ym6vX07c J]rm17IM' );
define( 'LOGGED_IN_KEY',    'Ikw6Y<Gey}{.P^haFDqy1~f7*(Uw`l~~PD%F,|592=m@3/+ *>RMM}p-ci!8n8FN' );
define( 'NONCE_KEY',        'bkyLb6D2LfsiD;SBW7v[Muw<(6=tWt}Ntm8#]&zY%=.#9vfbNM8Z4VO#.~RIO-(h' );
define( 'AUTH_SALT',        '.)D42wmCT@=:/%Eu,|GLjYoA<aE@Ot7.DOZjrnFjk`%7baGtkP2,i`LsV*ev{>:f' );
define( 'SECURE_AUTH_SALT', 'K0yKr |U>%27V>tO;quSJFS;53p3)ahV0_PPpQDcOEy4<phwz1Euz=ZU-H&aN8u|' );
define( 'LOGGED_IN_SALT',   'va7>PBnWoEt1b)sULPpw5yZGZoO;h:}>=+G.3E_<Yp0t8Vi4p@;}srIL.UG7GRd[' );
define( 'NONCE_SALT',       'x?CEx1.TJT7a0G aHPyPq~[+(H;JY Hp6],@$ZUA5^smh<Z!)dv2e`[akjk5wfb*' );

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
