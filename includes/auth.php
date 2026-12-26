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

require_once __DIR__ . '/config.php';

// Require login before booking or viewing the cart
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}