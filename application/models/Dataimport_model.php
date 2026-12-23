<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dataimport_model extends CI_Model {

    /* Required CSV field per module (must be mapped by user) */
    private const REQUIRED_FIELDS = [
        'customers' => ['CustomerName'],
        'vendors'   => ['VendorName'],
        'products'  => ['ProductName'],
    ];

    /* All recognised system fields per module */
    private const MODULE_FIELDS = [
        'customers' => ['CustomerName', 'Mobile', 'Email', 'GSTIN', 'BillingAddress', 'City', 'State', 'Pincode', 'CustomerType', 'OpeningBalance', 'OpeningBalanceType'],
        'vendors'   => ['VendorName',   'Mobile', 'Email', 'GSTIN', 'BillingAddress', 'City', 'State', 'Pincode', 'OpeningBalance', 'OpeningBalanceType'],
        'products'  => ['ProductName',  'SKU', 'Category', 'Brand', 'Unit', 'HSNCode', 'TaxRate', 'PurchasePrice', 'SellingPrice', 'OpeningStock'],
    ];

    // ── ImportJobsTbl ─────────────────────────────────────────────────────────

    /**
     * @param  array<string,mixed> $data
     * @return int  Inserted ImportJobUID
     */
    public function saveJob(array $data): int {
        $this->dbwrite_model->insert('Security.ImportJobsTbl', $data);
        return (int)$this->dbwrite_model->insert_id();
    }

    /**
     * @param  int   $jobUID
     * @param  array<string,mixed> $data
     * @return void
     */
    public function updateJob(int $jobUID, array $data): void {
        $this->dbwrite_model->where('ImportJobUID', $jobUID)->update('Security.ImportJobsTbl', $data);
    }

    /**
     * @param  int $jobUID
     * @param  int $orgUID
     * @return object|null
     */
    public function getJob(int $jobUID, int $orgUID): ?object {
        $row = $this->ReadDb
            ->where('ImportJobUID', $jobUID)
            ->where('OrgUID', $orgUID)
            ->get('Security.ImportJobsTbl')
            ->row();
        return $row ?: null;
    }

    /**
     * @param  int $orgUID
     * @return array<object>
     */
    public function getHistory(int $orgUID): array {
        return $this->ReadDb
            ->select('ImportJobUID, Module, FileName, Status, TotalRows, SuccessCount, SkippedCount, ErrorCount, DuplicateAction, CreatedAt, CompletedAt')
			->where('OrgUID', $orgUID)
            ->order_by('CreatedAt', 'DESC')
            ->limit(50)
            ->get('Security.ImportJobsTbl')
            ->result();
    }

    // ── CSV Helpers ───────────────────────────────────────────────────────────

    /**
     * Parse CSV, apply column mapping, return rows as assoc arrays keyed by system field.
     *
     * @param  string              $filePath
     * @param  array<string,string> $mapping  csvHeader => systemField
     * @return array<array<string,string>>
     */
    public function parseFile(string $filePath, array $mapping): array {
        $handle = fopen($filePath, 'r');
        if (!$handle) { return []; }

        $rawHeaders = fgetcsv($handle);
        $headers    = array_map('trim', $rawHeaders ?: []);
        $rows       = [];

        while (($raw = fgetcsv($handle)) !== false) {
            $row = [];
            foreach ($headers as $i => $csvHeader) {
                $systemField = $mapping[$csvHeader] ?? '';
                if ($systemField === '' || $systemField === 'skip') { continue; }
                $row[$systemField] = trim($raw[$i] ?? '');
            }
            if (!empty($row)) { $rows[] = $row; }
        }
        fclose($handle);
        return $rows;
    }

    /**
     * Validate all rows; return array of per-row errors.
     *
     * @param  string              $filePath
     * @param  array<string,string> $mapping
     * @param  string              $module
     * @return array<array{row:int,field:string,message:string}>
     */
    public function validateFile(string $filePath, array $mapping, string $module): array {
        $rows     = $this->parseFile($filePath, $mapping);
        $required = self::REQUIRED_FIELDS[$module] ?? [];
        $errors   = [];

        foreach ($rows as $i => $row) {
            $rowNum = $i + 2; // row 1 = header
            foreach ($required as $field) {
                if (empty($row[$field])) {
                    $errors[] = ['row' => $rowNum, 'field' => $field, 'message' => $field . ' is required.'];
                }
            }

            /* Module-specific validation */
            if ($module === 'customers' || $module === 'vendors') {
                if (!empty($row['Mobile']) && !preg_match('/^[0-9]{7,15}$/', $row['Mobile'])) {
                    $errors[] = ['row' => $rowNum, 'field' => 'Mobile', 'message' => 'Mobile must be 7–15 digits.'];
                }
                if (!empty($row['Email']) && !filter_var($row['Email'], FILTER_VALIDATE_EMAIL)) {
                    $errors[] = ['row' => $rowNum, 'field' => 'Email', 'message' => 'Invalid email address.'];
                }
                if (!empty($row['OpeningBalance']) && !is_numeric($row['OpeningBalance'])) {
                    $errors[] = ['row' => $rowNum, 'field' => 'OpeningBalance', 'message' => 'Opening balance must be a number.'];
                }
            }

            if ($module === 'products') {
                foreach (['PurchasePrice', 'SellingPrice', 'TaxRate', 'OpeningStock'] as $numField) {
                    if (!empty($row[$numField]) && !is_numeric($row[$numField])) {
                        $errors[] = ['row' => $rowNum, 'field' => $numField, 'message' => $numField . ' must be a number.'];
                    }
                }
            }
        }

        return $errors;
    }

    /**
     * @param  string $module
     * @return array<string>
     */
    public function getModuleFields(string $module): array {
        return self::MODULE_FIELDS[$module] ?? [];
    }

}
