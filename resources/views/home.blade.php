@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Dimensi Talent Academy</h4>
                    <span>{{ now()->format('H:i') }}</span>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-3 d-flex flex-column align-items-center">
                            <div style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; margin-bottom: 10px;">
                                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=1abc9c&color=fff" 
                                     class="img-fluid" alt="Profile">
                            </div>
                            <div class="text-center">
                                <h5>{{ auth()->user()->name }}</h5>
                                <p class="text-muted">{{ auth()->user()->nik ?? 'TEKNIS' }}</p>
                            </div>
                        </div>
                        <div class="col-9">
                            <div class="row">
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="card" style="background: linear-gradient(to right, #1abc9c, #16a085);">
                                        <div class="card-body text-center">
                                            <i class="bi bi-person-check" style="font-size: 2rem;"></i>
                                            <h5 class="mt-2">Presensi</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="card" style="background: linear-gradient(to right, #9b59b6, #8e44ad);">
                                        <div class="card-body text-center">
                                            <i class="bi bi-clock" style="font-size: 2rem;"></i>
                                            <h5 class="mt-2">Mulai Lembar</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="card" style="background: linear-gradient(to right, #e67e22, #d35400);">
                                        <div class="card-body text-center">
                                            <i class="bi bi-clipboard" style="font-size: 2rem;"></i>
                                            <h5 class="mt-2">Istirahat</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="card" style="background: linear-gradient(to right, #3498db, #2980b9);">
                                        <div class="card-body text-center">
                                            <i class="bi bi-file-earmark" style="font-size: 2rem;"></i>
                                            <h5 class="mt-2">Izin & Cuti</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="card" style="background: linear-gradient(to right, #e74c3c, #c0392b);">
                                        <div class="card-body text-center">
                                            <i class="bi bi-briefcase" style="font-size: 2rem;"></i>
                                            <h5 class="mt-2">Pulang</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="card" style="background: linear-gradient(to right, #e67e22, #d35400);">
                                        <div class="card-body text-center">
                                            <i class="bi bi-clock-history" style="font-size: 2rem;"></i>
                                            <h5 class="mt-2">Selesai Lembar</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="card" style="background: linear-gradient(to right, #3498db, #2980b9);">
                                        <div class="card-body text-center">
                                            <i class="bi bi-arrow-right" style="font-size: 2rem;"></i>
                                            <h5 class="mt-2">Kembali Kerja</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="card" style="background: linear-gradient(to right, #2ecc71, #27ae60);">
                                        <div class="card-body text-center">
                                            <i class="bi bi-gear" style="font-size: 2rem;"></i>
                                            <h5 class="mt-2">Lainnya</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5>Presensi</h5>
                            <span>{{ now()->format('l, d F') }}</span>
                        </div>
                        <div class="card-body">
                            @if($attendance)
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>Datang: {{ $attendance->time_in ?? '-' }}</h6>
                                        <h6>Pulang: {{ $attendance->time_out ?? '-' }}</h6>
                                    </div>
                                    <div class="d-flex">
                                        <form method="POST" action="{{ route('attendance.check-out') }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success me-2">Pulang</button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <div class="text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-person-x" style="font-size: 4rem; color: #9b9b9b;"></i>
                                    </div>
                                    <h4>Belum Presensi</h4>
                                    <form method="POST" action="{{ route('attendance.check-in') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-primary">Datang</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection