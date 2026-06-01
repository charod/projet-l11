@extends('layouts.app')
@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4">Statistiques de Croissance</h2>
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-info text-white border-0 shadow-sm">
            <div class="card-body">
                <h6>Visites Uniques (30j)</h6>
                <h2 class="fw-bold">{{ array_sum($visitData) }}</h2>
                <small><i class="bi bi-eye"></i> Audience totale</small>
            </div>
        </div>
    </div>
<div class="col-md-4">
    <a href="{{ route('admin.users.new') }}" class="text-decoration-none">
        <div class="card bg-primary text-white border-0 shadow-sm h-100 shadow-hover" style="transition: transform 0.2s;">
            <div class="card-body">
                <h6>Nouveaux Utilisateurs (30j)</h6>
                <h2 class="fw-bold">{{ array_sum($userData) }}</h2>
                <p class="mb-0"><small><i class="bi bi-people-fill"></i> Gérer les nouveaux membres</small></p>
            </div>
        </div>
    </a>
</div>

<style>
    .shadow-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
</style>
    <div class="col-md-4">
        <div class="card bg-success text-white border-0 shadow-sm">
            <div class="card-body">
                <h6>Nouveaux Articles (30j)</h6>
                <h2 class="fw-bold">{{ array_sum($articleData) }}</h2>
                <small><i class="bi bi-cart-plus"></i> Activité catalogue</small>
            </div>
        </div>
    </div>
</div>

    <div class="card border-0 shadow-sm p-4">
        <h5 class="card-title mb-4">Activité des 30 derniers jours</h5>
        <div style="height: 400px;">
            <canvas id="growthChart"></canvas>
        </div>
    </div>
</div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('growthChart').getContext('2d');
    
    // Création d'un dégradé pour le graphique
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(13, 110, 253, 0.2)');
    gradient.addColorStop(1, 'rgba(13, 110, 253, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($days),
            datasets: [
                {
        label: 'Visites',
        data: @json($visitData),
        borderColor: '#6f42c1', // Violet
        backgroundColor: 'rgba(111, 66, 193, 0.1)',
        fill: true,
        tension: 0.4
    },
                {
                    label: 'Inscriptions',
                    data: @json($userData),
                    borderColor: '#0d6efd',
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Articles publiés',
                    data: @json($articleData),
                    borderColor: '#198754',
                    borderDash: [5, 5], // Ligne pointillée pour différencier
                    fill: false,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
});
</script>
@endsection