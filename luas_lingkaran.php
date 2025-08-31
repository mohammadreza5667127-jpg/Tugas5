<?php
// Rumus Luas Lingkaran = π × r²
function luasLingkaran($r) {
    return pi() * pow($r, 2);
}

echo "Luas Lingkaran (r = 7) = " . luasLingkaran(7);
?>