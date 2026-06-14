<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .wrapper { max-width: 600px; margin: auto; background: #fff; border-radius: 8px; overflow: hidden; }
        .header { background: #2c3e50; color: #fff; padding: 24px 32px; }
        .header h1 { margin: 0; font-size: 1.4rem; }
        .body { padding: 32px; }
        .field { margin-bottom: 20px; }
        .field label { font-weight: bold; color: #555; font-size: .85rem; text-transform: uppercase; }
        .field p { margin: 4px 0 0; color: #222; font-size: 1rem; }
        .message-box { background: #f8f9fa; border-left: 4px solid #e67e22; padding: 16px; border-radius: 4px; }
        .footer { border-top: 1px solid #eee; padding: 16px 32px; font-size: .8rem; color: #aaa; text-align: center; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1>Nouvelle demande de contact</h1>
            <p style="margin:4px 0 0;opacity:.8;">{{ config('site.name') }}</p>
        </div>
        <div class="body">
            <div class="field">
                <label>Nom</label>
                <p>{{ $data['name'] }}</p>
            </div>
            <div class="field">
                <label>Email</label>
                <p><a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a></p>
            </div>
            @if(!empty($data['phone']))
            <div class="field">
                <label>Téléphone</label>
                <p>{{ $data['phone'] }}</p>
            </div>
            @endif
            @if(!empty($data['subject']))
            <div class="field">
                <label>Sujet</label>
                <p>{{ $data['subject'] }}</p>
            </div>
            @endif
            <div class="field">
                <label>Message</label>
                <div class="message-box">
                    <p style="white-space: pre-line;">{{ $data['message'] }}</p>
                </div>
            </div>
        </div>
        <div class="footer">
            Message envoyé depuis le formulaire de contact du site {{ config('site.name') }}
        </div>
    </div>
</body>
</html>
