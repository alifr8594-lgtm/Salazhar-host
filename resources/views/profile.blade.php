@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Profile</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <div style="width: 150px; height: 150px; border-radius: 50%; overflow: hidden; margin: 0 auto 20px;">
                                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=1abc9c&color=fff" 
                                     class="img-fluid" alt="Profile">
                            </div>
                            <h4>{{ auth()->user()->name }}</h4>
                            <p class="text-muted">{{ auth()->user()->nik ?? 'TEKNIS' }}</p>
                            <p class="text-muted">Dimensi Talent Academy</p>
                        </div>
                        
                        <div class="col-md-9">
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="card-title">Informasi Pribadi</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>NIK</strong>: {{ auth()->user()->nik ?? '000' }}</p>
                                            <p><strong>Email</strong>: {{ auth()->user()->email }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>No. Telepon</strong>: {{ auth()->user()->phone ?? '-' }}</p>
                                            <p><strong>Alamat</strong>: {{ auth()->user()->address ?? '-' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Tempat Presensi</h5>
                                    <p><strong>GMEDIA - PT Media Sarana Data</strong></p>
                                    <p>Jl. Siliwangi No.32G, Area Sawah, Nogotirto, Kec. Gamping, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55592, Indonesia</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection