<?php

namespace {
    $GLOBALS['__fa_business_stubs_loaded'] = true;

    // Business Logic Functions - Data Retrieval
    if (!function_exists('get_supplier_details_all')) {
        function get_supplier_details_all() {
            // Mock database result for suppliers
            $suppliers = [
                [
                    'supplier_id' => 1,
                    'supp_name' => 'Test Supplier 1',
                    'supp_ref' => 'SUP001',
                    'address' => '123 Test St, Test City',
                    'curr_code' => 'USD',
                    'tax_group_id' => 1,
                    'payment_terms' => 1,
                    'credit_limit' => 10000.00,
                    'inactive' => 0
                ],
                [
                    'supplier_id' => 2,
                    'supp_name' => 'Test Supplier 2',
                    'supp_ref' => 'SUP002',
                    'address' => '456 Mock Ave, Mock City',
                    'curr_code' => 'USD',
                    'tax_group_id' => 1,
                    'payment_terms' => 1,
                    'credit_limit' => 5000.00,
                    'inactive' => 0
                ]
            ];

            // Return iterator that mimics db_query result
            return new \ArrayIterator($suppliers);
        }
    }

    if (!function_exists('get_customer_details_all')) {
        function get_customer_details_all() {
            // Mock database result for customers
            $customers = [
                [
                    'debtor_no' => 1,
                    'name' => 'Test Customer 1',
                    'debtor_ref' => 'CUST001',
                    'address' => '789 Test Blvd, Test City',
                    'curr_code' => 'USD',
                    'tax_group_id' => 1,
                    'payment_terms' => 1,
                    'credit_limit' => 15000.00,
                    'inactive' => 0
                ],
                [
                    'debtor_no' => 2,
                    'name' => 'Test Customer 2',
                    'debtor_ref' => 'CUST002',
                    'address' => '321 Mock Lane, Mock City',
                    'curr_code' => 'USD',
                    'tax_group_id' => 1,
                    'payment_terms' => 1,
                    'credit_limit' => 7500.00,
                    'inactive' => 0
                ]
            ];

            // Return iterator that mimics db_query result
            return new \ArrayIterator($customers);
        }
    }

    if (!function_exists('get_quick_entries')) {
        function get_quick_entries(int $type = 0) {
            // Mock database result for quick entries
            $entries = [
                [
                    'id' => 1,
                    'type' => $type,
                    'description' => 'Test Quick Entry 1',
                    'base_desc' => 'Test Base Description 1',
                    'base_amount' => 100.00                ],
                [
                    'id' => 2,
                    'type' => $type,
                    'description' => 'Test Quick Entry 2',
                    'base_desc' => 'Test Base Description 2',
                    'base_amount' => 200.00
                ]
            ];

            // Return iterator that mimics db_query result
            return new \ArrayIterator($entries);
        }
    }

    // Bank/Transaction Functions
    if (!function_exists('get_gl_trans_from_to')) {
        function get_gl_trans_from_to(string $begin, string $end, string $account): float {
            // Mock - return a balance amount
            return 1000.00;
        }
    }

    if (!function_exists('get_bank_gl_account')) {
        function get_bank_gl_account($account): int {
            // Mock - return a GL account ID
            return 1001;
        }
    }

    if (!function_exists('add_bank_trans')) {
        function add_bank_trans(...$args): bool {
            // Mock - always succeed
            return true;
        }
    }

    if (!function_exists('add_comments')) {
        function add_comments(...$args): bool {
            // Mock - always succeed
            return true;
        }
    }

    if (!function_exists('get_bank_account')) {
        function get_bank_account($id) {
            // Mock bank account data
            $accounts = [
                1 => [
                    'id' => 1,
                    'bank_account_name' => 'Test Bank Account 1',
                    'bank_curr_code' => 'USD',
                    'bank_name' => 'Test Bank',
                    'account_code' => '1001',
                    'inactive' => 0
                ],
                2 => [
                    'id' => 2,
                    'bank_account_name' => 'Test Bank Account 2',
                    'bank_curr_code' => 'CAD',
                    'bank_name' => 'Test Bank 2',
                    'account_code' => '1002',
                    'inactive' => 0
                ],
                3 => [
                    'id' => 3,
                    'bank_account_name' => 'Cash / Petty Cash',
                    'bank_curr_code' => 'USD',
                    'bank_name' => 'Cash on Hand',
                    'account_code' => '1003',
                    'inactive' => 0
                ],
                4 => [
                    'id' => 4,
                    'bank_account_name' => 'Savings Account',
                    'bank_curr_code' => 'USD',
                    'bank_name' => 'Test Bank',
                    'account_code' => '1004',
                    'inactive' => 0
                ],
                5 => [
                    'id' => 5,
                    'bank_account_name' => 'Chequing Account',
                    'bank_curr_code' => 'CAD',
                    'bank_name' => 'Test Bank',
                    'account_code' => '1005',
                    'inactive' => 0
                ],
                6 => [
                    'id' => 6,
                    'bank_account_name' => 'Credit Card - Visa',
                    'bank_curr_code' => 'USD',
                    'bank_name' => 'Test Bank',
                    'account_code' => '2001',
                    'inactive' => 0
                ],
                7 => [
                    'id' => 7,
                    'bank_account_name' => 'Credit Card - Mastercard',
                    'bank_curr_code' => 'USD',
                    'bank_name' => 'Test Bank',
                    'account_code' => '2002',
                    'inactive' => 0
                ]
            ];

            return $accounts[$id] ?? null;
        }
    }

    if (!function_exists('get_gl_trans')) {
        function get_gl_trans($trans_type, $trans_no) {
            // Mock GL transactions - return ArrayIterator to mimic db_query result
            return new ArrayIterator([
                [
                    'account' => '1000',
                    'person_id' => 1,
                    'person_type_id' => 2, // customer
                    'memo' => 'Test transaction'
                ]
            ]);
        }
    }

    if (!function_exists('db_fetch')) {
        function db_fetch($result) {
            // Mock db_fetch - return the current item from ArrayIterator
            if ($result instanceof ArrayIterator) {
                $current = $result->current();
                $result->next();
                return $current;
            }
            return false;
        }
    }

    // Customer / CRM Functions
    if (!function_exists('add_customer')) {
        /**
         * @param string $name
         * @param string $custRef
         * @param string $address
         * @param string $taxId
         * @param string $currCode
         * @param int $dimensionId
         * @param int $dimension2Id
         * @param int $creditStatus
         * @param int $paymentTerms
         * @param float $discount
         * @param float $pymtDiscount
         * @param float $creditLimit
         * @param int $salesType
         * @param string $notes
         * @return void
         */
        function add_customer(
            string $name, string $custRef, string $address, string $taxId,
            string $currCode, int $dimensionId, int $dimension2Id,
            int $creditStatus, int $paymentTerms, float $discount,
            float $pymtDiscount, float $creditLimit, int $salesType, string $notes
        ): void {
            $GLOBALS['__fa_last_insert_id'] = (int)($GLOBALS['__fa_last_insert_id'] ?? 0) + 1;
        }
    }

    if (!function_exists('add_branch')) {
        /**
         * @param int $debtorNo
         * @param string $brName
         * @param string $branchRef
         * @param string $brAddress
         * @param int $salesman
         * @param int $area
         * @param int $taxGroupId
         * @param string $defaultLocation
         * @param string $salesDiscountAct
         * @param string $receivablesAct
         * @param string $promptPaymentAct
         * @param string $brPostAddress
         * @param int $disableTrans
         * @param int $inactive
         * @param string $defaultShipVia
         * @param string $notes
         * @return void
         */
        function add_branch(
            int $debtorNo, string $brName, string $branchRef, string $brAddress,
            int $salesman, int $area, int $taxGroupId, string $defaultLocation,
            string $salesDiscountAct, string $receivablesAct, string $promptPaymentAct,
            string $brPostAddress, int $disableTrans, int $inactive,
            string $defaultShipVia, string $notes
        ): void {
            $GLOBALS['__fa_last_insert_id'] = (int)($GLOBALS['__fa_last_insert_id'] ?? 0) + 1;
        }
    }

    if (!function_exists('update_customer')) {
        function update_customer(
            int $customerId, string $name, string $custRef, string $address,
            string $taxId, string $currCode, int $dimensionId, int $dimension2Id,
            int $creditStatus, int $paymentTerms, float $discount,
            float $pymtDiscount, float $creditLimit, int $salesType, string $notes
        ): void {
            // no-op mock
        }
    }

    if (!function_exists('update_record_status')) {
        function update_record_status(int $id, int $inactive, string $table, string $key): void {
            // no-op mock
        }
    }


    if (!function_exists('get_company_currency')) {
        function get_company_currency(): string {
            return 'CAD';
        }
    }

    // Mock FrontAccounting classes
    if (!class_exists('fa_bank_transfer')) {
        class fa_bank_transfer {
            private $data = [];

            public function set($key, $value) {
                $this->data[$key] = $value;
            }

            public function get($key) {
                return $this->data[$key] ?? null;
            }

            public function write() {
                // Set trans_no for the mock
                $this->data['trans_no'] = 123;
                return 123; // Mock transaction ID
            }

            public function getNextRef() {
                return 'BT001'; // Mock reference number
            }

            public function add_bank_transfer() {
                // Set trans_no and trans_type for the mock
                $this->data['trans_no'] = 123;
                $this->data['trans_type'] = 4; // ST_BANKTRANSFER
                return true; // Mock success
            }
        }
    }

    // ==========================================
    // Payment / Transaction Functions
    // ==========================================
    if (!function_exists('begin_transaction')) {
        function begin_transaction(): void {}
    }

    if (!function_exists('commit_transaction')) {
        function commit_transaction(): void {}
    }

    if (!function_exists('hook_db_prewrite')) {
        function hook_db_prewrite($obj, $trans_type): void {}
    }

    if (!function_exists('hook_db_postwrite')) {
        function hook_db_postwrite($obj, $trans_type): void {}
    }

    if (!function_exists('delete_comments')) {
        function delete_comments(int $type, int $typeNo): bool {
            return true;
        }
    }

    if (!function_exists('void_bank_trans')) {
        function void_bank_trans(int $type, int $transNo, bool $isEditing = true): void {}
    }

    if (!function_exists('get_exchange_rate_from_to')) {
        function get_exchange_rate_from_to(string $from, string $to, string $date): float {
            $rates = [
                'USD_CAD' => 1.30,
                'CAD_USD' => 0.77,
                'USD_EUR' => 0.85,
                'EUR_USD' => 1.18,
                'CAD_EUR' => 0.65,
                'EUR_CAD' => 1.54,
            ];
            $key = "{$from}_{$to}";
            return $rates[$key] ?? 1.0;
        }
    }

    if (!function_exists('get_customer_currency')) {
        function get_customer_currency(int $customerId): string {
            return 'CAD';
        }
    }

    if (!function_exists('write_customer_trans')) {
        function write_customer_trans(
            int $transType, int $transNo, int $customerId, int $branchId,
            string $date_, string $ref, float $amount, float $discount = 0.0
        ): int {
            static $nextId = 100;
            return $nextId++;
        }
    }

    if (!function_exists('add_gl_trans')) {
        function add_gl_trans(
            int $type, int $typeNo, string $tranDate, string $account, float $dimensionId,
            float $dimension2Id, string $memo, float $amount, ?string $personCurrency = null,
            string $personType = '', int $personId = 0
        ): float {
            return $amount;
        }
    }

    if (!function_exists('add_gl_trans_customer')) {
        function add_gl_trans_customer(
            int $type, int $typeNo, string $tranDate, string $account, float $dimensionId,
            float $dimension2Id, float $amount, int $customerId, string $errorMsg = ''
        ): float {
            return $amount;
        }
    }

    /**
     * get_company_pref() / get_company_prefs() are defined once, in
     * FaConstantStubs.php, matching FA 2.4.3 admin/db/company_db.inc.
     *
     * The two versions that used to live here were both wrong in ways that
     * mattered, and because this file loads before FaConstantStubs.php in
     * FAMock.php order the get_company_prefs() one actually won:
     *
     *  - it returned a hard-coded CAD / 1100 / 4200 / 1000.0 array. FA has no
     *    built-in preference defaults - it reads the sys_prefs table - so this
     *    reported preferences that no test had ever set, which made "stored
     *    nothing" and "stored a realistic value" indistinguishable, and hid
     *    typos in preference names.
     *  - get_company_pref() typed its parameter as string and returned '' for
     *    an unknown key, where FA returns null. It was additionally dead code.
     *
     * A bootstrap that loads ONLY this file still gets the canonical set.
     */
    require_once __DIR__ . '/FaConstantStubs.php';

