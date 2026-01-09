<div class="admin-contacts-wrapper">
    <div class="text-center py-12">
        <div class="text-6xl mb-4">📬</div>
        <h3 class="text-xl font-semibold mb-2">Interface Admin Messages</h3>
        <p class="text-gray-600 mb-4">Composant Livewire chargé avec succès</p>
        <div class="bg-blue-50 p-4 rounded-lg">
            <p class="text-sm text-blue-800">
                <strong>Statistiques :</strong><br>
                Total: {{ $stats['total'] }}<br>
                Non lus: {{ $stats['unread'] }}<br>
                Lus: {{ $stats['read'] }}
            </p>
        </div>
    </div>
</div>
