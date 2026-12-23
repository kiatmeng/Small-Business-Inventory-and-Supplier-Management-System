<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Supplier.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/StockTransaction.php';

/**
 * Products / Suppliers / Categories / Transactions / Users 共用的 Controller
 * 网址：?page=products&action=index | create | edit&id=1 | delete
 */
class ResourceController
{
    private string $page;
    private array $config;

    public function __construct(string $page)
    {
        $this->page = $page;
    }

    public function handle(string $action): void
    {
        require_login();
        $this->config = $this->config();
        $isTransaction = $this->page === 'transactions';

        $allowed = $isTransaction ? ['index', 'create']
            : ($this->page === 'users' ? ['index', 'create', 'edit'] : ['index', 'create', 'edit', 'delete']);
        if (!in_array($action, $allowed, true)) {
            redirect($this->page);
        }
        // Users 整页只给 Admin；其他页面 Staff 只能看（进出货记录除外）
        if ($this->page === 'users' || ($action !== 'index' && !$isTransaction)) {
            require_admin();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!hash_equals(csrf_token(), (string) ($_POST['csrf'] ?? ''))) {
                redirect($this->page);
            }
            // TODO(Backend): 在这里做服务器端验证，然后 INSERT / UPDATE / DELETE
            //   $this->page = 哪个模块，$action = create / edit / delete
            //   进出货要同时更新 Products.quantity，userID 用 $_SESSION['user']['userID']
            $_SESSION['flash'] = 'Preview only: the database is not connected yet, so nothing was saved.';
            redirect($this->page);
        }

        $page       = $this->page;
        $config     = $this->config;
        $activePage = $this->page;

        if ($action === 'create' || $action === 'edit') {
            $record = [];
            if ($action === 'edit') {
                $matches = array_filter($config['rows'], fn ($r) => $r[$config['key']] == ($_GET['id'] ?? ''));
                $record = reset($matches) ?: null;
                if ($record === null) {
                    redirect($this->page);
                }
            }
            $pageTitle = ($action === 'edit' ? 'Edit ' : 'Add ') . $config['singular'];
            require __DIR__ . '/../views/resource/form.php';
            return;
        }

        $pageTitle = $config['title'];
        require __DIR__ . '/../views/resource/list.php';
    }

    /**
     * columns：列表显示的栏位
     * fields ：表单栏位 => [标签, 类型, 必填, 下拉选项]
     */
    private function config(): array
    {
        switch ($this->page) {
            case 'products':
                $suppliers  = array_column(Supplier::all(), 'supplierName', 'supplierID');
                $categories = array_column(Category::all(), 'categoryName', 'categoryID');
                return [
                    'title' => 'Products', 'singular' => 'Product', 'key' => 'productID', 'rows' => Product::all(),
                    'columns' => ['sku' => 'SKU', 'productName' => 'Product Name', 'categoryID' => 'Category',
                                  'supplierID' => 'Supplier', 'price' => 'Price (RM)', 'quantity' => 'Quantity',
                                  'reorderLevel' => 'Reorder Level'],
                    'lookup' => ['supplierID' => $suppliers, 'categoryID' => $categories],
                    'fields' => [
                        'productName'  => ['Product Name', 'text', true],
                        'sku'          => ['SKU', 'text', true],
                        'categoryID'   => ['Category', 'select', true, $categories],
                        'supplierID'   => ['Supplier', 'select', true, $suppliers],
                        'price'        => ['Price (RM)', 'money', true],
                        'quantity'     => ['Quantity', 'number', true],
                        'reorderLevel' => ['Reorder Level', 'number', true],
                        'description'  => ['Description', 'textarea', false],
                    ],
                ];

            case 'suppliers':
                return [
                    'title' => 'Suppliers', 'singular' => 'Supplier', 'key' => 'supplierID', 'rows' => Supplier::all(),
                    'columns' => ['supplierName' => 'Supplier Name', 'contactPerson' => 'Contact Person',
                                  'phone' => 'Phone', 'email' => 'Email', 'address' => 'Address'],
                    'fields' => [
                        'supplierName'  => ['Supplier Name', 'text', true],
                        'contactPerson' => ['Contact Person', 'text', true],
                        'phone'         => ['Phone', 'tel', true],
                        'email'         => ['Email', 'email', true],
                        'address'       => ['Address', 'textarea', false],
                    ],
                ];

            case 'categories':
                return [
                    'title' => 'Categories', 'singular' => 'Category', 'key' => 'categoryID', 'rows' => Category::all(),
                    'columns' => ['categoryName' => 'Category Name', 'description' => 'Description'],
                    'fields' => [
                        'categoryName' => ['Category Name', 'text', true],
                        'description'  => ['Description', 'textarea', false],
                    ],
                ];

            case 'users':
                return [
                    'title' => 'Users', 'singular' => 'User', 'key' => 'userID', 'rows' => User::all(),
                    'columns' => ['username' => 'Username', 'fullName' => 'Full Name', 'email' => 'Email', 'role' => 'Role'],
                    'fields' => [
                        'username' => ['Username', 'text', true],
                        'fullName' => ['Full Name', 'text', true],
                        'email'    => ['Email', 'email', true],
                        'password' => ['Password', 'password', true],
                        'role'     => ['Role', 'select', true, ['Admin' => 'Admin', 'Staff' => 'Staff']],
                    ],
                ];

            default:
                $products = [];
                $stock = [];
                foreach (Product::all() as $p) {
                    $products[$p['productID']] = $p['productName'] . ' (in stock: ' . $p['quantity'] . ')';
                    $stock[$p['productID']] = $p['quantity'];
                }
                return [
                    'title' => 'Stock Transactions', 'singular' => 'Transaction', 'key' => 'transactionID',
                    'rows' => StockTransaction::latest(100),
                    'columns' => ['transactionID' => 'Transaction ID', 'productName' => 'Product Name',
                                  'transactionType' => 'Type', 'quantity' => 'Quantity',
                                  'transactionDate' => 'Date', 'fullName' => 'User'],
                    'stock' => $stock,
                    'fields' => [
                        'productID'       => ['Product', 'select', true, $products],
                        'transactionType' => ['Type', 'select', true, ['IN' => 'Stock In', 'OUT' => 'Stock Out']],
                        'quantity'        => ['Quantity', 'positive', true],
                        'remarks'         => ['Remarks', 'textarea', false],
                    ],
                ];
        }
    }
}
