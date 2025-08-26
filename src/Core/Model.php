<?php
namespace App\Core;

use App\Core\DB;
use PDO;

abstract class Model {
    protected static string $table = '';
    protected static string $primaryKey = 'id';
    protected static array $fillable = []; // whitelisted columns
    protected array $attributes = [];

    public function __construct(array $attrs = []) {
        foreach ($attrs as $k => $v) $this->attributes[$k] = $v;
    }

    // Magic accessors
    public function __get($key) { return $this->attributes[$key] ?? null; }
    public function __set($key, $val) { $this->attributes[$key] = $val; }

    public static function table(): string { return static::$table; }
    public static function pk(): string { return static::$primaryKey; }

    public static function all(): array {
        $stmt = DB::pdo()->query('SELECT * FROM ' . static::table() . ' ORDER BY ' . static::pk() . ' DESC');
        $rows = $stmt->fetchAll();
        return array_map(fn($r) => new static($r), $rows);
    }

    public static function find($id): ?self {
        $stmt = DB::pdo()->prepare('SELECT * FROM ' . static::table() . ' WHERE ' . static::pk() . ' = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? new static($row) : null;
    }

    public static function where(string $col, string $op, $val): array {
        $stmt = DB::pdo()->prepare('SELECT * FROM ' . static::table() . " WHERE {$col} {$op} :v ORDER BY " . static::pk() . ' DESC');
        $stmt->execute(['v' => $val]);
        $rows = $stmt->fetchAll();
        return array_map(fn($r) => new static($r), $rows);
    }

    public static function create(array $data): self {
        $cols = [];
        $vals = [];
        $params = [];
        foreach (static::$fillable as $f) {
            if (array_key_exists($f, $data)) {
                $cols[] = $f;
                $vals[] = ':' . $f;
                $params[$f] = $data[$f];
            }
        }
        $sql = 'INSERT INTO ' . static::table() . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', $vals) . ')';
        DB::pdo()->prepare($sql)->execute($params);
        $id = DB::pdo()->lastInsertId();
        return static::find($id);
    }

    public function update(array $data): void {
        $sets = [];
        $params = [];
        foreach (static::$fillable as $f) {
            if (array_key_exists($f, $data)) {
                $sets[] = "{$f} = :{$f}";
                $params[$f] = $data[$f];
                $this->attributes[$f] = $data[$f];
            }
        }
        $params['id'] = $this->attributes[static::pk()];
        $sql = 'UPDATE ' . static::table() . ' SET ' . implode(',', $sets) . ' WHERE ' . static::pk() . ' = :id';
        DB::pdo()->prepare($sql)->execute($params);
    }

    public function delete(): void {
        $stmt = DB::pdo()->prepare('DELETE FROM ' . static::table() . ' WHERE ' . static::pk() . ' = :id');
        $stmt->execute(['id' => $this->attributes[static::pk()]]);
    }

    public function toArray(): array { return $this->attributes; }
}
