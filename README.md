# StockFlow

原生 PHP + MySQL + Bootstrap 5（MVC 结构）

## 运行
- XAMPP：把 `stockflow` 文件夹放进 `htdocs`，开启 Apache，打开 http://localhost/stockflow/
- 或者在文件夹里执行 `php -S localhost:8000`
- 需要联网（Bootstrap 从 CDN 加载）
- 测试账号：Admin `admin` / `admin123`，Staff `staff` / `staff123`（接好数据库后删掉，在 `models/User.php`）

## 分工位置
| 文件夹 | 内容 | 谁改 |
|---|---|---|
| views/, assets/ | 页面、样式、JS | Front-End |
| models/ | SQL 查询（目前是假数据） | Back-End |
| controllers/ | 处理请求、传变量给 view | Back-End |
| config/database.php | 数据库连接 | Back-End |

搜索 `TODO(Backend)` 就能找到所有要接的地方。

## 前后端约定
- Session：`$_SESSION['user'] = ['userID','username','fullName','role']`
- Dashboard 变量：`$totalProducts`, `$totalSuppliers`, `$lowStockCount`, `$recentCount`, `$recentTransactions`
- `transactionType` 的值：`IN` / `OUT`（ERD 没有规定，建表时请照这个，或一起改）
- `password` 用 `password_hash()` 储存
- 表名照 ERD：`Users`, `Suppliers`, `Categories`, `Products`, `Stock_Transactions`

## CRUD 页面
- `controllers/ResourceController.php`：五个模块的栏位设定，POST 处理处有 `TODO(Backend)`
- `views/resource/list.php`、`form.php`：共用的列表和表单
- 目前按 Save / Delete 只会提示 "Preview only"，不会储存
- 画面已按角色隐藏按钮，Controller 也挡了 Staff 进入新增 / 编辑页
- 服务器端验证还没做（backend）


