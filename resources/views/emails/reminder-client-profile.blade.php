@extends('emails.layout')

@section('title', 'Ajoutez votre logement')

@section('content')
    <h1>Ajoutez votre grande résidence pour démarrer</h1>

    <p>Bonjour {{ $notifiable->preferredFirstName() ?: $notifiable->name }},</p>

    <p>Votre espace Vimaiz est prêt. Ajoutez votre propriété (200 m² et plus) : dès votre première demande, une équipe d'intervenants de notre réseau prend le relais, sans que vous ayez à recruter.</p>

    <div class="success-box">
        <p><strong>Statut :</strong> Compte créé</p>
        <p><strong>Prochaine étape :</strong> Ajouter un logement</p>
    </div>

    <div class="info-box">
        <p><strong>En quelques minutes :</strong></p>
        <p>1. Ajoutez votre logement et ses exigences : elles deviennent la feuille de route permanente des intervenants</p>
        <p>2. Programmez votre intervention</p>
        <p>3. Une équipe prend le relais, et vous suivez l'intervention en direct, où que vous soyez</p>
    </div>

    <p>Avec Vimaiz, fini le casse-tête de constituer des équipes de nettoyage ou de gérer les désistements de dernière minute.</p>

    <p class="cta" style="text-align:center !important; margin:24px 0;">
        <a href="{{ url('/client/properties/create') }}" class="button">
            Ajouter mon bien
        </a>
    </p>

    <p>À bientôt,<br>L'équipe VIMAIZ</p>
@endsection
