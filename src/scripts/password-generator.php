<?php

/**
 * generates a secure password
 * yoinked from: https://gist.github.com/fedir/4662cd863475eb08765ecf19e302949a
 * @param int $length length of password
 *
 * @return string password
 */
function generate_password(int $length): string
{
    return substr(preg_replace('/[^a-zA-Z0-9]/', '', base64_encode(get_random_bytes($length + 1))), 0, $length);
}

/**
 * gets pseudo-random bytes
 * yoinked from: https://gist.github.com/fedir/4662cd863475eb08765ecf19e302949a
 * @param int $nbBytes number of pseudo-random bytes to generate
 *
 * @return string string of bytes
 */
function get_random_bytes(int $nbBytes = 32): string
{
    $strong = null;
    $bytes = openssl_random_pseudo_bytes($nbBytes, $strong);
    if ($bytes !== false && $strong === true) {
        return $bytes;
    } else {
        throw new Exception('Unable to generate secure token from OpenSSL.');
    }
}
