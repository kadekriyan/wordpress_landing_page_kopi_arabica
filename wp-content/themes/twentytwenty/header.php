<?php
/**
 * Header file for the Twenty Twenty WordPress default theme.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

?><!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kopi Arabica Premium | Exclusive Blend</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <style>
        :root {
            --gold-accent: #D4AF37;
            --gold-hover: #b5952f;
            --dark-bg: #0a0a0a;
            --dark-surface: #1a1a1a;
            --text-light: #f8f9fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark-bg);
            color: var(--text-light);
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .hero-section {
            background: linear-gradient(rgba(10, 10, 10, 0.7), rgba(10, 10, 10, 0.9)),
                url('https://images.unsplash.com/photo-1497935586351-b67a49e012bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            color: var(--gold-accent);
            margin-bottom: 1rem;
            letter-spacing: 2px;
        }

        .hero-subtitle {
            font-weight: 300;
            font-size: 1.2rem;
            color: #d1d1d1;
            max-width: 600px;
            margin: 0 auto 3rem auto;
            line-height: 1.8;
        }

        .btn-gold {
            background-color: var(--gold-accent);
            color: #000;
            border: none;
            border-radius: 0;
            padding: 15px 40px;
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            background-color: var(--gold-hover);
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(212, 175, 55, 0.2);
        }

        .modal-content {
            background-color: var(--dark-surface);
            border: 1px solid var(--gold-accent);
            border-radius: 0;
            color: var(--text-light);
        }

        .modal-header {
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        }

        .modal-title {
            color: var(--gold-accent);
            letter-spacing: 1px;
        }

        .btn-close-custom {
            background: transparent;
            border: none;
            color: var(--text-light);
            font-size: 1.5rem;
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0;
            color: #fff;
            padding: 12px 15px;
        }

        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: var(--gold-accent);
            color: #fff;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .form-label {
            font-weight: 400;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #aaa;
        }

        #mainNotification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            border-radius: 0;
            border-left: 4px solid var(--gold-accent);
        }

        /* --- Luxury Footer Style --- */
        footer {
            background-color: #050505;
            /* Sedikit lebih gelap dari background utama */
            border-top: 1px solid rgba(212, 175, 55, 0.15);
            /* Garis emas tipis transparan */
            font-size: 0.85rem;
            color: #777;
            /* Warna teks redup agar elegan */
            letter-spacing: 0.5px;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            color: var(--gold-accent);
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .footer-link {
            color: #aaa;
            text-decoration: none;
            transition: color 0.3s ease;
            margin: 0 10px;
        }

        .footer-link:hover {
            color: var(--gold-accent);
        }
    </style>
</head>