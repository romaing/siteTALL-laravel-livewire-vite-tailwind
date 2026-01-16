<div>
    <!-- Données des événements (cachées) -->
    <div id="calendar-events-data" style="display: none;">{!! json_encode($events) !!}</div>

    <!-- Conteneur du calendrier -->
    <div id="calendar-container" class="calendar-wrapper">
        <div id="cours-calendar"></div>
    </div>

    <!-- Modal de détails du cours -->
    <div id="event-modal" class="event-modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title"></h3>
                <button class="modal-close" onclick="closeEventModal()">&times;</button>
            </div>
            <div class="modal-body" id="modal-body">
                <!-- Contenu dynamique -->
            </div>
        </div>
    </div>
</div>

<!-- Script séparé pour éviter les conflits Livewire -->
<script>
document.addEventListener('livewire:loaded', function() {
    // Attendre un peu que les modules se chargent
    setTimeout(function() {
        initializeCalendar();
    }, 500);
});

function initializeCalendar() {
    const calendarEl = document.getElementById('cours-calendar');
    if (!calendarEl || window.coursCalendarInstance) return;

    try {
        // Récupérer les données des événements
        const eventsDataEl = document.getElementById('calendar-events-data');
        const eventsData = eventsDataEl ? JSON.parse(eventsDataEl.textContent) : [];

        // Vérifier si FullCalendar est disponible
        if (typeof FullCalendar === 'undefined') {
            console.warn('FullCalendar non disponible, utilisation du fallback');
            showFallbackCalendar(calendarEl, eventsData);
            return;
        }

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'fr',
            firstDay: 1,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            buttonText: {
                today: 'Aujourd\'hui',
                month: 'Mois',
                week: 'Semaine',
                day: 'Jour'
            },
            events: eventsData,
            eventClick: function(info) {
                showEventModal(info.event);
            },
            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                meridiem: false
            },
            height: 'auto',
            contentHeight: 600,
            aspectRatio: 1.35,
            dayMaxEvents: 3,
            moreLinkClick: 'popover'
        });

        calendar.render();
        window.coursCalendarInstance = calendar;
    } catch (error) {
        console.error('Erreur calendrier FullCalendar:', error);
        // Fallback vers la version liste
        const eventsDataEl = document.getElementById('calendar-events-data');
        const eventsData = eventsDataEl ? JSON.parse(eventsDataEl.textContent) : [];
        showFallbackCalendar(calendarEl, eventsData);
    }
}

function showFallbackCalendar(container, eventsData) {
    // Version de fallback : liste des événements groupés par mois
    const eventsByMonth = {};
    eventsData.forEach(event => {
        const date = new Date(event.start);
        const monthKey = date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0');
        if (!eventsByMonth[monthKey]) {
            eventsByMonth[monthKey] = [];
        }
        eventsByMonth[monthKey].push(event);
    });

    let html = '<div class="fallback-calendar">';
    html += '<h4 class="text-center mb-4">Calendrier des cours</h4>';
    html += '<p class="text-center text-muted mb-4">Planning des prochains mois</p>';

    Object.keys(eventsByMonth).sort().slice(0, 3).forEach(monthKey => {
        const [year, month] = monthKey.split('-');
        const monthName = new Date(year, month - 1).toLocaleDateString('fr-FR', { month: 'long', year: 'numeric' });

        html += `<div class="month-section mb-4">`;
        html += `<h5 class="month-title">${monthName}</h5>`;
        html += '<div class="events-list">';

        eventsByMonth[monthKey].slice(0, 8).forEach(event => {
            const date = new Date(event.start);
            const day = date.getDate();
            html += `
                <div class="event-item">
                    <div class="event-date">${day}</div>
                    <div class="event-info">
                        <div class="event-title">${event.title}</div>
                        <div class="event-details">${event.extendedProps?.type_danse || ''} - ${event.extendedProps?.lieu || ''}</div>
                    </div>
                </div>
            `;
        });

        html += '</div></div>';
    });

    html += '</div>';

    // Ajouter les styles pour le fallback
    html += `
    <style>
    .fallback-calendar { padding: 20px; }
    .month-section { border: 1px solid #dee2e6; border-radius: 8px; padding: 16px; margin-bottom: 16px; }
    .month-title { color: var(--bs-primary); font-weight: 600; margin-bottom: 12px; border-bottom: 2px solid var(--bs-primary); padding-bottom: 8px; }
    .events-list { display: grid; gap: 8px; }
    .event-item { display: flex; align-items: center; padding: 8px; background: #f8f9fa; border-radius: 6px; }
    .event-date { background: var(--bs-primary); color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; margin-right: 12px; }
    .event-title { font-weight: 500; color: #212529; }
    .event-details { font-size: 0.875rem; color: #6c757d; }
    </style>
    `;

    container.innerHTML = html;
}

function showEventModal(event) {
    const modal = document.getElementById('event-modal');
    const title = document.getElementById('modal-title');
    const body = document.getElementById('modal-body');

    if (!modal || !title || !body) return;

    title.textContent = event.title;
    const props = event.extendedProps;
    const startTime = event.start.toLocaleTimeString('fr-FR', {hour: '2-digit', minute: '2-digit'});

    body.innerHTML = `
        <div class="event-detail"><i class="fas fa-clock"></i><div><strong>Heure:</strong> ${startTime}</div></div>
        <div class="event-detail"><i class="fas fa-music"></i><div><strong>Danse:</strong> ${props.type_danse || ''}</div></div>
        ${props.niveau ? `<div class="event-detail"><i class="fas fa-chart-line"></i><div><strong>Niveau:</strong> ${props.niveau}</div></div>` : ''}
        <div class="event-detail"><i class="fas fa-map-marker-alt"></i><div><strong>Lieu:</strong> ${props.lieu || ''}</div></div>
        ${props.professeurs ? `<div class="event-detail"><i class="fas fa-user"></i><div><strong>Professeur:</strong> ${props.professeurs}</div></div>` : ''}
        ${props.prix_mensuel ? `<div class="event-detail"><i class="fas fa-euro-sign"></i><div><strong>Prix:</strong> ${props.prix_mensuel}€</div></div>` : ''}
    `;

    modal.style.display = 'flex';
}

function closeEventModal() {
    const modal = document.getElementById('event-modal');
    if (modal) modal.style.display = 'none';
}

// Event listeners pour la modal
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('event-modal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) closeEventModal();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeEventModal();
        });
    }
});
</script>
