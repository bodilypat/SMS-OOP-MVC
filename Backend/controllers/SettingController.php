<?php
/**
 * Controller for managing Sales Management System settings.
 * File: Backend/controllers/SettingController.php
 */

declare(strict_types=1);

class SettingController
{
    private PDO $db;

    /** @var array<string, mixed> */
    private array $defaults = [
        'company_name' => 'Sales Management System',
        'currency' => 'USD',
        'tax_rate' => 0.0,
        'invoice_prefix' => 'INV-',
        'receipt_footer' => 'Thank you for your business.',
        'low_stock_threshold' => 5,
    ];

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Return the configured settings, filling missing values with defaults. */
    public function index(): array
    {
        $settings = $this->defaults;
        $statement = $this->db->query(
            'SELECT setting_key, setting_value FROM settings'
        );

        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            if (array_key_exists($row['setting_key'], $settings)) {
                $settings[$row['setting_key']] = $this->castValue(
                    $row['setting_key'],
                    $row['setting_value']
                );
            }
        }

        return $settings;
    }

    /** Validate and persist supplied settings. */
    public function update(array $input): array
    {
        $values = [];

        if (array_key_exists('company_name', $input)) {
            $values['company_name'] = $this->requiredText($input['company_name'], 150);
        }
        if (array_key_exists('currency', $input)) {
            $currency = strtoupper(trim((string) $input['currency']));
            if (!preg_match('/^[A-Z]{3}$/', $currency)) {
                throw new InvalidArgumentException('Currency must be a three-letter code.');
            }
            $values['currency'] = $currency;
        }
        if (array_key_exists('tax_rate', $input)) {
            if (!is_numeric($input['tax_rate']) || (float) $input['tax_rate'] < 0 || (float) $input['tax_rate'] > 100) {
                throw new InvalidArgumentException('Tax rate must be between 0 and 100.');
            }
            $values['tax_rate'] = (string) (float) $input['tax_rate'];
        }
        if (array_key_exists('invoice_prefix', $input)) {
            $prefix = trim((string) $input['invoice_prefix']);
            if ($prefix === '' || strlen($prefix) > 20) {
                throw new InvalidArgumentException('Invoice prefix must be between 1 and 20 characters.');
            }
            $values['invoice_prefix'] = $prefix;
        }
        if (array_key_exists('receipt_footer', $input)) {
            $values['receipt_footer'] = $this->requiredText($input['receipt_footer'], 500);
        }
        if (array_key_exists('low_stock_threshold', $input)) {
            $threshold = filter_var($input['low_stock_threshold'], FILTER_VALIDATE_INT);
            if ($threshold === false || $threshold < 0) {
                throw new InvalidArgumentException('Low-stock threshold must be a non-negative integer.');
            }
            $values['low_stock_threshold'] = (string) $threshold;
        }

        if ($values === []) {
            throw new InvalidArgumentException('No supported settings were provided.');
        }

        $statement = $this->db->prepare(
            'INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value) '
            . 'ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );

        $this->db->beginTransaction();
        try {
            foreach ($values as $key => $value) {
                $statement->execute(['key' => $key, 'value' => (string) $value]);
            }
            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }

        return $this->index();
    }

    private function requiredText(mixed $value, int $maxLength): string
    {
        if (!is_string($value)) {
            throw new InvalidArgumentException('Setting value must be text.');
        }

        $value = trim($value);
        if ($value === '' || strlen($value) > $maxLength) {
            throw new InvalidArgumentException('Text setting is empty or too long.');
        }

        return $value;
    }

    private function castValue(string $key, mixed $value): mixed
    {
        if ($key === 'tax_rate') {
            return (float) $value;
        }
        if ($key === 'low_stock_threshold') {
            return (int) $value;
        }

        return (string) $value;
    }
}