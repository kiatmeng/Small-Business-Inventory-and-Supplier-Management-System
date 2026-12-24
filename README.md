# StockFlow

原生 PHP + MySQL + Bootstrap 5（MVC 结构）

## 运行
- XAMPP：把 `stockflow` 文件夹放进 `htdocs`，开启 Apache，打开 http://localhost/stockflow/
- 或者在文件夹里执行 `php -S localhost:8000`
- 需要联网（Bootstrap 从 CDN 加载）
- 先在 phpMyAdmin 建立数据库 `inventory_system`，选中它，再 Import `Database/inventory_system.sql`
- 测试账号：Admin `admin01` / `Admin@123`，Staff `staff01` / `Staff@123`

## 分工位置
| 文件夹 | 内容 | 谁改 |
|---|---|---|
| views/, assets/ | 页面、样式、JS | Front-End |
| models/ | SQL 查询 | Back-End |
| controllers/ | 处理请求、传变量给 view | Back-End |
| config/database.php | 数据库连接 | Back-End |

## 前后端约定
- Session：`$_SESSION['user'] = ['userID','username','fullName','role']`
- Dashboard 变量：`$totalProducts`, `$totalSuppliers`, `$lowStockCount`, `$recentCount`, `$recentTransactions`
- `transactionType` 的值：`IN` / `OUT`（ERD 没有规定，建表时请照这个，或一起改）
- `password` 用 `password_hash()` 储存
- 表名（跟 SQL 一样用小写）：`users`, `suppliers`, `categories`, `products`, `stock_transactions`

## CRUD 页面
- `controllers/ResourceController.php`：五个模块的栏位设定，以及 POST 的新增 / 编辑 / 删除
- `views/resource/list.php`、`form.php`：共用的列表和表单
- 画面已按角色隐藏按钮，Controller 也挡了 Staff 进入新增 / 编辑页
- `config/validation.php`：服务器端验证
- 有进出货记录的产品、还有产品的供应商 / 分类不能删除（Foreign Key）


