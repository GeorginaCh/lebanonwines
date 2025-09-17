<?php
define('WP_CACHE', true); // WP-Optimize Cache
// BEGIN iThemes Security - Do not modify or remove this line
// iThemes Security Config Details: 2
define( 'DISALLOW_FILE_EDIT', true ); // Disable File Editor - Security > Settings > WordPress Tweaks > File Editor

define('WP_HOME',    'http://localhost:8080/lebanonwines');
define('WP_SITEURL', 'http://localhost:8080/lebanonwines');
if (defined('FORCE_SSL_ADMIN')) { define('FORCE_SSL_ADMIN', false); }


// END iThemes Security - Do not modify or remove this line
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
define( 'DB_NAME', 'lebanonwines' );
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
define( 'AUTH_KEY',         'K<Y&`WqJwII>`/_cOK`cB,tRGjiZ*f$gHsHqRLHo`c4x4ez=p^SqEU)6+9Lun$|w' );
define( 'SECURE_AUTH_KEY',  '&PPSt_qgH0||$1 ?}-;EN/&}1(3/FIlLt94dWYI$#AvZ(5y+g@xRxQwN[kK-eI)7' );
define( 'LOGGED_IN_KEY',    'W_<hEP$v`v=::,DkL=|1Usm$qz9`G*F B77+?qNVdiL.5T|_TYql ^Y2}AT40So?' );
define( 'NONCE_KEY',        '(|S(JGsr,jC3v{wX+9l/BRcS{ qElW-61arVcQ3&IH:joFEAo!Ayj_{RqDW%=mn]' );
define( 'AUTH_SALT',        'jbHq>{LSUsQ;c+_vH7ip,PGuE>RH*~_$:JzR5&uB6nA8i/:-is8VSHIblVGxv=qc' );
define( 'SECURE_AUTH_SALT', 'Qgo`/M+%8vCK|*#6Z<GmfU/s>Y%m5&)*}{DLDC,C@+|jcL^,{0vVI @ZUwv$}Tkd' );
define( 'LOGGED_IN_SALT',   '|^L6}U!o^X;i/AI4a)oAUD7!yF%,*;L/;;)d)z#XJD_Bg?.1qz@?_;[|kOPhIpwc' );
define( 'NONCE_SALT',       'YIY4s0l(t|)Mz+y{W/,a~$8~`*tM-/Uv-oc~D :x{H~=;4MY_hRlDWC1odk{q+j|' );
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
$table_prefix = 'uvl_';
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