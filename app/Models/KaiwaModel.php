<?php

namespace App\Models;

use CodeIgniter\Model;

class KaiwaModel extends Model
{
    protected $table = 'kaiwa_scenarios';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['slug', 'kategori', 'judul', 'deskripsi', 'level', 'dialog_tree', 'urutan'];

    /**
     * @return list<array<string, mixed>>
     */
    public function getAllOrdered(?string $kategori = null): array
    {
        $builder = $this->orderBy('urutan', 'ASC');
        if ($kategori !== null && in_array($kategori, ['mensetsu', 'harian'], true)) {
            $builder->where('kategori', $kategori);
        }
        $rows = $builder->findAll();
        foreach ($rows as &$r) {
            $r['turns'] = json_decode((string) ($r['dialog_tree'] ?? '[]'), true) ?: [];
        }
        unset($r);
        return $rows;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        $row = $this->where('slug', trim($slug))->first();
        if ($row === null) {
            return null;
        }
        $row['turns'] = json_decode((string) ($row['dialog_tree'] ?? '[]'), true) ?: [];
        return $row;
    }
}
