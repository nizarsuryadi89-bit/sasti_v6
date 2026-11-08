<?php
$nama = "XI - 8";
if (preg_match('/^(X{1,3}|IX|IV|V?I{0,3})\b.*\b(\d+)$/i', $nama, $matches)) {
    var_dump($matches);
}
