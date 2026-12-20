<?php

declare(strict_types=1);

namespace Ksfraser\FAMock;

use PDO;

/**
 * Seeded in-memory SQLite database for FrontAccounting module tests.
 *
 * Creates a coherent fixture dataset with a few rows in every table used by
 * ksf_bank_import. FA enforces most foreign keys in PHP rather than in the
 * database, so the seed data deliberately resolves every logical cross
 * reference (statement ids, bank accounts, GL accounts, partners, posting
 * audit rows, OCR/session links) to a row that exists in the fixture.
 */
final class SeededDatabase
{
    /**
     * Build a fresh seeded database.
     */
    public static function createPdo(): PDO
    {
        $pdo = new PDO('sqlite::memory:', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        self::createSchema($pdo);
        self::seed($pdo);

        return $pdo;
    }

    /**
     * Create tables for both prefixed (0_*) and unprefixed names.
     *
     * The bank_import codebase uses both conventions, so mirrored tables keep
     * multi-step tests working regardless of which spelling a query uses.
     */
    public static function createSchema(PDO $pdo): void
    {
        foreach (self::schemaSql() as $table => $sql) {
            $pdo->exec($sql);
            if (strpos($table, '0_') !== 0) {
                $pdo->exec(str_replace('`' . $table . '`', '`0_' . $table . '`', $sql));
            }
        }
    }

    /**
     * Seed every table with a small, cross-reference-consistent dataset.
     */
    public static function seed(PDO $pdo): void
    {
        foreach (self::seedSql() as $sql) {
            $pdo->exec($sql);
            if (preg_match('/INSERT\s+INTO\s+`([^`]+)`/i', $sql, $m) && strpos($m[1], '0_') !== 0) {
                $pdo->exec(str_replace('`' . $m[1] . '`', '`0_' . $m[1] . '`', $sql));
            }
        }
    }

    /**
     * Remove all rows from a table (both prefixed and unprefixed variants).
     */
    public static function clearTable(PDO $pdo, string $table): void
    {
        $names = [$table];
        if (strpos($table, '0_') !== 0) {
            $names[] = '0_' . $table;
        }
        foreach ($names as $name) {
            $pdo->exec('DELETE FROM `' . $name . '`');
        }
    }

    /**
     * @return array<string, string> table name => CREATE TABLE statement
     */
    public static function schemaSql(): array
    {
        return [
            'bank_accounts' => 'CREATE TABLE IF NOT EXISTS `bank_accounts` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                bank_account_name TEXT,
                bank_name TEXT,
                bank_account_number TEXT,
                account_code TEXT,
                bank_curr_code TEXT,
                inactive INTEGER DEFAULT 0,
                last_reconciled_date TEXT,
                ending_reconcile_balance TEXT
            )',
            'chart_master' => 'CREATE TABLE IF NOT EXISTS `chart_master` (
                account_code TEXT PRIMARY KEY,
                account_name TEXT,
                account_type TEXT,
                account_code2 TEXT
            )',
            'chart_types' => 'CREATE TABLE IF NOT EXISTS `chart_types` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT,
                class TEXT,
                order_ INTEGER,
                inactive INTEGER DEFAULT 0
            )',
            'debtors_master' => 'CREATE TABLE IF NOT EXISTS `debtors_master` (
                debtor_no INTEGER PRIMARY KEY,
                name TEXT,
                debtor_ref TEXT,
                curr_code TEXT,
                inactive INTEGER DEFAULT 0
            )',
            'cust_branch' => 'CREATE TABLE IF NOT EXISTS `cust_branch` (
                branch_code INTEGER PRIMARY KEY,
                debtor_no INTEGER,
                br_name TEXT,
                br_ref TEXT,
                sales_account TEXT,
                receivables_account TEXT,
                inactive INTEGER DEFAULT 0
            )',
            'suppliers' => 'CREATE TABLE IF NOT EXISTS `suppliers` (
                supplier_id INTEGER PRIMARY KEY,
                supp_name TEXT,
                supp_ref TEXT,
                curr_code TEXT,
                inactive INTEGER DEFAULT 0,
                tax_group_id INTEGER,
                payment_terms INTEGER
            )',
            'quick_entries' => 'CREATE TABLE IF NOT EXISTS `quick_entries` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                description TEXT,
                type INTEGER,
                person_id INTEGER,
                bank_account INTEGER,
                inactive INTEGER DEFAULT 0
            )',
            'quick_entry_lines' => 'CREATE TABLE IF NOT EXISTS `quick_entry_lines` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                qe_id INTEGER,
                amount TEXT,
                count_ INTEGER,
                memo TEXT,
                action TEXT,
                dest_id TEXT
            )',
            'gl_trans' => 'CREATE TABLE IF NOT EXISTS `gl_trans` (
                type INTEGER,
                type_no INTEGER,
                tran_date TEXT,
                account TEXT,
                amount TEXT,
                memo_ TEXT,
                person_id INTEGER,
                person_type_id INTEGER
            )',
            'bank_trans' => 'CREATE TABLE IF NOT EXISTS `bank_trans` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                type INTEGER,
                trans_no INTEGER,
                bank_act INTEGER,
                ref TEXT,
                trans_date TEXT,
                amount TEXT,
                reconciled INTEGER DEFAULT 0,
                memo TEXT
            )',
            'users' => 'CREATE TABLE IF NOT EXISTS `users` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id TEXT,
                real_name TEXT
            )',
            'bi_statements' => 'CREATE TABLE IF NOT EXISTS `bi_statements` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                bank TEXT,
                account TEXT,
                currency TEXT,
                startBalance TEXT,
                endBalance TEXT,
                smtDate TEXT,
                number INTEGER,
                seq INTEGER,
                statementId TEXT,
                acctid TEXT,
                bankid TEXT,
                intu_bid TEXT,
                updated_ts TEXT
            )',
            'bi_transactions' => 'CREATE TABLE IF NOT EXISTS `bi_transactions` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                smt_id INTEGER,
                valueTimestamp TEXT,
                entryTimestamp TEXT,
                account TEXT,
                accountName TEXT,
                transactionType TEXT,
                transactionCode TEXT,
                transactionCodeDesc TEXT,
                transactionDC TEXT,
                transactionAmount TEXT,
                transactionTitle TEXT,
                status INTEGER DEFAULT 0,
                matchinfo TEXT,
                fa_trans_type INTEGER DEFAULT 0,
                fa_trans_no INTEGER DEFAULT 0,
                fitid TEXT,
                acctid TEXT,
                merchant TEXT,
                category TEXT,
                sic TEXT,
                memo TEXT,
                checknumber INTEGER,
                amount TEXT,
                our_account TEXT,
                ourBankAccountName TEXT,
                ourBankAccountCode TEXT,
                otherBankAccount TEXT,
                otherBankAccountName TEXT,
                updated_ts TEXT,
                matched INTEGER DEFAULT 0,
                created TEXT,
                g_partner INTEGER,
                g_option INTEGER,
                bankid TEXT,
                intu_bid TEXT,
                city TEXT,
                province TEXT,
                country TEXT,
                postalcode TEXT,
                address TEXT,
                rewards TEXT,
                cardnumber TEXT,
                nameoncard TEXT,
                email TEXT,
                phone TEXT,
                source TEXT,
                duplicate_id INTEGER,
                decision_status TEXT
            )',
            'bi_partners_data' => 'CREATE TABLE IF NOT EXISTS `bi_partners_data` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                partner_id INTEGER,
                partner_detail_id INTEGER,
                partner_type TEXT,
                data TEXT,
                name TEXT,
                occurrence_count INTEGER DEFAULT 0,
                last_matched_ts TEXT,
                category TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
                UNIQUE (name, partner_type)
            )',
            'bi_uploaded_files' => 'CREATE TABLE IF NOT EXISTS `bi_uploaded_files` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                filename TEXT NOT NULL,
                original_filename TEXT NOT NULL,
                file_path TEXT NOT NULL,
                file_size INTEGER NOT NULL,
                file_type TEXT,
                upload_date TEXT NOT NULL,
                upload_user TEXT NOT NULL,
                parser_type TEXT,
                bank_account_id INTEGER,
                statement_count INTEGER DEFAULT 0,
                notes TEXT
            )',
            'bi_file_statements' => 'CREATE TABLE IF NOT EXISTS `bi_file_statements` (
                file_id INTEGER NOT NULL,
                statement_id INTEGER NOT NULL,
                PRIMARY KEY (file_id, statement_id)
            )',
            'bi_config' => 'CREATE TABLE IF NOT EXISTS `bi_config` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                config_key TEXT NOT NULL UNIQUE,
                config_value TEXT,
                config_type TEXT DEFAULT "string",
                description TEXT,
                category TEXT DEFAULT "general",
                is_system INTEGER DEFAULT 0,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
                updated_by TEXT
            )',
            'bi_config_history' => 'CREATE TABLE IF NOT EXISTS `bi_config_history` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                config_key TEXT NOT NULL,
                old_value TEXT,
                new_value TEXT,
                changed_at TEXT DEFAULT CURRENT_TIMESTAMP,
                changed_by TEXT NOT NULL,
                change_reason TEXT
            )',
            'bi_bank_accounts' => 'CREATE TABLE IF NOT EXISTS `bi_bank_accounts` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                bank_account_id INTEGER NOT NULL,
                updated_ts TEXT DEFAULT CURRENT_TIMESTAMP,
                intu_bid TEXT DEFAULT "",
                bankid TEXT DEFAULT "",
                acctid TEXT DEFAULT "",
                accttype TEXT,
                curdef TEXT
            )',
            'bi_transactions_dupe' => 'CREATE TABLE IF NOT EXISTS `bi_transactions_dupe` (
                duplicate_id INTEGER PRIMARY KEY AUTOINCREMENT,
                transaction_code TEXT NOT NULL,
                trans_date TEXT NOT NULL,
                amount TEXT NOT NULL,
                counterparty_name TEXT,
                description TEXT,
                reference_number TEXT,
                bank_account_id INTEGER NOT NULL,
                partner_type TEXT,
                bank_code TEXT,
                matched_to_code TEXT,
                confidence_score TEXT,
                match_type TEXT,
                decision_status TEXT DEFAULT "PENDING",
                decided_by TEXT,
                decided_at TEXT,
                reason TEXT,
                notes TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            )',
            'bi_transactions_dupe_audit' => 'CREATE TABLE IF NOT EXISTS `bi_transactions_dupe_audit` (
                audit_id INTEGER PRIMARY KEY AUTOINCREMENT,
                duplicate_id INTEGER NOT NULL,
                old_status TEXT,
                new_status TEXT,
                decision_status TEXT,
                decided_by TEXT,
                changed_by TEXT,
                reason TEXT,
                change_reason TEXT,
                changed_at TEXT DEFAULT CURRENT_TIMESTAMP
            )',
            'bi_transactions_rejected_archive' => 'CREATE TABLE IF NOT EXISTS `bi_transactions_rejected_archive` (
                archive_id INTEGER PRIMARY KEY AUTOINCREMENT,
                duplicate_id INTEGER NOT NULL UNIQUE,
                transaction_code TEXT NOT NULL,
                status TEXT NOT NULL,
                reason TEXT,
                notes TEXT,
                snapshot_json TEXT,
                archived_by TEXT NOT NULL,
                archived_at TEXT NOT NULL,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            )',
            'bi_posting_audit_log' => 'CREATE TABLE IF NOT EXISTS `bi_posting_audit_log` (
                audit_id INTEGER PRIMARY KEY AUTOINCREMENT,
                duplicate_id INTEGER NOT NULL,
                transaction_code TEXT NOT NULL,
                main_transaction_id INTEGER,
                posting_status TEXT NOT NULL,
                actor TEXT NOT NULL,
                message TEXT,
                retry_count INTEGER DEFAULT 0,
                posted_at TEXT NOT NULL,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            )',
            'bi_posting_status' => 'CREATE TABLE IF NOT EXISTS `bi_posting_status` (
                duplicate_id INTEGER PRIMARY KEY,
                posting_status TEXT DEFAULT "PENDING",
                retry_count INTEGER DEFAULT 0,
                last_retry_at TEXT,
                last_error TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            )',
            'bi_gc_account_mapping' => 'CREATE TABLE IF NOT EXISTS `bi_gc_account_mapping` (
                mapping_id INTEGER PRIMARY KEY AUTOINCREMENT,
                gc_account_code TEXT NOT NULL UNIQUE,
                fa_gl_account TEXT NOT NULL,
                auto_matched INTEGER DEFAULT 0,
                description_match TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            )',
            'bi_gc_splits' => 'CREATE TABLE IF NOT EXISTS `bi_gc_splits` (
                gc_split_id INTEGER PRIMARY KEY AUTOINCREMENT,
                transaction_code TEXT NOT NULL,
                line_no INTEGER NOT NULL,
                total_lines INTEGER NOT NULL,
                gc_account_code TEXT,
                gc_account_name TEXT,
                split_amount TEXT NOT NULL,
                split_dc TEXT NOT NULL,
                split_memo TEXT,
                is_bank_split INTEGER DEFAULT 0,
                fa_gl_account TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            )',
            'bi_statement_ocr' => 'CREATE TABLE IF NOT EXISTS `bi_statement_ocr` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                account_identifier TEXT,
                statement_start_date TEXT,
                statement_end_date TEXT,
                opening_balance TEXT,
                closing_balance TEXT,
                due_date TEXT,
                lines_json TEXT NOT NULL,
                raw_ocr_json TEXT NOT NULL,
                model_metadata TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            )',
            'bi_statement_upload' => 'CREATE TABLE IF NOT EXISTS `bi_statement_upload` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                original_filename TEXT NOT NULL,
                stored_path TEXT NOT NULL,
                file_size_bytes INTEGER NOT NULL,
                bank_account_id INTEGER,
                statement_ocr_id INTEGER,
                uploaded_by_user_id INTEGER NOT NULL DEFAULT 0,
                uploaded_at TEXT DEFAULT CURRENT_TIMESTAMP
            )',
            'bi_reconciliation_session' => 'CREATE TABLE IF NOT EXISTS `bi_reconciliation_session` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                statement_ocr_id INTEGER NOT NULL,
                bank_account_id INTEGER,
                matched_pairs_json TEXT,
                unmatched_statement_line_ids TEXT,
                unmatched_bank_transaction_ids TEXT,
                status TEXT DEFAULT "pending",
                created_by_user_id INTEGER,
                persisted_by_user_id INTEGER,
                persisted_at TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            )',
            'db_migrations' => 'CREATE TABLE IF NOT EXISTS `db_migrations` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                version TEXT NOT NULL UNIQUE,
                description TEXT,
                batch INTEGER,
                executed_at TEXT DEFAULT CURRENT_TIMESTAMP
            )',
            'schema_migrations' => 'CREATE TABLE IF NOT EXISTS `schema_migrations` (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                migration TEXT NOT NULL UNIQUE,
                batch INTEGER NOT NULL,
                executed_at TEXT DEFAULT CURRENT_TIMESTAMP
            )',
        ];
    }

    /**
     * @return array<int, string> INSERT statements
     */
    public static function seedSql(): array
    {
        return [
            "INSERT INTO `bank_accounts` (id, bank_account_name, bank_name, bank_account_number, account_code, bank_curr_code, inactive) VALUES (1, 'Petty Cash', 'Cash', 'CASH-001', '1000', 'USD', 0)",
            "INSERT INTO `bank_accounts` (id, bank_account_name, bank_name, bank_account_number, account_code, bank_curr_code, inactive) VALUES (2, 'Savings Account', 'Test Bank', 'SAV-002', '1001', 'USD', 0)",
            "INSERT INTO `bank_accounts` (id, bank_account_name, bank_name, bank_account_number, account_code, bank_curr_code, inactive) VALUES (3, 'Chequing Account', 'Test Bank', 'CHQ-003', '1002', 'CAD', 0)",
            "INSERT INTO `bank_accounts` (id, bank_account_name, bank_name, bank_account_number, account_code, bank_curr_code, inactive) VALUES (4, 'Credit Card - Visa', 'Test Bank', 'VISA-004', '2001', 'USD', 0)",
            "INSERT INTO `bank_accounts` (id, bank_account_name, bank_name, bank_account_number, account_code, bank_curr_code, inactive) VALUES (5, 'Credit Card - Mastercard', 'Test Bank', 'MC-005', '2002', 'USD', 0)",
            "INSERT INTO `bank_accounts` (id, bank_account_name, bank_name, bank_account_number, account_code, bank_curr_code, inactive) VALUES (6, 'Test Bank Account 1', 'Test Bank', '001', '1001', 'USD', 0)",
            "INSERT INTO `bank_accounts` (id, bank_account_name, bank_name, bank_account_number, account_code, bank_curr_code, inactive) VALUES (7, 'Test Bank Account 2', 'Test Bank 2', '002', '1002', 'CAD', 0)",

            "INSERT INTO `chart_master` (account_code, account_name, account_type, account_code2) VALUES ('1000', 'Cash', 'A', '')",
            "INSERT INTO `chart_master` (account_code, account_name, account_type, account_code2) VALUES ('1001', 'Savings', 'A', '')",
            "INSERT INTO `chart_master` (account_code, account_name, account_type, account_code2) VALUES ('1002', 'Chequing', 'A', '')",
            "INSERT INTO `chart_master` (account_code, account_name, account_type, account_code2) VALUES ('1003', 'Petty Cash', 'A', '')",
            "INSERT INTO `chart_master` (account_code, account_name, account_type, account_code2) VALUES ('1004', 'Bank Charges', 'E', '')",
            "INSERT INTO `chart_master` (account_code, account_name, account_type, account_code2) VALUES ('1100', 'Accounts Receivable', 'A', '')",
            "INSERT INTO `chart_master` (account_code, account_name, account_type, account_code2) VALUES ('1200', 'Inventory', 'A', '')",
            "INSERT INTO `chart_master` (account_code, account_name, account_type, account_code2) VALUES ('2001', 'Credit Card - Visa', 'L', '')",
            "INSERT INTO `chart_master` (account_code, account_name, account_type, account_code2) VALUES ('2002', 'Credit Card - Mastercard', 'L', '')",
            "INSERT INTO `chart_master` (account_code, account_name, account_type, account_code2) VALUES ('2100', 'Accounts Payable', 'L', '')",
            "INSERT INTO `chart_master` (account_code, account_name, account_type, account_code2) VALUES ('4100', 'Sales', 'I', '')",
            "INSERT INTO `chart_master` (account_code, account_name, account_type, account_code2) VALUES ('5100', 'Cost of Goods Sold', 'C', '')",

            "INSERT INTO `chart_types` (id, name, class, order_, inactive) VALUES (1, 'Current Assets', 'A', 1, 0)",
            "INSERT INTO `chart_types` (id, name, class, order_, inactive) VALUES (2, 'Current Liabilities', 'L', 2, 0)",

            "INSERT INTO `debtors_master` (debtor_no, name, debtor_ref, curr_code, inactive) VALUES (1, 'Acme Corporation', 'CUST001', 'USD', 0)",
            "INSERT INTO `debtors_master` (debtor_no, name, debtor_ref, curr_code, inactive) VALUES (2, 'Globex Ltd', 'CUST002', 'USD', 0)",

            "INSERT INTO `cust_branch` (branch_code, debtor_no, br_name, br_ref, sales_account, receivables_account, inactive) VALUES (1, 1, 'Acme Main', 'BR001', '4100', '1100', 0)",
            "INSERT INTO `cust_branch` (branch_code, debtor_no, br_name, br_ref, sales_account, receivables_account, inactive) VALUES (2, 2, 'Globex Main', 'BR002', '4100', '1100', 0)",

            "INSERT INTO `suppliers` (supplier_id, supp_name, supp_ref, curr_code, inactive, tax_group_id, payment_terms) VALUES (1, 'Starbucks Supply', 'SUP001', 'USD', 0, 1, 1)",
            "INSERT INTO `suppliers` (supplier_id, supp_name, supp_ref, curr_code, inactive, tax_group_id, payment_terms) VALUES (2, 'Hydro One', 'SUP002', 'CAD', 0, 1, 1)",

            "INSERT INTO `quick_entries` (id, description, type, person_id, bank_account, inactive) VALUES (1, 'Bank Fee', 1, 1, 1, 0)",
            "INSERT INTO `quick_entries` (id, description, type, person_id, bank_account, inactive) VALUES (2, 'Interac Transfer', 2, 2, 3, 0)",

            "INSERT INTO `quick_entry_lines` (id, qe_id, amount, count_, memo, action, dest_id) VALUES (1, 1, '25.00', 1, 'Monthly fee', 'GL', '1004')",
            "INSERT INTO `quick_entry_lines` (id, qe_id, amount, count_, memo, action, dest_id) VALUES (2, 2, '100.00', 1, 'Transfer', 'Bank', '3')",

            "INSERT INTO `gl_trans` (type, type_no, tran_date, account, amount, memo_, person_id, person_type_id) VALUES (2, 1, '2025-01-05', '1001', '500.00', 'Seeded deposit', 1, 2)",
            "INSERT INTO `gl_trans` (type, type_no, tran_date, account, amount, memo_, person_id, person_type_id) VALUES (2, 1, '2025-01-05', '4100', '-500.00', 'Seeded deposit', 1, 2)",
            "INSERT INTO `gl_trans` (type, type_no, tran_date, account, amount, memo_, person_id, person_type_id) VALUES (20, 7, '2025-02-10', '1002', '250.00', 'Seeded payment', 2, 1)",

            "INSERT INTO `bank_trans` (id, type, trans_no, bank_act, ref, trans_date, amount, reconciled, memo) VALUES (1, 2, 1, 1, 'DEP-001', '2025-01-05', '500.00', 0, 'Seeded deposit')",
            "INSERT INTO `bank_trans` (id, type, trans_no, bank_act, ref, trans_date, amount, reconciled, memo) VALUES (2, 20, 7, 3, 'PMT-007', '2025-02-10', '250.00', 0, 'Seeded payment')",

            "INSERT INTO `users` (id, user_id, real_name) VALUES (1, 'admin', 'Test Admin')",

            "INSERT INTO `bi_statements` (id, bank, account, currency, startBalance, endBalance, smtDate, number, seq, statementId, acctid, bankid, intu_bid, updated_ts) VALUES (1, 'Test Bank', '1001', 'USD', '1000.00', '1500.00', '2025-01-31', 1, 1, 'STMT-001', 'acct-1001', 'bank-001', 'intu-001', '2025-01-31 12:00:00')",
            "INSERT INTO `bi_statements` (id, bank, account, currency, startBalance, endBalance, smtDate, number, seq, statementId, acctid, bankid, intu_bid, updated_ts) VALUES (2, 'Test Bank', '1002', 'CAD', '2000.00', '1750.00', '2025-02-28', 2, 2, 'STMT-002', 'acct-1002', 'bank-002', 'intu-002', '2025-02-28 12:00:00')",

            "INSERT INTO `bi_bank_accounts` (id, bank_account_id, intu_bid, bankid, acctid, accttype, curdef) VALUES (1, 1, 'intu-001', 'bank-001', 'acct-1001', 'CHECKING', 'USD')",
            "INSERT INTO `bi_bank_accounts` (id, bank_account_id, intu_bid, bankid, acctid, accttype, curdef) VALUES (2, 3, 'intu-002', 'bank-002', 'acct-1002', 'CHECKING', 'CAD')",

            "INSERT INTO `bi_transactions` (id, smt_id, valueTimestamp, entryTimestamp, account, accountName, transactionType, transactionCode, transactionCodeDesc, transactionDC, transactionAmount, transactionTitle, status, matchinfo, fa_trans_type, fa_trans_no, fitid, acctid, merchant, category, sic, memo, checknumber, amount, our_account, ourBankAccountName, ourBankAccountCode, otherBankAccount, otherBankAccountName, updated_ts, matched, created, g_partner, g_option, bankid, intu_bid) VALUES (1, 1, '2025-01-05', '2025-01-05', '1001', 'Savings', 'DEP', 'DEP-001', 'Deposit', 'C', '500.00', 'STARBUCKS Toronto', 1, 'Matched to 2-1', 2, 1, 'FIT-001', 'acct-1001', 'STARBUCKS', 'Coffee', '5812', 'Morning coffee', 0, '500.00', '1001', 'Savings', 'SAV-002', '', '', '2025-01-05 12:00:00', 1, '2025-01-05 12:00:00', 1, 1, 'bank-001', 'intu-001')",
            "INSERT INTO `bi_transactions` (id, smt_id, valueTimestamp, entryTimestamp, account, accountName, transactionType, transactionCode, transactionCodeDesc, transactionDC, transactionAmount, transactionTitle, status, matchinfo, fa_trans_type, fa_trans_no, fitid, acctid, merchant, category, sic, memo, checknumber, amount, our_account, ourBankAccountName, ourBankAccountCode, otherBankAccount, otherBankAccountName, updated_ts, matched, created, g_partner, g_option, bankid, intu_bid) VALUES (2, 1, '2025-01-12', '2025-01-12', '1001', 'Savings', 'DEB', 'DEB-002', 'Debit', 'D', '150.00', 'Hydro One Payment', 0, '', 0, 0, 'FIT-002', 'acct-1001', 'Hydro One', 'Utilities', '4900', 'Electricity', 0, '150.00', '1001', 'Savings', 'SAV-002', '', '', '2025-01-12 12:00:00', 0, '2025-01-12 12:00:00', 2, 1, 'bank-001', 'intu-001')",
            "INSERT INTO `bi_transactions` (id, smt_id, valueTimestamp, entryTimestamp, account, accountName, transactionType, transactionCode, transactionCodeDesc, transactionDC, transactionAmount, transactionTitle, status, matchinfo, fa_trans_type, fa_trans_no, fitid, acctid, merchant, category, sic, memo, checknumber, amount, our_account, ourBankAccountName, ourBankAccountCode, otherBankAccount, otherBankAccountName, updated_ts, matched, created, g_partner, g_option, bankid, intu_bid) VALUES (3, 2, '2025-02-10', '2025-02-10', '1002', 'Chequing', 'PMT', 'PMT-003', 'Payment', 'D', '250.00', 'Acme Corporation Invoice', 1, 'Matched to 20-7', 20, 7, 'FIT-003', 'acct-1002', 'Acme', 'Receivable', '7399', 'Invoice 42', 0, '250.00', '1002', 'Chequing', 'CHQ-003', '', '', '2025-02-10 12:00:00', 1, '2025-02-10 12:00:00', 1, 2, 'bank-002', 'intu-002')",
            "INSERT INTO `bi_transactions` (id, smt_id, valueTimestamp, entryTimestamp, account, accountName, transactionType, transactionCode, transactionCodeDesc, transactionDC, transactionAmount, transactionTitle, status, matchinfo, fa_trans_type, fa_trans_no, fitid, acctid, merchant, category, sic, memo, checknumber, amount, our_account, ourBankAccountName, ourBankAccountCode, otherBankAccount, otherBankAccountName, updated_ts, matched, created, g_partner, g_option, bankid, intu_bid) VALUES (4, 2, '2025-02-20', '2025-02-20', '1002', 'Chequing', 'FEE', 'FEE-004', 'Bank Fee', 'D', '25.00', 'Monthly Service Fee', 0, '', 0, 0, 'FIT-004', 'acct-1002', 'Test Bank', 'Fees', '8999', 'Account fee', 0, '25.00', '1002', 'Chequing', 'CHQ-003', '', '', '2025-02-20 12:00:00', 0, '2025-02-20 12:00:00', 0, 0, 'bank-002', 'intu-002')",

            "INSERT INTO `bi_partners_data` (partner_id, partner_detail_id, partner_type, data, name, occurrence_count, last_matched_ts, category) VALUES (1, 1, 'customer', 'Acme Corporation', 'Acme Corporation', 3, '2025-02-10 12:00:00', 'retail')",
            "INSERT INTO `bi_partners_data` (partner_id, partner_detail_id, partner_type, data, name, occurrence_count, last_matched_ts, category) VALUES (2, 2, 'supplier', 'Hydro One', 'Hydro One', 2, '2025-01-12 12:00:00', 'utilities')",
            "INSERT INTO `bi_partners_data` (partner_id, partner_detail_id, partner_type, data, name, occurrence_count, last_matched_ts, category) VALUES (1, 2, 'bank_transfer', 'Savings to Chequing', 'Savings to Chequing', 1, '2025-02-10 12:00:00', 'transfer')",
            "INSERT INTO `bi_partners_data` (partner_id, partner_detail_id, partner_type, data, name, occurrence_count, last_matched_ts, category) VALUES (1, 0, 'quick_entry', 'Monthly Service Fee', 'Monthly Service Fee', 4, '2025-02-20 12:00:00', 'fee')",

            "INSERT INTO `bi_uploaded_files` (id, filename, original_filename, file_path, file_size, file_type, upload_date, upload_user, parser_type, bank_account_id, statement_count, notes) VALUES (1, 'stmt-001.qfx', 'January.qfx', '/tmp/stmt-001.qfx', 2048, 'qfx', '2025-02-01 10:00:00', 'admin', 'QFX', 1, 1, 'Seeded upload')",
            "INSERT INTO `bi_uploaded_files` (id, filename, original_filename, file_path, file_size, file_type, upload_date, upload_user, parser_type, bank_account_id, statement_count, notes) VALUES (2, 'stmt-002.ofx', 'February.ofx', '/tmp/stmt-002.ofx', 4096, 'ofx', '2025-03-01 10:00:00', 'admin', 'QFX', 3, 1, 'Seeded upload')",
            "INSERT INTO `bi_file_statements` (file_id, statement_id) VALUES (1, 1)",
            "INSERT INTO `bi_file_statements` (file_id, statement_id) VALUES (2, 2)",

            "INSERT INTO `bi_config` (config_key, config_value, config_type, description, category, is_system) VALUES ('upload.check_duplicates', '0', 'boolean', 'Enable duplicate file detection', 'upload', 0)",
            "INSERT INTO `bi_config` (config_key, config_value, config_type, description, category, is_system) VALUES ('upload.duplicate_window_days', '90', 'integer', 'Duplicate window', 'upload', 0)",
            "INSERT INTO `bi_config` (config_key, config_value, config_type, description, category, is_system) VALUES ('logging.enabled', '1', 'boolean', 'Enable import logging', 'logging', 0)",
            "INSERT INTO `bi_config_history` (config_key, old_value, new_value, changed_by, change_reason) VALUES ('logging.enabled', '0', '1', 'admin', 'Seeded change')",

            "INSERT INTO `bi_transactions_dupe` (duplicate_id, transaction_code, trans_date, amount, counterparty_name, description, reference_number, bank_account_id, partner_type, bank_code, matched_to_code, confidence_score, match_type, decision_status, decided_by, reason, notes) VALUES (1, 'DUP-001', '2025-03-01', '500.00', 'STARBUCKS Toronto', 'Coffee', 'REF-001', 1, 'SUPPLIER', 'bank-001', 'DEP-001', '95.50', 'EXACT_MATCH', 'PENDING', '', '', 'Seeded duplicate')",
            "INSERT INTO `bi_transactions_dupe` (duplicate_id, transaction_code, trans_date, amount, counterparty_name, description, reference_number, bank_account_id, partner_type, bank_code, matched_to_code, confidence_score, match_type, decision_status, decided_by, reason, notes) VALUES (2, 'DUP-002', '2025-03-02', '250.00', 'Acme Corporation', 'Invoice', 'REF-002', 3, 'CUSTOMER', 'bank-002', 'PMT-003', '88.00', 'FUZZY_MATCH', 'APPROVED', 'admin', 'Reviewed', 'Seeded duplicate')",
            "INSERT INTO `bi_transactions_dupe_audit` (duplicate_id, old_status, new_status, decision_status, decided_by, changed_by, reason, change_reason) VALUES (2, 'PENDING', 'APPROVED', 'APPROVED', 'admin', 'admin', 'Reviewed', 'Seeded decision')",
            "INSERT INTO `bi_transactions_rejected_archive` (duplicate_id, transaction_code, status, reason, notes, snapshot_json, archived_by, archived_at) VALUES (2, 'DUP-002', 'REJECTED', 'Already posted', 'Seeded archive', '{}', 'admin', '2025-03-03 10:00:00')",
            "INSERT INTO `bi_posting_audit_log` (duplicate_id, transaction_code, main_transaction_id, posting_status, actor, message, retry_count, posted_at) VALUES (2, 'DUP-002', 3, 'POSTED', 'admin', 'Seeded posting', 0, '2025-03-03 10:00:00')",
            "INSERT INTO `bi_posting_status` (duplicate_id, posting_status, retry_count, last_error) VALUES (2, 'POSTED', 0, '')",

            "INSERT INTO `bi_gc_account_mapping` (gc_account_code, fa_gl_account, auto_matched, description_match) VALUES ('Assets:Cash', '1000', 1, 'Cash')",
            "INSERT INTO `bi_gc_account_mapping` (gc_account_code, fa_gl_account, auto_matched, description_match) VALUES ('Income:Sales', '4100', 1, 'Sales')",
            "INSERT INTO `bi_gc_splits` (transaction_code, line_no, total_lines, gc_account_code, gc_account_name, split_amount, split_dc, split_memo, is_bank_split, fa_gl_account) VALUES ('DEP-001', 1, 2, 'Assets:Cash', 'Cash', '500.00', 'D', 'Seeded bank split', 1, '1000')",
            "INSERT INTO `bi_gc_splits` (transaction_code, line_no, total_lines, gc_account_code, gc_account_name, split_amount, split_dc, split_memo, is_bank_split, fa_gl_account) VALUES ('DEP-001', 2, 2, 'Income:Sales', 'Sales', '500.00', 'C', 'Seeded income split', 0, '4100')",

            "INSERT INTO `bi_statement_ocr` (id, account_identifier, statement_start_date, statement_end_date, opening_balance, closing_balance, due_date, lines_json, raw_ocr_json, model_metadata) VALUES (1, '1001', '2025-01-01', '2025-01-31', '1000.00', '1500.00', '2025-02-15', '[]', '{}', 'seeded')",
            "INSERT INTO `bi_statement_ocr` (id, account_identifier, statement_start_date, statement_end_date, opening_balance, closing_balance, due_date, lines_json, raw_ocr_json, model_metadata) VALUES (2, '1002', '2025-02-01', '2025-02-28', '2000.00', '1750.00', '2025-03-15', '[]', '{}', 'seeded')",
            "INSERT INTO `bi_statement_upload` (id, original_filename, stored_path, file_size_bytes, bank_account_id, statement_ocr_id, uploaded_by_user_id) VALUES (1, 'jan.pdf', '/tmp/jan.pdf', 1024, 1, 1, 1)",
            "INSERT INTO `bi_statement_upload` (id, original_filename, stored_path, file_size_bytes, bank_account_id, statement_ocr_id, uploaded_by_user_id) VALUES (2, 'feb.pdf', '/tmp/feb.pdf', 2048, 3, 2, 1)",
            "INSERT INTO `bi_reconciliation_session` (id, statement_ocr_id, bank_account_id, matched_pairs_json, unmatched_statement_line_ids, unmatched_bank_transaction_ids, status, created_by_user_id) VALUES (1, 1, 1, '[]', '[]', '[]', 'pending', 1)",

            "INSERT INTO `db_migrations` (version, description, batch) VALUES ('20260416_140000_create_partner_tables', 'Seeded migration', 1)",
            "INSERT INTO `schema_migrations` (migration, batch) VALUES ('20260416_140000_create_partner_tables', 1)",
        ];
    }
}
