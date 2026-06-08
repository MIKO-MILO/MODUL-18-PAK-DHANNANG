<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Berita</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            min-height: 100vh;
            transition: all 0.3s;
        }
        .sidebar h2 {
            padding: 20px;
            text-align: center;
            font-size: 1.5rem;
            border-bottom: 1px solid #34495e;
            margin-bottom: 0;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 15px 20px;
            border-bottom: 1px solid #34495e;
        }
        .sidebar .nav-link:hover {
            background: #34495e;
            color: white;
        }
        .sidebar .nav-link.active {
            background: #1abc9c;
            color: white;
        }
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .top-navbar {
            background: white;
            padding: 10px 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .content {
            padding: 30px;
            flex: 1;
        }
        .footer {
            background: white;
            padding: 15px;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }
    </style>
</head>
<body><!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <style>
    body {
        margin: 0;
        font-family: Arial;
        display: flex;
    }

    /* Sidebar */
    .sidebar {
        width: 220px;
        background: #2c3e50;
        color: white;
        min-height: 100vh;
    }

    .sidebar h2 {
        text-align: center;
        padding: 15px 0;
    }

    .sidebar a {
        display: block;
        padding: 12px;
        color: white;
        text-decoration: none;
    }

    .sidebar a:hover {
        background: #34495e;
    }

    .active {
        background: #1abc9c;
    }

    /* Main layout */
    .main {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    /* Content */
    .content {
        flex: 1;
        padding: 20px;
    }

    /* Footer */
    .footer {
        background: #eee;
        padding: 10px;
        text-align: center;
    }
    </style>
</head>
<body>