<?php
require 'config/koneksi.php';
ke(empty($_SESSION['user']) ? 'auth/login.php' : 'pages/dashboard.php');
