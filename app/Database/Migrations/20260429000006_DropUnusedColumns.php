<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Drop kolom yang sudah tidak digunakan:
 *  - services.harga
 *  - articles.excerpt
 *  - articles.penulis
 *
 * Ubah articles.content menjadi NOT NULL (wajib).
 */
class DropUnusedColumns extends Migration
{
    public function up(): void
    {
        // ── services: hapus harga ────────────────────────
        if ($this->db->fieldExists('harga', 'services')) {
            $this->forge->dropColumn('services', 'harga');
        }

        // ── articles: hapus excerpt & penulis ───────────
        if ($this->db->fieldExists('excerpt', 'articles')) {
            $this->forge->dropColumn('articles', 'excerpt');
        }

        if ($this->db->fieldExists('penulis', 'articles')) {
            $this->forge->dropColumn('articles', 'penulis');
        }

        // ── articles: content wajib (NOT NULL) ──────────
        // Isi NULL dulu dengan placeholder agar tidak error saat alter
        $this->db->query("UPDATE articles SET content = '' WHERE content IS NULL");
        $this->forge->modifyColumn('articles', [
            'content' => [
                'type' => 'LONGTEXT',
                'null' => false,
            ],
        ]);
    }

    public function down(): void
    {
        // Kembalikan kolom services.harga
        $this->forge->addColumn('services', [
            'harga' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'kategori',
            ],
        ]);

        // Kembalikan kolom articles.excerpt & penulis
        $this->forge->addColumn('articles', [
            'excerpt' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'kategori',
            ],
            'penulis' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'content',
            ],
        ]);

        // Kembalikan content ke nullable
        $this->forge->modifyColumn('articles', [
            'content' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],
        ]);
    }
}
