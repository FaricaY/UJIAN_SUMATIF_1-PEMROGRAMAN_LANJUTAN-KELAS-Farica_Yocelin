<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index() {
        $students=[
        [
            'id'=>1,
            'username'=>'andi_tkj',
            'nama'=> 'Andi Pratama',
            'kelas'=>'12 TKJ 1',
            'hobi'=>'Futsal',
            'foto'=>asset('anjing.jpg'),
            'deskripsi' => 'Saya senang berolahraga dan bercita-cita menjadi atlet profesional.'
        ],
        [
            'id' => 2,
            'username' => 'bella_code',
            'nama' => 'Bella Arumsari',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Ngoding',
            'foto' => url('donat1.jpg'),
            'deskripsi' => 'Saya suka mempelajari bahasa pemrograman dan ingin menjadi software engineer.'
        ],
        [
            'id' => 3,
            'username' => 'cika_dance',
            'nama' => 'Cika Ramadhani',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Menari',
            'foto' => url('mobil.jpg'),
            'deskripsi' => 'Menari adalah cara saya mengekspresikan diri dan semangat.'

        ],
        [
            'id' => 4,
            'username' => 'dani_design',
            'nama' => 'Dani Saputra',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Desain Grafis',
            'foto' => url('teko.jpg'),
            'deskripsi' => 'Saya senang membuat desain yang estetik dan fungsional.'
        ]
    ];
        return view('students.index', [
            'students'=> $students,
        ]);
    }

    public function show($id)
{
    $students = [
        [
            'id' => 1,
            'username' => 'andi_tkj',
            'nama' => 'Andi Pratama',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Futsal',
            'foto' => asset('anjing.jpg'),
            'deskripsi' => 'Saya senang berolahraga dan bercita-cita menjadi atlet profesional.'
        ],
        [
            'id' => 2,
            'username' => 'bella_code',
            'nama' => 'Bella Arumsari',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Ngoding',
            'foto' => url('donat1.jpg'),
            'deskripsi' => 'Saya suka mempelajari bahasa pemrograman dan ingin menjadi software engineer.'
        ],
        [
            'id' => 3,
            'username' => 'cika_dance',
            'nama' => 'Cika Ramadhani',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Menari',
            'foto' => url('mobil.jpg'),
            'deskripsi' => 'Menari adalah cara saya mengekspresikan diri dan semangat.'
        ],
        [
            'id' => 4,
            'username' => 'dani_design',
            'nama' => 'Dani Saputra',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Desain Grafis',
            'foto' => url('teko.jpg'),
            'deskripsi' => 'Saya senang membuat desain yang estetik dan fungsional.'
        ]
    ];

    // Cari siswa berdasarkan ID
    $student = collect($students)->firstWhere('id', $id);

    // Jika tidak ditemukan, return 404
    if (!$student) {
        abort(404, 'Siswa tidak ditemukan');
    }

    // Tampilkan view show.blade.php dengan data siswa
    return view('students.show', ['student' => $student]);
}

}
