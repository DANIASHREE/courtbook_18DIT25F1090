<?php
/*
 * Full Name: DANIASHREE A/P GANESAN
 * Student Reg. Number: 18DIT25F1090
 * Class: DIT4E
 * Track & Group: SW4_G3
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

date_default_timezone_set('Asia/Kuala_Lumpur');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize cart only if it does not exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}