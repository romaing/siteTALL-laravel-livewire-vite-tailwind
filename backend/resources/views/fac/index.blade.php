@extends('layouts.public')

@section('content')
<div class="page-content">
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4">La Fac - École de Danse</h1>
            <p class="text-xl text-gray-600 mb-6">
                Découvrez notre univers, notre histoire et nos projets
            </p>

            <!-- Navigation rapide -->
            <div class="flex flex-wrap justify-center gap-2 mb-8">
                <a href="#presentation" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-full text-sm transition-colors">🏫 Présentation</a>
                <a href="#equipe" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-full text-sm transition-colors">👥 Équipe</a>
                <a href="#evenements" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-full text-sm transition-colors">📅 Événements</a>
                <a href="#actualites" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-full text-sm transition-colors">📰 Actualités</a>
                <a href="#partenaires" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-full text-sm transition-colors">🤝 Partenaires</a>
                <a href="#contact" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-full text-sm transition-colors">📞 Contact</a>
            </div>
        </div>

        <!-- Collapses Section -->
        <div class="space-y-4">
            <!-- Présentation -->
            <div id="presentation" class="bg-white rounded-lg shadow-md overflow-hidden" x-data="{ open: true }">
                <button @click="open = !open"
                        class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 transition-colors flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="text-2xl mr-4">🏫</div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Notre École</h3>
                            <p class="text-sm text-gray-600">Histoire et valeurs de Danse Normandie</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-transition class="px-6 pb-4">
                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-gray-700 mb-4">
                            Fondée en 2015, Danse Normandie est une école de danse de salon passionnée qui met l'accent sur l'excellence technique,
                            la créativité et le plaisir de danser. Notre approche pédagogique unique combine tradition et modernité pour former
                            des danseurs accomplis.
                        </p>
                        <div class="grid md:grid-cols-3 gap-4 mt-6">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-primary mb-1">500+</div>
                                <div class="text-sm text-gray-600">Élèves formés</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-primary mb-1">15</div>
                                <div class="text-sm text-gray-600">Professeurs experts</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-primary mb-1">8</div>
                                <div class="text-sm text-gray-600">Années d'expérience</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Équipe Pédagogique -->
            <div id="equipe" class="bg-white rounded-lg shadow-md overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open"
                        class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 transition-colors flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="text-2xl mr-4">👥</div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Équipe Pédagogique</h3>
                            <p class="text-sm text-gray-600">Nos professeurs et leur expertise</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-transition class="px-6 pb-4">
                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-gray-700 mb-4">
                            Notre équipe pédagogique rassemble des professionnels expérimentés, champions régionaux et pédagogues passionnés.
                            Chaque professeur apporte son expertise unique et son style personnel pour enrichir l'enseignement.
                        </p>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div class="flex items-start space-x-3">
                                <div class="text-2xl">🎭</div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Professeurs Seniors</h4>
                                    <p class="text-sm text-gray-600">Plus de 20 ans d'expérience chacun</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="text-2xl">🏆</div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Champions Régionaux</h4>
                                    <p class="text-sm text-gray-600">Titre de champions dans leurs disciplines</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="text-2xl">📚</div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Formation Continue</h4>
                                    <p class="text-sm text-gray-600">Formations régulières et perfectionnement</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="text-2xl">💃</div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Créativité</h4>
                                    <p class="text-sm text-gray-600">Approche artistique et innovante</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Événements -->
            <div id="evenements" class="bg-white rounded-lg shadow-md overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open"
                        class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 transition-colors flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="text-2xl mr-4">📅</div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Événements</h3>
                            <p class="text-sm text-gray-600">Compétitions, spectacles et manifestations</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-transition class="px-6 pb-4">
                    <div class="pt-4 border-t border-gray-200">
                        <div class="space-y-4">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-blue-900 mb-2">🏆 Championnat Régional 2026</h4>
                                <p class="text-sm text-blue-800 mb-2">15-16 juin 2026 • Palais des Congrès, Rouen</p>
                                <p class="text-sm text-blue-700">Participation de nos meilleurs couples aux championnats régionaux de danse de salon.</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-green-900 mb-2">🎭 Spectacle de Fin d'Année</h4>
                                <p class="text-sm text-green-800 mb-2">20 décembre 2025 • Théâtre de Caen</p>
                                <p class="text-sm text-green-700">Présentation des chorégraphies créées par nos élèves tout au long de l'année.</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-purple-900 mb-2">💃 Soirée Dansante Annuelle</h4>
                                <p class="text-sm text-purple-800 mb-2">25 avril 2026 • Salle des Fêtes, Évreux</p>
                                <p class="text-sm text-purple-700">Soirée ouverte à tous avec démonstrations et initiation gratuite.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actualités -->
            <div id="actualites" class="bg-white rounded-lg shadow-md overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open"
                        class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 transition-colors flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="text-2xl mr-4">📰</div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Actualités</h3>
                            <p class="text-sm text-gray-600">Dernières nouvelles de l'école</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-transition class="px-6 pb-4">
                    <div class="pt-4 border-t border-gray-200">
                        <div class="space-y-4">
                            <div class="border-l-4 border-blue-500 pl-4">
                                <h4 class="font-semibold text-gray-900 mb-1">Nouveau Cours Intermédiaire Salsa</h4>
                                <p class="text-sm text-gray-600 mb-2">Janvier 2026</p>
                                <p class="text-sm text-gray-700">Nous lançons un nouveau cours intermédiaire de salsa portoricaine les mardis à 20h. Places limitées !</p>
                            </div>
                            <div class="border-l-4 border-green-500 pl-4">
                                <h4 class="font-semibold text-gray-900 mb-1">Stage Intensif Été 2026</h4>
                                <p class="text-sm text-gray-600 mb-2">Décembre 2025</p>
                                <p class="text-sm text-gray-700">Les inscriptions pour notre stage intensif de 3 semaines en juillet sont ouvertes. Programme complet disponible.</p>
                            </div>
                            <div class="border-l-4 border-purple-500 pl-4">
                                <h4 class="font-semibold text-gray-900 mb-1">Partenariat avec l'Opéra de Rouen</h4>
                                <p class="text-sm text-gray-600 mb-2">Novembre 2025</p>
                                <p class="text-sm text-gray-700">Fière annonce : Danse Normandie devient partenaire officiel de l'Opéra de Rouen pour des projets communs.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Partenaires -->
            <div id="partenaires" class="bg-white rounded-lg shadow-md overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open"
                        class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 transition-colors flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="text-2xl mr-4">🤝</div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Partenaires</h3>
                            <p class="text-sm text-gray-600">Institutions et entreprises partenaires</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-transition class="px-6 pb-4">
                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-gray-700 mb-6">
                            Danse Normandie collabore avec de nombreuses institutions culturelles et entreprises locales pour enrichir
                            l'expérience de danse et soutenir le développement artistique en Normandie.
                        </p>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div class="text-center p-4 border border-gray-200 rounded-lg">
                                <div class="text-3xl mb-2">🏛️</div>
                                <h4 class="font-semibold text-gray-900">Opéra de Rouen</h4>
                                <p class="text-sm text-gray-600">Partenariat artistique et culturel</p>
                            </div>
                            <div class="text-center p-4 border border-gray-200 rounded-lg">
                                <div class="text-3xl mb-2">🎭</div>
                                <h4 class="font-semibold text-gray-900">Théâtre de Caen</h4>
                                <p class="text-sm text-gray-600">Collaborations scéniques</p>
                            </div>
                            <div class="text-center p-4 border border-gray-200 rounded-lg">
                                <div class="text-3xl mb-2">🏫</div>
                                <h4 class="font-semibold text-gray-900">Université de Rouen</h4>
                                <p class="text-sm text-gray-600">Projets éducatifs communs</p>
                            </div>
                            <div class="text-center p-4 border border-gray-200 rounded-lg">
                                <div class="text-3xl mb-2">🏢</div>
                                <h4 class="font-semibold text-gray-900">Conseil Régional</h4>
                                <p class="text-sm text-gray-600">Soutien aux projets culturels</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact -->
            <div id="contact" class="bg-white rounded-lg shadow-md overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open"
                        class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 transition-colors flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="text-2xl mr-4">📞</div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Nous Contacter</h3>
                            <p class="text-sm text-gray-600">Questions, inscriptions, partenariats</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-transition class="px-6 pb-4">
                    <div class="pt-4 border-t border-gray-200">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-3">Coordonnées</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p>📧 contact@danse-normandie.fr</p>
                                    <p>📱 06 12 34 56 78</p>
                                    <p>📍 Rouen, Normandie</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-3">Horaires d'ouverture</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p>Lundi - Vendredi : 9h - 22h</p>
                                    <p>Samedi : 10h - 18h</p>
                                    <p>Dimanche : Fermé</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 text-center">
                            <a href="/contact" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition-colors">
                                Nous écrire
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
    <!-- Script pour gérer les ancres et l'ouverture automatique des collapses -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Vérifier si on arrive avec une ancre dans l'URL
            const hash = window.location.hash.substring(1); // Enlever le #

            if (hash) {
                // Trouver le collapse correspondant et l'ouvrir
                const collapseElement = document.getElementById(hash);
                if (collapseElement) {
                    // Simuler un clic sur le bouton du collapse
                    const button = collapseElement.querySelector('button');
                    if (button) {
                        // Petit délai pour s'assurer que Alpine.js est chargé
                        setTimeout(() => {
                            button.click();
                            // Scroll vers l'élément
                            collapseElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }, 100);
                    }
                }
            }
        });
    </script>
@endsection