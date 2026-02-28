<?php
function redirect($path)
{
    header('Location: ' . $path);
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function flash($key, $message = null)
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return;
    }

    if (!empty($_SESSION['flash'][$key])) {
        $value = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $value;
    }

    return null;
}

function classify_direction($wilaya)
{
    $north = ['Alger', 'Oran', 'Annaba', 'Bejaia', 'Mostaganem'];
    $east = ['Constantine', 'Skikda', 'Setif', 'Batna', 'Oum El Bouaghi'];
    $west = ['Tlemcen', 'Sidi Bel Abbes', 'Ain Temouchent', 'Mascara'];

    if (in_array($wilaya, $north, true)) {
        return 'North';
    }
    if (in_array($wilaya, $east, true)) {
        return 'East';
    }
    if (in_array($wilaya, $west, true)) {
        return 'West';
    }

    return 'South';
}
