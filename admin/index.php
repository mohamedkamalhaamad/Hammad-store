<?php
include '../backend/config/config.php';

// Check if admin is logged in
if (empty($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$conn = include '../backend/config/db.php';

// Get dashboard statistics
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM users WHERE user_type = 'customer') as total_customers,
    (SELECT COUNT(*) FROM products) as total_products,
    (SELECT COUNT(*) FROM orders) as total_orders,
    (SELECT SUM(total_amount) FROM orders WHERE status = 'delivered') as total_revenue,
    (SELECT COUNT(*) FROM orders WHERE status = 'pending') as pending_orders";

$stats = $conn->query($stats_query)->fetch_assoc();

// Get recent orders
$recent_orders_query = "SELECT o.id, o.order_number, o.total_amount, o.status, o.created_at, u.first_name, u.email 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        ORDER BY o.created_at DESC 
                        LIMIT 10";
$recent_orders = $conn->query($recent_orders_query);

// Get low stock products
$low_stock_query = "SELECT id, name, stock_quantity FROM products WHERE stock_quantity < 10 LIMIT 5";
$low_stock = $conn->query($low_stock_query);

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - متجر حمّاد</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>متجر حمّاد</h2>
                <p class="user-name">مرحباً <?php echo $_SESSION['first_name']; ?></p>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item active" data-page="dashboard">
                    <i class="fas fa-chart-line"></i>
                    <span>لوحة التحكم</span>
                </a>
                <a href="products.php" class="nav-item" data-page="products">
                    <i class="fas fa-box"></i>
                    <span>المنتجات</span>
                </a>
                <a href="orders.php" class="nav-item" data-page="orders">
                    <i class="fas fa-shopping-cart"></i>
                    <span>الطلبات</span>
                </a>
                <a href="users.php" class="nav-item" data-page="users">
                    <i class="fas fa-users"></i>
                    <span>المستخدمون</span>
                </a>
                <a href="reports.php" class="nav-item" data-page="reports">
                    <i class="fas fa-file-alt"></i>
                    <span>التقارير</span>
                </a>
                <hr>
                <a href="../backend/api/auth/logout.php" class="nav-item logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>تسجيل خروج</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="admin-header">
                <h1>لوحة التحكم</h1>
                <div class="header-actions">
                    <div class="search-box">
                        <input type="text" placeholder="بحث...">
                        <i class="fas fa-search"></i>
                    </div>
                    <button class="btn-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-count">3</span>
                    </button>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Statistics Cards -->
                <section class="stats-section">
                    <div class="stat-card">
                        <div class="stat-icon revenue">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-info">
                            <h3>إجمالي الإيرادات</h3>
                            <p class="stat-value">₪ <?php echo number_format($stats['total_revenue'] ?? 0, 2); ?></p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon orders">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-info">
                            <h3>إجمالي الطلبات</h3>
                            <p class="stat-value"><?php echo $stats['total_orders']; ?></p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon products">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-info">
                            <h3>المنتجات</h3>
                            <p class="stat-value"><?php echo $stats['total_products']; ?></p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon customers">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3>العملاء</h3>
                            <p class="stat-value"><?php echo $stats['total_customers']; ?></p>
                        </div>
                    </div>
                </section>

                <!-- Recent Orders -->
                <section class="dashboard-section">
                    <div class="section-header">
                        <h2>الطلبات الأخيرة</h2>
                        <a href="orders.php" class="link-view-all">عرض الكل</a>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>رقم الطلب</th>
                                    <th>العميل</th>
                                    <th>ال��بلغ</th>
                                    <th>الحالة</th>
                                    <th>التاريخ</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = $recent_orders->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $order['order_number']; ?></td>
                                    <td><?php echo $order['first_name']; ?></td>
                                    <td>₪ <?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td><span class="status-badge status-<?php echo $order['status']; ?>"><?php echo $order['status']; ?></span></td>
                                    <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn-small">عرض</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Low Stock Products -->
                <section class="dashboard-section">
                    <div class="section-header">
                        <h2>المنتجات بأسهم منخفضة</h2>
                        <a href="products.php" class="link-view-all">إدارة المخزون</a>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>اسم المنتج</th>
                                    <th>الكمية المتبقية</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($product = $low_stock->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $product['name']; ?></td>
                                    <td>
                                        <span class="stock-warning">⚠️ <?php echo $product['stock_quantity']; ?></span>
                                    </td>
                                    <td>
                                        <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn-small">تحديث</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="js/admin.js"></script>
</body>
</html>