<?php
/**********************************************************************
 * Shared install logic for Streamapac SPV chart package.
 * Returns array('ok' => bool, 'message' => string, 'ext_id' => int|null)
 ***********************************************************************/

function streamapac_chart_install_package($pack_root, $path_to_root, $do_build = false)
{
	// Always use absolute paths — FA may have defined VARLIB_PATH / PKG_CACHE_PATH
	// as relative strings (e.g. ../../tmp) which break after chdir().
	$abs_root = realpath($path_to_root);
	if ($abs_root === false)
		return array('ok' => false, 'message' => "Invalid web root: $path_to_root", 'ext_id' => null);
	$path_to_root = $abs_root;
	$pack_root = realpath($pack_root);
	if ($pack_root === false)
		return array('ok' => false, 'message' => 'Invalid Streamapack_SPV_COA pack root.', 'ext_id' => null);

	$tmp_dir = $path_to_root . '/tmp';
	$cache_base = $path_to_root . '/modules/_cache';
	if (!is_dir($tmp_dir) && !@mkdir($tmp_dir, 0777, true))
		return array('ok' => false, 'message' => "Cannot create tmp dir: $tmp_dir", 'ext_id' => null);
	if (!is_dir($cache_base) && !@mkdir($cache_base, 0777, true))
		return array('ok' => false, 'message' => "Cannot create cache dir: $cache_base", 'ext_id' => null);

	if (!defined('VARLIB_PATH'))
		define('VARLIB_PATH', $tmp_dir);

	if (!function_exists('display_error')) {
		function display_error($msg, $center = true)
		{
			/* used by FA write_extensions */
		}
	}
	if (!function_exists('display_notification')) {
		function display_notification($msg, $center = true)
		{
		}
	}
	if (!function_exists('cache_invalidate')) {
		function cache_invalidate($filename)
		{
		}
	}
	if (!function_exists('flush_dir')) {
		function flush_dir($path, $wipe = false)
		{
			if (!is_dir($path))
				return;
			$it = new RecursiveIteratorIterator(
				new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
				RecursiveIteratorIterator::CHILD_FIRST
			);
			foreach ($it as $f) {
				$f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname());
			}
			if ($wipe)
				@rmdir($path);
		}
	}
	if (!function_exists('check_write')) {
		function check_write($path)
		{
			if ($path == '')
				return 0;
			return is_writable($path) ? (is_dir($path) ? 1 : -1)
				: (is_file($path) ? 0 : ($path == '.' || $path == '..' ? 0 : check_write(dirname($path))));
		}
	}
	if (!function_exists('copy_files')) {
		function copy_file($file, $from, $to)
		{
			if (!is_dir(dirname($file == '.' ? $to : ($to . '/' . $file)))) {
				if (!copy_file(dirname($file), null, $to))
					return false;
			}
			if (!$from)
				return @mkdir($file == '.' ? $to : ($to . '/' . $file));
			return @copy($from . '/' . $file, $to . '/' . $file);
		}
		function copy_files($flist, $from, $to, $strict = false)
		{
			foreach ($flist as $file) {
				if (file_exists($from . '/' . $file)) {
					if (!copy_file($file, $from, $to))
						return false;
				} elseif ($strict) {
					@unlink($to . '/' . $file);
				}
			}
			return true;
		}
	}
	if (!function_exists('array_search_key')) {
		function array_search_key($needle, $haystack, $valuekey = null)
		{
			foreach ($haystack as $key => $value) {
				if ($valuekey === null) {
					if ($value == $needle)
						return $key;
				} elseif (isset($value[$valuekey]) && $value[$valuekey] == $needle)
					return $key;
			}
			return null;
		}
	}
	if (!function_exists('count_array')) {
		function count_array($array)
		{
			return is_array($array) ? count($array) : 0;
		}
	}

	include_once($path_to_root . '/includes/archive.inc');
	include_once($path_to_root . '/includes/packages.inc');
	include_once($path_to_root . '/config_db.php');
	include_once($path_to_root . '/admin/db/company_db.inc');
	include_once($path_to_root . '/admin/db/maintenance_db.inc');

	$pkg_filename = 'chart_en_US-Streamapac-SPV-2.4.1-1';
	$pkg_id = 'chart_en_US-Streamapac-SPV';
	$legacy_ids = array('en_US-Streamapac-SPV', $pkg_id);
	$dist_pkg = $pack_root . DIRECTORY_SEPARATOR . 'dist' . DIRECTORY_SEPARATOR . $pkg_filename . '.pkg';
	$tmp_pkg = $tmp_dir . DIRECTORY_SEPARATOR . $pkg_filename . '.pkg';
	$cache_dir = $cache_base . DIRECTORY_SEPARATOR . $pkg_filename;

	if ($do_build || !is_readable($dist_pkg)) {
		$build = $pack_root . DIRECTORY_SEPARATOR . 'tools' . DIRECTORY_SEPARATOR . 'build_pkg.php';
		if (!is_readable($build))
			return array('ok' => false, 'message' => "Missing package and build script: $dist_pkg", 'ext_id' => null);
		$php = defined('PHP_BINARY') && PHP_BINARY ? PHP_BINARY : 'php';
		passthru(escapeshellarg($php) . ' ' . escapeshellarg($build), $build_rc);
		if ($build_rc !== 0 || !is_readable($dist_pkg))
			return array('ok' => false, 'message' => "build_pkg.php failed; missing $dist_pkg", 'ext_id' => null);
	}

	if (!@copy($dist_pkg, $tmp_pkg))
		return array('ok' => false, 'message' => "Cannot copy package to $tmp_pkg", 'ext_id' => null);

	global $installed_extensions, $next_extension_id, $db_connections, $path_to_root;
	// Keep FA helpers pointed at absolute root for write_extensions / get_company_extensions
	$path_to_root = $abs_root;

	include $path_to_root . '/installed_extensions.php';
	$exts = get_company_extensions();

	$ext_record = array(
		'name' => 'Streamapac SPV COA',
		'package' => $pkg_id,
		'version' => '2.4.1-1',
		'type' => 'chart',
		'active' => false,
		'path' => 'sql',
		'sql' => 'en_US-Streamapac-SPV.sql',
		'encoding' => 'utf-8',
		'title' => 'Streamapac SPV Chart of Accounts',
		'description' => 'Streamapac fund/SPV chart: Asset, Liability, Equity, Revenue/G&L, Expense groups with 225 five-digit accounts plus 99900 Year Profit/Loss.',
	);

	$ext_id = null;
	foreach ($legacy_ids as $old) {
		$found = array_search_key($old, $exts, 'package');
		if ($found !== null) {
			$ext_id = $found;
			// Skip uninstall_package() — it relies on relative PKG_CACHE_PATH.
			// We wipe our absolute cache dir below instead.
			break;
		}
	}
	if ($ext_id === null)
		$ext_id = $next_extension_id++;

	if (is_dir($cache_dir))
		flush_dir($cache_dir, true);
	if (!is_dir($cache_dir) && !@mkdir($cache_dir, 0777, true))
		return array('ok' => false, 'message' => "Cannot create cache dir: $cache_dir", 'ext_id' => null);

	// Explicit absolute basedir — do not trust relative PKG_CACHE_PATH
	$package = new package($tmp_pkg, $cache_dir);
	if (!$package->install()) {
		$err = count($package->error) ? implode("\n", $package->error) : 'unknown package install error';
		return array('ok' => false, 'message' => $err, 'ext_id' => null);
	}

	$sql_dest = $path_to_root . '/sql/en_US-Streamapac-SPV.sql';
	if (!is_file($sql_dest))
		return array('ok' => false, 'message' => "SQL not installed at $sql_dest", 'ext_id' => null);

	if (!is_file($cache_dir . '/_init/config') || !is_file($cache_dir . '/_data'))
		return array('ok' => false, 'message' => "Cache seed incomplete under $cache_dir", 'ext_id' => null);

	$exts[$ext_id] = $ext_record;
	if (!update_extensions($exts))
		return array('ok' => false, 'message' => 'update_extensions() failed.', 'ext_id' => null);

	@unlink($tmp_pkg);

	$msg = "Installed Streamapac SPV COA successfully.\n"
		. "Package: chart_en_US-Streamapac-SPV\n"
		. "Version: 2.4.1-1\n"
		. "Encoding: utf-8\n"
		. "SQL: sql/en_US-Streamapac-SPV.sql";

	return array('ok' => true, 'message' => $msg, 'ext_id' => $ext_id);
}
