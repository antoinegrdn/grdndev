<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisissez votre Héros – LifeQuest RPG</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .hero-page {
            min-height: 100vh;
            background:
                repeating-linear-gradient(0deg, rgba(0,0,0,.15), rgba(0,0,0,.15) 2px, transparent 2px, transparent 24px),
                repeating-linear-gradient(90deg, rgba(0,0,0,.1), rgba(0,0,0,.1) 2px, transparent 2px, transparent 24px),
                linear-gradient(160deg, #1a1208 0%, #0a0804 60%, #1a1208 100%);
            display: flex; flex-direction: column; align-items: center;
            padding: 2rem 1rem 3rem;
        }
        .hero-title {
            font-family: 'Press Start 2P', monospace;
            font-size: .85rem;
            color: #f0d060;
            text-shadow: 2px 2px 0 #0a0804, 4px 4px 0 #7a6010;
            text-align: center;
            letter-spacing: 1px;
            line-height: 1.8;
            margin-bottom: .5rem;
        }
        .hero-subtitle {
            font-family: 'VT323', monospace;
            color: #c0a878;
            font-size: 1.2rem;
            text-align: center;
            letter-spacing: 1px;
            margin-bottom: 2rem;
        }
        .roles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.25rem;
            width: 100%;
            max-width: 1100px;
            margin-bottom: 2rem;
        }
        .role-card {
            background: #f0dfa0;
            border: 4px solid #7a6010;
            box-shadow: 4px 4px 0 #7a6010, 8px 8px 0 rgba(0,0,0,.5);
            cursor: pointer;
            transition: transform .08s, box-shadow .08s;
            position: relative;
            padding: 1.25rem;
        }
        .role-card:hover { transform: translate(-2px,-2px); box-shadow: 6px 6px 0 #7a6010, 10px 10px 0 rgba(0,0,0,.5); }
        .role-card.selected {
            border-color: #f0d060;
            box-shadow: 4px 4px 0 #f0d060, 8px 8px 0 rgba(0,0,0,.5);
            background: #f8efc0;
        }
        .role-card input[type=radio] { display: none; }
        .role-icon { font-size: 2.5rem; display: block; text-align: center; margin-bottom: .5rem; }
        .role-name {
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a0e00;
            text-align: center;
            letter-spacing: 1px;
            margin-bottom: .25rem;
        }
        .role-desc {
            font-family: 'VT323', monospace;
            font-size: 1rem;
            color: #6b4e30;
            text-align: center;
            margin-bottom: .75rem;
        }
        .role-irl {
            font-family: 'Lora', serif;
            font-size: .75rem;
            color: #806018;
            text-align: center;
            font-style: italic;
            margin-bottom: 1rem;
            padding: .3rem .5rem;
            background: rgba(200,160,48,.15);
            border: 1px solid #c8a030;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
            margin-bottom: .75rem;
        }
        .stat-line {
            font-family: 'VT323', monospace;
            font-size: .95rem;
            color: #2d2010;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .stat-bar-bg {
            flex: 1;
            height: 6px;
            background: #c8a840;
            border: 1px solid #7a6010;
        }
        .stat-bar-fill { height: 100%; background: #2d2010; }
        .spells-list {
            border-top: 2px solid #c8a840;
            padding-top: .5rem;
            margin-top: .25rem;
        }
        .spells-title {
            font-family: 'Press Start 2P', monospace;
            font-size: .38rem;
            color: #7a6010;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: .4rem;
        }
        .spell-tag {
            display: inline-block;
            font-family: 'VT323', monospace;
            font-size: .85rem;
            padding: 1px 6px;
            border: 1px solid #7a6010;
            background: #e0c878;
            color: #1a0e00;
            margin: 2px;
        }
        .role-corner {
            position: absolute;
            top: 4px; right: 6px;
            font-size: .5rem;
            color: #c8a030;
        }
        /* Form section */
        .hero-form-section {
            background: #f0dfa0;
            border: 4px solid #7a6010;
            box-shadow: 4px 4px 0 #7a6010, 8px 8px 0 rgba(0,0,0,.5);
            padding: 1.5rem 2rem;
            width: 100%;
            max-width: 500px;
        }
        .hero-form-title {
            font-family: 'Cinzel', serif;
            font-size: 1rem;
            font-weight: 700;
            color: #1a0e00;
            text-align: center;
            letter-spacing: 1px;
            margin-bottom: 1rem;
            padding-bottom: .75rem;
            border-bottom: 2px solid #c8a840;
        }
        .rpg-input {
            width: 100%;
            background: #f8efc0;
            border: 2px solid #7a6010;
            border-radius: 0;
            padding: .5rem .75rem;
            font-family: 'Cinzel', serif;
            font-size: .9rem;
            color: #1a0e00;
            outline: none;
        }
        .rpg-input:focus { border-color: #c8a030; box-shadow: 0 0 0 3px rgba(200,160,48,.2); }
        .rpg-btn {
            width: 100%;
            background: #7a6010;
            border: 2px solid #c8a030;
            color: #f0d060;
            font-family: 'Press Start 2P', monospace;
            font-size: .5rem;
            padding: .85rem;
            cursor: pointer;
            letter-spacing: .5px;
            box-shadow: 2px 2px 0 #0a0804;
            transition: all .08s;
            margin-top: 1rem;
        }
        .rpg-btn:hover { background: #c8a030; color: #1a0e00; }
        .rpg-btn:active { transform: translate(2px,2px); box-shadow: none; }
        .selected-role-info {
            font-family: 'VT323', monospace;
            font-size: 1rem;
            color: #6b4e30;
            text-align: center;
            margin-bottom: .75rem;
            min-height: 1.5rem;
        }
        .error-msg {
            font-family: 'VT323', monospace;
            color: #8b1a1a;
            font-size: 1rem;
            text-align: center;
            margin-bottom: .5rem;
        }
    </style>
</head>
<body class="hero-page">

    <div class="hero-title">⚔ CHOISISSEZ VOTRE HÉROS ⚔</div>
    <div class="hero-subtitle">Votre rôle détermine vos stats et sorts — choisissez avec sagesse</div>

    @if($errors->any())
        <div class="error-msg mb-3">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('character.store') }}" id="heroForm">
        @csrf

        {{-- Grille des rôles --}}
        <div class="roles-grid">
            @foreach($roles as $key => $role)
            <label class="role-card" data-role="{{ $key }}" onclick="selectRole('{{ $key }}')">
                <input type="radio" name="role" value="{{ $key }}" {{ old('role') === $key ? 'checked' : '' }}>
                <span class="role-corner">◆</span>
                <span class="role-icon">{{ $role['icon'] }}</span>
                <div class="role-name">{{ $role['name'] }}</div>
                <div class="role-desc">{{ $role['desc'] }}</div>
                <div class="role-irl">⚡ IRL : {{ $role['irl'] }}</div>

                <div class="stats-grid">
                    @foreach(['force'=>'FOR','agilite'=>'AGI','intelligence'=>'INT','dexterite'=>'DEX','charisme'=>'CHA','sagesse'=>'SAG'] as $stat => $label)
                    <div class="stat-line">
                        <span style="width:28px;font-size:.8rem">{{ $label }}</span>
                        <div class="stat-bar-bg">
                            <div class="stat-bar-fill" style="width:{{ $role['stats'][$stat] * 10 }}%"></div>
                        </div>
                        <span style="width:18px;text-align:right">{{ $role['stats'][$stat] }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="spells-list">
                    <div class="spells-title">Sorts</div>
                    @foreach($role['spells'] as $spell)
                        <span class="spell-tag">{{ $spell }}</span>
                    @endforeach
                </div>
            </label>
            @endforeach
        </div>

        {{-- Formulaire nom + confirmation --}}
        <div class="hero-form-section">
            <div class="hero-form-title">⚔ Votre Héros</div>
            <div class="selected-role-info" id="selectedRoleInfo">Aucun rôle sélectionné</div>
            <div class="mb-3">
                <label style="font-family:'Cinzel',serif;font-size:.78rem;color:#1a0e00;font-weight:600;display:block;margin-bottom:4px">
                    Nom du Héros
                </label>
                <input type="text" name="hero_name" class="rpg-input"
                    placeholder="Entrez votre nom de héros..."
                    value="{{ old('hero_name') }}" maxlength="30" required>
            </div>
            <button type="submit" class="rpg-btn" id="submitBtn" disabled>
                ◆ COMMENCER L'ÉPOPÉE ◆
            </button>
        </div>
    </form>

    <script>
        const roles = @json(array_map(fn($r) => ['name'=>$r['name'],'icon'=>$r['icon']], $roles), JSON_UNESCAPED_UNICODE);

        function selectRole(key) {
            document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
            document.querySelector('[data-role="' + key + '"]').classList.add('selected');
            document.querySelector('[data-role="' + key + '"] input').checked = true;
            const r = roles[key];
            document.getElementById('selectedRoleInfo').textContent = r.icon + '  Rôle sélectionné : ' + r.name;
            document.getElementById('submitBtn').disabled = false;
        }

        // Restore previous selection
        const checkedRole = document.querySelector('input[name="role"]:checked');
        if (checkedRole) selectRole(checkedRole.value);
    </script>
</body>
</html>
