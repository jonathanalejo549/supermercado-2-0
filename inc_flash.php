<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!empty($_SESSION['flash'])) {
    $f = $_SESSION['flash'];
    $type = isset($f['type']) ? $f['type'] : 'info';
    $msg = htmlspecialchars($f['message']);
    // simple inline styles para alertas
    $bg = $type === 'success' ? '#d4edda' : ($type === 'error' ? '#f8d7da' : '#cce5ff');
    $color = $type === 'success' ? '#155724' : ($type === 'error' ? '#721c24' : '#004085');
    echo "<div style='background:$bg;color:$color;border-radius:6px;padding:10px;margin:10px 0;border:1px solid rgba(0,0,0,0.05)'>${msg}</div>";
    unset($_SESSION['flash']);
}
