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
define( 'DB_NAME', 'wp_rey' );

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
define( 'AUTH_KEY',         'A6Vm|GtUyfRhe64DrJRzb i~oKOEb,B4X4]GH15PHUE3g|DK|y;R<bvtoP^ut7~S' );
define( 'SECURE_AUTH_KEY',  'F4BbzF*(wjRBBXNw~(|+{]OO;F;LyaRVTwA=k,a.P1pUtv)(/Rmpr<(BmVToDB41' );
define( 'LOGGED_IN_KEY',    ':1I7M9|P:K xR6le{x&Rj5a+m<.v3heA.83{;{zTB:BCh3Gwqe8afcq!=&rej=:j' );
define( 'NONCE_KEY',        '>0ww1@~B#][4Fqo9tI>[nF!%6E:nh3z@o0nkdsl~}<vFmHNVDY|JuVTm>Gdt|a=r' );
define( 'AUTH_SALT',        '1R<7+do3Y`C%h*,NOtUn!)16.mnn )@boaJfcH>q<mwuuIkJQ3c*c69UQ~vvx3 :' );
define( 'SECURE_AUTH_SALT', 'yWw1D^[k{rmHX3ezjCCePj+ zv66fEjY3EA{qH[y+FZ=6M.xaL3X*$C,u*wLn;&m' );
define( 'LOGGED_IN_SALT',   'e%{uxv{Bi,mk,O~*bOXEb/9L6#_)ddwEB+ZKHruQ/uA!o~{|&92s@Pc,CKhzGRu]' );
define( 'NONCE_SALT',       'ch>$^n-Hn[n|>CnZFNE^0mqk`O77K `pO<OhR$c.1VF9dZ(^SC%pN9IZ~K#%;YW?' );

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
