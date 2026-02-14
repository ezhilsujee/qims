<?php

if (!function_exists('toBase64')) {

    function toBase64($path) {
        $full = public_path($path);
        if (!file_exists($full)) return '';

        $type = pathinfo($full, PATHINFO_EXTENSION);
        return 'data:image/' . $type . ';base64,' . base64_encode(file_get_contents($full));
    }
}
