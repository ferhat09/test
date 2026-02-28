<?php
function is_logged_in()
{
    return !empty($_SESSION['user']);
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function require_login()
{
    if (!is_logged_in()) {
        flash('error', 'Please login first.');
        redirect('/views/auth/login.php');
    }
}

function require_role($roles)
{
    require_login();
    $roles = (array) $roles;
    if (!in_array(current_user()['role'], $roles, true)) {
        flash('error', 'Unauthorized action.');
        redirect('/views/admin/dashboard.php');
    }
}
