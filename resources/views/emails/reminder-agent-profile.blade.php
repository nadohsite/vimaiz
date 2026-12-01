@extends('emails.layout')

@section('title', 'Complétez votre profil intervenant')

@section('content')
    @php($count = count($missingItems))

    <h1>Votre profil est presque prêt</h1>

    <p>Bonjour {{ $notifiable->preferredFirstName() ?: $notifiable->name }},</p>

    @if ($count > 0)
        <p>
            Pour recevoir des interventions, il vous reste
            <strong>{{ $count }} {{ $count > 1 ? 'éléments' : 'élément' }} à compléter</strong> :
        </p>

        {{-- Un bloc par élément manquant : quoi, comment, où --}}
        @foreach ($missingItems as $index => $item)
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                   style="width:100%;margin:0 0 10px;background-color:#f8fafc;border:1px solid #e2e8f0;border-left:3px solid #1594cc;border-radius:10px;border-collapse:separate;">
                <tr>
                    <td style="padding:13px 16px;font-size:14px;line-height:1.5;color:#334155;">
                        <strong style="color:#0b1420;">{{ $index + 1 }}. {{ $item['label'] }}</strong>
                        @if (!empty($item['action']))
                            <br>{{ $item['action'] }}
                        @endif
                        @if (!empty($item['url']))
                            <br><a href="{{ $item['url'] }}" style="color:#1594cc;font-weight:600;text-decoration:none;">Compléter →</a>
                        @endif
                    </td>
                </tr>
            </table>
        @endforeach
    @else
        <p>Votre inscription intervenant a bien démarré : finalisez votre profil pour commencer à recevoir des interventions.</p>
    @endif

    <p>Une fois ces éléments complétés et vos documents validés par notre équipe, vous recevrez des propositions d'intervention dans des propriétés de grande superficie, toujours en équipe dès 200 m².</p>

    <p class="cta" style="text-align:center !important; margin:24px 0;">
        <a href="{{ $missingItems[0]['url'] ?? url('/agent/documents') }}" class="button">
            Compléter mon profil
        </a>
    </p>

    <p>À bientôt,<br>L'équipe VIMAIZ</p>
@endsection
