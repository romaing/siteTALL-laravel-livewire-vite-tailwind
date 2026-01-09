<div>
    <!-- Messages de succès/erreur -->
    @if(session()->has('message'))
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 text-green-800 px-6 py-4 rounded-lg mb-8 shadow-sm">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium">{{ session('message') }}</p>
                </div>
            </div>
        </div>
    @endif

    <form wire:submit.prevent="submit" class="space-y-6" novalidate>
        <!-- Informations personnelles -->
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">
                    Nom complet <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="nom"
                    wire:model.blur="nom"
                    required
                    minlength="2"
                    maxlength="255"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nom') border-red-500 @enderror"
                    placeholder="Votre nom complet"
                >
                @error('nom')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email <span class="text-red-500">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    wire:model.blur="email"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror"
                    placeholder="votre.email@exemple.com"
                >
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Téléphone -->
        <div>
            <label for="telephone" class="block text-sm font-medium text-gray-700 mb-2">
                Téléphone
            </label>
            <input
                type="tel"
                id="telephone"
                wire:model.blur="telephone"
                pattern="[0-9+\-\s()]+"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('telephone') border-red-500 @enderror"
                placeholder="06 12 34 56 78"
            >
            @error('telephone')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Sujet -->
        <div>
            <label for="sujet" class="block text-sm font-medium text-gray-700 mb-2">
                Sujet <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="sujet"
                wire:model.blur="sujet"
                required
                minlength="5"
                maxlength="255"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('sujet') border-red-500 @enderror"
                placeholder="Objet de votre message"
            >
            @error('sujet')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Message -->
        <div>
            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                Message <span class="text-red-500">*</span>
            </label>
            <textarea
                id="message"
                wire:model.blur="message"
                required
                minlength="10"
                maxlength="2000"
                rows="6"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-vertical @error('message') border-red-500 @enderror"
                placeholder="Décrivez votre demande ou votre question..."
            ></textarea>
            <p class="mt-1 text-sm text-gray-500">
                {{ strlen($message) }}/2000 caractères
            </p>
            @error('message')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Conditions générales -->
        <div>
            <label class="flex items-start">
                <input
                    type="checkbox"
                    wire:model="accept_conditions"
                    class="mt-1 mr-3 rounded border-gray-300 text-blue-600 focus:ring-blue-500 @error('accept_conditions') border-red-500 @enderror"
                >
                <span class="text-sm text-gray-700">
                    J'accepte que mes données soient utilisées pour répondre à ma demande et je consens au traitement de mes données selon la
                    <a href="#" class="text-blue-600 hover:text-blue-800 underline">politique de confidentialité</a>.
                    <span class="text-red-500">*</span>
                </span>
            </label>
            @error('accept_conditions')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Bouton d'envoi -->
        <div class="flex justify-end">
            <button
                type="submit"
                class="px-6 py-3 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                :disabled="!accept_conditions || !nom || !email || !sujet || !message || strlen(message) < 10"
            >
                Envoyer le message
            </button>
        </div>
    </form>

    <!-- JavaScript pour validation supplémentaire -->
    <script>
        document.addEventListener('livewire:loaded', () => {
            // Validation en temps réel côté client
            const form = document.querySelector('form');
            const submitBtn = form.querySelector('button[type="submit"]');

            function validateForm() {
                const nom = form.querySelector('#nom').value.trim();
                const email = form.querySelector('#email').value.trim();
                const sujet = form.querySelector('#sujet').value.trim();
                const message = form.querySelector('#message').value.trim();
                const accept = form.querySelector('input[type="checkbox"]').checked;

                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                const isValid = nom.length >= 2 &&
                               emailRegex.test(email) &&
                               sujet.length >= 5 &&
                               message.length >= 10 &&
                               accept;

                submitBtn.disabled = !isValid;
                submitBtn.classList.toggle('opacity-50', !isValid);
                submitBtn.classList.toggle('cursor-not-allowed', !isValid);
            }

            // Écouter les changements
            form.addEventListener('input', validateForm);
            form.addEventListener('change', validateForm);

            // Validation initiale
            validateForm();

            // Animation du message de succès
            const successMessage = document.querySelector('.bg-gradient-to-r');
            if (successMessage) {
                successMessage.style.animation = 'slideInFromTop 0.5s ease-out';
            }
        });

        // Animation CSS
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInFromTop {
                0% {
                    transform: translateY(-20px);
                    opacity: 0;
                }
                100% {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</div>
