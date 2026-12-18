<?php
/**********************************************************************
 * One-click web installer for Streamapac SPV COA (for Ankur / ops).
 *
 * Path: /modules/Streamapack_SPV_COA/INSTALL.php
 ***********************************************************************/
error_reporting(E_ALL);
ini_set('display_errors', 1);

// FA-style relative root (this file lives in modules/Streamapack_SPV_COA/)
$path_to_root = '../..';
$pack_root = __DIR__;

include_once($path_to_root . '/includes/session.inc');

function streamapac_install_page($title, $body_html, $ok = null)
{
	$border = $ok === true ? '#0a7a32' : ($ok === false ? '#b00020' : '#1F4E79');
	header('Content-Type: text/html; charset=utf-8');
	echo '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
		. '<title>' . htmlspecialchars($title) . '</title>
<style>
 body{font-family:Segoe UI,Arial,sans-serif;max-width:640px;margin:40px auto;padding:0 16px;color:#222;background:#f5f7fa}
 h1{color:#1F4E79;font-size:1.35rem;margin-bottom:12px}
 .card{border:1px solid #d0d7de;border-radius:10px;padding:22px;background:#fff;box-shadow:0 1px 2px rgba(0,0,0,.04)}
 .btn{background:#1F4E79;color:#fff;border:0;padding:14px 24px;font-size:1.05rem;border-radius:8px;cursor:pointer;font-weight:600}
 .btn:hover{background:#163a5a}
 .msg{border-left:4px solid ' . $border . ';padding:12px 14px;margin:14px 0;background:#f8fafc}
 .muted{color:#555;font-size:.95rem;line-height:1.5}
 code{background:#eef2f6;padding:2px 6px;border-radius:4px;font-size:.9rem}
 a{color:#1F4E79}
 ol{margin:8px 0 0 18px;padding:0}
 ol li{margin:6px 0}
</style></head><body>';
	echo '<h1>Streamapac SPV COA — Install</h1>';
	echo '<div class="card">' . $body_html . '</div></body></html>';
	exit;
}

if (!isset($_SESSION['wa_current_user']) || !$_SESSION['wa_current_user']->logged_in()) {
	streamapac_install_page('Login required',
		'<div class="msg">Please log in to PRPack first, then open this page again.</div>'
		. '<p class="muted">Use <strong>Company 0</strong> (system / first company).</p>'
		. '<p class="muted">Correct URL: <code>/modules/Streamapack_SPV_COA/INSTALL.php</code></p>', false);
}

if ((int)$_SESSION['wa_current_user']->company !== 0) {
	streamapac_install_page('Wrong company',
		'<div class="msg">Please switch to <strong>Company 0</strong>, then open this page again.</div>', false);
}

if (!$_SESSION['wa_current_user']->can_access('SA_CREATEMODULES')) {
	streamapac_install_page('Access denied',
		'<div class="msg">Your login needs permission to install charts/modules.</div>', false);
}

$pkg_ok = is_file($pack_root . '/dist/chart_en_US-Streamapac-SPV-2.4.1-1.pkg');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['install'])) {
	$status = $pkg_ok
		? '<span style="color:#0a7a32">Ready</span>'
		: '<span style="color:#b00020">Missing package file — check the dist folder</span>';
	streamapac_install_page('Install Streamapac SPV COA',
		'<p class="muted">Click the button below. No command line needed.</p>'
		. '<p class="muted">This only registers the chart for <strong>new companies</strong>. Existing companies are not changed.</p>'
		. '<p class="muted">Install location: <code>modules/Streamapack_SPV_COA</code></p>'
		. '<p class="muted">Package status: <strong>' . $status . '</strong></p>'
		. ($pkg_ok
			? '<form method="post" action="INSTALL.php"><button class="btn" type="submit" name="install" value="1">Install chart package</button></form>'
			: '<div class="msg">Cannot install until <code>dist/chart_en_US-Streamapac-SPV-2.4.1-1.pkg</code> is present.</div>')
		. '<p class="muted" style="margin-top:20px"><strong>After install, check:</strong></p>'
		. '<ol class="muted">'
		. '<li>Setup → Install/Activate Chart of Accounts → <em>Streamapac SPV COA</em> (version 2.4.1-1, utf-8)</li>'
		. '<li>Setup → Create/Update Company → Database Script → <em>Streamapac SPV COA</em></li>'
		. '</ol>');
}

require_once $pack_root . '/tools/install_chart_lib.inc.php';

// Resolve absolute webroot for package I/O (session may leave cwd elsewhere)
$webroot = realpath($pack_root . '/../..');
if ($webroot === false) {
	streamapac_install_page('Install failed',
		'<div class="msg">Cannot resolve PRPack web root from Streamapack_SPV_COA.</div>', false);
}
chdir($webroot);

$result = streamapac_chart_install_package($pack_root, $webroot, false);

if (!$result['ok']) {
	streamapac_install_page('Install failed',
		'<div class="msg">' . nl2br(htmlspecialchars($result['message'])) . '</div>'
		. '<p class="muted"><a href="INSTALL.php">Try again</a></p>', false);
}

streamapac_install_page('Install complete',
	'<div class="msg"><strong>Success.</strong><br>' . nl2br(htmlspecialchars($result['message'])) . '</div>'
	. '<p class="muted"><strong>Next (about 1 minute):</strong></p>'
	. '<ol class="muted">'
	. '<li>Open <a href="../../admin/inst_chart.php">Install/Activate Chart of Accounts</a> and confirm <em>Streamapac SPV COA</em>.</li>'
	. '<li>Open <a href="../../admin/create_coy.php">Create/Update Company</a>, add a new company, and select Database Script <em>Streamapac SPV COA</em>.</li>'
	. '</ol>', true);
