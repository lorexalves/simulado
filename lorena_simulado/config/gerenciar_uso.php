<?php
if (!isset($_COOKIE['idusuario'])) {
  setcookie("expirado", "expirado", time() + 30 * 60, "/");
  header("Location: ../");
} else {
  setcookie("email", $_COOKIE['email'], time() + 30 * 60, "/");
  setcookie("idusuario", $_COOKIE['idusuario'], time() + 30 * 60, "/");
  setcookie("tipo", $_COOKIE['tipo'], time() + 30 * 60, "/");
}
