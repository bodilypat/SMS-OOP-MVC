<?php
declare(strict_types=1);

/**
 * Manages application settings for the Sales Management System.
 * Expected table: settings (id, name, value), with a unique index on name.
 */
class SettingsService
{
  private PDO $database;

  public function __construct(PDO $database)
  {
    $this->database = $database;
  }

  /** Return all settings as a name => value map. */
  public function getAll(): array
  {
    $statement = $this->database->query('SELECT name, value FROM settings ORDER BY name');
    $settings = [];

    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
      $settings[$row['name']] = $row['value'];
    }

    return $settings;
  }

  /** Return a setting, or the supplied default when it does not exist. */
  public function get(string $name, mixed $default = null): mixed
  {
    $statement = $this->database->prepare('SELECT value FROM settings WHERE name = :name LIMIT 1');
    $statement->execute(['name' => $name]);
    $value = $statement->fetchColumn();

    return $value === false ? $default : $value;
  }

  /** Create or update a setting. */
  public function set(string $name, string $value): void
  {
    $statement = $this->database->prepare('SELECT id FROM settings WHERE name = :name LIMIT 1');
    $statement->execute(['name' => $name]);
    $id = $statement->fetchColumn();

    if ($id === false) {
      $statement = $this->database->prepare(
        'INSERT INTO settings (name, value) VALUES (:name, :value)'
      );
      $statement->execute(['name' => $name, 'value' => $value]);
      return;
    }

    $statement = $this->database->prepare('UPDATE settings SET value = :value WHERE id = :id');
    $statement->execute(['value' => $value, 'id' => $id]);
  }

  /** Remove a setting; returns whether a row was deleted. */
  public function delete(string $name): bool
  {
    $statement = $this->database->prepare('DELETE FROM settings WHERE name = :name');
    $statement->execute(['name' => $name]);

    return $statement->rowCount() > 0;
  }
}
  