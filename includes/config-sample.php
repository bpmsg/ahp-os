<?php
/*  Configuration file for AHP-OS Application
 *
 *  Copyright (C) 2022  <Klaus D. Goepel>
 * 
 *  $Rev: 219 $
 *  $LastChangedDate: 2024-06-28 12:41:05 +0800 (Fr, 28 Jun 2024) $
 * 
 *  This program is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation, either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with this program. If not, see <https://www.gnu.org/licenses/>.
 *
 *  --------------------------------------------------------------------
 *
 *  The whole program package program should be installed in a folder
 *  one level below your web root folder.
 *
 *  TODO: The package is initialized with one admin user "admin",
 *  pw "admin". After installation please login and change this user
 *  name and password.
 */


/*
 ***********************************************************************
 *  REQUIRED: AHP-OS does not start until both values are filled in.
 *
 *  SITE_ORIGIN: fixed address of your site, without a path and without
 *  a slash at the end, for example 'https://www.example.com'. All links
 *  in emails use it. Never take it from the request (HTTP_HOST): a
 *  forged host name could send password reset codes to another site.
 *
 *  COOKIE_SECRET_KEY: your own random value, for example the output of
 *  php -r "echo bin2hex(random_bytes(32));"
 *  Keep it secret. After a change, users with a "remember me" cookie
 *  have to log in again.
 ***********************************************************************
 */
    define('SITE_ORIGIN', '');
    define('COOKIE_SECRET_KEY', '');

/*  
 ***********************************************************************
 *  When updating the productive system:
 *  you can still do testing with your local IP 'MY_IP'
 ***********************************************************************
 */
    define('UPDATE', false);            // --- maintenance
    define('MY_IP', "192.168.1.112");   // --- your IP
    define('DEBUG', false);             // --- Debug on/off

    // --- Display a system message
    // define( 'SYS_MSG', "Please logout, system maintenance in 30 min!");

    // --- ini_set('error_reporting', E_ERROR | E_WARNING);
    ini_set('error_reporting', E_ALL & ~E_NOTICE);
    ini_set('display_errors', 0); // --- Set to 1 for debugging only!
    ini_set('log_errors', 1);
    // execution time extended from default 30 to 60 sec
    ini_set('max_execution_time', 60);

/*
 ***********************************************************************
 *  Mail settings 
 ***********************************************************************
 */

    define('EMAIL_USE_SMTP', true);
    define('EMAIL_SMTP_HOST', "ssl://mail.example.com");
    define('EMAIL_SMTP_AUTH', true);
    define('EMAIL_SMTP_USERNAME', "webmaster@example.com");
    define('EMAIL_SMTP_PASSWORD', "myownpassword");
    define('EMAIL_SMTP_PORT', 465);
    define('EMAIL_SMTP_ENCRYPTION', "ssl");

/*
 ***********************************************************************
 *  Database settings: "sqlite" or "mysql"
 *  NOTE: When using sqlite, ensure directory and file is 
 *  writeable!
 ***********************************************************************
 */
    define('DB_TYPE', "sqlite");
    define('DBNAME', "ahp_os");

    define('DBUSER', "ahp-os"); // --- for mysql
    define('DBPASS', "ahp-os-mariaDB-password");

    if (DB_TYPE == "mysql") {
        /* provide access to your mariadb database */
        define('DBHOST', "localhost:3306");
        $dbName = DBNAME;
    } else {
        $dbName = DBNAME . '.db';
    }


/*
 ***********************************************************************
 *  Optional Comment link from your blog and/or contact link
 *  Comment out if you don't want to provide
 ***********************************************************************
 */
    // define('CMTLNK', "//example.com/feedback/");     // --- Comments
    // define('CNTLNK', "//example.com/contact-form/"); // --- Contact

/*
 ***********************************************************************
 *  Optional Self registration and registration email.
 *  For intranet you can set CAPTCHA and REGISTRATION_EMAIL 
 *  to false.
 ***********************************************************************
 */
    define('SELFREG', true);  //  Whether user can self register
    define('CAPTCHA', false); //  set false for intranet, true for web
    define('CPTTXT',  true);  //  when true, text instead of img captcha
    define('REGISTRATION_EMAIL', false);


/*
 ***********************************************************************
 *  Optional Spam honeypot - set to '' if not used. Please 
 *  see https://www.projecthoneypot.org/ for more details
 ***********************************************************************
 */
    define('HONEYPOT', '');
    define('HPAPIKEY', '');

