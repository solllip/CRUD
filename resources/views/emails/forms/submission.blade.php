@php($labels = \App\Models\FormSubmission::fieldLabels())

<h2>Nuevo formulario de {{ $submission->typeLabel() }}</h2>
<p>Fecha: {{ $submission->created_at?->format('d/m/Y H:i') }}</p>

<table cellpadding="8" cellspacing="0" border="1" style="border-collapse: collapse; width: 100%;">
    @foreach(($submission->payload ?: []) as $field => $value)
        <tr>
            <th align="left" style="width: 220px;">{{ $labels[$field] ?? ucfirst(str_replace('_', ' ', $field)) }}</th>
            <td style="white-space: pre-line;">{{ $value }}</td>
        </tr>
    @endforeach
</table>
