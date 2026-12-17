<?php
/**********************************************************************
 * CLI installer for Streamapac SPV chart package.
 *
 *   php modules/Streamapack_SPV_COA/tools/install_chart_pkg.php
 *   php .../install_chart_pkg.php --build
 *
 * For Ankur / non-technical users prefer the browser page:
 *   /modules/Streamapack_SPV_COA/INSTALL.php
 ***********************************************************************/
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pack_root = realpath(dirname(__FILE__) . '/..');
$webroot = realpath($pack_root . '/../..');
if ($webroot === false || !is_file($webroot . '/includes/packages.inc')) {
	fwrite(STDERR, "Cannot locate FA webroot from $pack_root\n");
	exit(1);
}

if (php_sapi_name() !== 'cli') {
	header('Location: ../INSTALL.php');
	exit;
}

$path_to_root = $webroot;
chdir($webroot);

$do_build = in_array('--build', $argv ?? array(), true);
require_once dirname(__FILE__) . '/install_chart_lib.inc.php';

$result = streamapac_chart_install_package($pack_root, $path_to_root, $do_build);
if (!$result['ok']) {
	fwrite(STDERR, 'ERROR: ' . $result['message'] . "\n");
	exit(1);
}
echo $result['message'] . "\n";
if ($result['ext_id'] !== null)
	echo 'Extension id: ' . $result['ext_id'] . "\n";
exit(0);
