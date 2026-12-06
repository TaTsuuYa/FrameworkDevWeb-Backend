<?php
$cfg['blowfish_secret'] = 'dev-only-secret-dev-only-secret!';
$cfg['TempDir'] = __DIR__ . '/tmp';
$i = 1;
$cfg['Servers'][$i]['host'] = '127.0.0.1';
$cfg['Servers'][$i]['auth_type'] = 'config';
$cfg['Servers'][$i]['user'] = 'root';
$cfg['Servers'][$i]['password'] = "";
$cfg['Servers'][$i]['AllowNoPassword'] = true;
