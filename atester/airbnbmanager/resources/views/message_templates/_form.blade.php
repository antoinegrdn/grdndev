@csrf
<div class="mb-3"><label class="form-label">Titre</label><input class="form-control" name="title" value="{{ old('title', $messageTemplate->title) }}" required></div>
<div class="mb-3"><label class="form-label">Contenu</label><textarea class="form-control" name="content" rows="8" required>{{ old('content', $messageTemplate->content) }}</textarea></div>
<button class="btn btn-primary">Enregistrer</button><a href="{{ route('message-templates.index') }}" class="btn btn-outline-secondary">Retour</a>
