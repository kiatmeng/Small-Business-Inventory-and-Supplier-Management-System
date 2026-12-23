<?php
class Supplier
{
    /** TODO(Backend): SELECT COUNT(*) FROM Suppliers */
    public static function count(): int
    {
        return 18;
    }

    /** TODO(Backend): SELECT * FROM Suppliers */
    public static function all(): array
    {
        return [
            ['supplierID' => 1, 'supplierName' => 'TechSource Sdn Bhd', 'contactPerson' => 'Ali', 'phone' => '012-000 0001', 'email' => 'sales@techsource.example', 'address' => 'Kuala Lumpur'],
            ['supplierID' => 2, 'supplierName' => 'OfficePro Trading', 'contactPerson' => 'Mei Ling', 'phone' => '012-000 0002', 'email' => 'hello@officepro.example', 'address' => 'Petaling Jaya'],
            ['supplierID' => 3, 'supplierName' => 'PaperWorks Supply', 'contactPerson' => 'Kumar', 'phone' => '012-000 0003', 'email' => 'order@paperworks.example', 'address' => 'Shah Alam'],
        ];
    }
}
