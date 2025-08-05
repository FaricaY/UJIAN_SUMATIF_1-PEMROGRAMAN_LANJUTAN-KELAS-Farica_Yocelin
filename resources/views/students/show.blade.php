@extends('layouts.app')

@section('content')
<style>
    .profile-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 40px;
        background-color: #f8fafc;
        min-height: 100vh;
    }

    .profile-card {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.08);
        text-align: center;
        max-width: 600px;
        width: 100%;
    }

    .profile-card img { 
        width:150px; 
        height:150px; 
        border-radius:50%; 
        object-fit:cover; 
        margin-bottom:20px;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }

    .profile-card small { 
        color: gray; 
        display:block; 
        margin-bottom:15px; 
    }

    /* Nama siswa */
    .profile-card h2 {
        font-size: 26px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    /* Kelas & hobi */
    .profile-card .sub-info {
        font-size: 14px;
        color: #555;
    }

    .btn-group { display: flex; justify-content: center; gap: 10px; }

    .btn-group button { 
        padding:10px 20px; 
        border:none; 
        border-radius:6px; 
        cursor:pointer; 
    }

    .btn-edit { background:#3490dc; color:#fff; } 
    .btn-delete { background:#e3342f; color:#fff; }
</style>

<div class="profile-container">
    <div class="profile-card">
        @php
            $photo = filter_var($student['foto'], FILTER_VALIDATE_URL) ? $student['foto'] : asset($student['foto']);
        @endphp

        <img src="{{ $photo }}" alt="Foto {{ $student['nama'] }}">

        <small>{{ '@' . $student['username'] }}</small>

        <h2>{{ $student['nama'] }}</h2>
        <p class="sub-info"><strong>{{ $student['kelas'] }}</strong> | {{ $student['hobi'] }}</p>
        <p style="margin:18px 0 20px;">{{ $student['deskripsi'] }}</p>

        <div class="btn-group">
            <button class="btn-edit">Edit Profile</button>
            <button class="btn-delete">Delete Account</button>
        </div>
    </div>
</div>
@endsection