    if (!function_exists('get_branch_accounts')) {
        function get_branch_accounts(int $branchId): array {
            return [
                'receivables_account' => '1100',
                'payment_discount_account' => '4205',
                'sales_account' => '4100',
                'sales_discount_account' => '4200',
            ];
        }
    }


    if (!function_exists('get_customer_habit')) {
        function get_customer_habit(int $customerId): array {
            return [
                'dissallow_invoices' => 0,
                'pymt_discount' => 0.0,
            ];
        }
    }

    if (!function_exists('check_reference')) {
        function check_reference(string $ref, int $type, int $transNo = 0): bool {
            return true;
        }
    }

    if (!function_exists('check_num')) {
        function check_num(string $fieldName, float $minValue = 0): bool {
            return true;
        }
    }

    if (!function_exists('db_has_currency_rates')) {
        function db_has_currency_rates(string $currency, string $date, bool $allowFuture = false): bool {
            return true;
        }
    }

    if (!function_exists('is_date_in_fiscalyear')) {
        function is_date_in_fiscalyear(string $date): bool {
            return true;
        }
    }

    if (!function_exists('new_doc_date')) {
        function new_doc_date(?string $date = null): string {
            return $date ?? date('Y-m-d');
        }
    }

    if (!function_exists('get_gl_account')) {
        function get_gl_account(string $accountCode) {
            $chart = [
                '1000' => ['account_code' => '1000', 'account_name' => 'Cash', 'account_type' => 'A', 'account_code2' => ''],
                '1001' => ['account_code' => '1001', 'account_name' => 'Savings', 'account_type' => 'A', 'account_code2' => ''],
                '1002' => ['account_code' => '1002', 'account_name' => 'Chequing', 'account_type' => 'A', 'account_code2' => ''],
                '1003' => ['account_code' => '1003', 'account_name' => 'Petty Cash', 'account_type' => 'A', 'account_code2' => ''],
                '1004' => ['account_code' => '1004', 'account_name' => 'Bank Charges', 'account_type' => 'E', 'account_code2' => ''],
                '1100' => ['account_code' => '1100', 'account_name' => 'Accounts Receivable', 'account_type' => 'A', 'account_code2' => ''],
                '1200' => ['account_code' => '1200', 'account_name' => 'Inventory', 'account_type' => 'A', 'account_code2' => ''],
                '2001' => ['account_code' => '2001', 'account_name' => 'Credit Card - Visa', 'account_type' => 'L', 'account_code2' => ''],
                '2002' => ['account_code' => '2002', 'account_name' => 'Credit Card - Mastercard', 'account_type' => 'L', 'account_code2' => ''],
                '2100' => ['account_code' => '2100', 'account_name' => 'Accounts Payable', 'account_type' => 'L', 'account_code2' => ''],
                '4100' => ['account_code' => '4100', 'account_name' => 'Sales', 'account_type' => 'I', 'account_code2' => ''],
                '5100' => ['account_code' => '5100', 'account_name' => 'Cost of Goods Sold', 'account_type' => 'C', 'account_code2' => ''],
            ];
            return $chart[$accountCode] ?? [
                'account_code' => $accountCode,
                'account_name' => 'Test Account',
                'account_type' => 'A',
                'account_code2' => '',
            ];
        }
    }

    if (!function_exists('get_bank_charge_account')) {
        function get_bank_charge_account(int $bankAccountId): string {
            return '4500';
        }
    }

    if (!function_exists('write_customer_payment')) {
        function write_customer_payment(
            int $transNo, int $customerId, int $branchId, int $bankAccount,
            string $date_, string $ref, float $amount, float $discount = 0.0,
            string $memo = '', float $rate = 0.0, float $charge = 0.0,
            float $bankAmount = 0.0
        ): int {
            static $nextId = 200;
            return $nextId++;
        }
    }

    if (!function_exists('add_bank_transfer')) {
        /**
         * @param int $fromAccount
         * @param int $toAccount
         * @param string $date_
         * @param float $amount
         * @param string $ref
         * @param string $memo_
         * @param float $charge
         * @param float $targetAmount
         * @return int
         */
        function add_bank_transfer(
            int $fromAccount, int $toAccount, string $date_, float $amount,
            string $ref, string $memo_, float $charge = 0.0, float $targetAmount = 0.0
        ): int {
            static $nextId = 300;
            return $nextId++;
        }
    }

    if (!function_exists('update_bank_transfer')) {
        /**
         * @param int $transNo
         * @param int $fromAccount
         * @param int $toAccount
         * @param string $date_
         * @param float $amount
         * @param string $ref
         * @param string $memo_
         * @param float $charge
         * @param float $targetAmount
         * @return int
         */
        function update_bank_transfer(
            int $transNo, int $fromAccount, int $toAccount, string $date_, float $amount,
            string $ref, string $memo_, float $charge = 0.0, float $targetAmount = 0.0
        ): int {
            return $transNo;
        }
    }

    if (!function_exists('get_customer_trans')) {
        function get_customer_trans(int $transNo, int $transType): array {
            return [
                'debtor_no' => 1,
                'DebtorName' => 'Test Customer',
                'branch_code' => 1,
                'bank_act' => 1,
                'reference' => 'PAY-001',
                'tran_date' => date('Y-m-d'),
                'Total' => 100.00,
                'ov_discount' => 0.0,
                'bank_amount' => 100.00,
                'curr_code' => 'CAD',
            ];
        }
    }

    if (!function_exists('get_users')) {
    $GLOBALS['__fa_users'] = array(
        array('id' => 1, 'user_id' => 'admin',   'role_id' => 1, 'inactive' => 0),
        array('id' => 2, 'user_id' => 'kevin',   'role_id' => 2, 'inactive' => 0),
        array('id' => 3, 'user_id' => 'sue',     'role_id' => 2, 'inactive' => 1),
    );

    /**
     * Return the seeded user list as an ArrayIterator (db_query-faithful result).
     *
     * @param bool $all When false, inactive users are excluded.
     * @return \ArrayIterator
     */
    function get_users($all = false)
    {
        global $__fa_users;
        $users = array();

        foreach ($__fa_users as $user) {
            if (!$all && !empty($user['inactive'])) {
                continue;
            }
            $users[] = $user;
        }

        return new \ArrayIterator($users);
    }
}

if (!function_exists('get_user')) {
    /**
     * Return one seeded user row by id or user_id, or null.
     *
     * @param mixed $id User id or user_id
     * @return array|null
     */
    function get_user($id)
    {
        global $__fa_users;

        foreach ($__fa_users as $user) {
            if ((int) $user['id'] === (int) $id || $user['user_id'] === $id) {
                return $user;
            }
        }

        return null;
    }
}

// Supplier lookup used by the payment/refund write paths

    if (!function_exists('get_supplier')) {
        function get_supplier($supplier_id) {
            $suppliers = [
                [
                    'supplier_id' => 1,
                    'supp_name' => 'Test Supplier 1',
                    'supp_ref' => 'SUP001',
                    'payable_account' => '2100',
                    'dimension_id' => 0,
                    'dimension2_id' => 0,
                    'curr_code' => 'USD',
                    'inactive' => 0,
                ], [
                    'supplier_id' => 2,
                    'supp_name' => 'Test Supplier 2',
                    'supp_ref' => 'SUP002',
                    'payable_account' => '2100',
                    'dimension_id' => 0,
                    'dimension2_id' => 0,
                    'curr_code' => 'CAD',
                    'inactive' => 0,
                ], [
                    'supplier_id' => 7,
                    'supp_name' => 'Referenced Supplier',
                    'supp_ref' => 'SUP007',
                    'payable_account' => '2100',
                    'dimension_id' => 0,
                    'dimension2_id' => 0,
                    'curr_code' => 'CAD',
                    'inactive' => 0,
                ],
            ];

            foreach ($suppliers as $supplier) {
                if ($supplier['supplier_id'] == $supplier_id) {
                    return $supplier;
                }
            }

            return null;
        }
    }
}

// Define functions in specific namespaces
namespace {
    // GL Account Functions
    if (!function_exists('get_gl_account')) {
        function get_gl_account($account_code) {
            return [
                'account_code' => $account_code,
                'account_name' => 'Test Account',
                'account_type' => 'A',
                'account_code2' => '',
                'inactive' => 0,
            ];
        }
    }
    if (!function_exists('add_gl_account')) {
function add_gl_account($account_code, $account_name, $account_type, $account_code2 = '') {
        return [
            'account_code' => $account_code,
            'account_name' => $account_name,
            'account_type' => $account_type,
            'account_code2' => $account_code2,
            'inactive' => 0,
        ];
    }
    }
    if (!function_exists('update_gl_account')) {
        function update_gl_account($account_code, $account_name, $account_type, $account_code2 = '') {
            return true;
        }
    }
    if (!function_exists('delete_gl_account')) {
        function delete_gl_account($code) {
            return true;
        }
    }

    // Customer Payment Functions
    if (!function_exists('write_customer_payment')) {
        function write_customer_payment($trans_no, $customer_id, $branch_id, $bank_account, $date_, $ref, $amount, $discount = 0.0, $memo = '', $rate = 0.0, $charge = 0.0, $bank_amount = 0.0) {
            return 200;
        }
    }
    if (!function_exists('add_cust_allocation')) {
        function add_cust_allocation($amount, $trans_type_from, $trans_no_from, $trans_type_to, $trans_no_to, $person_id, $date_) {
            return true;
        }
    }
    if (!function_exists('update_debtor_trans_allocation')) {
        function update_debtor_trans_allocation($trans_type, $trans_no, $person_id) {
            return true;
        }
    }

    // Customer Functions
    if (!function_exists('get_customer')) {
        function get_customer($customer_id) {
            return [
                'debtor_no' => $customer_id,
                'name' => 'Test Customer',
                'debtor_ref' => 'TC001',
                'address' => '123 Test St',
                'curr_code' => 'USD',
                'tax_id' => '',
                'dimension_id' => 0,
                'dimension2_id' => 0,
                'credit_status' => '0',
                'payment_terms' => 1,
                'discount' => 0.0,
                'pymt_discount' => 0.0,
                'credit_limit' => 0.0,
                'sales_type' => 1,
                'notes' => '',
                'inactive' => 0,
            ];
        }
    }
    if (!function_exists('get_customer_name')) {
        function get_customer_name($customer_id) {
            return 'Customer #' . $customer_id;
        }
    }
    if (!function_exists('delete_customer')) {
        function delete_customer($customer_id) {
            return true;
        }
    }
    // Credit Status Functions
    if (!function_exists('add_credit_status')) {
        function add_credit_status($account_code, $account_name, $account_type) { return true; }
    }
    if (!function_exists('update_credit_status')) {
        function update_credit_status($account_code, $account_name, $account_type) { return true; }
    }
    if (!function_exists('get_all_credit_status')) {
        function get_all_credit_status() { return []; }
    }
    if (!function_exists('get_credit_status')) {
        function get_credit_status($account_code) { return ['account_code' => $account_code, 'account_name' => 'Test Credit Status', 'account_type' => 'A', 'account_code2' => '', 'inactive' => 0]; }
    }
    if (!function_exists('delete_credit_status')) {
        function delete_credit_status($account_code) { return true; }
    }
    
    // Customer Allocation Functions
    if (!function_exists('add_cust_allocation')) {
        function add_cust_allocation($amount, $trans_type_from, $trans_no_from, $trans_type_to, $trans_no_to, $person_id, $date_) { return true; }
    }
    if (!function_exists('delete_cust_allocation')) {
        function delete_cust_allocation($trans_id) { return true; }
    }
    if (!function_exists('get_cust_allocation')) {
        function get_cust_allocation($trans_id) { return []; }
    }
    if (!function_exists('update_debtor_trans_allocation')) {
        function update_debtor_trans_allocation($trans_type, $trans_no, $person_id) { return true; }
    }
    if (!function_exists('void_cust_allocations')) {
        function void_cust_allocations($type, $type_no, $date) { return true; }
    }
    if (!function_exists('clear_cust_alloctions')) {
        function clear_cust_alloctions($type, $type_no, $person_id, $date) { return true; }
    }
    if (!function_exists('get_allocatable_from_cust_sql')) {
        function get_allocatable_from_cust_sql($customer_id, $settled) { return ''; }
    }
    if (!function_exists('get_allocatable_sales_orders')) {
        function get_allocatable_sales_orders($customer_id, $trans_no, $type) { return []; }
    }
    if (!function_exists('get_allocatable_to_cust_transactions')) {
        function get_allocatable_to_cust_transactions($customer_id, $trans_no, $type) { return []; }
    }
    if (!function_exists('get_allocatable_from_cust_transactions')) {
        function get_allocatable_from_cust_transactions($customer_id, $trans_no, $type) { return []; }
    }
    if (!function_exists('get_sql_for_customer_allocation_inquiry')) {
        function get_sql_for_customer_allocation_inquiry($from, $to, $customer, $filterType, $settled) { return ''; }
    }
    
