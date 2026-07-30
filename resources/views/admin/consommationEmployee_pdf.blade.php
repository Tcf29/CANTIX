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

        .page {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: white;
        }

        /* HEADER */
        .header {
            background-color: #27AE60;
            color: white;
            padding: 25px;
            margin-bottom: 25px;
            border-bottom: 5px solid #1e8449;
            border-top: 5px solid #2ecc71;
        }

        .header-top {
            margin-bottom: 15px;
        }

        .header-title {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .header-subtitle {
            font-size: 13px;
            color: #e8f5e9;
        }

        .header-period {
            font-size: 12px;
            margin-top: 10px;
            color: #e8f5e9;
        }

        .header-period-value {
            font-size: 16px;
            font-weight: bold;
            color: #ffeb3b;
            margin-top: 3px;
        }

        /* STATS ROW */
        .stats-row {
            display: table;
            width: 100%;
            margin-bottom: 25px;
            table-layout: fixed;
        }

        .stat-box {
            display: table-cell;
            width: 25%;
            padding: 15px;
            margin-right: 10px;
            background-color: #f9f9f9;
            border-left: 4px solid;
            border: 1px solid #e0e0e0;
            vertical-align: top;
        }

        .stat-box.blue {
            border-left-color: #1976d2;
        }

        .stat-box.green {
            border-left-color: #27AE60;
        }

        .stat-box.orange {
            border-left-color: #F39C12;
        }

        .stat-box.purple {
            border-left-color: #9c27b0;
        }

        .stat-label {
            font-size: 11px;
            color: #666;
            font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-description {
            font-size: 10px;
            color: #999;
        }

        /* TABLE */
        .table-title {
            font-size: 16px;
            font-weight: bold;
            color: #27AE60;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #27AE60;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: white;
        }

        .data-table thead {
            background-color: #27AE60;
            color: white;
        }

        .data-table th {
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: bold;
            border: 1px solid #1e8449;
        }

        .data-table td {
            padding: 10px 12px;
            font-size: 11px;
            border: 1px solid #e0e0e0;
        }

        .data-table tbody tr:nth-child(odd) {
            background-color: #f5f5f5;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #ffffff;
        }

        .data-table tfoot {
            background-color: #efefef;
            font-weight: bold;
        }

        .data-table tfoot tr {
            border-top: 2px solid #333;
        }

        .data-table tfoot td {
            padding: 12px;
            border: 1px solid #ccc;
            background-color: #efefef;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-bold {
            font-weight: bold;
            color: #333;
        }

        .amount {
            color: #27AE60;
            font-weight: bold;
        }

        .service-badge {
            display: inline-block;
            background-color: #e3f2fd;
            color: #1976d2;
            padding: 3px 8px;
            font-size: 10px;
            border-radius: 3px;
            font-weight: bold;
        }

        .empty-message {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }

        /* FOOTER INFO */
        .footer-section {
            display: table;
            width: 100%;
            margin-top: 25px;
            table-layout: fixed;
        }

        .footer-box {
            display: table-cell;
            width: 33.33%;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 4px solid;
            border: 1px solid #e0e0e0;
            margin-right: 10px;
            vertical-align: top;
            font-size: 11px;
        }

        .footer-box.blue {
            border-left-color: #1976d2;
        }

        .footer-box.green {
            border-left-color: #27AE60;
        }

        .footer-box.purple {
            border-left-color: #9c27b0;
        }

        .footer-label {
            font-size: 11px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .footer-value {
            font-size: 13px;
            font-weight: bold;
            color: #27AE60;
            margin-bottom: 3px;
        }

        .footer-text {
            font-size: 10px;
            color: #999;
        }

        /* BOTTOM SIGNATURE */
        .signature-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #999;
        }

        .signature-line {
            display: inline-block;
            width: 150px;
            height: 1px;
            background-color: #333;
            margin: 20px 10px 5px 10px;
        }

        .signature-text {
            font-size: 9px;
            color: #666;
            margin-top: 3px;
        }

        /* PAGE BREAK */
        .page-break {
            page-break-after: always;
        }

        /* PRINT STYLES */
        @media print {
            body {
                background: white;
                margin: 0;
                padding: 0;
            }

            .page {
                background: white;
                margin: 0;
                padding: 10mm;
                max-width: 100%;
            }

            .data-table {
                page-break-inside: avoid;
            }

            .stat-row {
                page-break-inside: avoid;
            }

            .footer-section {
                page-break-inside: avoid;
            }

            @page {
                margin: 10mm;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- HEADER -->
        <div class="header">
            <div class="header-top">
                <div class="header-title">📊 Rapport de Consommation</div>
                <div class="header-subtitle">Détail de la consommation mensuelle des employés - cantiX</div>
            </div>
            <div class="header-period">
                <strong>Période couverte:</strong>
                <div class="header-period-value">{{$month}} {{$year}}</div>
            </div>
        </div>

        <!-- STATS -->
        @if(count($consommations) > 0)
        @php
            $totalPlats = 0;
            $totalMontant = 0;
            foreach($consommations as $consommation) {
                $totalPlats += $consommation["plats"];
                $totalMontant += $consommation["plats"] * 600;
            }
            $averageParEmploye = count($consommations) > 0 ? round($totalPlats / count($consommations), 2) : 0;
        @endphp

        <div class="stats-row">
            <div class="stat-box blue">
                <div class="stat-label">👥 Employés</div>
                <div class="stat-number">{{count($consommations)}}</div>
                <div class="stat-description">ayant consommé</div>
            </div>

            <div class="stat-box green">
                <div class="stat-label">🍽️ Plats Total</div>
                <div class="stat-number">{{$totalPlats}}</div>
                <div class="stat-description">du mois</div>
            </div>

            <div class="stat-box orange">
                <div class="stat-label">📈 Moyenne</div>
                <div class="stat-number">{{$averageParEmploye}}</div>
                <div class="stat-description">par employé</div>
            </div>

            <div class="stat-box purple">
                <div class="stat-label">💰 Montant Total</div>
                <div class="stat-number">{{number_format($totalMontant,0,"","")}} FCFA</div>
                <div class="stat-description">prix unitaire 600 FCFA</div>
            </div>
        </div>
        @endif

        <!-- TABLE TITLE -->
        <div class="table-title">📋 Détail de la Consommation</div>

        <!-- TABLE -->
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 18%;">Nom</th>
                    <th style="width: 18%;">Prénom</th>
                    <th style="width: 18%;">Service</th>
                    <th style="width: 10%;" class="text-center">Plats</th>
                    <th style="width: 12%;" class="text-center">P.U</th>
                    <th style="width: 19%;" class="text-right">Montant</th>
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
                    <td class="text-bold">{{$i}}</td>
                    <td class="text-bold">{{$consommation["commandeUser"]->name}}</td>
                    <td>{{$consommation["commandeUser"]->surname}}</td>
                    <td><span class="service-badge">{{$consommation["commandeUser"]->service->nom_service ?? 'N/A'}}</span></td>
                    <td class="text-center text-bold">{{$consommation["plats"]}}</td>
                    <td class="text-center">600</td>
                    <td class="text-right amount">{{number_format($montant,0,"","")}} F</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-message">
                        ❌ Aucune consommation enregistrée<br>
                        Aucun employé n'a effectué de commande ce mois
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if(count($consommations) > 0)
            <tfoot>
                <tr>
                    <td colspan="4" class="text-right"><strong>TOTAL MENSUEL</strong></td>
                    <td class="text-center"><strong>{{$totalPlats}}</strong></td>
                    <td class="text-center"><strong>600</strong></td>
                    <td class="text-right amount"><strong>{{number_format($totalMontant,0,"","")}} FCFA</strong></td>
                </tr>
            </tfoot>
            @endif
        </table>

        <!-- FOOTER INFO -->
        @if(count($consommations) > 0)
        <div class="footer-section">
            <div class="footer-box blue">
                <div class="footer-label">📅 Période</div>
                <div class="footer-value">{{$month}} {{$year}}</div>
                <div class="footer-text">Mois rapporté</div>
            </div>

            <div class="footer-box green">
                <div class="footer-label">📄 Document</div>
                <div class="footer-value">Consommation Mensuelle</div>
                <div class="footer-text">cantiX v1.0</div>
            </div>

            <div class="footer-box purple">
                <div class="footer-label">🕐 Généré le</div>
                <div class="footer-value">{{now()->translatedFormat('d F Y')}}</div>
                <div class="footer-text">à {{now()->translatedFormat('H:i')}}</div>
            </div>
        </div>
        @endif

        <!-- SIGNATURE SECTION -->
        <div class="signature-section">
            <p style="margin-bottom: 15px; color: #666;">Certifié conforme à la date du rapport</p>
            <div>
                <div class="signature-line"></div>
                <div class="signature-text">Signature & Cachet de l'Administration</div>
            </div>
        </div>
    </div>
</body>
</html>
