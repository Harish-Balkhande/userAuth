<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management System</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body>
    <div id="container">
        <header>
            <h1 class="flex-item">User Management System</h1>
            <nav class="flex-item">
                <a href="<?= site_url('dashboard') ?>">Dashboard</a>
                <a href="<?= site_url('create') ?>">Create User</a>
                <a href="<?= site_url('logout') ?>">Logout</a>
            </nav>
        </header>
        <main>
