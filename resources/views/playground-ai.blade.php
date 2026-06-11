<form method ="GET">
    <textarea name="prompt" rows="6"></textarea>
    <button>Submit</button>
</form>

@if (isset($response))
{{ $response }}
@endif