/*
 ***********************************************************************
 *  Optional enable additional functions for user donations
 ***********************************************************************
 */
    define('DONATIONS', false);


// ---------------------------------------------------------------------
// --- NO NEED TO EDIT ANYTHING BELOW, IF NOT ABSOLUTELY NECESSARY   ---
// ---------------------------------------------------------------------

    // --- DIRECTORIES (PATH)
    define('ABS_PATH', $_SERVER['DOCUMENT_ROOT']);
    define(
        'BASE',
        substr(
            $_SERVER['SCRIPT_NAME'],
            0,
            1+strpos($_SERVER['SCRIPT_NAME'], '/', 1)
        )
    );

    // --- error log for php in BASE directory
    ini_set('error_log', ABS_PATH . BASE . 'error_log');


    // --- DOMAIN
    if (isset($_SERVER['HTTP_HOST'])) {
        define('MY_DOMAIN', $_SERVER['HTTP_HOST']);
    } else {
        define('MY_DOMAIN', $_SERVER['SERVER_NAME']);
    }
    
    // --- Protocol http or https
    define('PROT', (!empty($_SERVER['HTTPS']) ? "https://" : "http://"));

    define('DB_PATH', ABS_PATH . BASE . "db/");

    // --- COOKIES
    define('COOKIE_RUNTIME', 1209600); // 1209600 seconds = 2 weeks
    define('COOKIE_DOMAIN', "." . MY_DOMAIN); // like '.mydomain.com'

    // --- Stop if the required settings at the top are missing
    if (!preg_match('~^https?://[a-z0-9.-]+(:[0-9]+)?$~i', SITE_ORIGIN)
        || strlen(COOKIE_SECRET_KEY) < 32) {
        http_response_code(503);
        exit("AHP-OS is not configured yet: please set SITE_ORIGIN and "
            . "COOKIE_SECRET_KEY (32 characters or more) in includes/config.php.");
    }
    define('MAIL_FROM', "webmaster@" . parse_url(SITE_ORIGIN, PHP_URL_HOST));

    define('APP', "AHP-OS");          // Application name
    define('AUTHOR', "Klaus D. Goepel"); // Program Author
    define('ORG', "BPMSG");           // Company


    // --- PROGRAM LIMITS - TXTMAX, NODE_CNT, LEAF_MAX, LEVEL_MAX 
    //     are defined in AhpHier.php
    define('WLMAX', 60);      // word length of nodes and leafs in ahp, maximum is 64 
    define('ROUND', 6);       // rounding of results when exporting as csv
    define('CRITMAX', 20);    // max number of criteria
    define('ALTAHP', 16);     // max number of alternatives
    define('SESSIONLMT', 50); // max number of sessions
    define('NVAR', 1000);     // Variations per node for Monte-Carlo Simulation

    // --- STATISTICS
    define('REGDAYS', 1);     // number of registrations the last REGDAYS days
    define('LHRS', 24);       // users of last LHRS hours

    // --- Configuration for: password reset email data
    define(
        'EMAIL_PASSWORDRESET_URL',
        SITE_ORIGIN . BASE . "includes/login/do/do-reset-pw.php"
    );
    define('EMAIL_PASSWORDRESET_FROM', MAIL_FROM);
    define('EMAIL_PASSWORDRESET_FROM_NAME', APP);
    define('EMAIL_PASSWORDRESET_SUBJECT', "Reset your " . APP . " password");
    define('EMAIL_PASSWORDRESET_CONTENT', "We received a request to reset the password of your " . APP . " account.\n\nTo choose a new password, open this link within the next hour:\n");
    define('EMAIL_PASSWORDRESET_INFO', "\n\nIf you did not ask for this, you can ignore this email. Your password stays the same.\n\n" . APP . "\n" . SITE_ORIGIN . BASE);

    // --- Configuration for verification email data
    define(
        'EMAIL_VERIFICATION_URL',
        SITE_ORIGIN . BASE . "includes/login/do/do-register.php"
    );
    define('EMAIL_VERIFICATION_FROM', MAIL_FROM);
    define('EMAIL_VERIFICATION_FROM_NAME', APP);
    define('EMAIL_VERIFICATION_SUBJECT', APP . " Account activation");
    define('EMAIL_VERIFICATION_CONTENT', "Please click on this link and then login to activate your account:\n");
    define('EMAIL_VERIFICATION_INFO', "\nIf you don't activate and login within the next 24 hours, the activation link and your registration will expire, and you need to register again.");

    // --- Configuration for reactivation email data
    define('EMAIL_REACTIVATION_SUBJECT', APP . " Account reactivation");
    define('EMAIL_REACTIVATION_CONTENT', "Your " . APP . " user account was deactivated. Click on the link below and login, if you want to reactivate:\n");
    define('EMAIL_REACTIVATION_INFO', "\nIf you don't reactivate within the next 48 hours, your account and user data will be deleted. \nThank You.");

    // --- Configuration for password hashing strength
    define('HASH_COST_FACTOR', "10");

    // --- Admin user id
    define('ADMIN_ID', 1);

    define('URL_HOME', "//" . MY_DOMAIN) ;       // --- Home link url
    define('SITE_URL', "//" . MY_DOMAIN . BASE); // --- Site link url

    if (version_compare(PHP_VERSION, '7.3.0', '<')) {
        exit("Sorry, this script does not run on a PHP version smaller than 7.3.0 !");
    }

    // --- GLOBALS

    $admin = array(ADMIN_ID); // additional ids can be added here
    $loginHeaderText = "<a href='" . SITE_URL . "'>" . APP . "</a>
        &nbsp;&nbsp;<a href='ahp-news.php'>Latest News</a>";


    $urlAct =  htmlspecialchars($_SERVER['PHP_SELF']);
    $myUrl =   htmlspecialchars('//' . MY_DOMAIN) . $urlAct;

    // --- Headline when not logged in
    $hlNoLogin = "<div style='display:block;float:left'><a href='"
        . URL_HOME . "'>Home</a>&nbsp;&nbsp;<a href='ahp-news.php'>
            Latest News</a></div><div style='display:block;float:right'>
            <a href='" . SITE_URL . "'>" . APP . "</a>"
        . "</div><div style='clear:both'></div>";

    // --- css style sheet
    $cssUrl =  SITE_URL .'includes/style.css';

    if (DEBUG) {
        $s = microtime(true);
    }

    $urlHome = '//'. MY_DOMAIN . ':' . $_SERVER['SERVER_PORT'] ; // Home

    $urlAhp  = 'ahp.php';               // AHP start page
    $urlAhpH = 'ahp-hierarchy.php';     // Create/display hierarchy
    $urlAhpC = 'ahp-hiercalc.php';      // AHP calculation for hierarchy
    $urlAlt  = 'ahp-alt.php';           // Create/display Alternatives
    $urlAhpA = 'ahp-altcalc.php';       // AHP calculation for Alternatives
    $urlGroupInit = 'ahp-hiergini.php'; // Initiate group sessions
    $urlGroupRes  = 'ahp-group.php';    // Display group results
    $urlGinput    = 'ahp-g-input.php';  // Displays group input data

    $urlSessionAdmin = 'ahp-session-admin.php';   // Project administration
    $urlUserAdmin    = 'includes/login/do/do-user-admin.php'; // User administration
    $urlProjectImport = 'ahp-project-import.php'; // Import project from json file

    // --- CLASS LOADER
    spl_autoload_register('appClassLoader');
    function appClassLoader($className)
    {
        $lang = strtolower(substr($className, -2, 2));
        $paths = array(
            ABS_PATH . BASE . 'classes/',
            ABS_PATH . BASE . 'includes/login/',
            ABS_PATH . BASE . 'language/' . $lang . '/'
        );
        foreach ($paths as $path) {
            $file = $path . $className . '.php';
            if (is_readable($file)) {
                require $file;
            }
        }
    }
    
    // --- Switch to maintenance webpage when updating
    if (UPDATE && $_SERVER['REMOTE_ADDR'] != MY_IP) {
        require 'maintenance.php';
        exit;
    }

    // --- sets the session variable for language
    $languages = array('en','de','es','pt','tr','ru');
    $lang = filter_input(INPUT_GET, 'lang', FILTER_UNSAFE_RAW);
        if ($lang != null && $lang != false && in_array($lang, $languages)) {
            $lang = strtoupper($lang);
            setcookie('lang', $lang, time() + COOKIE_RUNTIME, "/", COOKIE_DOMAIN);
        } elseif (isset($_COOKIE['lang'])
            && in_array(strtolower($_COOKIE['lang']), $languages)) {
            $lang = $_COOKIE['lang'];
        } else {
            $lang ='EN';
        }


    // --- General FUNCTIONS    
    $phpUtil = new PhpUtil();

