<x-mail::message>
# Beste {{ $data['name'] }},

Bedankt voor je inschrijving voor het nieuwe seizoen **{{ $data['season']->year }}**.<br>
We hebben je registratie als **{{ $data['type']->name }}** succesvol ontvangen.
U ontvangt later meer details over de betaling.

---

@if($data['remarks'])
<p>
<b>Opmerkingen:</b><br>
{!! nl2br(e($data['remarks'])) !!}
</p>
@endif

---

Als je vragen hebt, mag je ons altijd contacteren.

Met sportieve groeten,<br>
**TTC Westel**
</x-mail::message>



