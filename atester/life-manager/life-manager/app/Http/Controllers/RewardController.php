<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use App\Models\RewardClaim;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    private function household()
    {
        return auth()->user()->currentHousehold();
    }

    private function isParent(): bool
    {
        $household = $this->household();
        $pivot = $household->members()->where('user_id', auth()->id())->first()?->pivot;
        return $pivot && $pivot->role === 'parent';
    }

    // Vue enfant : catalogue des récompenses + mes points
    public function index()
    {
        $household = $this->household();
        $user      = auth()->user();

        $rewards = $household->rewards()
            ->where('is_active', true)
            ->orderBy('points_required')
            ->get();

        $myPoints = $household->members()
            ->where('user_id', $user->id)
            ->first()?->pivot->points_total ?? 0;

        $myClaims = RewardClaim::where('user_id', $user->id)
            ->whereHas('reward', fn($q) => $q->where('household_id', $household->id))
            ->with('reward')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('rewards.index', compact('rewards', 'myPoints', 'myClaims', 'household'));
    }

    // Vue parent : gérer les récompenses + valider les demandes
    public function manage()
    {
        abort_if(!$this->isParent(), 403);

        $household = $this->household();

        $rewards = $household->rewards()
            ->with(['claims' => fn($q) => $q->where('status', 'pending')->with('user')])
            ->orderBy('points_required')
            ->get();

        $pendingClaims = RewardClaim::whereHas('reward', fn($q) => $q->where('household_id', $household->id))
            ->where('status', 'pending')
            ->with(['reward', 'user'])
            ->orderBy('created_at')
            ->get();

        $members = $household->members;

        return view('rewards.manage', compact('rewards', 'pendingClaims', 'members', 'household'));
    }

    // Créer une récompense (parent)
    public function store(Request $request)
    {
        abort_if(!$this->isParent(), 403);

        $data = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string|max:500',
            'icon'            => 'required|string|max:10',
            'points_required' => 'required|integer|min:1|max:10000',
        ]);

        $data['household_id'] = $this->household()->id;
        $data['created_by']   = auth()->id();

        Reward::create($data);

        return back()->with('success', 'Récompense créée !');
    }

    public function update(Request $request, Reward $reward)
    {
        abort_if(!$this->isParent(), 403);
        abort_if($reward->household_id !== $this->household()->id, 403);

        $data = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string|max:500',
            'icon'            => 'required|string|max:10',
            'points_required' => 'required|integer|min:1',
            'is_active'       => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        $reward->update($data);

        return back()->with('success', 'Récompense mise à jour.');
    }

    public function destroy(Reward $reward)
    {
        abort_if(!$this->isParent(), 403);
        abort_if($reward->household_id !== $this->household()->id, 403);
        $reward->delete();

        return back()->with('success', 'Récompense supprimée.');
    }

    // Enfant réclame une récompense
    public function claim(Reward $reward)
    {
        abort_if($reward->household_id !== $this->household()->id, 403);

        $household = $this->household();
        $user      = auth()->user();

        $myPoints = $household->members()->where('user_id', $user->id)->first()?->pivot->points_total ?? 0;

        if ($myPoints < $reward->points_required) {
            return back()->withErrors(['error' => 'Pas assez de points pour cette récompense.']);
        }

        // Vérifier qu'il n'y a pas déjà une demande en attente
        $existing = RewardClaim::where('reward_id', $reward->id)
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();

        if ($existing) {
            return back()->withErrors(['error' => 'Une demande est déjà en attente pour cette récompense.']);
        }

        RewardClaim::create([
            'reward_id' => $reward->id,
            'user_id'   => $user->id,
            'status'    => 'pending',
        ]);

        return back()->with('success', 'Demande envoyée ! Un parent doit valider.');
    }

    // Parent approuve ou refuse
    public function approveClaim(Request $request, RewardClaim $claim)
    {
        abort_if(!$this->isParent(), 403);
        abort_if($claim->reward->household_id !== $this->household()->id, 403);

        $data = $request->validate([
            'action' => 'required|in:approve,reject',
            'note'   => 'nullable|string|max:255',
        ]);

        if ($data['action'] === 'approve') {
            // Déduire les points
            $this->household()->members()->updateExistingPivot($claim->user_id, [
                'points_total' => \DB::raw("GREATEST(0, points_total - {$claim->reward->points_required})"),
            ]);
            $claim->update(['status' => 'approved', 'approved_by' => auth()->id(), 'note' => $data['note']]);
            return back()->with('success', '🎉 Récompense accordée à ' . $claim->user->name . ' !');
        }

        $claim->update(['status' => 'rejected', 'approved_by' => auth()->id(), 'note' => $data['note']]);

        return back()->with('success', 'Demande refusée.');
    }

    // Parent ajoute/retire des points manuellement
    public function adjustPoints(Request $request, $userId)
    {
        abort_if(!$this->isParent(), 403);

        $data = $request->validate([
            'points' => 'required|integer',
            'reason' => 'nullable|string|max:255',
        ]);

        $household = $this->household();
        $member = $household->members()->where('user_id', $userId)->first();
        abort_if(!$member, 404);

        $current = $member->pivot->points_total;
        $new = max(0, $current + $data['points']);

        $household->members()->updateExistingPivot($userId, ['points_total' => $new]);

        $action = $data['points'] >= 0 ? 'ajoutés' : 'retirés';
        return back()->with('success', abs($data['points']) . ' points ' . $action . ' pour ' . $member->name . '.');
    }
}
