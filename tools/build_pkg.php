<?php
/**********************************************************************
 * Build FrontAccounting chart package:
 *   chart_en_US-Streamapac-SPV-2.4.1-1.pkg
 *
 * Usage (from webroot or this folder):
 *   php modules/Streamapack_SPV_COA/tools/build_pkg.php
 ***********************************************************************/
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pack_root = realpath(dirname(__FILE__) . '/..');
$webroot = realpath($pack_root . '/../..');
if ($webroot === false || !is_file($webroot . '/includes/packages.inc')) {
	fwrite(STDERR, "Cannot locate FA webroot from $pack_root\n");
	exit(1);
}

$path_to_root = $webroot;
chdir($webroot);

include_once($path_to_root . '/includes/archive.inc');
include_once($path_to_root . '/includes/packages.inc');

$pkg_name = 'chart_en_US-Streamapac-SPV-2.4.1-1';
$sql_src = $pack_root . '/src/en_US-Streamapac-SPV.sql';
$config_src = $pack_root . '/_init/config';
$dist_dir = $pack_root . '/dist';
$work = $pack_root . '/_build';

if (!is_readable($sql_src)) {
	fwrite(STDERR, "Missing SQL: $sql_src\n");
	exit(1);
}
if (!is_readable($config_src)) {
	fwrite(STDERR, "Missing config: $config_src\n");
	exit(1);
}

function streamapac_rrmdir($dir)
{
	if (!is_dir($dir))
		return;
	$it = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
		RecursiveIteratorIterator::CHILD_FIRST
	);
	foreach ($it as $f) {
		$f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname());
	}
	@rmdir($dir);
}

streamapac_rrmdir($work);
@mkdir($work, 0777, true);
@mkdir($work . '/payload', 0777, true);
@mkdir($work . '/pkgroot/_init', 0777, true);
@mkdir($dist_dir, 0777, true);

copy($sql_src, $work . '/payload/en_US-Streamapac-SPV.sql');

// Inner payload archive (_data)
$data_path = $work . '/pkgroot/_data';
$data_pkg = new package($data_path, $work . '/payload');
$data_pkg->set_options(array(
	'basedir' => $work . '/payload',
	'overwrite' => 1,
	'type' => 'pkg',
));
$data_pkg->add_files(array('en_US-Streamapac-SPV.sql'));
$data_pkg->create_archive();
if (count($data_pkg->error)) {
	fwrite(STDERR, "Failed building _data:\n" . implode("\n", $data_pkg->error) . "\n");
	exit(1);
}
if (!is_file($data_path)) {
	// package class may write without extension depending on options
	if (is_file($data_path . '.pkg'))
		rename($data_path . '.pkg', $data_path);
}

copy($config_src, $work . '/pkgroot/_init/config');

// Match stock FA chart packages: checksum config + payload SQL (not the _data blob).
$files_list = "/_init/config: " . sha1_file($work . '/pkgroot/_init/config') . "\n"
	. "/en_US-Streamapac-SPV.sql: " . sha1_file($sql_src) . "\n";
file_put_contents($work . '/pkgroot/_init/files', $files_list);

// Outer .pkg
$out_pkg = $dist_dir . '/' . $pkg_name . '.pkg';
@unlink($out_pkg);
@unlink($out_pkg . '.tmp');

$outer = new package($out_pkg, $work . '/pkgroot');
$outer->set_options(array(
	'basedir' => $work . '/pkgroot',
	'overwrite' => 1,
	'type' => 'pkg',
));
// Add `_init` as a directory so the tar includes type-5 dir entries;
	// otherwise extract cannot fopen `_init/config` (parent missing).
	$outer->add_files(array('_init', '_data'));
$outer->create_archive();
if (count($outer->error)) {
	fwrite(STDERR, "Failed building outer pkg:\n" . implode("\n", $outer->error) . "\n");
	exit(1);
}
if (!is_file($out_pkg) && is_file($out_pkg . '.pkg'))
	rename($out_pkg . '.pkg', $out_pkg);

// Also publish next to FA tmp for Install UI workflows
$tmp = $webroot . '/tmp/' . $pkg_name . '.pkg';
@copy($out_pkg, $tmp);

echo "Built: $out_pkg\n";
echo "Size:  " . filesize($out_pkg) . " bytes\n";
echo "SHA1:  " . sha1_file($out_pkg) . "\n";
echo "Copy:  $tmp\n";
exit(0);
