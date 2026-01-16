<div>
    <!-- Bouton de rafraîchissement (caché, utilisé programmatiquement) -->
    <button wire:click="forceRefresh" style="display: none;" id="refresh-planning-btn"></button>

    <!-- Vue en lignes pour le planning hebdomadaire (inspiré du thème Creative) -->
    <div class="planning-lines">
        <!-- En-tête des jours -->
        <div class="jours-header">
            <div class="heure-col">Heure</div>
            @foreach($joursSemaine as $jourKey => $jourLabel)
                <div class="jour-col">
                    <h3 class="jour-title">{{ $jourLabel }}</h3>
                    @if(isset($coursParJour[$jourKey]) && $coursParJour[$jourKey]->count() > 0)
                        <span class="cours-count">{{ $coursParJour[$jourKey]->count() }} cours</span>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Lignes par créneau horaire -->
        @php
            // Créer tous les créneaux horaires possibles (combinaisons heure_debut + heure_fin)
            $tousCours = collect();
            foreach($coursParJour as $jourCours) {
                $tousCours = $tousCours->merge($jourCours);
            }

            // Grouper par créneau horaire (heure_debut + heure_fin)
            $creneauxGroupes = $tousCours->groupBy(function($cours) {
                return $cours->heure_debut->format('H:i') . '-' . $cours->heure_fin->format('H:i');
            })->sortKeys();
        @endphp

        @if($creneauxGroupes->count() > 0)
            @foreach($creneauxGroupes as $creneauKey => $coursCreneau)
                @php
                    // Prendre le premier cours pour afficher l'heure
                    $coursRepresentatif = $coursCreneau->first();
                @endphp
                <div class="creneau-row">
                    <!-- Colonne heure -->
                    <div class="heure-col">
                        <div class="heure-display">
                            {{ $coursRepresentatif->heure_debut->format('H:i') }}<br>
                            <span class="heure-sep">-</span><br>
                            {{ $coursRepresentatif->heure_fin->format('H:i') }}
                        </div>
                    </div>

                    <!-- Colonnes jours -->
                    @foreach($joursSemaine as $jourKey => $jourLabel)
                        <div class="jour-col">
                            @php
                                // Chercher si il y a un cours pour ce jour et ce créneau
                                $heureDebutStr = $coursRepresentatif->heure_debut->format('H:i:s');
                                $heureFinStr = $coursRepresentatif->heure_fin->format('H:i:s');
                                $coursDuJour = isset($coursParJour[$jourKey]) ?
                                    $coursParJour[$jourKey]->filter(function($cours) use ($heureDebutStr, $heureFinStr) {
                                        return $cours->heure_debut->format('H:i:s') === $heureDebutStr &&
                                               $cours->heure_fin->format('H:i:s') === $heureFinStr;
                                    })->first() : null;
                            @endphp

                            @if($coursDuJour)
                                <div class="cours-card-simple">
                                    <span class="cours-title-simple">{{ $coursDuJour->titre }}</span>
                                </div>
                            @else
                                <div class="empty-slot">
                                    <span class="empty-text">-</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        @else
            <div class="no-cours-message">
                <i class="fas fa-calendar-times"></i>
                <h3>Aucun cours programmé</h3>
                <p>Revenez bientôt pour découvrir notre planning !</p>
            </div>
        @endif
    </div>

    <style>
        .semaine-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
            margin-top: 40px;
        }

        .jour-column {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .jour-column:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.15);
        }

        .jour-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .jour-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin: 0;
            margin-bottom: 8px;
        }

        .cours-count {
            font-size: 0.9rem;
            opacity: 0.9;
            font-weight: 500;
        }

        .cours-list {
            padding: 0;
            min-height: 300px;
        }

        .cours-card {
            background: #f8f9fa;
            margin: 16px;
            padding: 16px;
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .cours-card:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px -5px rgba(0, 0, 0, 0.1);
        }

        .cours-time {
            font-size: 0.9rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 12px;
            text-align: center;
            background: rgba(102, 126, 234, 0.1);
            padding: 6px 12px;
            border-radius: 20px;
            display: inline-block;
        }

        .cours-info {
            margin-bottom: 12px;
        }

        .cours-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1a1a1a;
            margin: 0 0 8px 0;
        }

        .cours-details {
            display: flex;
            gap: 8px;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }

        .cours-type, .cours-niveau {
            font-size: 0.85rem;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: 500;
        }

        .cours-type {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .cours-niveau {
            background: rgba(118, 75, 162, 0.1);
            color: #764ba2;
        }

        .cours-professeurs {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-bottom: 8px;
        }

        .professeur-name {
            font-size: 0.8rem;
            color: #666;
            font-weight: 500;
        }

        .cours-lieu {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: #666;
            font-weight: 500;
        }

        .cours-lieu i {
            color: #667eea;
        }

        .no-cours {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            color: #999;
            min-height: 200px;
        }

        .no-cours i {
            font-size: 2rem;
            margin-bottom: 12px;
            opacity: 0.5;
        }

        .no-cours p {
            font-size: 0.9rem;
            margin: 0;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .semaine-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .jour-column {
                margin: 0 -16px 16px -16px;
            }

            .cours-card {
                margin: 12px;
                padding: 12px;
            }

            .jour-header {
                padding: 16px;
            }

            .jour-title {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 480px) {
            .cours-list {
                min-height: 250px;
            }

            .cours-details {
                flex-direction: column;
                gap: 4px;
            }

            .cours-type, .cours-niveau {
                font-size: 0.8rem;
                padding: 3px 6px;
            }
        }
    </style>
</div>
