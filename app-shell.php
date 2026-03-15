<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Al-Badar Pharmacy | Management System</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #0052CC;
            --primary-light: #4c8df5;
            --secondary: #00B087;
            --accent: #FF8A00;
            --danger: #FF4D4D;
            --bg-faded: #f4f7fa;
            --white: #FFFFFF;
            --text-dark: #1A1A1A;
            --text-muted: #6B7280;
            --sidebar-bg: #0042A5;
            --glass-white: rgba(255, 255, 255, 0.15);
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
            --shadow-lg: 0 10px 25px rgba(0,0,0,0.12);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body, html {
            font-family: 'Inter', sans-serif;
            background: var(--bg-faded);
            color: var(--text-dark);
            height: 100vh;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, .brand-name { font-family: 'Outfit', sans-serif; }

        .app-shell { display: flex; height: 100vh; width: 100vw; }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #002d72 100%);
            color: var(--white);
            display: flex;
            flex-direction: column;
            padding: 30px 20px;
            position: relative;
            z-index: 10;
        }

        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 40px; padding: 0 10px; }
        .brand-logo {
            width: 40px; height: 40px; background: var(--white); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: var(--primary); font-size: 1.5rem; box-shadow: var(--shadow-md);
        }
        .brand-name { font-size: 1.25rem; font-weight: 700; letter-spacing: -0.5px; }

        .nav-menu { display: flex; flex-direction: column; gap: 8px; }
        .nav-link {
            display: flex; align-items: center; gap: 12px; padding: 14px 16px;
            color: rgba(255, 255, 255, 0.7); text-decoration: none; border-radius: 12px;
            transition: var(--transition); font-weight: 500; cursor: pointer;
        }
        .nav-link i { font-size: 1.1rem; width: 24px; text-align: center; }
        .nav-link:hover { color: var(--white); background: var(--glass-white); transform: translateX(4px); }
        .nav-link.active { color: var(--white); background: var(--secondary); box-shadow: 0 4px 15px rgba(0, 176, 135, 0.4); }

        .sidebar-footer { margin-top: auto; text-align: center; padding: 20px; background: var(--glass-white); border-radius: 16px; font-size: 0.8rem; }

        /* Main Content */
        .main-container { flex: 1; display: flex; flex-direction: column; overflow: hidden; }

        .top-header {
            height: 80px; background: var(--white); display: flex; align-items: center;
            justify-content: space-between; padding: 0 40px; box-shadow: var(--shadow-sm); z-index: 5;
        }

        .search-container { position: relative; width: 500px; transition: var(--transition); }
        .search-container i { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
        .search-input {
            width: 100%; padding: 12px 20px 12px 50px; border-radius: 50px;
            border: 1px solid #E5E7EB; background: #F9FAFB; font-size: 0.95rem;
            outline: none; transition: var(--transition);
        }
        .search-input:focus { border-color: var(--primary); background: var(--white); box-shadow: 0 0 0 4px rgba(0, 82, 204, 0.1); }

        .header-actions { display: flex; align-items: center; gap: 24px; }
        .user-profile { display: flex; align-items: center; gap: 12px; padding: 8px 16px; background: #F3F4F6; border-radius: 50px; cursor: pointer; }
        .avatar { width: 32px; height: 32px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.85rem; }

        /* Content Area */
        .content-area { flex: 1; padding: 30px 40px; overflow-y: auto; display: none; }
        .content-area.active { display: block; animation: fadeIn 0.4s ease forwards; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-size: 1.8rem; font-weight: 700; color: var(--text-dark); }

        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-bottom: 40px; }
        .stat-card { background: var(--white); padding: 24px; border-radius: 20px; box-shadow: var(--shadow-md); border: 1px solid #F3F4F6; transition: var(--transition); }
        .stat-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
        .stat-icon { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
        .blue { background: rgba(0, 82, 204, 0.1); color: var(--primary); }
        .green { background: rgba(0, 176, 135, 0.1); color: var(--secondary); }
        .red { background: rgba(255, 77, 77, 0.1); color: var(--danger); }

        /* Generic Table Card */
        .card { background: var(--white); border-radius: 20px; box-shadow: var(--shadow-md); border: 1px solid #F3F4F6; overflow: hidden; }
        .card-header { padding: 24px 30px; border-bottom: 1px solid #F3F4F6; display: flex; justify-content: space-between; align-items: center; }
        .card-title { font-weight: 600; font-size: 1.1rem; }
        
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th { background: #F9FAFB; text-align: left; padding: 16px 30px; font-size: 0.85rem; text-transform: uppercase; color: var(--text-muted); font-weight: 600; }
        .data-table td { padding: 18px 30px; border-bottom: 1px solid #F3F4F6; font-size: 0.95rem; }

        .badge { padding: 6px 12px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
        .badge-success { background: #E1F7F1; color: #008162; }
        .badge-warning { background: #FFF4E5; color: #B26200; }

        /* POS UI Specific */
        .pos-container { display: grid; grid-template-columns: 1fr 350px; gap: 30px; height: 100%; }
        .billing-cart { background: var(--white); border-radius: 20px; padding: 25px; box-shadow: var(--shadow-lg); display: flex; flex-direction: column; gap: 20px; }
        .cart-items { flex: 1; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding-bottom: 15px; border-bottom: 1px solid #eee; }
        .cart-total { padding-top: 20px; border-top: 2px solid var(--bg-faded); }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-weight: 500; }
        .total-amount { font-size: 1.5rem; font-weight: 700; color: var(--primary); }
        .btn-checkout { width: 100%; padding: 16px; background: var(--primary); color: white; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: var(--transition); }
        .btn-checkout:hover { background: #0042a5; transform: scale(1.02); }

        /* FAB */
        .fab { position: fixed; bottom: 40px; right: 40px; background: var(--secondary); color: white; padding: 16px 32px; border-radius: 50px; box-shadow: 0 10px 30px rgba(0, 176, 135, 0.4); cursor: pointer; font-weight: 600; display: flex; align-items: center; gap: 12px; transition: var(--transition); z-index: 100; border: none; }
        .fab:hover { transform: translateY(-5px) scale(1.05); }

    </style>
</head>
<body>

<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo"><i class="fas fa-prescription-bottle-medical"></i></div>
            <div class="brand-name">Al-Badar System</div>
        </div>
        <nav class="nav-menu">
            <div class="nav-link active" data-target="dashboard"><i class="fas fa-th-large"></i><span>Dashboard</span></div>
            <div class="nav-link" data-target="pos"><i class="fas fa-file-invoice-dollar"></i><span>POS / Billing</span></div>
            <div class="nav-link" data-target="inventory"><i class="fas fa-boxes-stacked"></i><span>Inventory</span></div>
            <div class="nav-link" data-target="prescriptions"><i class="fas fa-notes-medical"></i><span>Prescriptions</span></div>
            <div class="nav-link" data-target="reports"><i class="fas fa-chart-line"></i><span>Reports</span></div>
        </nav>
        <div class="sidebar-footer">Designed and Developed by <strong>Sikandar Hayat Baba</strong></div>
    </aside>

    <main class="main-container">
        <header class="top-header">
            <div class="search-container">
                <i class="fas fa-search"></i>
                <input type="text" class="search-input" placeholder="Search for medicines, generics, or invoices...">
            </div>
            <div class="header-actions">
                <div class="location-info" style="text-align: right;">
                    <div style="font-size: 0.75rem; color: var(--text-muted);">Opposite BVH Bahawalpur</div>
                    <div style="font-weight: 600; font-size: 0.9rem;">0309987642</div>
                </div>
                <div class="user-profile"><div class="avatar">SB</div><span style="font-weight: 500; font-size: 0.9rem;">Sikandar</span></div>
            </div>
        </header>

        <!-- DASHBOARD MODULE -->
        <section id="dashboard" class="content-area active">
            <div class="page-header"><h1>Overview Dashboard</h1></div>
            <div class="stats-grid">
                <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-coins"></i></div><div class="stat-info"><div class="label">Today's Sales</div><div class="value">Rs. 42,500</div></div></div>
                <div class="stat-card"><div class="stat-icon red"><i class="fas fa-calendar-times"></i></div><div class="stat-info"><div class="label">Expiring Soon</div><div class="value">12 Items</div></div></div>
                <div class="stat-card"><div class="stat-icon green"><i class="fas fa-file-prescription"></i></div><div class="stat-info"><div class="label">New Prescriptions</div><div class="value">08 Today</div></div></div>
            </div>
            <div class="card">
                <div class="card-header"><div class="card-title">Recent Inventory Activity</div></div>
                <table class="data-table">
                    <thead><tr><th>Medicine Name</th><th>Generic</th><th>Stock</th><th>Expiry</th><th>Status</th></tr></thead>
                    <tbody>
                        <tr><td><strong>Panadol 500mg</strong></td><td>Paracetamol</td><td>150 Tabs</td><td>Dec 2026</td><td><span class="badge badge-success">In Stock</span></td></tr>
                        <tr><td><strong>Augmentin 625mg</strong></td><td>Amoxicillin</td><td>45 Packs</td><td>Aug 2025</td><td><span class="badge badge-success">In Stock</span></td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- POS MODULE -->
        <section id="pos" class="content-area">
            <div class="page-header"><h1>Point of Sale</h1></div>
            <div class="pos-container">
                <div class="card">
                    <div class="card-header"><div class="card-title">Product Selection</div></div>
                    <div style="padding: 20px;">
                        <input type="text" class="search-input" placeholder="Scan Barcode or Search Item..." style="margin-bottom: 20px;">
                        <table class="data-table">
                            <thead><tr><th>Item</th><th>Price</th><th>Stock</th><th>Add</th></tr></thead>
                            <tbody>
                                <tr><td>Surbex-Z Tab</td><td>Rs. 250</td><td>80</td><td><button class="badge badge-success" style="border:none; cursor:pointer;">+</button></td></tr>
                                <tr><td>Disprin 300mg</td><td>Rs. 15</td><td>500</td><td><button class="badge badge-success" style="border:none; cursor:pointer;">+</button></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="billing-cart">
                    <h3 style="margin-bottom: 10px;">Current Bill</h3>
                    <div class="cart-items">
                        <div class="cart-item"><div><strong>Panadol (2x)</strong><br><small>Rs. 10.00 each</small></div><div>Rs. 20.00</div></div>
                        <div class="cart-item"><div><strong>Augmentin (1x)</strong><br><small>Rs. 650.00 each</small></div><div>Rs. 650.00</div></div>
                    </div>
                    <div class="cart-total">
                        <div class="total-row"><span>Subtotal (items)</span><span>Rs. 670.00</span></div>
                        <div class="total-row"><span>Tax (0%)</span><span>Rs. 0.00</span></div>
                        <div class="total-row" style="margin-top: 15px;"><span style="font-size: 1.1rem;">Grand Total</span><span class="total-amount">Rs. 670.00</span></div>
                    </div>
                    <button class="btn-checkout">Generate Invoice <i class="fas fa-print" style="margin-left: 10px;"></i></button>
                </div>
            </div>
        </section>

        <!-- INVENTORY MODULE -->
        <section id="inventory" class="content-area">
            <div class="page-header"><h1>Inventory Management</h1></div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Stock Registry</div>
                    <button class="btn-checkout" style="width: auto; padding: 10px 20px;">+ Add New Medicine</button>
                </div>
                <table class="data-table">
                    <thead><tr><th>ID</th><th>Medicine Name</th><th>Batch</th><th>Stock</th><th>Expiry</th><th>Price</th><th>Action</th></tr></thead>
                    <tbody>
                        <tr><td>BM-101</td><td><strong>Panadol 500mg</strong></td><td>B2345</td><td>150</td><td>2026-12-01</td><td>Rs. 5.00</td><td><i class="fas fa-ellipsis-v"></i></td></tr>
                        <tr><td>BM-202</td><td><strong>Augmentin 625mg</strong></td><td>A8871</td><td>45</td><td>2025-08-15</td><td>Rs. 650.00</td><td><i class="fas fa-ellipsis-v"></i></td></tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<button class="fab"><i class="fas fa-plus"></i><span>New Prescription</span></button>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Navigation SPA Switching
        $('.nav-link').on('click', function() {
            const target = $(this).data('target');
            $('.nav-link').removeClass('active');
            $(this).addClass('active');
            
            $('.content-area').removeClass('active');
            $('#' + target).addClass('active');
        });

        // Search highlight simulation
        $('.search-input').on('focus', function() { $(this).parent().css('width', '600px'); }).on('blur', function() { $(this).parent().css('width', '500px'); });

        // Checkout alert
        $('.btn-checkout').on('click', function() {
            if($(this).closest('.billing-cart').length) {
                alert('Processing Invoice... Printing Receipt.');
            } else {
                alert('Opening Add Medicine Dialog...');
            }
        });

        // FAB Handler
        $('.fab').on('click', function() { alert('Prescription Upload Module Opening...'); });
    });
</script>

</body>
</html>
