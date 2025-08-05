@extends('layouts.app')

@section('content')
<style>
    .students-layout {
        max-width: 1100px;
        margin: 0 auto; /* posisi horizontal tengah */
        padding: 20px;

        /* trik agar isi di tengah halaman */
        display: flex;
        justify-content: center; /* horizontal */
        align-items: center;     /* vertikal */
        min-height: 100vh;       /* setara tinggi layar penuh */
        box-sizing: border-box;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }

    @media (max-width: 768px) {
        .grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="students-layout">
    <div class="grid">
        @foreach ($students as $siswa)
            <div>
                <x-card 
                    :nama="$siswa['nama']" 
                    :username="$siswa['username']" 
                    :foto="$siswa['foto']"
                    :deskripsi="$siswa['deskripsi']"
                />
            </div>
        @endforeach
    </div>
</div>
@endsection
