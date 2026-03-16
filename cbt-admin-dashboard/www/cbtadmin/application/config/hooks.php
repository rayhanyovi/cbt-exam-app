<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$hook['pre_controller'][] = array(
    'class' => 'BootstrapSchema',
    'function' => 'ensure',
    'filename' => 'BootstrapSchema.php',
    'filepath' => 'hooks',
    'params' => array(),
);
