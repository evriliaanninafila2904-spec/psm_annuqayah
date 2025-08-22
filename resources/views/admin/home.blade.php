@extends('admin.layout.app')

@section('title', 'Ukm-PSM | Dashboard')

@section('content')
<div class="content-wrapper">
    <!-- Welcome Message -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="alert alert-info shadow-sm d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1">
                        <i class="mdi mdi-account-circle me-2"></i>
                        Selamat datang, <strong>{{ Auth::user()->name }}</strong>!
                    </h5>
                    <span class="text-muted">Anda login sebagai <b class="text-uppercase">{{ Auth::user()->role }}</b></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Main Info Cards -->
    <div class="row">
        <!-- Banner / Hero -->
        <div class="col-md-6 mb-4">
            <div class="card bg-light shadow-sm">
                <div class="card-body text-center">
                    <img src="images/dashboard/01.jpg" class="img-fluid mb-3" alt="Ilustrasi Anak Sehat"
                        style="max-height: 160px;">
                    <h4 class="fw-bold">Ukm Paduan Suara</h4>
                    <p class="text-muted">Universitas Annuqayah</p>
                </div>
            </div>
        </div>

        <!-- Statistik -->
        <div class="col-md-6">
            <div class="row">
                <div class="col-sm-6 mb-4">
                    <div class="card text-white bg-primary shadow">
                        <div class="card-body text-center">
                            <h6 class="card-title">Jumlah Materi</h6>
                            <h3>{{ $materi }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 mb-4">
                    <div class="card text-white bg-success shadow">
                        <div class="card-body text-center">
                            <h6 class="card-title">Jumlah Kegiatan</h6>
                            <h3>{{ $kegiatan }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 mb-4">
                    <div class="card text-white bg-info shadow">
                        <div class="card-body text-center">
                            <h6 class="card-title">Total Anggota UKM</h6>
                            <h3>{{ $ukmMhs }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 mb-4">
                    <div class="card text-white bg-danger shadow">
                        <div class="card-body text-center">
                            <h6 class="card-title">Total Anggota Paduan</h6>
                            <h3>{{ $anggota }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Chart.js CDN -->
{{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('giziChart').getContext('2d');

            const data = {
                labels: ['Gizi Baik', 'Gizi Kurang', 'Gizi Buruk'],
                datasets: [{
                    label: 'Jumlah Anak',
                    data: [
                        {{ $statistik['Gizi Baik'] ?? 0 }},
{{ $statistik['Gizi Kurang'] ?? 0 }},
{{ $statistik['Gizi Buruk'] ?? 0 }}
],
backgroundColor: [
'rgba(76, 175, 80, 0.7)', // Hijau
'rgba(255, 193, 7, 0.7)', // Kuning
'rgba(244, 67, 54, 0.7)' // Merah
],
borderColor: [
'rgba(76, 175, 80, 1)',
'rgba(255, 193, 7, 1)',
'rgba(244, 67, 54, 1)'
],
borderWidth: 1,
borderRadius: 6,
maxBarThickness: 50,
hoverOffset: 10
}]
};

const options = {
responsive: true,
plugins: {
legend: {
display: false
},
tooltip: {
enabled: true,
backgroundColor: '#333',
titleFont: {
size: 16,
weight: 'bold'
},
bodyFont: {
size: 14
},
callbacks: {
label: function(context) {
return context.parsed.y + ' Anak';
}
}
}
},
scales: {
y: {
beginAtZero: true,
ticks: {
stepSize: 1,
font: {
size: 14
}
},
grid: {
color: '#eee'
}
},
x: {
ticks: {
font: {
size: 14
}
},
grid: {
display: false
}
}
}
};

new Chart(ctx, {
type: 'bar',
data: data,
options: options
});
});
</script> --}}


@endsection