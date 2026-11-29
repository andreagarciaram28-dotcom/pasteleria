<?php
require 'includes/funciones.php';
session_destroy();
header('Location: /pasteleria/index.php');
exit;