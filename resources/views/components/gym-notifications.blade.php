@php
    $flashKeys = ['success', 'status', 'error', 'warning', 'info'];
    $flashMessages = [];

    foreach ($flashKeys as $key) {
        if (session()->has($key)) {
            $flashMessages[] = [
                'type' => $key === 'status' ? 'success' : $key,
                'text' => session($key),
            ];
        }
    }
@endphp

@if (count($flashMessages) > 0 || $errors->any())
    <div id="gym-flash-stack" aria-live="polite" style="position: fixed; top: 1rem; inset-inline-end: 1rem; z-index: 9999; display: flex; flex-direction: column; gap: 0.6rem; max-width: min(92vw, 380px);">
        @foreach ($flashMessages as $msg)
            @php
                $boxStyle = match ($msg['type']) {
                    'error'   => 'background: rgba(127, 29, 29, 0.95); border-color: rgba(248, 113, 113, 0.55); color: #fecaca;',
                    'warning' => 'background: rgba(120, 53, 15, 0.95); border-color: rgba(251, 191, 36, 0.55); color: #fde68a;',
                    'info'    => 'background: rgba(30, 58, 138, 0.95); border-color: rgba(96, 165, 250, 0.55); color: #dbeafe;',
                    default   => 'background: rgba(20, 83, 45, 0.95); border-color: rgba(74, 222, 128, 0.55); color: #dcfce7;',
                };
                $autoDismiss = in_array($msg['type'], ['success', 'info'], true) ? '1' : '0';
            @endphp
            <div class="gym-flash-card" data-auto-dismiss="{{ $autoDismiss }}" style="display: flex; align-items: flex-start; justify-content: space-between; gap: 0.75rem; padding: 0.8rem 1rem; border-radius: 12px; border: 1px solid; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35); {{ $boxStyle }}">
                <span style="font-size: 0.92rem; line-height: 1.45; word-break: break-word;">{{ $msg['text'] }}</span>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Close" style="background: transparent; border: none; color: inherit; font-size: 1.15rem; line-height: 1; cursor: pointer; padding: 0 0.15rem;">&times;</button>
            </div>
        @endforeach

        @if ($errors->any())
            <div class="gym-flash-card" data-auto-dismiss="0" style="display: flex; align-items: flex-start; justify-content: space-between; gap: 0.75rem; padding: 0.8rem 1rem; border-radius: 12px; border: 1px solid rgba(248, 113, 113, 0.55); background: rgba(127, 29, 29, 0.95); color: #fecaca; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);">
                <ul style="margin: 0; padding-inline-start: 1.1rem; font-size: 0.88rem; line-height: 1.45;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Close" style="background: transparent; border: none; color: inherit; font-size: 1.15rem; line-height: 1; cursor: pointer; padding: 0 0.15rem;">&times;</button>
            </div>
        @endif
    </div>

    <script>
        (function () {
            document.querySelectorAll('#gym-flash-stack .gym-flash-card[data-auto-dismiss="1"]').forEach(function (card) {
                setTimeout(function () {
                    if (card && card.parentNode) {
                        card.remove();
                    }
                }, 4000);
            });
        })();
    </script>
@endif