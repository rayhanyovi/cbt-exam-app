<?php  // Moodle configuration file

unset($CFG);
global $CFG;
require_once(__DIR__ .'/config-ca.php');

$wwwrootoverride = getenv('MOODLE_WWWROOT');
if ($wwwrootoverride) {
    $resolvedwwwroot = rtrim($wwwrootoverride, '/');
} else {
    $resolvedhost = defined('STDIN')
        ? (getenv('MOODLE_CLI_HOST') ?: 'localhost')
        : ($_SERVER['HTTP_HOST'] ?? 'localhost');
    $resolvedwwwroot = rtrim($ca_conn['proto'].'://'.$resolvedhost, '/');
}

$CFG = new stdClass();

$CFG->dbtype    = 'pgsql';
$CFG->dblibrary = 'native';
$CFG->dbhost    = getenv('MOODLE_DBHOST') ?: 'moodle-db';
$CFG->dbname    = getenv('MOODLE_DBNAME') ?: 'dbformoodle';
$CFG->dbuser    = getenv('MOODLE_DBUSER') ?: 'moodledbuser';
$CFG->dbpass    = getenv('MOODLE_DBPASS') ?: 'moodledbpasswrd';
$CFG->prefix    = 'mdl_';
$CFG->dboptions = array (
    'dbpersist' => 0,
    'dbconnectoptions' => 'connect|afterconnect|notneeded',
    'dbhandlesoptions' => true,
    'dbport' => getenv('MOODLE_DBPORT') ?: '5432',
    'fetchbuffersize' => 0
);
$CFG->wwwroot   = $resolvedwwwroot;
$CFG->sslproxy  = $ca_conn['proto'] == 'https' ? true : false;
$CFG->dataroot  = getenv('MOODLE_DATAROOT') ?: '/home/ujian/www/moodledata';
$CFG->admin     = 'admin';
$CFG->directorypermissions = 0777;
$CFG->session_handler_class = '\core\session\redis';
$CFG->session_redis_host = getenv('MOODLE_REDIS_HOST') ?: 'redis';
$CFG->session_redis_port = getenv('MOODLE_REDIS_PORT') ?: 6379;
$CFG->session_redis_database = getenv('MOODLE_REDIS_DATABASE') ?: 0;
$CFG->session_redis_auth = '';
$CFG->session_redis_prefix = '';
$CFG->session_redis_acquire_lock_timeout = 120;
$CFG->session_redis_lock_expire = 7200;
$CFG->session_redis_lock_retry = 100;
$CFG->session_redis_serializer_use_igbinary = false;

require_once(__DIR__ . '/lib/setup.php');

// There is no php closing tag in this file,
// it is intentional because it prevents trailing whitespace problems!
