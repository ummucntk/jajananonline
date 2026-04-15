<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
    <title>🌸 HELFINAJAYA - Jajanan Online Pink 🌸</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
        --primary: #7ec8ff;
        --primary-dark: #4da6ff;
        --primary-light: #bfe7ff;
        --secondary: #9ed8ff;
        --success: #b6e3ff;
        --danger: #ff8a8a;
        --warning: #d6f0ff;
        --info: #e6f7ff;
        --light: #f8fcff;
        --dark: #4b5d6b;
        --gray: #6f8190;
        --light-gray: #eaf6ff;
        --pink-soft: #dff3ff;
        --pink-blush: #cfeeff;
        --pink-pastel: #bfe7ff;
        --border-radius: 16px;
        --box-shadow: 0 12px 30px rgba(126, 200, 255, 0.20);
        --box-shadow-hover: 0 18px 40px rgba(77, 166, 255, 0.25);
        --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(145deg, #f5fbff 0%, #eaf6ff 100%);
            color: var(--dark);
            min-height: 100vh;
            line-height: 1.7;
            position: relative;
        }
        
        body::before {
            content: "🌸";
            position: fixed;
            top: 20px;
            left: 20px;
            font-size: 24px;
            opacity: 0.3;
            color: var(--primary);
            animation: float 6s ease-in-out infinite;
            z-index: 999;
        }
        
        body::after {
            content: "🌸";
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 32px;
            opacity: 0.3;
            color: var(--primary);
            animation: float 8s ease-in-out infinite;
            z-index: 999;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }
        
        .navbar {
            background: linear-gradient(105deg, #7ec8ff 0%, #9ed8ff 50%, #bfe7ff 100%);
            color: white;
            padding: 18px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 25px rgba(255, 158, 181, 0.35);
            position: sticky;
            top: 0;
            z-index: 1000;
            flex-wrap: wrap;
            backdrop-filter: blur(10px);
            border-bottom: 2px solid rgba(255, 255, 255, 0.4);
        }
        
        .navbar-brand {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 2.2rem;
            display: flex;
            align-items: center;
            gap: 14px;
            text-shadow: 2px 2px 0 rgba(255, 107, 139, 0.2);
            letter-spacing: 2px;
        }
        
        .navbar-brand i {
            font-size: 2rem;
            filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.1));
        }
        
        .navbar-nav {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 50px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 0.95rem;
        }
        
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
        }
        
        .nav-link.active {
            background: white;
            color: var(--primary-dark);
            border: 1px solid white;
        }
        
        .cart-badge {
            background: white;
            color: var(--primary-dark);
            border-radius: 50px;
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        /* Search Styles */
        .search-container {
            position: relative;
        }
        
        .search-form {
            display: flex;
        }
        
        .search-box {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            padding: 5px 20px;
            transition: var(--transition);
            border: 2px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
        }
        
        .search-box:focus-within {
            background: rgba(255, 255, 255, 0.3);
            border-color: white;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
        }
        
        .search-input {
            background: transparent;
            border: none;
            color: white;
            padding: 10px 0;
            width: 200px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
        }
        
        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 300;
        }
        
        .search-input:focus {
            outline: none;
        }
        
        .search-btn {
            background: transparent;
            border: none;
            color: white;
            cursor: pointer;
            padding: 0 8px;
            font-size: 1.1rem;
            transition: var(--transition);
        }
        
        .search-btn:hover {
            transform: scale(1.2);
        }
        
        .search-clear {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            padding: 0 8px;
            transition: var(--transition);
            font-size: 1.1rem;
        }
        
        .search-clear:hover {
            color: white;
            transform: scale(1.2);
        }
        
        /* Search Results Info */
        .search-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            padding: 18px 25px;
            background: white;
            border-radius: 50px;
            box-shadow: 0 6px 20px rgba(255, 133, 162, 0.12);
            flex-wrap: wrap;
            gap: 15px;
            border: 2px solid var(--pink-blush);
        }
        
        .search-results {
            font-size: 1rem;
            color: var(--dark);
        }
        
        .search-results i {
            color: var(--primary);
            margin-right: 8px;
        }
        
        .clear-search-btn {
            padding: 10px 22px;
            background: var(--light-gray);
            color: var(--dark);
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }
        
        .clear-search-btn:hover {
            background: var(--pink-pastel);
            transform: translateY(-2px);
        }
        
        /* Flash Message */
        .flash-message {
            padding: 18px 25px;
            border-radius: 50px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            animation: slideDown 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 2px solid rgba(255,255,255,0.5);
            backdrop-filter: blur(5px);
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .flash-message.success {
            background: linear-gradient(145deg, #eef8ff, #dff3ff);
            color: #5c4e4e;
            border-left: 8px solid var(--primary);
        }
        
        .flash-message.error {
            background: linear-gradient(145deg, #ffe9e9, #ffe0e0);
            color: #5c4e4e;
            border-left: 8px solid var(--danger);
        }
        
        .flash-message.info {
            background: linear-gradient(145deg, #ffeef2, #ffe6ec);
            color: #5c4e4e;
            border-left: 8px solid var(--secondary);
        }
        
        .flash-close {
            background: rgba(255,255,255,0.5);
            border: none;
            font-size: 1.3rem;
            cursor: pointer;
            color: var(--dark);
            padding: 0 12px;
            border-radius: 50px;
            transition: var(--transition);
        }
        
        .flash-close:hover {
            background: rgba(255,255,255,0.8);
            transform: rotate(90deg);
        }
        
        .container {
            max-width: 1300px;
            margin: 50px auto;
            padding: 0 25px;
        }
        
        /* Category Filter */
        .category-filter {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .category-btn {
            padding: 12px 28px;
            border: none;
            border-radius: 50px;
            background: white;
            color: var(--dark);
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(255, 133, 162, 0.15);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
            border: 2px solid transparent;
        }
        
        .category-btn:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 12px 25px rgba(255, 133, 162, 0.25);
            background: var(--pink-soft);
            border-color: var(--primary-light);
        }
        
        .category-btn.active {
            background: linear-gradient(145deg, var(--primary), var(--secondary));
            color: white;
            border: 2px solid white;
        }
        
        /* Page Header */
        .page-header {
            margin-bottom: 40px;
        }
        
    .page-title {
        font-family: 'Poppins', sans-serif;
        font-size: 2.3rem;
        font-weight: 700;
        color: #6d5555;
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
        text-shadow: 2px 2px 0 rgba(255, 133, 162, 0.1);
    }
        
        .page-title i {
            color: var(--primary);
            font-size: 2.8rem;
        }
        
        /* Cards Grid */
        .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
    }

        .card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--box-shadow);
        transition: var(--transition);
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 1px solid var(--pink-blush);
        position: relative;

        }
        
        .card::before {
            content: "🍽️";
            position: absolute;
            top: 15px;
            left: 15px;
            font-size: 20px;
            opacity: 0.5;
            z-index: 2;
        }
        
        .card:hover {
            transform: translateY(-15px);
            box-shadow: var(--box-shadow-hover);
            border-color: var(--primary-light);
        }
        .card-img-container {
        position: relative;
        overflow: hidden;
        padding-top: 50%;
    }
        
        .card-img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }
        
        .card:hover .card-img {
            transform: scale(1.1);
        }
        
        .card-out-of-stock {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 107, 107, 0.95);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            z-index: 3;
            backdrop-filter: blur(3px);
            border: 2px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        
        .card-body {
        font-family: 'Verdana', sans-serif;
        padding: 15px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        background: linear-gradient(to bottom, white, #fff9fb);
    }
            
        .card-category {
            font-family: 'Poppins', sans-serif;
            display: inline-block;
            padding: 6px 18px;
            background: var(--pink-soft);
            border-radius: 50px;
            font-size: 0.75rem;
            margin-bottom: 15px;
            align-self: flex-start;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--primary-dark);
            border: 1px solid var(--primary-light);
        }
        
            .card-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 6px;
        color: var(--dark);
        line-height: 1.3;
    }
        
        .card-description {
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .card-price {
        font-family: 'Montserrat', sans-serif;
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--primary);
        margin-bottom: 6px;
        letter-spacing: -0.5px;
    }
        
        .card-stock {
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        /* Buttons */
       .btn {
        display: inline-block;
        padding: 10px 18px;
        border-radius: 30px;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        transition: var(--transition);
        border: none;
        font-family: 'Poppins', sans-serif;
        font-size: 0.85rem;
        text-decoration: none;
        line-height: 1;
        letter-spacing: 0.5px;
    }
            
        .btn-primary {
            background: linear-gradient(145deg, var(--primary), var(--secondary));
            color: white;
            box-shadow: 0 8px 18px rgba(255, 133, 162, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(255, 107, 139, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(145deg, #ffc2c7, #ffb3ba);
            color: var(--dark);
            box-shadow: 0 8px 18px rgba(255, 194, 199, 0.4);
        }
        
        .btn-success:hover {
            background: linear-gradient(145deg, #ffb3ba, #ffa5ad);
            transform: translateY(-4px);
        }
        
        .btn-danger {
            background: linear-gradient(145deg, var(--danger), #ff7a7a);
            color: white;
        }
        
        .btn-danger:hover {
            background: linear-gradient(145deg, #ff7a7a, #ff6b6b);
            transform: translateY(-4px);
        }
        
        .btn-warning {
            background: linear-gradient(145deg, var(--warning), #ffb3b3);
            color: var(--dark);
        }
        
        .btn-warning:hover {
            background: linear-gradient(145deg, #ffb3b3, #ffa6a6);
            transform: translateY(-4px);
        }
        
        .btn-info {
            background: linear-gradient(145deg, var(--info), #ffc7c7);
            color: var(--dark);
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-4px);
        }
        
        .btn-sm {
            padding: 10px 20px;
            font-size: 0.85rem;
        }
        
        .btn-block {
            display: block;
            width: 100%;
        }
        
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        /* Tables */
        .table-responsive {
            overflow-x: auto;
            margin-bottom: 25px;
            border-radius: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }
        
        th, td {
            padding: 18px;
            text-align: left;
            border-bottom: 1px solid var(--pink-blush);
        }
        
        th {
            background: linear-gradient(145deg, var(--primary), var(--secondary));
            color: white;
            font-weight: 600;
            white-space: nowrap;
            font-size: 0.95rem;
        }
        
        tr:hover {
            background-color: var(--pink-soft);
        }
        
        /* Forms */
        .form-group {
            margin-bottom: 22px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark);
            font-size: 0.95rem;
        }
        
        .form-control {
            width: 100%;
            padding: 14px 20px;
            border: 2px solid var(--pink-blush);
            border-radius: 50px;
            font-size: 0.95rem;
            transition: var(--transition);
            font-family: 'Poppins', sans-serif;
            background: white;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 5px rgba(255, 133, 162, 0.15);
            transform: scale(1.01);
        }
        
        textarea.form-control {
            border-radius: 25px;
            resize: vertical;
            min-height: 120px;
        }
        
        /* Status Badges */
        .badge {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid rgba(255,255,255,0.3);
        }
        
        .badge-pending {
            background: linear-gradient(145deg, #ffe6f0, #ffd9e6);
            color: var(--primary-dark);
            border: 1px solid var(--primary-light);
        }
        
        .badge-processed {
            background: linear-gradient(145deg, #ffe6f0, #ffd9e6);
            color: var(--secondary);
        }
        
        .badge-completed {
            background: linear-gradient(145deg, #e8f5e9, #c8e6c9);
            color: #2e7d32;
        }
        
        .badge-cancelled {
            background: linear-gradient(145deg, #ffebee, #ffcdd2);
            color: #c62828;
        }
        
        /* Order Card */
        .order-card {
            background: white;
            border-radius: 30px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: var(--box-shadow);
            border: 1px solid var(--pink-blush);
            position: relative;
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
            padding-bottom: 20px;
            border-bottom: 2px dashed var(--pink-blush);
        }
        
        .order-id {
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--primary);
            font-family: monospace;
            background: var(--pink-soft);
            padding: 8px 20px;
            border-radius: 50px;
            display: inline-block;
        }
        
        .order-date {
            color: var(--gray);
            font-size: 0.9rem;
            margin-top: 5px;
        }
        
        .order-items {
            margin-bottom: 20px;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px dashed var(--pink-blush);
        }
        
        .order-total {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--primary);
            text-align: right;
            margin-top: 20px;
            background: var(--pink-soft);
            padding: 15px 25px;
            border-radius: 50px;
            display: inline-block;
            float: right;
        }
        
        /* Empty States */
        .empty-state {
            text-align: center;
            padding: 80px 30px;
            background: white;
            border-radius: 40px;
            box-shadow: var(--box-shadow);
            border: 2px dashed var(--pink-blush);
        }
        
        .empty-state i {
            font-size: 5rem;
            color: var(--primary-light);
            margin-bottom: 25px;
            opacity: 0.7;
        }
        
        .empty-state h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--dark);
        }
        
        /* Admin Panel */
        .admin-panel {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        
        /* Login Container */
        .login-container {
            max-width: 450px;
            margin: 60px auto;
            background: white;
            padding: 50px;
            border-radius: 40px;
            box-shadow: var(--box-shadow-hover);
            border: 1px solid var(--pink-blush);
            text-align: center;
            position: relative;
        }
        
        .login-container::before {
            content: "🌸";
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 50px;
            background: white;
            padding: 10px 30px;
            border-radius: 50px;
            box-shadow: 0 5px 20px rgba(255,133,162,0.2);
            color: var(--primary);
        }
        
        .login-icon {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 25px;
            background: var(--pink-soft);
            width: 100px;
            height: 100px;
            line-height: 100px;
            border-radius: 50%;
            margin: 0 auto 25px;
            box-shadow: 0 10px 25px rgba(255,133,162,0.2);
        }
        
        .login-title {
            font-family: 'Dancing Script', cursive;
            font-size: 2.2rem;
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .login-subtitle {
            color: var(--gray);
            margin-bottom: 35px;
            font-size: 1rem;
        }
        
        .login-form {
            text-align: left;
        }
        
        .login-footer {
            margin-top: 35px;
            padding-top: 25px;
            border-top: 2px dashed var(--pink-blush);
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        /* Footer */
        .footer {
            background: linear-gradient(145deg, white, #f0f9ff);
            color: var(--gray);
            text-align: center;
            padding: 40px 20px;
            margin-top: 80px;
            border-top: 3px solid var(--pink-blush);
            position: relative;
        }
        
        .footer::before {
            content: "🌸🍽️🌸";
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 5px 30px;
            border-radius: 50px;
            color: var(--primary);
            font-size: 1.2rem;
            box-shadow: 0 5px 15px rgba(255,133,162,0.1);
        }
        
        /* WhatsApp Button */
        .wa-float {
            position: fixed;
            bottom: 40px;
            left: 40px;
            background: linear-gradient(145deg, #25d366, #128C7E);
            color: white;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
            transition: var(--transition);
            z-index: 999;
            border: 4px solid white;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.5); }
            70% { box-shadow: 0 0 0 20px rgba(37, 211, 102, 0); }
            100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
        }
        
        .wa-float:hover {
            transform: scale(1.15) rotate(5deg);
            box-shadow: 0 15px 40px rgba(37, 211, 102, 0.6);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .navbar { flex-direction: column; gap: 18px; }
            .navbar-nav { width: 100%; justify-content: center; }
            .search-container { width: 100%; }
            .search-box { width: 100%; }
            .search-input { width: 100%; }
            .admin-panel { grid-template-columns: 1fr; gap: 35px; }
            .page-title { font-size: 2.5rem; }
        }
        
        @media (max-width: 768px) {
            .navbar-brand { font-size: 1.8rem; }
            .navbar-nav { flex-direction: column; align-items: stretch; }
            .nav-link { justify-content: center; }
            .page-title { font-size: 2rem; }
            .grid { grid-template-columns: 1fr; }
            .order-header { flex-direction: column; align-items: flex-start; }
            .order-total { float: none; display: block; text-align: center; }
        }
        
        @media (max-width: 576px) {
            .container { padding: 0 20px; margin: 30px auto; }
            .btn { padding: 12px 24px; }
            th, td { padding: 12px 10px; font-size: 0.85rem; }
            .login-container { padding: 40px 25px; margin: 40px 20px; }
        }
    </style>
</head>
<body>

<!-- Floating WhatsApp Button untuk Notifikasi -->
<?php if($last_wa_url): ?>
    <a href="<?= $last_wa_url ?>" target="_blank" class="wa-float" title="Kirim Notifikasi ke Admin">
        <i class="fab fa-whatsapp"></i>
    </a>
    <script>
        // Auto redirect ke WhatsApp setelah 2 detik
        setTimeout(function() {
            window.open('<?= $last_wa_url ?>', '_blank');
        }, 2000);
    </script>
<?php endif; ?>

<!-- Navigation -->
<div class="navbar">
    <div class="navbar-brand">
        <i class="fas fa-utensils"></i>
        <span>HELFINAJAYA</span>
    </div>
    <div class="navbar-nav">
        <!-- Form Pencarian -->
        <div class="search-container">
            <form method="get" action="" class="search-form">
                <input type="hidden" name="page" value="<?= htmlspecialchars($page) ?>">
                <div class="search-box">
                    <input type="text" name="search" placeholder="Cari menu..." 
                           value="<?= htmlspecialchars($searchQuery) ?>" 
                           class="search-input">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                    <?php if($searchQuery !== ''): ?>
                    <a href="?page=<?= urlencode($page) ?>" class="search-clear" title="Hapus pencarian">
                        <i class="fas fa-times"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <a href="?page=menu" class="nav-link <?= $page == 'menu' ? 'active' : '' ?>">
            <i class="fas fa-bars"></i> Menu
        </a>
        <a href="?page=minuman" class="nav-link <?= $page == 'minuman' ? 'active' : '' ?>">
            <i class="fas fa-glass-martini-alt"></i> Minuman
        </a>
        <a href="?page=cart" class="nav-link <?= $page == 'cart' ? 'active' : '' ?>">
            <i class="fas fa-shopping-cart"></i> Keranjang
            <?php if(!empty($cart)): ?>
                <span class="cart-badge"><?= count($cart) ?></span>
            <?php endif; ?>
        </a>
        <a href="?page=orders" class="nav-link <?= $page == 'orders' ? 'active' : '' ?>">
            <i class="fas fa-history"></i> Riwayat
        </a>
        <?php if($_SESSION['admin_logged_in']): ?>
            <a href="?page=admin" class="nav-link <?= $page == 'admin' ? 'active' : '' ?>">
                <i class="fas fa-user-cog"></i> Admin
            </a>
            <?php if($page == 'admin'): ?>
            <a href="?page=admin_orders" class="nav-link <?= $page == 'admin_orders' ? 'active' : '' ?>">
                <i class="fas fa-truck"></i> Pesanan
            </a>
            <?php endif; ?>
            <a href="?logout=1" class="nav-link" onclick="return confirm('Yakin ingin logout?')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        <?php else: ?>
            <a href="?page=login" class="nav-link <?= $page == 'login' ? 'active' : '' ?>">
                <i class="fas fa-lock"></i> Login Admin
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Main Content -->
<div class="container">

<?php if($flash_message): ?>
    <div class="flash-message <?= $flash_message['type'] ?>">
        <div>
            <?php if($flash_message['type'] == 'success'): ?>
                <i class="fas fa-check-circle" style="margin-right: 10px; color: var(--primary);"></i>
            <?php elseif($flash_message['type'] == 'error'): ?>
                <i class="fas fa-exclamation-circle" style="margin-right: 10px; color: var(--danger);"></i>
            <?php else: ?>
                <i class="fas fa-info-circle" style="margin-right: 10px; color: var(--secondary);"></i>
            <?php endif; ?>
            <?= htmlspecialchars($flash_message['text']) ?>
        </div>
        <button class="flash-close" onclick="this.parentElement.remove()">&times;</button>
    </div>
<?php endif; ?>