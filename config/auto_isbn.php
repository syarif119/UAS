<?php
function autoISBN() {
    $prefix = "978-602-";
    $suffix = rand(100, 999);
    return $prefix . $suffix;
}
