<!DOCTYPE html>
<html lang="en" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title : 'ABC Library' ?></title>

  <!-- ✅ Bootstrap 4.6.2 CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/datatables/datatables.css'); ?>">
  
  <!-- ✅ Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- ✅ Optional custom CSS (your own styles) -->
  <link rel="stylesheet" href="<?= base_url('assets/css/custom.css'); ?>">
</head>
<body>