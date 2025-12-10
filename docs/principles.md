## Principle CRUD (Filament + API)

- Resource: `App\Filament\Resources\PrincipleResource` (list, create, edit, view) dengan drag-and-drop reorder `sort_order`, badge hitung sidebar, toggle status, preview SVG, dan upload gambar dengan image editor.
- Widget: `App\Filament\Widgets\PrincipleStatsWidget` (kartu total/aktif/nonaktif) dan `App\Filament\Widgets\LatestPrinciplesWidget` (tabel terbaru). Keduanya telah didaftarkan di dashboard Admin panel.
- API: `GET/POST/PUT/DELETE /api/principles` mengembalikan format `{ success, message, data }` dan selalu diurutkan berdasarkan `sort_order`.
- Policy: `App\Policies\PrinciplePolicy` ter-registrasi di `AuthServiceProvider` dan dipakai otomatis oleh Filament.
- Testing: `tests/Feature/PrincipleApiTest.php` mencakup alur dasar index, store, validasi unik, update, delete.
- Data contoh: `database/seeders/PrincipleTableSeeder.php` berisi 3 entri dengan `sort_order` terisi.

Catatan: kolom baru `is_active` dan `sort_order` ditambahkan lewat migrasi `2025_12_10_130000_update_principles_table_add_sort_and_status.php`. Jalankan migrasi & seeder setelah pull: `php artisan migrate --seed`.

