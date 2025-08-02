@extends('layouts.app')

@section('content')
    <style>
        body {
            background-image: url('https://i.ibb.co/YydKdfq/kebun-cabai-lucu.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.4);
            z-index: -1;
        }

        .custom-card {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .custom-header {
            background: linear-gradient(90deg, #f857a6, #ff5858);
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
            padding: 1rem 1.5rem;
        }

        .custom-badge {
            font-size: 1.1rem;
            padding: 0.6rem 1.2rem;
        }

        .btn-outline-success {
            border-radius: 50px;
            padding: 0.6rem 1.5rem;
        }

        h5.section-title {
            font-weight: 600;
            color: #444;
            margin-top: 2rem;
            margin-bottom: 1rem;
            border-left: 4px solid #ff5858;
            padding-left: 10px;
        }

        .table thead {
            background: #fcdede;
        }

        .table td, .table th {
            vertical-align: middle;
        }

        canvas {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card custom-card">
                    <div class="card-header custom-header">
                        🌶️ Hasil Evaluasi Kesehatan Tanaman Cabai
                    </div>

                    <div class="card-body">
                        <h3>Skor Kesehatan: 
                            <span class="badge bg-primary custom-badge">{{ $score }}/100</span>
                        </h3>

                        <p>Status Kesehatan:
                            @if ($status == 'Buruk')
                                <span class="badge bg-danger custom-badge">{{ $status }}</span>
                            @elseif($status == 'Sedang')
                                <span class="badge bg-warning text-dark custom-badge">{{ $status }}</span>
                            @else
                                <span class="badge bg-success custom-badge">{{ $status }}</span>
                            @endif
                        </p>

                        <hr>

                        <h5 class="section-title">📋 Dokumentasi Perhitungan</h5>

                        <h5>1. Nilai Input:</h5>
                        <ul class="list-group mb-4">
                            @foreach ($symptoms as $symptom)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>{{ $symptom->name }}</strong>
                                    <span class="badge bg-info text-dark">{{ $inputs[$symptom->id] }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <h5>2. Hasil Fuzzifikasi:</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th>Gejala</th>
                                        <th>Low</th>
                                        <th>Medium</th>
                                        <th>High</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($symptoms as $symptom)
                                        <tr>
                                            <td>{{ $symptom->name }}</td>
                                            <td>{{ number_format($details['membership_degrees'][$symptom->id]['low'] ?? 0, 2) }}</td>
                                            <td>{{ number_format($details['membership_degrees'][$symptom->id]['medium'] ?? 0, 2) }}</td>
                                            <td>{{ number_format($details['membership_degrees'][$symptom->id]['high'] ?? 0, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <h5 class="text-center">📊 Grafik Derajat Keanggotaan Fuzzy</h5>
                        <canvas id="fuzzyChart" height="120"></canvas>

                        <h5 class="section-title">3. Hasil Defuzzifikasi:</h5>
                        <p><strong>Total:</strong> {{ number_format($details['total'], 2) }}</p>
                        <p><strong>Total Alpha:</strong> {{ number_format($details['total_alpha'], 2) }}</p>
                        <p><strong>Skor:</strong> {{ number_format($details['total'], 2) }} / {{ number_format($details['total_alpha'], 2) }} = 
                            <span class="text-primary fw-bold">{{ $score }}</span>
                        </p>

                        <h5 class="text-center">📈 Grafik Hasil Defuzzifikasi</h5>
                        <canvas id="defuzzChart" height="100"></canvas>

                        <div class="mt-5 text-center">
                            <a href="{{ route('consultation') }}" class="btn btn-outline-success btn-lg">
                                🔄 Konsultasi Ulang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('fuzzyChart').getContext('2d');
        const labels = {!! json_encode($symptoms->pluck('name')->toArray()) !!};
        const dataLow = {!! json_encode($symptoms->map(fn($s) => round($details['membership_degrees'][$s->id]['low'] ?? 0, 2))->toArray()) !!};
        const dataMed = {!! json_encode($symptoms->map(fn($s) => round($details['membership_degrees'][$s->id]['medium'] ?? 0, 2))->toArray()) !!};
        const dataHigh = {!! json_encode($symptoms->map(fn($s) => round($details['membership_degrees'][$s->id]['high'] ?? 0, 2))->toArray()) !!};

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Low', backgroundColor: '#a0d8ef', data: dataLow
                    },
                    {
                        label: 'Medium', backgroundColor: '#fdd835', data: dataMed
                    },
                    {
                        label: 'High', backgroundColor: '#ef5350', data: dataHigh
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    title: {
                        display: true,
                        text: 'Derajat Keanggotaan Setiap Gejala'
                    }
                },
                scales: {
                    y: { beginAtZero: true, max: 1 }
                }
            }
        });

        const defuzzCtx = document.getElementById('defuzzChart').getContext('2d');
        const total = {{ $details['total'] ?? 0 }};
        const totalAlpha = {{ $details['total_alpha'] ?? 1 }};
        const score = {{ $score ?? 0 }};

        new Chart(defuzzCtx, {
            type: 'bar',
            data: {
                labels: ['Total', 'Total Alpha', 'Score'],
                datasets: [{
                    label: 'Nilai Defuzzifikasi',
                    backgroundColor: ['#42a5f5', '#66bb6a', '#ffa726'],
                    data: [total.toFixed(2), totalAlpha.toFixed(2), score.toFixed(2)]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: 'Hasil Defuzzifikasi Fuzzy Sugeno'
                    }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    });
</script>
@endsection