    // Branches
    if (!function_exists('add_branch')) {
        function add_branch($customer_id, $br_name, $br_ref, $br_address, $salesman, $area, $tax_group_id, $sales_account, $sales_discount_account, $receivables_account, $payment_discount_account, $default_location, $br_post_address, $group_no, $default_ship_via, $notes, $bank_account) { return true; }
    }
    if (!function_exists('update_branch')) {
        function update_branch($customer_id, $branch_code, $br_name, $br_ref, $br_address, $salesman, $area, $tax_group_id, $sales_account, $sales_discount_account, $receivables_account, $payment_discount_account, $default_location, $br_post_address, $group_no, $default_ship_via, $notes, $bank_account) { return true; }
    }
    if (!function_exists('delete_branch')) {
        function delete_branch($customer_id, $branch_code) { return true; }
    }
    if (!function_exists('get_branch')) {
        function get_branch($branch_id) { return []; }
    }
    if (!function_exists('get_cust_branch')) {
        function get_cust_branch($customer_id, $branch_code) { return []; }
    }
    if (!function_exists('get_branch_accounts')) {
        function get_branch_accounts($branch_id) { return []; }
    }
    if (!function_exists('get_branch_name')) {
        function get_branch_name($branch_id) { return 'Branch #' . $branch_id; }
    }
    if (!function_exists('get_cust_branches_from_group')) {
        function get_cust_branches_from_group($group_no) { return []; }
    }
    if (!function_exists('get_default_info_for_branch')) {
        function get_default_info_for_branch($customer_id) { return []; }
    }
    if (!function_exists('get_sql_for_customer_branches')) {
        function get_sql_for_customer_branches($customer_id) { return ''; }
    }
    if (!function_exists('get_branch_contacts')) {
        function get_branch_contacts($branch_code, $action, $customer_id, $default) { return []; }
    }
    if (!function_exists('get_default_branch')) {
        function get_default_branch($customer_id, $ar_account) { return []; }
    }
    if (!function_exists('get_branches_search')) {
        function get_branches_search($customer, $branch) { return []; }
    }
    
    // Customer Functions
    if (!function_exists('add_customer')) {
        function add_customer($CustName, $cust_ref, $address, $tax_id, $curr_code, $dimension_id, $dimension2_id, $credit_status, $payment_terms, $discount, $pymt_discount, $credit_limit, $sales_type, $notes) { return 1001; }
    }
    if (!function_exists('update_customer')) {
        function update_customer($customer_id, $CustName, $cust_ref, $address, $tax_id, $curr_code, $dimension_id, $dimension2_id, $credit_status, $payment_terms, $discount, $pymt_discount, $credit_limit, $sales_type, $notes) { return true; }
    }
    if (!function_exists('delete_customer')) {
        function delete_customer($customer_id) { return true; }
    }
    if (!function_exists('get_customer_details')) {
        function get_customer_details($customer_id, $to = null, $all = true) { return []; }
    }
    if (!function_exists('get_customer')) {
        function get_customer($customer_id) { return ['debtor_no' => $customer_id, 'name' => 'Test Customer', 'debtor_ref' => 'CUST' . $customer_id, 'address' => '123 Test St', 'curr_code' => 'USD', 'tax_id' => '', 'dimension_id' => 0, 'dimension2_id' => 0, 'credit_status' => '0', 'payment_terms' => 1, 'discount' => 0.0, 'pymt_discount' => 0.0, 'credit_limit' => 10000.0, 'sales_type' => 1, 'notes' => '', 'inactive' => 0]; }
    }
    if (!function_exists('get_customer_name')) {
        function get_customer_name($customer_id) { return 'Customer #' . $customer_id; }
    }
    if (!function_exists('get_customer_habit')) {
        function get_customer_habit($customer_id) { return []; }
    }
    if (!function_exists('get_customer_contacts')) {
        function get_customer_contacts($customer_id, $action) { return []; }
    }
    if (!function_exists('get_current_cust_credit')) {
        function get_current_cust_credit($customer_id) { return 0.0; }
    }
    if (!function_exists('is_new_customer')) {
        function is_new_customer($id) { return true; }
    }
    if (!function_exists('get_customer_by_ref')) {
        function get_customer_by_ref($reference) { return []; }
    }
    if (!function_exists('get_customer_currency')) {
        function get_customer_currency($customer_id, $branch_id) { return 'USD'; }
    }
    if (!function_exists('get_customers_search')) {
        function get_customers_search($customer) { return []; }
    }
    if (!function_exists('get_customer_trans_details')) {
        function get_customer_trans_details($debtor_trans_type, $debtor_trans_no) { return []; }
    }
    if (!function_exists('void_customer_trans_details')) {
        function void_customer_trans_details($type, $type_no) { return true; }
    }
    if (!function_exists('write_customer_trans_detail_item')) {
        function write_customer_trans_detail_item($debtor_trans_type, $debtor_trans_no, $stock_id, $description, $quantity, $unit_price, $unit_tax, $discount_percent, $std_cost, $src_id, $line_id) { return true; }
    }
    if (!function_exists('update_customer_trans_version')) {
        function update_customer_trans_version($type, $versions) { return true; }
    }
    if (!function_exists('get_customer_trans_version')) {
        function get_customer_trans_version($type, $trans_no) { return []; }
    }
    if (!function_exists('write_customer_trans')) {
        function write_customer_trans($trans_type, $trans_no, $debtor_no, $BranchNo, $date_, $ref, $Total, $discount, $Tax, $Freight, $FreightTax, $sales_type, $order_no, $ship_via, $due_date, $AllocAmt, $rate, $dimension_id, $dimension2_id, $payment_terms, $tax_included, $prep_amount) { return true; }
    }
    if (!function_exists('get_customer_trans')) {
        function get_customer_trans($trans_no, $trans_type, $customer_id = null) {
            return [
                'trans_no' => $trans_no,
                'type' => $trans_type,
                'debtor_no' => $customer_id ?? 1,
                'branch_code' => 1,
            ];
        }
    }
    if (!function_exists('exists_customer_trans')) {
        function exists_customer_trans($type, $type_no) { return false; }
    }
    if (!function_exists('get_customer_trans_order')) {
        function get_customer_trans_order($type, $trans_no) { return []; }
    }
    if (!function_exists('get_customer_details_from_trans')) {
        function get_customer_details_from_trans($type, $type_no) { return ['name' => 'Customer', 'br_name' => 'Branch']; }
    }
    
    // GL Account Functions
    if (!function_exists('add_gl_account')) {
        function add_gl_account($account_code, $account_name, $account_type, $account_code2) { return true; }
    }
    if (!function_exists('update_gl_account')) {
        function update_gl_account($account_code, $account_name, $account_type, $account_code2) { return true; }
    }
    if (!function_exists('delete_gl_account')) {
        function delete_gl_account($code) { return true; }
    }
    if (!function_exists('get_gl_accounts')) {
        function get_gl_accounts($from, $to, $type) { return []; }
    }
    if (!function_exists('get_gl_account')) {
        function get_gl_account($code) { return ['account_code' => $code, 'account_name' => 'Test Account', 'account_type' => 'A', 'account_code2' => '', 'inactive' => 0]; }
    }
    if (!function_exists('is_account_balancesheet')) {
        function is_account_balancesheet($code) { return false; }
    }
    if (!function_exists('get_gl_account_name')) {
        function get_gl_account_name($code) { return 'Test GL Account'; }
    }
    if (!function_exists('is_subledger_account')) {
        function is_subledger_account($account) { return false; }
    }
    if (!function_exists('get_subaccount_data')) {
        function get_subaccount_data($code_id, $person_id) { return []; }
    }
    if (!function_exists('get_subaccount_name')) {
        function get_subaccount_name($code_id, $person_id) { return 'Test Subaccount'; }
    }
    if (!function_exists('is_bank_account')) {
        function is_bank_account($account_code) { return false; }
    }
    if (!function_exists('get_chart_accounts_search')) {
        function get_chart_accounts_search($like) { return []; }
    }
    
    // Account Types
    if (!function_exists('add_account_type')) {
        function add_account_type($id, $name, $class_id, $parent) { return true; }
    }
    if (!function_exists('update_account_type')) {
        function update_account_type($id, $name, $class_id, $parent, $old_id) { return true; }
    }
    if (!function_exists('get_account_types')) {
        function get_account_types($all, $class_id, $parent) { return []; }
    }
    if (!function_exists('get_account_type')) {
        function get_account_type($id) { return []; }
    }
    if (!function_exists('get_account_type_name')) {
        function get_account_type_name($id) { return 'Test Account Type'; }
    }
    if (!function_exists('delete_account_type')) {
        function delete_account_type($id) { return true; }
    }
    
    // Account Classes
    if (!function_exists('add_account_class')) {
        function add_account_class($id, $name, $ctype) { return true; }
    }
    if (!function_exists('update_account_class')) {
        function update_account_class($id, $name, $ctype) { return true; }
    }
    if (!function_exists('get_account_classes')) {
        function get_account_classes($all, $class_id) { return []; }
    }
    if (!function_exists('get_account_class')) {
        function get_account_class($id) { return []; }
    }
    if (!function_exists('get_account_class_name')) {
        function get_account_class_name($id) { return 'Test Account Class'; }
    }
    if (!function_exists('delete_account_class')) {
        function delete_account_class($id) { return true; }
    }
    
    // Bank Accounts
    if (!function_exists('clear_dflt_curr_account')) {
        function clear_dflt_curr_account($curr_code) { return true; }
    }
    if (!function_exists('add_bank_account')) {
        function add_bank_account($account_code, $account_type, $bank_account_name, $bank_name, $bank_account_number, $bank_address, $bank_curr_code, $dflt_curr_act, $bank_charge_act) { return true; }
    }
    if (!function_exists('update_bank_account')) {
        function update_bank_account($id, $account_code, $account_type, $bank_account_name, $bank_name, $bank_account_number, $bank_address, $bank_curr_code, $dflt_curr_act, $bank_charge_act) { return true; }
    }
    if (!function_exists('delete_bank_account')) {
        function delete_bank_account($id) { return true; }
    }
    if (!function_exists('get_bank_accounts')) {
        function get_bank_accounts($show_inactive) { return []; }
    }
    if (!function_exists('get_bank_gl_account')) {
        function get_bank_gl_account($id) { return []; }
    }
    if (!function_exists('get_bank_charge_account')) {
        function get_bank_charge_account($id) { return ''; }
    }
    
    // Quick Entry
    if (!function_exists('add_quick_entry')) {
        function add_quick_entry($description, $type, $base_amount, $base_desc, $bal_type, $usage) { return true; }
    }
    if (!function_exists('update_quick_entry')) {
        function update_quick_entry($selected_id, $description, $type, $base_amount, $base_desc, $bal_type, $usage) { return true; }
    }
    if (!function_exists('delete_quick_entry')) {
        function delete_quick_entry($selected_id) { return true; }
    }
    if (!function_exists('add_quick_entry_line')) {
        function add_quick_entry_line($qid, $action, $dest_id, $amount, $dim, $dim2, $memo) { return true; }
    }
    if (!function_exists('update_quick_entry_line')) {
        function update_quick_entry_line($selected_id, $qid, $action, $dest_id, $amount, $dim, $dim2, $memo) { return true; }
    }
    if (!function_exists('delete_quick_entry_line')) {
        function delete_quick_entry_line($selected_id) { return true; }
    }
    if (!function_exists('get_quick_entry')) {
        function get_quick_entry($selected_id) { return []; }
    }
    if (!function_exists('get_quick_entry_lines')) {
        function get_quick_entry_lines($qid) { return []; }
    }
    if (!function_exists('get_quick_entry_line')) {
        function get_quick_entry_line($selected_id) { return []; }
    }
    
    // Bank Reconciliation
    if (!function_exists('get_max_reconciled')) {
        function get_max_reconciled($date, $bank_account) { return ''; }
    }
    if (!function_exists('get_ending_reconciled')) {
        function get_ending_reconciled($bank_account, $bank_date) { return ''; }
    }
    if (!function_exists('get_sql_for_bank_account_reconcile')) {
        function get_sql_for_bank_account_reconcile($bank_account, $date) { return ''; }
    }
    if (!function_exists('update_reconciled_values')) {
        function update_reconciled_values($reconcile_id, $reconcile_value, $reconcile_date, $end_balance, $bank_account) { return true; }
    }
    if (!function_exists('get_default_bank_account')) {
        function get_default_bank_account($curr) { return []; }
    }
    if (!function_exists('get_default_customer_bank_account')) {
        function get_default_customer_bank_account($cust_id) { return []; }
    }
    if (!function_exists('get_default_supplier_bank_account')) {
        function get_default_supplier_bank_account($supplier_id) { return []; }
    }
    if (!function_exists('get_bank_account_limit')) {
        function get_bank_account_limit($account, $date, $user) { return 0.0; }
    }
    if (!function_exists('get_bank_account_currency')) {
        function get_bank_account_currency($id) { return 'USD'; }
    }
    
    // Bank Trans
    if (!function_exists('add_bank_trans')) {
        function add_bank_trans($type, $trans_no, $bank_act, $ref, $date_, $amount, $person_type_id, $person_id, $currency, $err_msg, $rate) { return true; }
    }
    if (!function_exists('exists_bank_trans')) {
        function exists_bank_trans($type, $type_no) { return false; }
    }
    if (!function_exists('get_bank_trans')) {
        function get_bank_trans($trans_type, $trans_no, $person_type_id, $person_id) { return []; }
    }
    if (!function_exists('get_bank_trans_for_bank_account')) {
        function get_bank_trans_for_bank_account($bank_account, $from, $to) { return []; }
    }
    if (!function_exists('get_balance_before_for_bank_account')) {
        function get_balance_before_for_bank_account($bank_account, $from) { return ''; }
    }
    if (!function_exists('get_gl_trans_value')) {
        function get_gl_trans_value($account, $type, $trans_no) { return 0.0; }
    }
    if (!function_exists('void_bank_trans')) {
        function void_bank_trans($type, $type_no, $nested) { return true; }
    }
    if (!function_exists('check_bank_account_history')) {
        function check_bank_account_history($delta_amount, $bank_account, $date, $user, $balance_offset) { return true; }
    }
    if (!function_exists('check_void_bank_trans')) {
        function check_void_bank_trans($type, $type_no) { return true; }
    }
    
    // Banking Functions
    if (!function_exists('add_exchange_variation')) {
        function add_exchange_variation($trans_no, $date_, $acc_id, $account, $currency, $person_type_id, $person_id) { return true; }
    }
    if (!function_exists('add_cust_supp_revaluation')) {
        function add_cust_supp_revaluation($ledger_act, $ex_act, $date, $amount, $person_type_id, $person_id, $memo) { return true; }
    }
    if (!function_exists('get_cust_account_curr_balances')) {
        function get_cust_account_curr_balances($date) { return []; }
    }
    if (!function_exists('get_supp_account_curr_balances')) {
        function get_supp_account_curr_balances($date) { return []; }
    }
    if (!function_exists('get_account_home_balance')) {
        function get_account_home_balance($person_id, $person_type, $rec_account, $to_date) { return 0.0; }
    }
    if (!function_exists('add_exchange_variation_all')) {
        function add_exchange_variation_all($date, $ref, $memo) { return true; }
    }
    
    // Currency Functions
    if (!function_exists('update_currency')) {
        function update_currency($curr_abrev, $symbol, $currency, $country, $hundreds_name, $auto_update) { return true; }
    }
    if (!function_exists('add_currency')) {
        function add_currency($curr_abrev, $symbol, $currency, $country, $hundreds_name, $auto_update) { return true; }
    }
    if (!function_exists('delete_currency')) {
        function delete_currency($curr_code) { return true; }
    }
    if (!function_exists('get_currency')) {
        function get_currency($curr_code) { return ['curr_code' => $curr_code, 'symbol' => '$', 'currency' => 'USD', 'country' => 'US', 'hundreds_name' => 'cents', 'auto_update' => 0, 'inactive' => 0]; }
    }
    if (!function_exists('get_currencies')) {
        function get_currencies($all) { return []; }
    }
    
    // Journal Functions
    if (!function_exists('add_journal')) {
        function add_journal($type, $trans_no, $amount, $tran_date, $currency, $reference, $source_ref, $rate, $event_date, $doc_date) { return true; }
    }
    if (!function_exists('update_journal')) {
        function update_journal($type, $trans_no, $amount, $tran_date, $currency, $reference, $source_ref, $rate, $event_date, $doc_date) { return true; }
    }
    if (!function_exists('delete_journal')) {
        function delete_journal($type, $trans_no) { return true; }
    }
    if (!function_exists('get_journal')) {
        function get_journal($type, $trans_no) { return []; }
    }
    if (!function_exists('write_cust_journal')) {
        function write_cust_journal($trans_type, $trans_no, $branch_id, $date, $ref, $amount, $rate) { return true; }
    }
    if (!function_exists('write_supp_journal')) {
        function write_supp_journal($trans_type, $trans_no, $supp_id, $date, $ref, $amount, $rate, $src_ref) { return true; }
    }
    if (!function_exists('write_journal_entries')) {
        function write_journal_entries($cart) { return true; }
    }
    if (!function_exists('void_journal_trans')) {
        function void_journal_trans($type, $type_no, $use_transaction) { return true; }
    }
    
    // Exchange Rate Functions
    if (!function_exists('get_exchange_rate')) {
        function get_exchange_rate($rate_id) { return 1.0; }
    }
    if (!function_exists('get_date_exchange_rate')) {
        function get_date_exchange_rate($curr_code, $date_) { return 1.0; }
    }
    if (!function_exists('get_last_exchange_rate')) {
        function get_last_exchange_rate($curr_code, $date_) { return 1.0; }
    }
    if (!function_exists('update_exchange_rate')) {
        function update_exchange_rate($curr_code, $date_, $buy_rate, $sell_rate) { return true; }
    }
    if (!function_exists('add_exchange_rate')) {
        function add_exchange_rate($curr_code, $date_, $buy_rate, $sell_rate) { return true; }
    }
    if (!function_exists('add_new_exchange_rate')) {
        function add_new_exchange_rate($curr_code, $date_, $ex_rate) { return true; }
    }
    if (!function_exists('delete_exchange_rate')) {
        function delete_exchange_rate($rate_id) { return true; }
    }
    if (!function_exists('get_extern_rate')) {
        function get_extern_rate($curr_b, $provider, $date) { return 1.0; }
    }
    if (!function_exists('get_sql_for_exchange_rates')) {
        function get_sql_for_exchange_rates($curr) { return ''; }
    }
    
    // GL Trans Functions
    if (!function_exists('add_gl_trans')) {
        function add_gl_trans($type, $trans_id, $date_, $account, $dimension, $dimension2, $memo_, $amount, $currency, $person_type_id, $person_id, $err_msg, $rate) { return true; }
    }
    if (!function_exists('add_gl_trans_std_cost')) {
        function add_gl_trans_std_cost($type, $trans_id, $date_, $account, $dimension, $dimension2, $memo_, $amount, $person_type_id, $person_id, $err_msg) { return true; }
    }
    if (!function_exists('add_gl_balance')) {
        function add_gl_balance($type, $trans_id, $date_, $amount, $person_type_id, $person_id) { return true; }
    }
    if (!function_exists('get_gl_transactions')) {
        function get_gl_transactions($from_date, $to_date, $trans_no, $account, $dimension, $dimension2, $filter_type, $amount_min, $amount_max, $person_id) { return []; }
    }
    if (!function_exists('get_gl_wo_cost_trans')) {
        function get_gl_wo_cost_trans($trans_id, $cost_type, $all_gl) { return []; }
    }
    if (!function_exists('get_gl_wo_issue_trans')) {
        function get_gl_wo_issue_trans($trans_id, $person_id, $all_gl) { return []; }
    }
    if (!function_exists('get_gl_wo_productions')) {
        function get_gl_wo_productions($trans_id, $all_gl) { return []; }
    }
    if (!function_exists('get_gl_balance_from_to')) {
        function get_gl_balance_from_to($from_date, $to_date, $account, $dimension, $dimension2) { return 0.0; }
    }
    if (!function_exists('get_gl_trans_from_to')) {
        function get_gl_trans_from_to($from_date, $to_date, $account, $dimension, $dimension2) { return []; }
    }
    if (!function_exists('get_balance')) {
        function get_balance($account, $dimension, $dimension2, $from, $to, $from_incl, $to_incl) { return 0.0; }
    }
    if (!function_exists('get_budget_trans_from_to')) {
        function get_budget_trans_from_to($from_date, $to_date, $account, $dimension, $dimension2) { return []; }
    }
    if (!function_exists('exists_gl_budget')) {
        function exists_gl_budget($date_, $account, $dimension, $dimension2) { return false; }
    }
    if (!function_exists('add_update_gl_budget_trans')) {
        function add_update_gl_budget_trans($date_, $account, $dimension, $dimension2, $amount) { return true; }
    }
    if (!function_exists('delete_gl_budget_trans')) {
        function delete_gl_budget_trans($date_, $account, $dimension, $dimension2) { return true; }
    }
    if (!function_exists('get_only_budget_trans_from_to')) {
        function get_only_budget_trans_from_to($from_date, $to_date, $account, $dimension, $dimension2) { return []; }
    }
    if (!function_exists('add_gl_tax_details')) {
        function add_gl_tax_details($gl_code, $trans_type, $trans_no, $amount, $ex_rate, $date, $memo, $included, $net_amount) { return true; }
    }
    if (!function_exists('add_trans_tax_details')) {
        function add_trans_tax_details($trans_type, $trans_no, $tax_id, $rate, $included, $amount, $net_amount, $ex_rate, $tran_date, $memo, $reg_type) { return true; }
    }
    if (!function_exists('get_trans_tax_details')) {
        function get_trans_tax_details($trans_type, $trans_no) { return []; }
    }
    if (!function_exists('void_trans_tax_details')) {
        function void_trans_tax_details($type, $type_no) { return true; }
    }
    if (!function_exists('clear_trans_tax_details')) {
        function clear_trans_tax_details($type, $type_no) { return true; }
    }
    if (!function_exists('get_tax_summary')) {
        function get_tax_summary($from, $to, $also_zero_purchases) { return []; }
    }
    if (!function_exists('exists_gl_trans')) {
        function exists_gl_trans($type, $trans_id) { return false; }
    }
    if (!function_exists('void_gl_trans')) {
        function void_gl_trans($type, $trans_id, $nested) { return true; }
    }
    if (!function_exists('clear_gl_trans')) {
        function clear_gl_trans($type, $trans_id, $nested) { return true; }
    }
    if (!function_exists('get_sql_for_journal_inquiry')) {
        function get_sql_for_journal_inquiry($filter, $from, $to, $ref, $memo, $alsoclosed, $user_id, $contractor_id, $dimension) { return ''; }
    }
    
    // Inventory / Stock Functions
    if (!function_exists('add_stock_adjustment')) {
        function add_stock_adjustment($stock_id, $material_cost, $labour_cost, $overhead_cost, $last_cost, $refline, $memo_) { return true; }
    }
    if (!function_exists('void_stock_adjustment')) {
        function void_stock_adjustment($stock_id) { return true; }
    }
    if (!function_exists('get_stock_adjustment_items')) {
        function get_stock_adjustment_items($stock_id) { return []; }
    }
    if (!function_exists('add_stock_adjustment_item')) {
        function add_stock_adjustment_item($stock_id, $material_cost, $labour_cost, $overhead_cost, $last_cost, $refline, $memo_) { return true; }
    }
    if (!function_exists('add_item_category')) {
        function add_item_category($category_id, $category_name, $parent) { return true; }
    }
    if (!function_exists('update_item_category')) {
        function update_item_category($category_id, $category_name, $parent) { return true; }
    }
    if (!function_exists('delete_item_category')) {
        function delete_item_category($category_id) { return true; }
    }
    if (!function_exists('get_item_categories')) {
        function get_item_categories() { return []; }
    }
    if (!function_exists('get_category_name')) {
        function get_category_name($category_id) { return 'Test Category'; }
    }
    if (!function_exists('add_stock_transfer')) {
        function add_stock_transfer($Items, $location_from, $location_to, $date_, $reference, $memo_) { return true; }
    }
    if (!function_exists('add_stock_transfer_item')) {
        function add_stock_transfer_item($transfer_id, $stock_id, $location_from, $location_to, $date_, $reference, $quantity) { return true; }
    }
    if (!function_exists('get_stock_transfer')) {
        function get_stock_transfer($trans_no) { return []; }
    }
    if (!function_exists('get_stock_transfer_items')) {
        function get_stock_transfer_items($trans_no) { return []; }
    }
    if (!function_exists('void_stock_transfer')) {
        function void_stock_transfer($trans_no) { return true; }
    }
    if (!function_exists('add_item_price')) {
        function add_item_price($stock_id, $sales_type_id, $curr_abrev, $price) { return true; }
    }
    if (!function_exists('update_item_price')) {
        function update_item_price($price_id, $sales_type_id, $curr_abrev, $price) { return true; }
    }
    if (!function_exists('delete_item_price')) {
        function delete_item_price($price_id) { return true; }
    }
    if (!function_exists('get_prices')) {
        function get_prices($stock_id) { return []; }
    }
    if (!function_exists('get_stock_price')) {
        function get_stock_price($price_id) { return []; }
    }
    if (!function_exists('get_stock_price_type_currency')) {
        function get_stock_price_type_currency($stock_id, $type, $currency) { return []; }
    }
    
    // Item Purchasing Data Functions
    if (!function_exists('add_item_purchasing_data')) {
        function add_item_purchasing_data($supplier_id, $stock_id, $price, $suppliers_uom, $conversion_factor, $supplier_description) { return true; }
    }
    if (!function_exists('update_item_purchasing_data')) {
        function update_item_purchasing_data($selected_id, $stock_id, $price, $suppliers_uom, $conversion_factor, $supplier_description) { return true; }
    }
    if (!function_exists('delete_item_purchasing_data')) {
        function delete_item_purchasing_data($selected_id, $stock_id) { return true; }
    }
    if (!function_exists('get_items_purchasing_data')) {
        function get_items_purchasing_data($stock_id) { return []; }
    }
    if (!function_exists('get_item_purchasing_data')) {
        function get_item_purchasing_data($selected_id, $stock_id) { return []; }
    }
    
    // Item Unit Functions
    if (!function_exists('write_item_unit')) {
        function write_item_unit($selected, $abbr, $description, $decimals) { return true; }
    }
    if (!function_exists('delete_item_unit')) {
        function delete_item_unit($unit) { return true; }
    }
    if (!function_exists('get_item_unit')) {
        function get_item_unit($unit) { return []; }
    }
    if (!function_exists('get_unit_descr')) {
        function get_unit_descr($unit) { return 'Test Unit'; }
    }
    if (!function_exists('get_all_item_units')) {
        function get_all_item_units($all = false) { return []; }
    }
    if (!function_exists('get_unit_dec')) {
        function get_unit_dec($stock_id) { return 2; }
    }
    
    // Work Order Functions
    if (!function_exists('add_work_order')) {
        function add_work_order($wo_ref, $loc_code, $units_reqd, $stock_id, $type, $date_, $required_by, $memo_, $costs, $cr_acc, $labour, $cr_lab_acc) { return true; }
    }
    if (!function_exists('update_work_order')) {
        function update_work_order($woid, $loc_code, $units_reqd, $stock_id, $date_, $required_by, $memo_) { return true; }
    }
    if (!function_exists('delete_work_order')) {
        function delete_work_order($woid, $stock_id, $qty, $date) { return true; }
    }
    if (!function_exists('get_work_order')) {
        function get_work_order($woid, $allow_null) { return []; }
    }
    if (!function_exists('work_order_has_productions')) {
        function work_order_has_productions($woid) { return false; }
    }
    if (!function_exists('work_order_has_issues')) {
        function work_order_has_issues($woid) { return false; }
    }
    if (!function_exists('work_order_has_payments')) {
        function work_order_has_payments($woid) { return false; }
    }
    if (!function_exists('release_work_order')) {
        function release_work_order($woid, $releaseDate, $memo_) { return true; }
    }
    if (!function_exists('close_work_order')) {
        function close_work_order($woid) { return true; }
    }
    if (!function_exists('work_order_is_closed')) {
        function work_order_is_closed($woid) { return false; }
    }
    if (!function_exists('work_order_update_finished_quantity')) {
        function work_order_update_finished_quantity($woid, $quantity, $force_close) { return true; }
    }
    if (!function_exists('reopen_work_order')) {
        function reopen_work_order($woid) { return true; }
    }
    if (!function_exists('void_work_order')) {
        function void_work_order($woid) { return true; }
    }
    
    // GRN Functions
    if (!function_exists('add_grn')) {
        function add_grn(&$po) { return true; }
    }
    if (!function_exists('add_grn_batch')) {
        function add_grn_batch($po_number, $supplier_id, $reference, $location, $date_, $rate) { return true; }
    }
    if (!function_exists('add_grn_detail_item')) {
        function add_grn_detail_item($grn_batch_id, $po_detail_item, $item_code, $description, $standard_unit_cost, $quantity_received, $price, $quantity) { return true; }
    }
    if (!function_exists('get_grn_batch_from_item')) {
        function get_grn_batch_from_item($item) { return []; }
    }
    if (!function_exists('get_grn_batch')) {
        function get_grn_batch($grn) { return []; }
    }
    if (!function_exists('get_grn_items')) {
        function get_grn_items($grn_batch_id, $supplier_id, $outstanding_only, $is_invoiced_only, $invoice_no, $begin, $end) { return []; }
    }
    if (!function_exists('get_grn_item_detail')) {
        function get_grn_item_detail($grn_item_no) { return []; }
    }
    if (!function_exists('read_grn_items_to_order')) {
        function read_grn_items_to_order(&$grn_batch, &$order) { return true; }
    }
    if (!function_exists('read_grn')) {
        function read_grn($grn_batch, &$order) { return true; }
    }
    if (!function_exists('get_po_grns')) {
        function get_po_grns($po_number) { return []; }
    }
    if (!function_exists('exists_grn')) {
        function exists_grn($grn_batch) { return false; }
    }
    if (!function_exists('exists_grn_on_invoices')) {
        function exists_grn_on_invoices($grn_batch) { return false; }
    }
    if (!function_exists('void_grn')) {
        function void_grn($grn_batch) { return true; }
    }
    
    // Supplier Invoice Item Functions
    if (!function_exists('add_supp_invoice_item')) {
        function add_supp_invoice_item($supp_trans_type, $supp_trans_no, $stock_id, $description, $gl_code, $unit_price, $unit_tax, $quantity, $grn_item_id, $po_detail_item_id, $memo_, $dim_id, $dim2_id) { return true; }
    }
    if (!function_exists('add_supp_invoice_gl_item')) {
        function add_supp_invoice_gl_item($supp_trans_type, $supp_trans_no, $gl_code, $amount, $memo_, $dim_id, $dim2_id) { return true; }
    }
    if (!function_exists('get_supp_invoice_items')) {
        function get_supp_invoice_items($supp_trans_type, $supp_trans_no) { return []; }
    }
    if (!function_exists('void_supp_invoice_items')) {
        function void_supp_invoice_items($type, $type_no) { return true; }
    }
    
    // Supplier Functions
    if (!function_exists('read_supplier_details_to_trans')) {
        function read_supplier_details_to_trans(&$supp_trans, $supplier_id) { return true; }
    }
    if (!function_exists('update_supp_received_items_for_invoice')) {
        function update_supp_received_items_for_invoice($id, $po_detail_item, $qty_invoiced, $chg_price) { return true; }
    }
    if (!function_exists('get_diff_in_home_currency')) {
        function get_diff_in_home_currency($supplier, $old_date, $date, $amount1, $amount2) { return 0.0; }
    }
    if (!function_exists('add_supp_invoice')) {
        function add_supp_invoice(&$supp_trans) { return true; }
    }
    if (!function_exists('get_po_invoices_credits')) {
        function get_po_invoices_credits($po_number) { return []; }
    }
    if (!function_exists('get_tax_overrides')) {
        function get_tax_overrides($trans_type, $trans_no) { return []; }
    }
    if (!function_exists('read_supp_invoice')) {
        function read_supp_invoice($trans_no, $trans_type, &$supp_trans) { return true; }
    }
    if (!function_exists('get_matching_invoice_item')) {
        function get_matching_invoice_item($stock_id, $po_item_id) { return []; }
    }
    if (!function_exists('void_supp_invoice')) {
        function void_supp_invoice($type, $type_no) { return true; }
    }
    if (!function_exists('get_gl_account_info')) {
        function get_gl_account_info($acc) { return []; }
    }
    if (!function_exists('is_reference_already_there')) {
        function is_reference_already_there($supplier_id, $supp_reference, $trans_no) { return false; }
    }
    if (!function_exists('remove_not_invoice_item')) {
        function remove_not_invoice_item($id) { return true; }
    }
    if (!function_exists('find_src_invoices')) {
        function find_src_invoices($cart) { return true; }
    }
    
    // Supplier Functions
    if (!function_exists('add_supplier')) {
        function add_supplier($supp_name, $supp_ref, $address, $supp_address, $gst_no, $website, $supp_account_no, $bank_account, $credit_limit, $dimension_id, $dimension2_id, $curr_code, $payment_terms, $payable_account, $purchase_account, $payment_discount_account, $notes, $tax_group_id, $tax_included) { return true; }
    }
    if (!function_exists('update_supplier')) {
        function update_supplier($supplier_id, $supp_name, $supp_ref, $address, $supp_address, $gst_no, $website, $supp_account_no, $bank_account, $credit_limit, $dimension_id, $dimension2_id, $curr_code, $payment_terms, $payable_account, $purchase_account, $payment_discount_account, $notes, $tax_group_id, $tax_included) { return true; }
    }
    if (!function_exists('delete_supplier')) {
        function delete_supplier($supplier_id) { return true; }
    }
    if (!function_exists('get_supplier_details')) {
        function get_supplier_details($supplier_id, $to = null, $all = true) { return []; }
    }
    if (!function_exists('get_supplier')) {
        function get_supplier($supplier_id) { return ['supplier_id' => $supplier_id, 'supp_name' => 'Test Supplier', 'supp_ref' => 'SUP' . $supplier_id, 'address' => '123 Supplier St', 'curr_code' => 'USD', 'tax_group_id' => 1, 'payment_terms' => 1, 'credit_limit' => 10000.0, 'inactive' => 0]; }
    }
    if (!function_exists('get_supplier_name')) {
        function get_supplier_name($supplier_id) { return 'Test Supplier'; }
    }
    if (!function_exists('get_supplier_accounts')) {
        function get_supplier_accounts($supplier_id) { return []; }
    }
    if (!function_exists('get_supplier_contacts')) {
        function get_supplier_contacts($supplier_id, $action) { return []; }
    }
    if (!function_exists('get_current_supp_credit')) {
        function get_current_supp_credit($supplier_id) { return 0.0; }
    }
    if (!function_exists('is_new_supplier')) {
        function is_new_supplier($id) { return true; }
    }
    if (!function_exists('get_supplier_currency')) {
        function get_supplier_currency($supplier_id) { return 'USD'; }
    }
    if (!function_exists('get_suppliers_search')) {
        function get_suppliers_search($supplier) { return []; }
    }
    
    // Supplier Trans Functions
    if (!function_exists('write_supp_trans')) {
        function write_supp_trans($type, $trans_no, $supplier_id, $date_, $due_date, $reference, $supp_reference, $amount, $amount_tax, $discount, $err_msg, $rate, $included) { return true; }
    }
    if (!function_exists('get_supp_trans')) {
        function get_supp_trans($trans_no, $trans_type, $supplier_id) { return []; }
    }
    if (!function_exists('get_supp_payment_before')) {
        function get_supp_payment_before($supplier_id, $date) { return ''; }
    }
    if (!function_exists('exists_supp_trans')) {
        function exists_supp_trans($type, $type_no) { return false; }
    }
    if (!function_exists('void_supp_trans')) {
        function void_supp_trans($type, $type_no) { return true; }
    }
    if (!function_exists('clear_supp_trans')) {
        function clear_supp_trans($type, $type_no) { return true; }
    }
    if (!function_exists('post_void_supp_trans')) {
        function post_void_supp_trans($type, $type_no) { return true; }
    }
    
    // Credit Status Functions
    if (!function_exists('add_credit_status')) {
        function add_credit_status($account_code, $account_name, $account_type) { return true; }
    }
    if (!function_exists('update_credit_status')) {
        function update_credit_status($account_code, $account_name, $account_type) { return true; }
    }
    if (!function_exists('get_all_credit_status')) {
        function get_all_credit_status() { return []; }
    }
    if (!function_exists('get_credit_status')) {
        function get_credit_status($account_code) { return ['account_code' => $account_code, 'account_name' => 'Test Credit Status', 'account_type' => 'A', 'account_code2' => '', 'inactive' => 0]; }
    }
    if (!function_exists('delete_credit_status')) {
        function delete_credit_status($account_code) { return true; }
    }
    
