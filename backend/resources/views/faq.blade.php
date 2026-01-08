@extends('layouts.public')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4">Questions Fréquentes</h1>
            <p class="text-xl text-gray-600">
                Retrouvez les réponses aux questions les plus courantes.
            </p>
        </div>
        
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold mb-3">🤸‍♀️ Je suis débutant, par où commencer ?</h3>
                <p class="text-gray-600">
                    Nous recommandons de commencer par le rock français ou la salsa. Ces danses sont accessibles 
                    et permettent d'acquérir rapidement les bases de la danse en couple.
                </p>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold mb-3">👫 Dois-je venir avec un partenaire ?</h3>
                <p class="text-gray-600">
                    Non ! Vous pouvez venir seul ou en couple. Nous nous efforçons d'équilibrer les couples pendant les cours. 
                    C'est aussi une excellente occasion de rencontrer de nouvelles personnes.
                </p>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold mb-3">👗 Quelle tenue prévoir ?</h3>
                <p class="text-gray-600">
                    Prévoyez une tenue confortable qui vous permet de bouger librement. Des chaussures de ville 
                    à semelles lisses sont idéales pour débuter.
                </p>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold mb-3">📅 À quel moment puis-je commencer un cours ?</h3>
                <p class="text-gray-600">
                    Nos cours sont organisés par cycles. Vous pouvez commencer en début de cycle, généralement 
                    en septembre, janvier ou avril. Contactez-nous pour connaître les prochaines dates d'inscription.
                </p>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold mb-3">💰 Quelles sont les modalités de paiement ?</h3>
                <p class="text-gray-600">
                    Nous acceptons les paiements par chèque, espèces ou virement bancaire. 
                    Des facilités de paiement sont possibles sur demande.
                </p>
            </div>
        </div>
        
        <div class="mt-12 text-center bg-purple-100 rounded-lg p-8">
            <h2 class="text-2xl font-bold mb-4">Vous ne trouvez pas votre réponse ?</h2>
            <p class="text-gray-600 mb-6">
                Notre équipe est à votre disposition pour répondre à toutes vos questions.
            </p>
            <a href="/contact" class="btn btn-primary">
                Nous contacter
            </a>
        </div>
    </div>
</div>
@endsection