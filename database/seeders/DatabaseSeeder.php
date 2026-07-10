<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TaskList;
use App\Models\Task;
use App\Models\Subtask;
use App\Models\Tag;
use App\Models\StickyNote;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $lists = collect();
        $listData = [
            ['name' => 'Pribadi', 'color' => '#7DD3FC'],
            ['name' => 'Pekerjaan', 'color' => '#F87171'],
            ['name' => 'Belajar', 'color' => '#A78BFA'],
            ['name' => 'Belanja', 'color' => '#34D399'],
            ['name' => 'Perjalanan', 'color' => '#FBBF24'],
        ];

        foreach ($listData as $data) {
            $lists->push(TaskList::factory()->create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'color' => $data['color'],
            ]));
        }

        $tags = collect();
        $tagData = [
            ['name' => 'Mendesak', 'color' => '#EF4444'],
            ['name' => 'Penting', 'color' => '#F97316'],
            ['name' => 'Belajar', 'color' => '#EAB308'],
            ['name' => 'Kesehatan', 'color' => '#22C55E'],
            ['name' => 'Keuangan', 'color' => '#3B82F6'],
            ['name' => 'Kreatif', 'color' => '#A855F7'],
            ['name' => 'Sosial', 'color' => '#EC4899'],
            ['name' => 'Lainnya', 'color' => '#6366F1'],
        ];

        foreach ($tagData as $data) {
            $tags->push(Tag::factory()->create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'color' => $data['color'],
            ]));
        }

        $statuses = ['pending', 'in_progress', 'completed'];
        $priorities = ['low', 'medium', 'high'];
        $reminders = ['none', 'on_day', '1_hour_before', '1_day_before', 'custom'];
        $repeats = ['none', 'daily', 'weekly', 'monthly', 'yearly'];

        $taskTitles = [
            'Meninjau proposal proyek',
            'Belanja kebutuhan mingguan',
            'Menyelesaikan kursus online',
            'Menyiapkan slide presentasi',
            'Membayar tagihan listrik',
            'Merencanakan liburan akhir pekan',
            'Membaca buku Clean Code',
            'Memperbarui CV',
            'Merapikan meja kerja',
            'Membuat janji dengan dokter gigi',
            'Menulis draf artikel blog',
            'Memperbaiki bug halaman login',
            'Belajar ujian sertifikasi',
            'Membuat anggaran bulanan',
            'Perpanjang keanggotaan gym',
        ];

        $descriptions = [
            null,
            'Periksa draf terbaru dan berikan masukan.',
            'Jangan lupa beli susu dan telur!',
            'Tonton video kuliah dan selesaikan kuis.',
            'Pastikan menyertakan grafik pendapatan.',
            'Jatuh tempo akhir minggu untuk menghindari denda.',
            'Cari destinasi wisata dan bandingkan harga tiket.',
            'Fokus pada 5 bab pertama.',
            'Tambahkan pengalaman proyek terbaru.',
            'Buang kertas lama dan rapiikan kabel.',
            'Cek ketersediaan untuk Selasa depan.',
            'Target minimal 800 kata.',
            'Error terjadi saat sesi berakhir.',
            'Tinjau latihan soal dari minggu lalu.',
            'Sertakan target tabungan dan investasi.',
            'Cek apakah ada promo berlangganan.',
        ];

        $tasks = collect();
        for ($i = 0; $i < 15; $i++) {
            $list = $lists->get($i % 5);
            $status = $statuses[array_rand($statuses)];
            $dueDate = null;

            if ($status !== 'completed') {
                $dayOffset = fake()->numberBetween(-2, 14);
                if ($dayOffset >= 0) {
                    $dueDate = now()->addDays($dayOffset)->format('Y-m-d');
                } else {
                    $dueDate = now()->addDays($dayOffset)->format('Y-m-d');
                }
            } else {
                $dueDate = now()->subDays(fake()->numberBetween(1, 10))->format('Y-m-d');
            }

            $task = Task::factory()->create([
                'user_id' => $user->id,
                'list_id' => $list->id,
                'title' => $taskTitles[$i],
                'description' => $descriptions[$i],
                'priority' => $priorities[array_rand($priorities)],
                'status' => $status,
                'due_date' => $dueDate,
                'due_time' => fake()->boolean(40) ? fake()->time('H:i') : null,
                'reminder' => $reminders[array_rand($reminders)],
                'repeat' => $repeats[array_rand($repeats)],
            ]);

            $subtaskCount = fake()->numberBetween(2, 3);
            for ($j = 1; $j <= $subtaskCount; $j++) {
                Subtask::factory()->create([
                    'task_id' => $task->id,
                    'title' => "Langkah {$j}: " . fake()->sentence(3),
                    'is_completed' => $status === 'completed' ? true : fake()->boolean(40),
                ]);
            }

            $assignedTags = $tags->random(fake()->numberBetween(1, 3));
            $task->tags()->attach($assignedTags->pluck('id')->toArray());

            $tasks->push($task);
        }

        $stickyNotes = [
            ['title' => 'Ide untuk Blog', 'content' => 'Menulis tentang praktik terbaik Laravel dan pola desain. Bisa juga bahas strategi testing.', 'color' => '#FEF3C7'],
            ['title' => 'Catatan Rapat', 'content' => 'Rapat perencanaan Q3 diundur ke Jumat. Siapkan laporan triwulan sebelumnya.', 'color' => '#DBEAFE'],
            ['title' => 'Wishlist', 'content' => 'Monitor baru, keyboard mechanical, upgrade meja berdiri.', 'color' => '#D1FAE5'],
            ['title' => 'Pengingat', 'content' => 'Telepon ibu Sabtu ini. Siram tanaman. Baca 30 menit sebelum tidur.', 'color' => '#FCE7F3'],
        ];

        foreach ($stickyNotes as $note) {
            StickyNote::factory()->create([
                'user_id' => $user->id,
                'title' => $note['title'],
                'content' => $note['content'],
                'color' => $note['color'],
                'position' => [
                    'x' => fake()->numberBetween(20, 400),
                    'y' => fake()->numberBetween(20, 400),
                ],
            ]);
        }
    }
}
