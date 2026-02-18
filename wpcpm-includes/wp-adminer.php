<?php
/**
 * WP-Adminer standalone per WPCPM
 * Accesso diretto: wp-content/mu-plugins/wpcpm-includes/wp-adminer.php
 */

// Verifica sessione
session_start();
if (!isset($_SESSION['wpcpm_authenticated']) || $_SESSION['wpcpm_authenticated'] !== true) {
    die('Unauthorized Access');
}

// Carica solo costanti WordPress
define('SHORTINIT', true);
require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php';

// Se viene passato username/db, procedi direttamente ad adminer
if (isset($_GET['username']) || isset($_POST['auth'])) {
    include __DIR__ . '/wp-adminer-core.php';
    exit;
}

// Altrimenti fai redirect con auto-submit form (come WP-Adminer originale)
$adminer_url = WP_CONTENT_URL . '/mu-plugins/wpcpm-includes/wp-adminer.php';
$params = [
    'driver' => 'server',
    'server' => DB_HOST,
    'username' => DB_USER,
    'password' => DB_PASSWORD,
    'db' => DB_NAME,
];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Loading Database Manager...</title>
</head>
<body>
<form method="post" action="<?php echo $adminer_url; ?>" id="redirect_form">
    <?php foreach($params as $k => $v) : ?>
        <input type="hidden" name="auth[<?php echo $k ?>]" value="<?php echo $v ?>">
    <?php endforeach; ?>
</form>
<script>
    document.getElementById('redirect_form').submit();
</script>
</body>
</html>
