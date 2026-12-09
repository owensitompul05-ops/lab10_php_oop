<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

function basePath()
{
    $scriptName = $_SERVER["SCRIPT_NAME"] ?? "/index.php";
    $dir = str_replace("\\", "/", dirname($scriptName));
    if ($dir === "/" || $dir === ".") {
        return "";
    }
    return rtrim($dir, "/");
}

function appUrl($path = "")
{
    $path = ltrim($path, "/");
    $base = basePath();
    return ($base === "" ? "" : $base) . "/" . $path;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function formatRupiah($angka)
{
    return "Rp " . number_format((float) $angka, 0, ",", ".");
}

function setFlash($type, $message)
{
    $_SESSION["flash"] = [
        "type" => $type,
        "message" => $message
    ];
}

function getFlash()
{
    if (!isset($_SESSION["flash"])) {
        return null;
    }
    $flash = $_SESSION["flash"];
    unset($_SESSION["flash"]);
    return $flash;
}

$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") {
    $reqPath = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH) ?: "/";
    $bp = basePath();
    if ($bp !== "" && strpos($reqPath, $bp) === 0) {
        $reqPath = substr($reqPath, strlen($bp));
    }
    $path = ($reqPath === "/" || $reqPath === "" || $reqPath === "/index.php") ? "/barang/index" : $reqPath;
}

$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

$routes = [
    "barang/index"  => __DIR__ . "/module/barang/index.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"   => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"  => __DIR__ . "/module/barang/hapus.php",
];

$activeRoute = $routeKey;
$pageTitle = "Sistem Inventaris Barang";

ob_start();
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<div class="card not-found">';
    echo '<h2>404 - Modul atau halaman tidak ditemukan</h2>';
    echo '<p>Halaman <code>' . e($routeKey) . '</code> tidak tersedia.</p>';
    echo '<a href="' . e(appUrl("barang/index")) . '" class="btn btn-primary">Kembali ke Daftar Barang</a>';
    echo '</div>';
}
$pageContent = ob_get_clean();

include __DIR__ . "/template/header.php";
echo $pageContent;
include __DIR__ . "/template/footer.php";
