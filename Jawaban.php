<?php

$user = "admin";
$password = "admin#1234";

if ($user === "admin" && $password === "admin#12345") {
  echo "selamat datang admin";
} else {
  echo "Username/password salah";
}

$username = "user";
$password = "123user";
$role = "user";

if ($username === "admin" && $password === "admin1234" && $role === "admin") {
  echo "selamat datang admin";
} elseif ($username === "user" && $password === "123user" && $role === "user") {
  echo "selamat datang di home page";
} elseif ($role === "guest") {
  echo "selamat datang tamu";
} else {
  echo "username/password salah";
}

$bb = 60;
$tb = 174;
$umur = 16;

if ($umur == 16) {
  if ($tb > 176) {
    if ($bb > 77) {
      echo "obsitas";
    } elseif ($bb < 51) {
      echo "Kering";
    } else {
      echo "normal";
    }
  } elseif ($tb < 176 && $tb >= 166) {
    if ($bb > 77) {
      echo "obsitas";
    } elseif ($bb >= 51) {
      echo "normal";
    } else {
      echo "Kering";
    }
  }
} else {
  echo "tidak teridentifikasi";
}
