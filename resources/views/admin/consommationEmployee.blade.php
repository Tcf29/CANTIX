<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport de Consommation - cantiX</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #333;
            line-height: 1.6;
        }

    .container {
        max-width: 100%;
        margin: 0 auto;
        padding: 20px;
        background-color: #ffffff;
    }

    .report-header {
        background-color: #27AE60;
        color: white;
        padding: 30px;
        margin-bottom: 50px;
        border-bottom: 5px solid #1e8449;
    }

    .report-title {
        font-size: 28px;
        font-weight: bold;
        margin: 0 0 10px 0;
        padding: 0;
    }

    .report-subtitle {
        font-size: 14px;
        color: #e8f5e9;
        margin: 0;
        padding: 0;
    }

    .report-period {
        float: right;
        text-align: right;
        color: #e8f5e9;
        margin-top: -40px;
    }

    .report-period-label {
        font-size: 12px;
        margin-bottom: 5px;
    }

    .report-period-value {
        font-size: 18px;
        font-weight: bold;
        color: #ffeb3b;
    }

    .clearfix {
        clear: both;
    }

    /* Stats Cards */
    .stats-container {
        margin-bottom: 20px;
        display: block;
        width: 100%;
    }

    .stat-card {
        display: inline-block;
        width: 23%;
        margin-right: 2%;
        margin-bottom: 15px;
        padding: 15px;
        background-color: #f9f9f9;
        border-left: 4px solid #27AE60;
        border: 1px solid #e0e0e0;
    }

    .stat-card.card-blue {
        border-left-color: #1976d2;
    }

    .stat-card.card-green {
        border-left-color: #27AE60;
    }

    .stat-card.card-orange {
        border-left-color: #F39C12;
    }

    .stat-card.card-purple {
        border-left-color: #9c27b0;
    }

    .stat-label {
        font-size: 12px;
        color: #666;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .stat-value {
        font-size: 32px;
        font-weight: bold;
        color: #333;
        margin-bottom: 3px;
    }

    .stat-text {
        font-size: 11px;
        color: #999;
    }

    /* Table Styles */
    .table-container {
        margin-bottom: 20px;
        width: 100%;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }

    table th {
        background-color: #27AE60;
        color: white;
        padding: 12px;
        text-align: left;
        font-weight: bold;
        font-size: 13px;
        border: 1px solid #1e8449;
    }

    table td {
        padding: 10px 12px;
        border-bottom: 1px solid #ddd;
        font-size: 12px;
    }

    table tbody tr:nth-child(odd) {
        background-color: #f5f5f5;
    }

    table tbody tr:nth-child(even) {
        background-color: #ffffff;
    }

    table tbody tr:hover {
        background-color: #e8f5e9;
    }

    .cell-center {
        text-align: center;
    }

    .cell-right {
        text-align: right;
    }

    .cell-bold {
        font-weight: bold;
        color: #333;
    }

    .cell-amount {
        font-weight: bold;
        color: #27AE60;
    }

    .cell-service {
        background-color: #e3f2fd;
        color: #1976d2;
        padding: 3px 6px;
        display: inline-block;
    }

    table tfoot tr {
        background-color: #f0f0f0;
        border-top: 2px solid #333;
        font-weight: bold;
    }

    table tfoot td {
        background-color: #f0f0f0;
        padding: 12px;
        font-weight: bold;
        border: 1px solid #ccc;
    }

    table tfoot .cell-amount {
        background-color: #e8f5e9;
    }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #999;
    }

    /* Footer Info */
    .footer-container {
        margin-top: 50px;
        display: block;
        width: 100%;
    }

    .footer-item {
        display: inline-block;
        width: 31%;
        margin-right: 2%;
        margin-bottom: 10px;
        padding: 15px;
        background-color: #f9f9f9;
        border-left: 4px solid #27AE60;
        border: 1px solid #e0e0e0;
    }

    .footer-item.item-blue {
        border-left-color: #1976d2;
    }

    .footer-item.item-green {
        border-left-color: #27AE60;
    }

    .footer-item.item-purple {
        border-left-color: #9c27b0;
    }

    .footer-label {
        font-size: 13px;
        font-weight: bold;
        color: #333;
        margin-bottom: 5px;
    }

    .footer-value {
        font-size: 14px;
        font-weight: bold;
        color: #27AE60;
    }

    .footer-text {
        font-size: 11px;
        color: #999;
        margin-top: 3px;
    }

    /* Print styles */
    @page {
        margin: 10mm;
    }

    @media print {
        body {
            background-color: white;
            margin: 0;
            padding: 0;
        }

        .container {
            background-color: white;
            padding: 0;
        }

        table {
            page-break-inside: avoid;
        }

        tr {
            page-break-inside: avoid;
        }
    }