    // Customer Allocation Functions
    if (!function_exists('add_cust_allocation')) {
        function add_cust_allocation($amount, $trans_type_from, $trans_no_from, $trans_type_to, $trans_no_to, $person_id, $date_) { return true; }
    }
    if (!function_exists('delete_cust_allocation')) {
        function delete_cust_allocation($trans_id) { return true; }
    }
    if (!function_exists('get_cust_allocation')) {
        function get_cust_allocation($trans_id) { return []; }
    }
    if (!function_exists('update_debtor_trans_allocation')) {
        function update_debtor_trans_allocation($trans_type, $trans_no, $person_id) { return true; }
    }
    if (!function_exists('void_cust_allocations')) {
        function void_cust_allocations($type, $type_no, $date) { return true; }
    }
    if (!function_exists('clear_cust_alloctions')) {
        function clear_cust_alloctions($type, $type_no, $person_id, $date) { return true; }
    }
    if (!function_exists('get_allocatable_from_cust_sql')) {
        function get_allocatable_from_cust_sql($customer_id, $settled) { return ''; }
    }
    if (!function_exists('get_allocatable_sales_orders')) {
        function get_allocatable_sales_orders($customer_id, $trans_no, $type) { return []; }
    }
    if (!function_exists('get_allocatable_to_cust_transactions')) {
        function get_allocatable_to_cust_transactions($customer_id, $trans_no, $type) { return []; }
    }
    if (!function_exists('get_allocatable_from_cust_transactions')) {
        function get_allocatable_from_cust_transactions($customer_id, $trans_no, $type) { return []; }
    }
    if (!function_exists('get_sql_for_customer_allocation_inquiry')) {
        function get_sql_for_customer_allocation_inquiry($from, $to, $customer, $filterType, $settled) { return ''; }
    }
    
    // Branches
    if (!function_exists('add_branch')) {
        function add_branch($customer_id, $br_name, $br_ref, $br_address, $salesman, $area, $tax_group_id, $sales_account, $sales_discount_account, $receivables_account, $payment_discount_account, $default_location, $br_post_address, $group_no, $default_ship_via, $notes, $bank_account) { return true; }
    }
    if (!function_exists('update_branch')) {
        function update_branch($customer_id, $branch_code, $br_name, $br_ref, $br_address, $salesman, $area, $tax_group_id, $sales_account, $sales_discount_account, $receivables_account, $payment_discount_account, $default_location, $br_post_address, $group_no, $default_ship_via, $notes, $bank_account) { return true; }
    }
    if (!function_exists('delete_branch')) {
        function delete_branch($customer_id, $branch_code) { return true; }
    }
    if (!function_exists('get_branch')) {
        function get_branch($branch_id) { return []; }
    }
    if (!function_exists('get_cust_branch')) {
        function get_cust_branch($customer_id, $branch_code) { return []; }
    }
    if (!function_exists('get_branch_accounts')) {
        function get_branch_accounts($branch_id) { return []; }
    }
    if (!function_exists('get_branch_name')) {
        function get_branch_name($branch_id) { return 'Branch #' . $branch_id; }
    }
    if (!function_exists('get_cust_branches_from_group')) {
        function get_cust_branches_from_group($group_no) { return []; }
    }
    if (!function_exists('get_default_info_for_branch')) {
        function get_default_info_for_branch($customer_id) { return []; }
    }
    if (!function_exists('get_sql_for_customer_branches')) {
        function get_sql_for_customer_branches($customer_id) { return ''; }
    }
    if (!function_exists('get_branch_contacts')) {
        function get_branch_contacts($branch_code, $action, $customer_id, $default) { return []; }
    }
    if (!function_exists('get_default_branch')) {
        function get_default_branch($customer_id, $ar_account) { return []; }
    }
    if (!function_exists('get_branches_search')) {
        function get_branches_search($customer, $branch) { return []; }
    }
    
    // Customer Functions
    if (!function_exists('add_customer')) {
        function add_customer($CustName, $cust_ref, $address, $tax_id, $curr_code, $dimension_id, $dimension2_id, $credit_status, $payment_terms, $discount, $pymt_discount, $credit_limit, $sales_type, $notes) { return 1001; }
    }
    if (!function_exists('update_customer')) {
        function update_customer($customer_id, $CustName, $cust_ref, $address, $tax_id, $curr_code, $dimension_id, $dimension2_id, $credit_status, $payment_terms, $discount, $pymt_discount, $credit_limit, $sales_type, $notes) { return true; }
    }
    if (!function_exists('delete_customer')) {
        function delete_customer($customer_id) { return true; }
    }
    if (!function_exists('get_customer_details')) {
        function get_customer_details($customer_id, $to = null, $all = true) { return []; }
    }
    if (!function_exists('get_customer')) {
        function get_customer($customer_id) { return ['debtor_no' => $customer_id, 'name' => 'Test Customer', 'debtor_ref' => 'CUST' . $customer_id, 'address' => '123 Test St', 'curr_code' => 'USD', 'tax_id' => '', 'dimension_id' => 0, 'dimension2_id' => 0, 'credit_status' => '0', 'payment_terms' => 1, 'discount' => 0.0, 'pymt_discount' => 0.0, 'credit_limit' => 10000.0, 'sales_type' => 1, 'notes' => '', 'inactive' => 0]; }
    }
    if (!function_exists('get_customer_name')) {
        function get_customer_name($customer_id) { return 'Customer #' . $customer_id; }
    }
    if (!function_exists('get_customer_habit')) {
        function get_customer_habit($customer_id) { return []; }
    }
    if (!function_exists('get_customer_contacts')) {
        function get_customer_contacts($customer_id, $action) { return []; }
    }
    if (!function_exists('get_current_cust_credit')) {
        function get_current_cust_credit($customer_id) { return 0.0; }
    }
    if (!function_exists('is_new_customer')) {
        function is_new_customer($id) { return true; }
    }
    if (!function_exists('get_customer_by_ref')) {
        function get_customer_by_ref($reference) { return []; }
    }
    if (!function_exists('get_customer_currency')) {
        function get_customer_currency($customer_id, $branch_id) { return 'USD'; }
    }
    if (!function_exists('get_customers_search')) {
        function get_customers_search($customer) { return []; }
    }
    if (!function_exists('get_customer_trans_details')) {
        function get_customer_trans_details($debtor_trans_type, $debtor_trans_no) { return []; }
    }
    if (!function_exists('void_customer_trans_details')) {
        function void_customer_trans_details($type, $type_no) { return true; }
    }
    if (!function_exists('write_customer_trans_detail_item')) {
        function write_customer_trans_detail_item($debtor_trans_type, $debtor_trans_no, $stock_id, $description, $quantity, $unit_price, $unit_tax, $discount_percent, $std_cost, $src_id, $line_id) { return true; }
    }
    if (!function_exists('update_customer_trans_version')) {
        function update_customer_trans_version($type, $versions) { return true; }
    }
    if (!function_exists('get_customer_trans_version')) {
        function get_customer_trans_version($type, $trans_no) { return []; }
    }
    if (!function_exists('write_customer_trans')) {
        function write_customer_trans($trans_type, $trans_no, $debtor_no, $BranchNo, $date_, $ref, $Total, $discount, $Tax, $Freight, $FreightTax, $sales_type, $order_no, $ship_via, $due_date, $AllocAmt, $rate, $dimension_id, $dimension2_id, $payment_terms, $tax_included, $prep_amount) { return true; }
    }
    if (!function_exists('get_customer_trans')) {
        function get_customer_trans($trans_no, $trans_type, $customer_id = null) {
            return [
                'trans_no' => $trans_no,
                'type' => $trans_type,
                'debtor_no' => $customer_id ?? 1,
                'branch_code' => 1,
            ];
        }
    }
    if (!function_exists('exists_customer_trans')) {
        function exists_customer_trans($type, $type_no) { return false; }
    }
    if (!function_exists('get_customer_trans_order')) {
        function get_customer_trans_order($type, $trans_no) { return []; }
    }
    if (!function_exists('get_customer_details_from_trans')) {
        function get_customer_details_from_trans($type, $type_no) { return ['name' => 'Customer', 'br_name' => 'Branch']; }
    }
    
    // GL Account Functions
    if (!function_exists('add_gl_account')) {
        function add_gl_account($account_code, $account_name, $account_type, $account_code2) { return true; }
    }
    if (!function_exists('update_gl_account')) {
        function update_gl_account($account_code, $account_name, $account_type, $account_code2) { return true; }
    }
    if (!function_exists('delete_gl_account')) {
        function delete_gl_account($code) { return true; }
    }
    if (!function_exists('get_gl_accounts')) {
        function get_gl_accounts($from, $to, $type) { return []; }
    }
    if (!function_exists('get_gl_account')) {
        function get_gl_account($code) { return ['account_code' => $code, 'account_name' => 'Test Account', 'account_type' => 'A', 'account_code2' => '', 'inactive' => 0]; }
    }
    if (!function_exists('is_account_balancesheet')) {
        function is_account_balancesheet($code) { return false; }
    }
    if (!function_exists('get_gl_account_name')) {
        function get_gl_account_name($code) { return 'Test GL Account'; }
    }
    if (!function_exists('is_subledger_account')) {
        function is_subledger_account($account) { return false; }
    }
    if (!function_exists('get_subaccount_data')) {
        function get_subaccount_data($code_id, $person_id) { return []; }
    }
    if (!function_exists('get_subaccount_name')) {
        function get_subaccount_name($code_id, $person_id) { return 'Test Subaccount'; }
    }
    if (!function_exists('is_bank_account')) {
        function is_bank_account($account_code) { return false; }
    }
    if (!function_exists('get_chart_accounts_search')) {
        function get_chart_accounts_search($like) { return []; }
    }
    
    // Account Types
    if (!function_exists('add_account_type')) {
        function add_account_type($id, $name, $class_id, $parent) { return true; }
    }
    if (!function_exists('update_account_type')) {
        function update_account_type($id, $name, $class_id, $parent, $old_id) { return true; }
    }
    if (!function_exists('get_account_types')) {
        function get_account_types($all, $class_id, $parent) { return []; }
    }
    if (!function_exists('get_account_type')) {
        function get_account_type($id) { return []; }
    }
    if (!function_exists('get_account_type_name')) {
        function get_account_type_name($id) { return 'Test Account Type'; }
    }
    if (!function_exists('delete_account_type')) {
        function delete_account_type($id) { return true; }
    }
    
    // Account Classes
    if (!function_exists('add_account_class')) {
        function add_account_class($id, $name, $ctype) { return true; }
    }
    if (!function_exists('update_account_class')) {
        function update_account_class($id, $name, $ctype) { return true; }
    }
    if (!function_exists('get_account_classes')) {
        function get_account_classes($all, $class_id) { return []; }
    }
    if (!function_exists('get_account_class')) {
        function get_account_class($id) { return []; }
    }
    if (!function_exists('get_account_class_name')) {
        function get_account_class_name($id) { return 'Test Account Class'; }
    }
    if (!function_exists('delete_account_class')) {
        function delete_account_class($id) { return true; }
    }
    
    // Bank Accounts
    if (!function_exists('clear_dflt_curr_account')) {
        function clear_dflt_curr_account($curr_code) { return true; }
    }
    if (!function_exists('add_bank_account')) {
        function add_bank_account($account_code, $account_type, $bank_account_name, $bank_name, $bank_account_number, $bank_address, $bank_curr_code, $dflt_curr_act, $bank_charge_act) { return true; }
    }
    if (!function_exists('update_bank_account')) {
        function update_bank_account($id, $account_code, $account_type, $bank_account_name, $bank_name, $bank_account_number, $bank_address, $bank_curr_code, $dflt_curr_act, $bank_charge_act) { return true; }
    }
    if (!function_exists('delete_bank_account')) {
        function delete_bank_account($id) { return true; }
    }
    if (!function_exists('get_bank_accounts')) {
        function get_bank_accounts($show_inactive) { return []; }
    }
    if (!function_exists('get_bank_gl_account')) {
        function get_bank_gl_account($id) { return []; }
    }
    if (!function_exists('get_bank_charge_account')) {
        function get_bank_charge_account($id) { return ''; }
    }
    
    // Quick Entry
    if (!function_exists('add_quick_entry')) {
        function add_quick_entry($description, $type, $base_amount, $base_desc, $bal_type, $usage) { return true; }
    }
    if (!function_exists('update_quick_entry')) {
        function update_quick_entry($selected_id, $description, $type, $base_amount, $base_desc, $bal_type, $usage) { return true; }
    }
    if (!function_exists('delete_quick_entry')) {
        function delete_quick_entry($selected_id) { return true; }
    }
    if (!function_exists('add_quick_entry_line')) {
        function add_quick_entry_line($qid, $action, $dest_id, $amount, $dim, $dim2, $memo) { return true; }
    }
    if (!function_exists('update_quick_entry_line')) {
        function update_quick_entry_line($selected_id, $qid, $action, $dest_id, $amount, $dim, $dim2, $memo) { return true; }
    }
    if (!function_exists('delete_quick_entry_line')) {
        function delete_quick_entry_line($selected_id) { return true; }
    }
    if (!function_exists('get_quick_entry')) {
        function get_quick_entry($selected_id) { return []; }
    }
    if (!function_exists('get_quick_entry_lines')) {
        function get_quick_entry_lines($qid) { return []; }
    }
    if (!function_exists('get_quick_entry_line')) {
        function get_quick_entry_line($selected_id) { return []; }
    }
    
