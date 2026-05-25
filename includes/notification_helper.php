<?php
/**
 * Helper function untuk set notifikasi modal
 * 
 * @param string $type - Tipe notifikasi: 'success', 'error', 'warning', 'info'
 * @param string $title - Judul notifikasi
 * @param string $message - Pesan utama
 * @param string $detail - Detail tambahan (opsional)
 * @param string $redirect - URL redirect setelah close modal (opsional)
 */
function setNotification($type, $title, $message, $detail = '', $redirect = null) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    $_SESSION['notification'] = array(
        'type' => $type,
        'title' => $title,
        'message' => $message,
        'detail' => $detail,
        'redirect' => $redirect
    );
}

/**
 * Shortcut functions untuk tipe notifikasi spesifik
 */
function notifySuccess($message, $detail = '', $redirect = null) {
    setNotification('success', 'Berhasil!', $message, $detail, $redirect);
}

function notifyError($message, $detail = '', $redirect = null) {
    setNotification('error', 'Gagal!', $message, $detail, $redirect);
}

function notifyWarning($message, $detail = '', $redirect = null) {
    setNotification('warning', 'Peringatan!', $message, $detail, $redirect);
}

function notifyInfo($message, $detail = '', $redirect = null) {
    setNotification('info', 'Informasi', $message, $detail, $redirect);
}
?>
