@if ($revision && (int) auth()->id() === (int) $mission->requester_id && (int) $mission->current_version === (int) $revision->version && $mission->status === 'issued' && !$revision->received_at)
    <form method="POST" action="{{ route('missions.receive', ['missionId' => $mission->id]) }}">
        @csrf
        <input type="hidden" name="revision_id" value="{{ $revision->id }}">
        <label><input type="checkbox" name="acknowledged" value="1" required> تأیید می‌کنم که حکم مأموریت را دریافت کرده‌ام.</label>
        <button type="submit">دریافت حکم و امضا</button>
        @foreach ($errors->all() as $error)
            <div role="alert">{{ $error }}</div>
        @endforeach
    </form>
@endif
