@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Februari {{ $year }}</h4>
                    <i class="bi bi-calendar" style="font-size: 1.5rem;"></i>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-4">
                        <button class="btn btn-outline-primary"><i class="bi bi-chevron-left"></i></button>
                        <h3>Februari {{ $year }}</h3>
                        <button class="btn btn-outline-primary"><i class="bi bi-chevron-right"></i></button>
                    </div>
                    
                    <div class="row text-center mb-3">
                        <div class="col">Sen.</div>
                        <div class="col">Sel.</div>
                        <div class="col">Rab.</div>
                        <div class="col">Kam.</div>
                        <div class="col">Jum.</div>
                        <div class="col">Sab.</div>
                        <div class="col">Min.</div>
                    </div>
                    
                    <div class="row">
                        @foreach($calendar as $week)
                            @foreach($week as $day)
                                <div class="col-1 d-flex justify-content-center align-items-center">
                                    @if($day)
                                        <div class="calendar-day {{ $day == now()->day ? 'today' : 'not-today' }}">
                                            {{ $day }}
                                        </div>
                                    @else
                                        <div class="calendar-day"></div>
                                    @endif
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                    
                    <div class="mt-5 text-center">
                        <div class="d-flex align-items-center justify-content-center">
                            <div class="me-3">
                                <div class="attendance-status status-present"></div>
                                <span>Hadir</span>
                            </div>
                            <div class="me-3">
                                <div class="attendance-status status-late"></div>
                                <span>Telat</span>
                            </div>
                            <div>
                                <div class="attendance-status status-absent"></div>
                                <span>Absen</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-5 text-center">
                        <div class="d-flex flex-column align-items-center">
                            <img src="https://i.imgur.com/1j3L6Qv.png" class="img-fluid mb-3" style="max-width: 300px;">
                            <h4>Data tidak ditemukan!</h4>
                            <p>Tap untuk coba lagi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection