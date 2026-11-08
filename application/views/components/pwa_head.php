<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<link rel="manifest" href="<?= html_escape(base_url('manifest.webmanifest')) ?>">
<meta name="theme-color" content="#0f172a">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="SASTI">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<link rel="apple-touch-icon" href="<?= html_escape(base_url('assets/pwa/apple-touch-icon.png')) ?>">
<link rel="stylesheet" href="<?= html_escape(base_url('assets/css/pwa.css')) ?>">
<script defer src="<?= html_escape(base_url('assets/js/pwa.js')) ?>"
        data-base="<?= html_escape(base_url()) ?>"
        data-config="<?= html_escape(site_url('pwa/config')) ?>"
        data-subscribe="<?= html_escape(site_url('pwa/subscribe')) ?>"
        data-unsubscribe="<?= html_escape(site_url('pwa/unsubscribe')) ?>"
        data-user="<?= $this->session->userdata('user_id') ? '1' : '0' ?>"></script>
