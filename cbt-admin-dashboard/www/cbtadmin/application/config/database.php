<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
    'dsn' => '',
    'hostname' => getenv('CBTADMIN_DB_HOST') ?: 'cbtadmin-db',
    'username' => getenv('CBTADMIN_DB_USER') ?: 'cbtadmin',
    'password' => getenv('CBTADMIN_DB_PASSWORD') ?: 'cbtadmin_pass',
    'database' => getenv('CBTADMIN_DB_NAME') ?: 'cbtadmin',
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'pconnect' => FALSE,
    'db_debug' => ENVIRONMENT !== 'production',
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'utf8mb4',
    'dbcollat' => 'utf8mb4_unicode_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE,
    'port' => (int) (getenv('CBTADMIN_DB_PORT') ?: 3306),
);

$db['moodle'] = array(
    'dsn' => '',
    'hostname' => getenv('MOODLE_DBHOST') ?: 'moodle-db',
    'username' => getenv('MOODLE_DBUSER') ?: 'moodledbuser',
    'password' => getenv('MOODLE_DBPASS') ?: 'moodledbpasswrd',
    'database' => getenv('MOODLE_DBNAME') ?: 'dbformoodle',
    'dbdriver' => 'postgre',
    'dbprefix' => getenv('MOODLE_DBPREFIX') ?: 'mdl_',
    'pconnect' => FALSE,
    'db_debug' => FALSE,
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'utf8',
    'dbcollat' => 'utf8_general_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE,
    'port' => (int) (getenv('MOODLE_DBPORT') ?: 5432),
    'schema' => 'public',
);
