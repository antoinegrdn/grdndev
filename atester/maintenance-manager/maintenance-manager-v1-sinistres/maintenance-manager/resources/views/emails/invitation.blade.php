<x-mail::message>
# Vous avez été invité

**{{ $inviter }}** vous invite à rejoindre la structure **{{ $orgName }}** sur Maintenance Manager.

<x-mail::button :url="$url">
Rejoindre la structure
</x-mail::button>

Ce lien est valable jusqu'au **{{ $expires }}**. Il ne peut être utilisé qu'une seule fois.

Merci,
{{ config('app.name') }}
</x-mail::message>
