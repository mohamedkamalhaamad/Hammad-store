<?php
include '../backend/config/config.php';

if (empty($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$conn = include '../backend/config/db.php';

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$query = "SELECT id, name, price, discount_price, category, stock_quantity, is_active, created_at 
          FROM products 
          ORDER BY created_at DESC 
          LIMIT $limit OFFSET $offset";

$result = $conn->query($query);

// Get total count
$count_query = "SELECT COUNT(*) as total FROM products";
$count_result = $conn->query($count_query);
$count_row = $count_result->fetch_assoc();
$total_pages = ceil($count_row['total'] / $limit);

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المنتجات - لوحة التحكم</title>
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
                <a href="index.php" class="nav-item" data-page="dashboard">
                    <i class="fas fa-chart-line"></i>
                    <span>لوحة التحكم</span>
                </a>
                <a href="products.php" class="nav-item active" data-page="products">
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
                <h1>إدارة المنتجات</h1>
                <div class="header-actions">
                    <a href="add-product.php" class="btn-add">+ إضافة منتج جديد</a>
                </div>
            </header>

            <!-- Products Table -->
            <div class="dashboard-section">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>اسم المنتج</th>
                                <th>السعر</th>
                                <th>السعر بعد الخصم</th>
                                <th>الفئة</th>
                                <th>المخزون</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($product = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td>₪ <?php echo number_format($product['price'], 2); ?></td>
                                <td><?php echo $product['discount_price'] ? '₪ ' . number_format($product['discount_price'], 2) : '-'; ?></td>
                                <td><?php echo htmlspecialchars($product['category']); ?></td>
                                <td>
                                    <?php if ($product['stock_quantity'] < 10): ?>
                                        <span class="stock-warning">⚠️ <?php echo $product['stock_quantity']; ?></span>
                                    <?php else: ?>
                                        <?php echo $product['stock_quantity']; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $product['is_active'] ? 'active' : 'inactive'; ?>">
                                        <?php echo $product['is_active'] ? 'نشط' : 'معطل'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($product['created_at'])); ?></td>
                                <td>
                                    <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn-small">تعديل</a>
                                    <a href="delete-product.php?id=<?php echo $product['id']; ?>" class="btn-small btn-danger" onclick="return confirm('هل تريد حذف هذا المنتج؟');">حذف</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination" style="margin-top: 20px; text-align: center;">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>" class="pagination-link <?php echo $i == $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>
            </div>
        </main>
    </div>

    <style>
        .btn-add {
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-danger {
            background: #ff6b6b !important;
        }

        .btn-danger:hover {
            background: #ff5252 !important;
        }

        .status-active {
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-inactive {
            background: #f8d7da;
            color: #842029;
        }

        .pagination {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .pagination-link {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #667eea;
            transition: all 0.3s ease;
        }

        .pagination-link:hover,
        .pagination-link.active {
            background: #667eea;
            color: white;
        }
    </style>

    <script src="js/admin.js"></script>
</body>
</html>