</style>
</head>
<body>
    <div class="container">
    <!-- Header -->
    <div class="report-header">
        <h1 class="report-title">Rapport de Consommation Mensuelle</h1>
        <p class="report-subtitle">Détail de la consommation des employés - cantiX</p>
        <div class="report-period">
            <div class="report-period-label">Période:</div>
            <div class="report-period-value">{{$month}} {{$year}}</div>
        </div>
        <div class="clearfix"></div>
    </div>

    <!-- Stats Summary -->
    @if(count($consommations) > 0)
    @php
        $totalPlats = 0;
        $totalMontant = 0;
        $averageParEmploye = 0;
        foreach($consommations as $consommation) {
            $totalPlats += $consommation["plats"];
            $totalMontant += $consommation["plats"] * 600;
        }
        $averageParEmploye = count($consommations) > 0 ? round($totalPlats / count($consommations), 2) : 0;
    @endphp

    <div class="stats-container">
        <!-- Total Employés -->
        <div class="stat-card card-blue">
            <div class="stat-label">Employés</div>
            <div class="stat-value">{{count($consommations)}}</div>
            <div class="stat-text">ayant consommé</div>
        </div>

        <!-- Total Plats -->
        <div class="stat-card card-green">
            <div class="stat-label">Plats commandés</div>
            <div class="stat-value">{{$totalPlats}}</div>
            <div class="stat-text">total du mois</div>
        </div>

        <!-- Moyenne par Employé -->
        <!-- <div class="stat-card card-orange">
            <div class="stat-label">Moyenne/Employé</div>
            <div class="stat-value">{{$averageParEmploye}}</div>
            <div class="stat-text">plats par personne</div>
        </div> -->

        <!-- Total Montant -->
        <div class="stat-card card-purple">
            <div class="stat-label">Montant total</div>
            <div class="stat-value">{{number_format($totalMontant,0,"","")}}</div>
            <div class="stat-text">FCFA</div>
        </div>

        <div class="clearfix"></div>
    </div>
    @endif

    <!-- Table -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 5%">#</th>
                    <th style="width: 20%">Nom</th>
                    <th style="width: 20%">Prénom</th>
                    <th style="width: 20%">Service</th>
                    <th style="width: 10%" class="cell-center">Plats</th>
                    <th style="width: 12%" class="cell-center">Prix unitaire</th>
                    <th style="width: 13%" class="cell-right">Montant</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $i = 0;
                @endphp
                @forelse($consommations as $consommation)
                @php
                    $i += 1;
                    $montant = $consommation["plats"] * 600;
                @endphp
                <tr>
                    <td class="cell-bold">{{$i}}</td>
                    <td class="cell-bold">{{$consommation["commandeUser"]->name}}</td>
                    <td>{{$consommation["commandeUser"]->surname}}</td>
                    <td>
                        <span class="cell-service">{{$consommation["commandeUser"]->service->nom_service ?? 'N/A'}}</span>
                    </td>
                    <td class="cell-center cell-bold">{{$consommation["plats"]}}</td>
                    <td class="cell-center">600 FCFA</td>
                    <td class="cell-right cell-amount">{{number_format($montant,0,"","")}} FCFA</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        <strong>Aucune consommation enregistrée</strong><br>
                        Aucun employé n'a passé une commande à la cantine pour ce mois
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if(count($consommations) > 0)
            <tfoot>
                <tr>
                    <td colspan="4" class="cell-right">TOTAL</td>
                    <td class="cell-center">{{$totalPlats}}</td>
                    <td class="cell-center">600 FCFA</td>
                    <td class="cell-right cell-amount">{{number_format($totalMontant,0,"","")}} FCFA</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    <!-- Footer Info -->
    @if(count($consommations) > 0)
    <div class="footer-container">
        <!-- Période -->
        <div class="footer-item item-blue">
            <div class="footer-label">Période:</div>
            <div class="footer-value">{{$month}} {{$year}}</div>
            <div class="footer-text">Mois sélectionné</div>
        </div>

        <!-- Document -->
        <div class="footer-item item-green">
            <div class="footer-label">Document:</div>
            <div class="footer-value">Rapport de Consommation</div>
            <div class="footer-text">cantiX v1.0</div>
        </div>

        <!-- Date de génération -->
        <div class="footer-item item-purple">
            <div class="footer-label">Généré le:</div>
            <div class="footer-value">{{now()->translatedFormat('d F Y')}}</div>
            <div class="footer-text">à {{now()->translatedFormat('H:i:s')}}</div>
        </div>

        <div class="clearfix"></div>
    </div>
    @endif
</div>
</body>
</html>