    // Bank Reconciliation
    if (!function_exists('get_max_reconciled')) {
        function get_max_reconciled($date, $bank_account) { return ''; }
    }
    if (!function_exists('get_ending_reconciled')) {
        function get_ending_reconciled($bank_account, $bank_date) { return ''; }
    }
    if (!function_exists('get_sql_for_bank_account_reconcile')) {
        function get_sql_for_bank_account_reconcile($bank_account, $date) { return ''; }
    }
    if (!function_exists('update_reconciled_values')) {
        function update_reconciled_values($reconcile_id, $reconcile_value, $reconcile_date, $end_balance, $bank_account) { return true; }
    }
    if (!function_exists('get_default_bank_account')) {
        function get_default_bank_account($curr) { return []; }
    }
    if (!function_exists('get_default_customer_bank_account')) {
        function get_default_customer_bank_account($cust_id) { return []; }
    }
    if (!function_exists('get_default_supplier_bank_account')) {
        function get_default_supplier_bank_account($supplier_id) { return []; }
    }
    if (!function_exists('get_bank_account_limit')) {
        function get_bank_account_limit($account, $date, $user) { return 0.0; }
    }
    if (!function_exists('get_bank_account_currency')) {
        function get_bank_account_currency($id) { return 'USD'; }
    }
    
    // Bank Trans
    if (!function_exists('add_bank_trans')) {
        function add_bank_trans($type, $trans_no, $bank_act, $ref, $date_, $amount, $person_type_id, $person_id, $currency, $err_msg, $rate) { return true; }
    }
    if (!function_exists('exists_bank_trans')) {
        function exists_bank_trans($type, $type_no) { return false; }
    }
    if (!function_exists('get_bank_trans')) {
        function get_bank_trans($trans_type, $trans_no, $person_type_id, $person_id) { return []; }
    }
    if (!function_exists('get_bank_trans_for_bank_account')) {
        function get_bank_trans_for_bank_account($bank_account, $from, $to) { return []; }
    }
    if (!function_exists('get_balance_before_for_bank_account')) {
        function get_balance_before_for_bank_account($bank_account, $from) { return ''; }
    }
    if (!function_exists('get_gl_trans_value')) {
        function get_gl_trans_value($account, $type, $trans_no) { return 0.0; }
    }
    if (!function_exists('void_bank_trans')) {
        function void_bank_trans($type, $type_no, $nested) { return true; }
    }
    if (!function_exists('check_bank_account_history')) {
        function check_bank_account_history($delta_amount, $bank_account, $date, $user, $balance_offset) { return true; }
    }
    if (!function_exists('check_void_bank_trans')) {
        function check_void_bank_trans($type, $type_no) { return true; }
    }
    
    // Banking Functions
    if (!function_exists('add_exchange_variation')) {
        function add_exchange_variation($trans_no, $date_, $acc_id, $account, $currency, $person_type_id, $person_id) { return true; }
    }
    if (!function_exists('add_cust_supp_revaluation')) {
        function add_cust_supp_revaluation($ledger_act, $ex_act, $date, $amount, $person_type_id, $person_id, $memo) { return true; }
    }
    if (!function_exists('get_cust_account_curr_balances')) {
        function get_cust_account_curr_balances($date) { return []; }
    }
    if (!function_exists('get_supp_account_curr_balances')) {
        function get_supp_account_curr_balances($date) { return []; }
    }
    if (!function_exists('get_account_home_balance')) {
        function get_account_home_balance($person_id, $person_type, $rec_account, $to_date) { return 0.0; }
    }
    if (!function_exists('add_exchange_variation_all')) {
        function add_exchange_variation_all($date, $ref, $memo) { return true; }
    }
    
    // Currency Functions
    if (!function_exists('update_currency')) {
        function update_currency($curr_abrev, $symbol, $currency, $country, $hundreds_name, $auto_update) { return true; }
    }
    if (!function_exists('add_currency')) {
        function add_currency($curr_abrev, $symbol, $currency, $country, $hundreds_name, $auto_update) { return true; }
    }
    if (!function_exists('delete_currency')) {
        function delete_currency($curr_code) { return true; }
    }
    if (!function_exists('get_currency')) {
        function get_currency($curr_code) { return ['curr_code' => $curr_code, 'symbol' => '$', 'currency' => 'USD', 'country' => 'US', 'hundreds_name' => 'cents', 'auto_update' => 0, 'inactive' => 0]; }
    }
    if (!function_exists('get_currencies')) {
        function get_currencies($all) { return []; }
    }
    
    // Journal Functions
    if (!function_exists('add_journal')) {
        function add_journal($type, $trans_no, $amount, $tran_date, $currency, $reference, $source_ref, $rate, $event_date, $doc_date) { return true; }
    }
    if (!function_exists('update_journal')) {
        function update_journal($type, $trans_no, $amount, $tran_date, $currency, $reference, $source_ref, $rate, $event_date, $doc_date) { return true; }
    }
    if (!function_exists('delete_journal')) {
        function delete_journal($type, $trans_no) { return true; }
    }
    if (!function_exists('get_journal')) {
        function get_journal($type, $trans_no) { return []; }
    }
    if (!function_exists('write_cust_journal')) {
        function write_cust_journal($trans_type, $trans_no, $branch_id, $date, $ref, $amount, $rate) { return true; }
    }
    if (!function_exists('write_supp_journal')) {
        function write_supp_journal($trans_type, $trans_no, $supp_id, $date, $ref, $amount, $rate, $src_ref) { return true; }
    }
    if (!function_exists('write_journal_entries')) {
        function write_journal_entries($cart) { return true; }
    }
    if (!function_exists('void_journal_trans')) {
        function void_journal_trans($type, $type_no, $use_transaction) { return true; }
    }
    
    // Exchange Rate Functions
    if (!function_exists('get_exchange_rate')) {
        function get_exchange_rate($rate_id) { return 1.0; }
    }
    if (!function_exists('get_date_exchange_rate')) {
        function get_date_exchange_rate($curr_code, $date_) { return 1.0; }
    }
    if (!function_exists('get_last_exchange_rate')) {
        function get_last_exchange_rate($curr_code, $date_) { return 1.0; }
    }
    if (!function_exists('update_exchange_rate')) {
        function update_exchange_rate($curr_code, $date_, $buy_rate, $sell_rate) { return true; }
    }
    if (!function_exists('add_exchange_rate')) {
        function add_exchange_rate($curr_code, $date_, $buy_rate, $sell_rate) { return true; }
    }
    if (!function_exists('add_new_exchange_rate')) {
        function add_new_exchange_rate($curr_code, $date_, $ex_rate) { return true; }
    }
    if (!function_exists('delete_exchange_rate')) {
        function delete_exchange_rate($rate_id) { return true; }
    }
    if (!function_exists('get_extern_rate')) {
        function get_extern_rate($curr_b, $provider, $date) { return 1.0; }
    }
    if (!function_exists('get_sql_for_exchange_rates')) {
        function get_sql_for_exchange_rates($curr) { return ''; }
    }
    
    // GL Trans Functions
    if (!function_exists('add_gl_trans')) {
        function add_gl_trans($type, $trans_id, $date_, $account, $dimension, $dimension2, $memo_, $amount, $currency, $person_type_id, $person_id, $err_msg, $rate) { return true; }
    }
    if (!function_exists('add_gl_trans_std_cost')) {
        function add_gl_trans_std_cost($type, $trans_id, $date_, $account, $dimension, $dimension2, $memo_, $amount, $person_type_id, $person_id, $err_msg) { return true; }
    }
    if (!function_exists('add_gl_balance')) {
        function add_gl_balance($type, $trans_id, $date_, $amount, $person_type_id, $person_id) { return true; }
    }
    if (!function_exists('get_gl_transactions')) {
        function get_gl_transactions($from_date, $to_date, $trans_no, $account, $dimension, $dimension2, $filter_type, $amount_min, $amount_max, $person_id) { return []; }
    }
    if (!function_exists('get_gl_wo_cost_trans')) {
        function get_gl_wo_cost_trans($trans_id, $cost_type, $all_gl) { return []; }
    }
    if (!function_exists('get_gl_wo_issue_trans')) {
        function get_gl_wo_issue_trans($trans_id, $person_id, $all_gl) { return []; }
    }
    if (!function_exists('get_gl_wo_productions')) {
        function get_gl_wo_productions($trans_id, $all_gl) { return []; }
    }
    if (!function_exists('get_gl_balance_from_to')) {
        function get_gl_balance_from_to($from_date, $to_date, $account, $dimension, $dimension2) { return 0.0; }
    }
    if (!function_exists('get_gl_trans_from_to')) {
        function get_gl_trans_from_to($from_date, $to_date, $account, $dimension, $dimension2) { return []; }
    }
    if (!function_exists('get_balance')) {
        function get_balance($account, $dimension, $dimension2, $from, $to, $from_incl, $to_incl) { return 0.0; }
    }
    if (!function_exists('get_budget_trans_from_to')) {
        function get_budget_trans_from_to($from_date, $to_date, $account, $dimension, $dimension2) { return []; }
    }
    if (!function_exists('exists_gl_budget')) {
        function exists_gl_budget($date_, $account, $dimension, $dimension2) { return false; }
    }
    if (!function_exists('add_update_gl_budget_trans')) {
        function add_update_gl_budget_trans($date_, $account, $dimension, $dimension2, $amount) { return true; }
    }
    if (!function_exists('delete_gl_budget_trans')) {
        function delete_gl_budget_trans($date_, $account, $dimension, $dimension2) { return true; }
    }
    if (!function_exists('get_only_budget_trans_from_to')) {
        function get_only_budget_trans_from_to($from_date, $to_date, $account, $dimension, $dimension2) { return []; }
    }
    if (!function_exists('add_gl_tax_details')) {
        function add_gl_tax_details($gl_code, $trans_type, $trans_no, $amount, $ex_rate, $date, $memo, $included, $net_amount) { return true; }
    }
    if (!function_exists('add_trans_tax_details')) {
        function add_trans_tax_details($trans_type, $trans_no, $tax_id, $rate, $included, $amount, $net_amount, $ex_rate, $tran_date, $memo, $reg_type) { return true; }
    }
    if (!function_exists('get_trans_tax_details')) {
        function get_trans_tax_details($trans_type, $trans_no) { return []; }
    }
    if (!function_exists('void_trans_tax_details')) {
        function void_trans_tax_details($type, $type_no) { return true; }
    }
    if (!function_exists('clear_trans_tax_details')) {
        function clear_trans_tax_details($type, $type_no) { return true; }
    }
    if (!function_exists('get_tax_summary')) {
        function get_tax_summary($from, $to, $also_zero_purchases) { return []; }
    }
    if (!function_exists('exists_gl_trans')) {
        function exists_gl_trans($type, $trans_id) { return false; }
    }
    if (!function_exists('void_gl_trans')) {
        function void_gl_trans($type, $trans_id, $nested) { return true; }
    }
    if (!function_exists('clear_gl_trans')) {
        function clear_gl_trans($type, $trans_id, $nested) { return true; }
    }
    if (!function_exists('get_sql_for_journal_inquiry')) {
        function get_sql_for_journal_inquiry($filter, $from, $to, $ref, $memo, $alsoclosed, $user_id, $contractor_id, $dimension) { return ''; }
    }
    
    // Inventory / Stock Functions
    if (!function_exists('add_stock_adjustment')) {
        function add_stock_adjustment($stock_id, $material_cost, $labour_cost, $overhead_cost, $last_cost, $refline, $memo_) { return true; }
    }
    if (!function_exists('void_stock_adjustment')) {
        function void_stock_adjustment($stock_id) { return true; }
    }
    if (!function_exists('get_stock_adjustment_items')) {
        function get_stock_adjustment_items($stock_id) { return []; }
    }
    if (!function_exists('add_stock_adjustment_item')) {
        function add_stock_adjustment_item($stock_id, $material_cost, $labour_cost, $overhead_cost, $last_cost, $refline, $memo_) { return true; }
    }
    if (!function_exists('add_item_category')) {
        function add_item_category($category_id, $category_name, $parent) { return true; }
    }
    if (!function_exists('update_item_category')) {
        function update_item_category($category_id, $category_name, $parent) { return true; }
    }
    if (!function_exists('delete_item_category')) {
        function delete_item_category($category_id) { return true; }
    }
    if (!function_exists('get_item_categories')) {
        function get_item_categories() { return []; }
    }
    if (!function_exists('get_category_name')) {
        function get_category_name($category_id) { return 'Test Category'; }
    }
    if (!function_exists('add_stock_transfer')) {
        function add_stock_transfer($Items, $location_from, $location_to, $date_, $reference, $memo_) { return true; }
    }
    if (!function_exists('add_stock_transfer_item')) {
        function add_stock_transfer_item($transfer_id, $stock_id, $location_from, $location_to, $date_, $reference, $quantity) { return true; }
    }
    if (!function_exists('get_stock_transfer')) {
        function get_stock_transfer($trans_no) { return []; }
    }
    if (!function_exists('get_stock_transfer_items')) {
        function get_stock_transfer_items($trans_no) { return []; }
    }
    if (!function_exists('void_stock_transfer')) {
        function void_stock_transfer($trans_no) { return true; }
    }
    if (!function_exists('add_item_price')) {
        function add_item_price($stock_id, $sales_type_id, $curr_abrev, $price) { return true; }
    }
    if (!function_exists('update_item_price')) {
        function update_item_price($price_id, $sales_type_id, $curr_abrev, $price) { return true; }
    }
    if (!function_exists('delete_item_price')) {
        function delete_item_price($price_id) { return true; }
    }
    if (!function_exists('get_prices')) {
        function get_prices($stock_id) { return []; }
    }
    if (!function_exists('get_stock_price')) {
        function get_stock_price($price_id) { return []; }
    }
    if (!function_exists('get_stock_price_type_currency')) {
        function get_stock_price_type_currency($stock_id, $type, $currency) { return []; }
    }
    
