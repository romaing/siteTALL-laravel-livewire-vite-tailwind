@extends('layouts.admin')

@section('page-title', 'Répondre au message')
@section('page-subtitle', 'Répondre ou transférer le message de contact')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Message original</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>De :</strong> {{ $message->nom }} ({{ $message->email }})
                </div>
                <div class="mb-3">
                    <strong>Sujet :</strong> {{ $message->sujet }}
                </div>
                <div class="mb-3">
                    <strong>Date :</strong> {{ $message->created_at->format('d/m/Y H:i') }}
                </div>
                <div>
                    <strong>Message :</strong>
                    <p class="mt-2">{{ $message->message }}</p>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4" id="reply-form" style="display: none;">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Composer la réponse</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.contacts.reply', $message) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="to">Destinataire(s)</label>
                        <input type="text" class="form-control" id="to-input" name="to[]" value="{{ $message->email }}" required>
                        <small class="form-text text-muted">Séparez les emails par des virgules</small>
                    </div>
                    <div class="form-group">
                        <label for="subject">Sujet</label>
                        <input type="text" class="form-control" id="subject" name="subject" value="Re: {{ $message->sujet }}" required>
                    </div>
                    <div class="form-group">
                        <label for="body">Message</label>
                        <textarea class="form-control" id="body" name="body" rows="10" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Envoyer</button>
                    <button type="button" class="btn btn-secondary" onclick="hideForm()">Annuler</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
            </div>
            <div class="card-body">
                <button class="btn btn-success btn-block mb-2" onclick="showReplyForm('reply')">Répondre</button>
                <button class="btn btn-warning btn-block mb-2" onclick="showReplyForm('forward')">Transférer</button>
                <a href="{{ route('admin.contacts') }}" class="btn btn-secondary btn-block">Retour</a>
            </div>
        </div>
    </div>
</div>

@if($action === 'reply')
<script>
document.addEventListener('DOMContentLoaded', function() {
    showReplyForm('reply');
});
</script>
@elseif($action === 'forward')
<script>
document.addEventListener('DOMContentLoaded', function() {
    showReplyForm('forward');
});
</script>
@endif

<script>
function showReplyForm(type) {
    const form = document.getElementById('reply-form');
    const subjectInput = document.getElementById('subject');
    const bodyTextarea = document.getElementById('body');
    const toInput = document.getElementById('to-input');

    if (type === 'reply') {
        subjectInput.value = 'Re: @json($message->sujet)';
        toInput.value = '@json($message->email)';
        bodyTextarea.value = '\n\n--- Message original ---\nDe: @json($message->nom) <@json($message->email)>\nSujet: @json($message->sujet)\n\n@json($message->message)';
    } else if (type === 'forward') {
        subjectInput.value = 'Fwd: @json($message->sujet)';
        toInput.value = '';
        bodyTextarea.value = '\n\n--- Message transféré ---\nDe: @json($message->nom) <@json($message->email)>\nSujet: @json($message->sujet)\n\n@json($message->message)';
    }

    form.style.display = 'block';
    bodyTextarea.focus();
}

function hideForm() {
    document.getElementById('reply-form').style.display = 'none';
}

// Handle multiple emails input
document.getElementById('to-input').addEventListener('input', function() {
    const emails = this.value.split(',').map(email => email.trim());
    // Clear existing hidden inputs
    const form = this.form;
    const existing = form.querySelectorAll('input[name="to[]"]');
    existing.forEach(input => { if (input !== this) input.remove(); });

    // Add hidden inputs for each email
    emails.forEach(email => {
        if (email) {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'to[]';
            hidden.value = email;
            form.appendChild(hidden);
        }
    });
});
</script>
@endsection