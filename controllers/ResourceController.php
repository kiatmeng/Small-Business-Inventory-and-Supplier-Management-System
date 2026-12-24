<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Supplier.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/StockTransaction.php';
require_once __DIR__ . '/../config/validation.php';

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

        $id     = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $record = [];
        $errors = [];

        // 编辑 / 删除前，先确认这笔资料存在
        if ($action === 'edit' || $action === 'delete') {
            $record = $this->model()::find($id);
            if ($record === null) {
                flash($this->config['singular'] . ' not found.', 'danger');
                redirect($this->page);
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!hash_equals(csrf_token(), (string) ($_POST['csrf'] ?? ''))) {
                flash('Your session expired. Please try again.', 'danger');
                redirect($this->page);
            }
            if ($action === 'delete') {
                $this->delete($id);
            }
            if ($action === 'create' || $action === 'edit') {
                $data   = $this->input();
                $errors = $this->save($action, $id, $data);   // 成功会直接跳回列表
                $record = array_merge($record, $data);        // 失败就保留用户刚才填的资料
            }
        }

        $page       = $this->page;
        $config     = $this->config;
        $activePage = $this->page;

        if ($action === 'create' || $action === 'edit') {
            $isEdit    = $action === 'edit';
            $pageTitle = ($action === 'edit' ? 'Edit ' : 'Add ') . $config['singular'];
            require __DIR__ . '/../views/resource/form.php';
            return;
        }

        $pageTitle = $config['title'];
        require __DIR__ . '/../views/resource/list.php';
    }

    /** 这一页用哪个 Model */
    private function model(): string
    {
        return [
            'products'   => Product::class,
            'suppliers'  => Supplier::class,
            'categories' => Category::class,
            'users'      => User::class,
        ][$this->page];
    }

    /** 从 $_POST 取出表单栏位（只拿 config 里有的栏位） */
    private function input(): array
    {
        $data = [];
        foreach ($this->config['fields'] as $name => $field) {
            $value = $_POST[$name] ?? '';
            $value = is_string($value) ? $value : '';
            $data[$name] = $field[1] === 'password' ? $value : trim($value);
        }
        return $data;
    }

    /** 验证，然后 INSERT / UPDATE。返回错误讯息；成功的话跳回列表 */
    private function save(string $action, int $id, array $data): array
    {
        $fields = $this->config['fields'];
        $isSelf = $this->page === 'users' && $action === 'edit' && $id === (int) $_SESSION['user']['userID'];
        if ($this->page === 'users' && $action === 'edit') {
            $fields['password'][2] = false;   // 编辑时 password 可以留空
        }

        $errors = validate($data, $fields);
        if ($isSelf && $data['role'] !== 'Admin') {
            $errors['role'] = 'You cannot remove your own Admin role.';
        }
        if ($errors) {
            return $errors;
        }

        // 没填的选填栏位存成 NULL
        $row = array_map(fn ($value) => $value === '' ? null : $value, $data);

        try {
            if ($this->page === 'transactions') {
                if (!StockTransaction::record($row, (int) $_SESSION['user']['userID'])) {
                    return ['quantity' => 'Not enough stock for this Stock Out.'];
                }
            } elseif ($action === 'edit') {
                $this->model()::update($id, $row);
            } else {
                $this->model()::create($row);
            }
        } catch (PDOException $e) {
            return $this->duplicateError($e);
        }

        if ($isSelf) {
            $_SESSION['user']['username'] = $data['username'];
            $_SESSION['user']['fullName'] = $data['fullName'];
        }
        flash($this->config['singular'] . ($action === 'edit' ? ' updated' : ' added') . ' successfully.', 'success');
        redirect($this->page);
    }

    private function delete(int $id): void
    {
        try {
            $this->model()::delete($id);
            flash($this->config['singular'] . ' deleted successfully.', 'success');
        } catch (PDOException $e) {
            // 1451 = 有别的 table 用 Foreign Key 指着这笔资料
            if (($e->errorInfo[1] ?? 0) !== 1451) {
                throw $e;
            }
            flash('Cannot delete this ' . strtolower($this->config['singular'])
                . ' because other records are still using it.', 'danger');
        }
        redirect($this->page);
    }

    /** 1062 = UNIQUE 栏位重复（例如 SKU），换成用户看得懂的讯息；其他错误照样丢出去 */
    private function duplicateError(PDOException $e): array
    {
        if (($e->errorInfo[1] ?? 0) === 1062) {
            $key = strrchr($e->getMessage(), ' ');   // 讯息最后是 key 的名字，例如 'sku'
            foreach ($this->config['fields'] as $name => $field) {
                if (str_contains($key, $name)) {
                    return [$name => "This {$field[0]} is already used."];
                }
            }
        }
        throw $e;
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
