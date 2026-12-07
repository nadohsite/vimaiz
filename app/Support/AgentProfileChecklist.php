<?php

namespace App\Support;

use App\Models\AgentProfile;
use App\Models\User;

/**
 * Ce qui manque au profil d'un intervenant, élément par élément, avec
 * l'action à faire et la page où la faire. Utilisé par la relance « profil
 * incomplet » et par la fiche intervenant de l'administration.
 */
class AgentProfileChecklist
{
    /** Documents obligatoires : champ => [libellé, précision] */
    public const REQUIRED_DOCUMENTS = [
        'id_document' => ['Pièce d’identité', 'Déposez une copie recto-verso de votre carte d’identité ou de votre passeport.'],
        'address_proof' => ['Justificatif de domicile', 'Déposez un justificatif de moins de 3 mois (facture, avis d’imposition…).'],
        'siret_document' => ['Extrait KBIS ou avis de situation INSEE', 'Déposez le document qui atteste votre statut de professionnel indépendant.'],
    ];

    /**
     * Éléments à compléter par l'intervenant.
     *
     * @return list<array{key: string, label: string, action: string, url: string, blocking: bool}>
     */
    public static function missing(User $agent): array
    {
        $profile = $agent->agentProfile;
        $profileUrl = url('/settings/profile');
        $documentsUrl = url('/agent/documents');
        $items = [];

        if (! $profile) {
            return [[
                'key' => 'profile',
                'label' => 'Informations de votre profil',
                'action' => 'Renseignez votre adresse de référence et déposez vos documents.',
                'url' => $profileUrl,
                'blocking' => true,
            ]];
        }

        if ($agent->referenceCoordinates() === null) {
            $items[] = [
                'key' => 'location',
                'label' => 'Adresse de référence',
                'action' => 'Saisissez votre adresse dans votre profil et choisissez-la dans la liste proposée : sans elle, aucune intervention ne peut vous être proposée.',
                'url' => $profileUrl,
                'blocking' => true,
            ];
        }

        foreach (self::REQUIRED_DOCUMENTS as $field => [$label, $action]) {
            if (blank($profile->{$field})) {
                $items[] = [
                    'key' => $field,
                    'label' => $label,
                    'action' => $action,
                    'url' => $documentsUrl,
                    'blocking' => true,
                ];
            }
        }

        $documentsUploaded = collect(array_keys(self::REQUIRED_DOCUMENTS))
            ->every(fn (string $field) => filled($profile->{$field}));

        if ($profile->verification_status === 'rejected') {
            $items[] = [
                'key' => 'documents_rejected',
                'label' => 'Documents refusés',
                'action' => 'Vos documents ont été refusés'
                    .($profile->rejection_reason ? ' : « '.$profile->rejection_reason.' »' : '')
                    .'. Déposez-les à nouveau puis renvoyez-les pour validation.',
                'url' => $documentsUrl,
                'blocking' => true,
            ];
        } elseif ($documentsUploaded && $profile->verification_status === 'pending') {
            $items[] = [
                'key' => 'documents_submit',
                'label' => 'Envoi de vos documents pour validation',
                'action' => 'Vos documents sont déposés : cliquez sur « Soumettre pour vérification » pour que notre équipe les valide.',
                'url' => $documentsUrl,
                'blocking' => true,
            ];
        }

        if (! $profile->rcp_clause_accepted) {
            $items[] = [
                'key' => 'rcp',
                'label' => 'Clause d’assurance RC Pro',
                'action' => 'Lisez et acceptez la clause de responsabilité civile professionnelle.',
                'url' => url('/agent/rcp-acceptance'),
                'blocking' => true,
            ];
        }

        if (! $profile->hasBankDetails()) {
            $items[] = [
                'key' => 'bank',
                'label' => 'Coordonnées bancaires',
                'action' => 'Enregistrez votre IBAN et le titulaire du compte dans votre portefeuille pour être payé après vos interventions.',
                'url' => url('/agent/wallet'),
                'blocking' => false,
            ];
        }

        return $items;
    }

    /**
     * Uniquement ce qui empêche de commencer une mission : c'est ce que
     * réclame la relance « profil incomplet ». L'IBAN n'en fait pas partie :
     * il n'est demandé qu'au moment de demander un retrait (portefeuille).
     *
     * @return list<array{key: string, label: string, action: string, url: string, blocking: bool}>
     */
    public static function missingToStart(User $agent): array
    {
        return array_values(array_filter(
            self::missing($agent),
            fn (array $item) => $item['blocking'],
        ));
    }

    /** Vrai si l'intervenant a encore quelque chose à faire avant sa première mission. */
    public static function isIncomplete(User $agent): bool
    {
        return self::missingToStart($agent) !== [];
    }
}
