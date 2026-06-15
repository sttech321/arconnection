@if ($billable instanceof Laravel\Spark\Team)
    Hi {{ $billable->owner->name }}!
@else
    Hi {{ explode(' ', $billable->owner->name)[0] }}!
@endif

<br><br>

Thanks for your continued support.
<br>
We've attached a copy of the invoice for the ARGroup {{ $billable->name }} for your records.
<br>
Please let us know if you have any questions.

<br><br>

Thank you for choosing ARConnex

<br>

{{ $invoiceData['product'] }}

<br><br>