    // Item Purchasing Data Functions
    if (!function_exists('add_item_purchasing_data')) {
        function add_item_purchasing_data($supplier_id, $stock_id, $price, $suppliers_uom, $conversion_factor, $supplier_description) { return true; }
    }
    if (!function_exists('update_item_purchasing_data')) {
        function update_item_purchasing_data($selected_id, $stock_id, $price, $suppliers_uom, $conversion_factor, $supplier_description) { return true; }
    }
    if (!function_exists('delete_item_purchasing_data')) {
        function delete_item_purchasing_data($selected_id, $stock_id) { return true; }
    }
    if (!function_exists('get_items_purchasing_data')) {
        function get_items_purchasing_data($stock_id) { return []; }
    }
    if (!function_exists('get_item_purchasing_data')) {
        function get_item_purchasing_data($selected_id, $stock_id) { return []; }
    }
    
    // Item Unit Functions
    if (!function_exists('write_item_unit')) {
        function write_item_unit($selected, $abbr, $description, $decimals) { return true; }
    }
    if (!function_exists('delete_item_unit')) {
        function delete_item_unit($unit) { return true; }
    }
    if (!function_exists('get_item_unit')) {
        function get_item_unit($unit) { return []; }
    }
    if (!function_exists('get_unit_descr')) {
        function get_unit_descr($unit) { return 'Test Unit'; }
    }
    if (!function_exists('get_all_item_units')) {
        function get_all_item_units($all = false) { return []; }
    }
    if (!function_exists('get_unit_dec')) {
        function get_unit_dec($stock_id) { return 2; }
    }
    
    // Work Order Functions
    if (!function_exists('add_work_order')) {
        function add_work_order($wo_ref, $loc_code, $units_reqd, $stock_id, $type, $date_, $required_by, $memo_, $costs, $cr_acc, $labour, $cr_lab_acc) { return true; }
    }
    if (!function_exists('update_work_order')) {
        function update_work_order($woid, $loc_code, $units_reqd, $stock_id, $date_, $required_by, $memo_) { return true; }
    }
    if (!function_exists('delete_work_order')) {
        function delete_work_order($woid, $stock_id, $qty, $date) { return true; }
    }
    if (!function_exists('get_work_order')) {
        function get_work_order($woid, $allow_null) { return []; }
    }
    if (!function_exists('work_order_has_productions')) {
        function work_order_has_productions($woid) { return false; }
    }
    if (!function_exists('work_order_has_issues')) {
        function work_order_has_issues($woid) { return false; }
    }
    if (!function_exists('work_order_has_payments')) {
        function work_order_has_payments($woid) { return false; }
    }
    if (!function_exists('release_work_order')) {
        function release_work_order($woid, $releaseDate, $memo_) { return true; }
    }
    if (!function_exists('close_work_order')) {
        function close_work_order($woid) { return true; }
    }
    if (!function_exists('work_order_is_closed')) {
        function work_order_is_closed($woid) { return false; }
    }
    if (!function_exists('work_order_update_finished_quantity')) {
        function work_order_update_finished_quantity($woid, $quantity, $force_close) { return true; }
    }
    if (!function_exists('reopen_work_order')) {
        function reopen_work_order($woid) { return true; }
    }
    if (!function_exists('void_work_order')) {
        function void_work_order($woid) { return true; }
    }
    
    // GRN Functions
    if (!function_exists('add_grn')) {
        function add_grn(&$po) { return true; }
    }
    if (!function_exists('add_grn_batch')) {
        function add_grn_batch($po_number, $supplier_id, $reference, $location, $date_, $rate) { return true; }
    }
    if (!function_exists('add_grn_detail_item')) {
        function add_grn_detail_item($grn_batch_id, $po_detail_item, $item_code, $description, $standard_unit_cost, $quantity_received, $price, $quantity) { return true; }
    }
    if (!function_exists('get_grn_batch_from_item')) {
        function get_grn_batch_from_item($item) { return []; }
    }
    if (!function_exists('get_grn_batch')) {
        function get_grn_batch($grn) { return []; }
    }
    if (!function_exists('get_grn_items')) {
        function get_grn_items($grn_batch_id, $supplier_id, $outstanding_only, $is_invoiced_only, $invoice_no, $begin, $end) { return []; }
    }
    if (!function_exists('get_grn_item_detail')) {
        function get_grn_item_detail($grn_item_no) { return []; }
    }
    if (!function_exists('read_grn_items_to_order')) {
        function read_grn_items_to_order(&$grn_batch, &$order) { return true; }
    }
    if (!function_exists('read_grn')) {
        function read_grn($grn_batch, &$order) { return true; }
    }
    if (!function_exists('get_po_grns')) {
        function get_po_grns($po_number) { return []; }
    }
    if (!function_exists('exists_grn')) {
        function exists_grn($grn_batch) { return false; }
    }
    if (!function_exists('exists_grn_on_invoices')) {
        function exists_grn_on_invoices($grn_batch) { return false; }
    }
    if (!function_exists('void_grn')) {
        function void_grn($grn_batch) { return true; }
    }
    
    // Supplier Invoice Item Functions
    if (!function_exists('add_supp_invoice_item')) {
        function add_supp_invoice_item($supp_trans_type, $supp_trans_no, $stock_id, $description, $gl_code, $unit_price, $unit_tax, $quantity, $grn_item_id, $po_detail_item_id, $memo_, $dim_id, $dim2_id) { return true; }
    }
    if (!function_exists('add_supp_invoice_gl_item')) {
        function add_supp_invoice_gl_item($supp_trans_type, $supp_trans_no, $gl_code, $amount, $memo_, $dim_id, $dim2_id) { return true; }
    }
    if (!function_exists('get_supp_invoice_items')) {
        function get_supp_invoice_items($supp_trans_type, $supp_trans_no) { return []; }
    }
    if (!function_exists('void_supp_invoice_items')) {
        function void_supp_invoice_items($type, $type_no) { return true; }
    }
    
    // Supplier Functions
    if (!function_exists('read_supplier_details_to_trans')) {
        function read_supplier_details_to_trans(&$supp_trans, $supplier_id) { return true; }
    }
    if (!function_exists('update_supp_received_items_for_invoice')) {
        function update_supp_received_items_for_invoice($id, $po_detail_item, $qty_invoiced, $chg_price) { return true; }
    }
    if (!function_exists('get_diff_in_home_currency')) {
        function get_diff_in_home_currency($supplier, $old_date, $date, $amount1, $amount2) { return 0.0; }
    }
    if (!function_exists('add_supp_invoice')) {
        function add_supp_invoice(&$supp_trans) { return true; }
    }
    if (!function_exists('get_po_invoices_credits')) {
        function get_po_invoices_credits($po_number) { return []; }
    }
    if (!function_exists('get_tax_overrides')) {
        function get_tax_overrides($trans_type, $trans_no) { return []; }
    }
    if (!function_exists('read_supp_invoice')) {
        function read_supp_invoice($trans_no, $trans_type, &$supp_trans) { return true; }
    }
    if (!function_exists('get_matching_invoice_item')) {
        function get_matching_invoice_item($stock_id, $po_item_id) { return []; }
    }
    if (!function_exists('void_supp_invoice')) {
        function void_supp_invoice($type, $type_no) { return true; }
    }
    if (!function_exists('get_gl_account_info')) {
        function get_gl_account_info($acc) { return []; }
    }
    if (!function_exists('is_reference_already_there')) {
        function is_reference_already_there($supplier_id, $supp_reference, $trans_no) { return false; }
    }
    if (!function_exists('remove_not_invoice_item')) {
        function remove_not_invoice_item($id) { return true; }
    }
    if (!function_exists('find_src_invoices')) {
        function find_src_invoices($cart) { return true; }
    }
    
    // Supplier Functions
    if (!function_exists('add_supplier')) {
        function add_supplier($supp_name, $supp_ref, $address, $supp_address, $gst_no, $website, $supp_account_no, $bank_account, $credit_limit, $dimension_id, $dimension2_id, $curr_code, $payment_terms, $payable_account, $purchase_account, $payment_discount_account, $notes, $tax_group_id, $tax_included) { return true; }
    }
    if (!function_exists('update_supplier')) {
        function update_supplier($supplier_id, $supp_name, $supp_ref, $address, $supp_address, $gst_no, $website, $supp_account_no, $bank_account, $credit_limit, $dimension_id, $dimension2_id, $curr_code, $payment_terms, $payable_account, $purchase_account, $payment_discount_account, $notes, $tax_group_id, $tax_included) { return true; }
    }
    if (!function_exists('delete_supplier')) {
        function delete_supplier($supplier_id) { return true; }
    }
    if (!function_exists('get_supplier_details')) {
        function get_supplier_details($supplier_id, $to = null, $all = true) { return []; }
    }
    if (!function_exists('get_supplier')) {
        function get_supplier($supplier_id) { return ['supplier_id' => $supplier_id, 'supp_name' => 'Test Supplier', 'supp_ref' => 'SUP' . $supplier_id, 'address' => '123 Supplier St', 'curr_code' => 'USD', 'tax_group_id' => 1, 'payment_terms' => 1, 'credit_limit' => 10000.0, 'inactive' => 0]; }
    }
    if (!function_exists('get_supplier_name')) {
        function get_supplier_name($supplier_id) { return 'Test Supplier'; }
    }
    if (!function_exists('get_supplier_accounts')) {
        function get_supplier_accounts($supplier_id) { return []; }
    }
    if (!function_exists('get_supplier_contacts')) {
        function get_supplier_contacts($supplier_id, $action) { return []; }
    }
    if (!function_exists('get_current_supp_credit')) {
        function get_current_supp_credit($supplier_id) { return 0.0; }
    }
    if (!function_exists('is_new_supplier')) {
        function is_new_supplier($id) { return true; }
    }
    if (!function_exists('get_supplier_currency')) {
        function get_supplier_currency($supplier_id) { return 'USD'; }
    }
    if (!function_exists('get_suppliers_search')) {
        function get_suppliers_search($supplier) { return []; }
    }
    
    // Supplier Trans Functions
    if (!function_exists('write_supp_trans')) {
        function write_supp_trans($type, $trans_no, $supplier_id, $date_, $due_date, $reference, $supp_reference, $amount, $amount_tax, $discount, $err_msg, $rate, $included) { return true; }
    }
    if (!function_exists('get_supp_trans')) {
        function get_supp_trans($trans_no, $trans_type, $supplier_id) { return []; }
    }
    if (!function_exists('get_supp_payment_before')) {
        function get_supp_payment_before($supplier_id, $date) { return ''; }
    }
    if (!function_exists('exists_supp_trans')) {
        function exists_supp_trans($type, $type_no) { return false; }
    }
    if (!function_exists('void_supp_trans')) {
        function void_supp_trans($type, $type_no) { return true; }
    }
    if (!function_exists('clear_supp_trans')) {
        function clear_supp_trans($type, $type_no) { return true; }
    }
    if (!function_exists('post_void_supp_trans')) {
        function post_void_supp_trans($type, $type_no) { return true; }
    }
    
}
namespace KsfBankImport\Services {
    if (!function_exists('KsfBankImport\Services\get_exchange_rate_from_to')) {
        function get_exchange_rate_from_to($from, $to, $date) {
            // Mock exchange rates for testing
            $rates = [
                'USD_CAD' => 1.30,
                'CAD_USD' => 0.77,
                'USD_EUR' => 0.85,
                'EUR_USD' => 1.18,
                'CAD_EUR' => 0.65,
                'EUR_CAD' => 1.54,
            ];

            $key = "{$from}_{$to}";
            return $rates[$key] ?? 1.0;
        }
    }
}