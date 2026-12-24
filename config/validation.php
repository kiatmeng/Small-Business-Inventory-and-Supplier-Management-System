<?php
/**
 * 服务器端验证。浏览器的 required 可以被绕过，所以 PHP 一定要再检查一次。
 *
 * $fields 来自 ResourceController::config()，格式：栏位 => [标签, 类型, 必填, 下拉选项]
 * 返回错误讯息：栏位 => 讯息。空 array 代表全部通过。
 */
function validate(array $data, array $fields): array
{
    // 跟数据库栏位的长度一样
    $maxLength = [
        'productName' => 100, 'sku' => 50, 'supplierName' => 100, 'contactPerson' => 100,
        'phone' => 20, 'email' => 100, 'categoryName' => 100, 'username' => 50,
        'fullName' => 100, 'remarks' => 255,
    ];
    $errors = [];

    foreach ($fields as $name => $field) {
        [$label, $type, $required] = $field;
        $value = $data[$name];

        if ($value === '') {
            if ($required) {
                $errors[$name] = "$label is required.";
            }
            continue;
        }

        if (isset($maxLength[$name]) && mb_strlen($value) > $maxLength[$name]) {
            $errors[$name] = "$label cannot be longer than {$maxLength[$name]} characters.";
            continue;
        }

        switch ($type) {
            case 'email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$name] = 'Please enter a valid email address.';
                }
                break;

            case 'tel':
                if (!preg_match('/^\+?[0-9][0-9 \-]{6,18}$/', $value)) {
                    $errors[$name] = 'Phone can only contain numbers, spaces and "-", with at least 7 characters.';
                }
                break;

            case 'money':
                if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $value)) {
                    $errors[$name] = "$label must be 0 or more, with at most 2 decimal places.";
                }
                break;

            case 'number':
            case 'positive':
                $min = $type === 'positive' ? 1 : 0;
                $range = ['options' => ['min_range' => $min, 'max_range' => 1000000]];
                if (filter_var($value, FILTER_VALIDATE_INT, $range) === false) {
                    $errors[$name] = "$label must be a whole number from $min to 1000000.";
                }
                break;

            case 'password':
                if (strlen($value) < 8) {
                    $errors[$name] = 'Password must be at least 8 characters.';
                }
                break;

            case 'select':
                if (!array_key_exists($value, $field[3])) {
                    $errors[$name] = "Please choose a valid $label.";
                }
                break;
        }
    }
    return $errors;
}
