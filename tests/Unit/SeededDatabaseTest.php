<?php
declare(strict_types=1);

namespace Ksfraser\FAMock\Tests\Unit;

use Ksfraser\FAMock\SeededDatabase;
use PDO;
use PHPUnit\Framework\TestCase;

final class SeededDatabaseTest extends TestCase
{
    public function testCreatesPrefixedAndUnprefixedTables(): void
    {
        $pdo = SeededDatabase::createPdo();

        foreach (array_keys(SeededDatabase::schemaSql()) as $table) {
            $this->assertSame(1, $this->tableCount($pdo, $table), $table);
            if (strpos($table, '0_') !== 0) {
                $this->assertSame(1, $this->tableCount($pdo, '0_' . $table), '0_' . $table);
            }
        }
    }

    public function testEveryTableHasAtLeastOneSeedRow(): void
    {
        $pdo = SeededDatabase::createPdo();

        foreach (array_keys(SeededDatabase::schemaSql()) as $table) {
            $rows = (int) $pdo->query('SELECT COUNT(*) FROM `' . $table . '`')->fetchColumn();
            $this->assertGreaterThan(0, $rows, $table . ' has no seed rows');
        }
    }

    public function testSeedRowsResolveLogicalCrossReferences(): void
    {
        $pdo = SeededDatabase::createPdo();

        $this->assertSame(0, $this->orphanCount(
            $pdo,
            'bi_transactions t',
            'bi_statements s',
            't.smt_id = s.id'
        ));
        $this->assertSame(0, $this->orphanCount(
            $pdo,
            'bi_transactions t',
            'bi_bank_accounts b',
            't.acctid = b.acctid'
        ));
        $this->assertSame(0, $this->orphanCount(
            $pdo,
            'bi_statements s',
            'bi_bank_accounts b',
            's.acctid = b.acctid'
        ));
        $this->assertSame(0, $this->orphanCount(
            $pdo,
            'bi_transactions_dupe d',
            'bank_accounts a',
            'd.bank_account_id = a.id'
        ));
        $this->assertSame(0, $this->orphanCount(
            $pdo,
            'bi_gc_splits g',
            'chart_master c',
            'g.fa_gl_account = c.account_code'
        ));
        $this->assertSame(0, $this->orphanCount(
            $pdo,
            'bi_statement_upload u',
            'bi_statement_ocr o',
            'u.statement_ocr_id = o.id'
        ));
        $this->assertSame(0, $this->orphanCount(
            $pdo,
            'bi_reconciliation_session r',
            'bi_statement_ocr o',
            'r.statement_ocr_id = o.id'
        ));

        $orphanGl = (int) $pdo->query(
            'SELECT COUNT(*) FROM bi_transactions t
             WHERE t.fa_trans_no > 0
               AND NOT EXISTS (
                   SELECT 1 FROM gl_trans g
                   WHERE g.type = t.fa_trans_type AND g.type_no = t.fa_trans_no
               )'
        )->fetchColumn();
        $this->assertSame(0, $orphanGl);
    }

    public function testClearTableRemovesBothTableVariants(): void
    {
        $pdo = SeededDatabase::createPdo();

        SeededDatabase::clearTable($pdo, 'bi_partners_data');

        $this->assertSame(0, (int) $pdo->query('SELECT COUNT(*) FROM `bi_partners_data`')->fetchColumn());
        $this->assertSame(0, (int) $pdo->query('SELECT COUNT(*) FROM `0_bi_partners_data`')->fetchColumn());
    }

    private function tableCount(PDO $pdo, string $table): int
    {
        $row = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name = '" . $table . "'")->fetch();

        return $row === false ? 0 : 1;
    }

    private function orphanCount(PDO $pdo, string $from, string $to, string $condition): int
    {
        return (int) $pdo->query(
            'SELECT COUNT(*) FROM ' . $from . ' WHERE NOT EXISTS (SELECT 1 FROM ' . $to . ' WHERE ' . $condition . ')'
        )->fetchColumn();
    }
}
