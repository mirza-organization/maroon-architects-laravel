<h1>New enquiry - MARC Maroon Architects</h1>

<p>A visitor sent an enquiry from the contact page.</p>

<table cellpadding="6" cellspacing="0" border="1">
    <tr>
        <th align="left">Name</th>
        <td>{{ $enquiry->name }}</td>
    </tr>
    <tr>
        <th align="left">Phone or WhatsApp</th>
        <td>{{ $enquiry->phone }}</td>
    </tr>
    <tr>
        <th align="left">Email</th>
        <td>{{ $enquiry->email ?: '-' }}</td>
    </tr>
    <tr>
        <th align="left">Project type</th>
        <td>{{ $enquiry->project_type->value }}</td>
    </tr>
    <tr>
        <th align="left">Place</th>
        <td>{{ $enquiry->place }}</td>
    </tr>
    <tr>
        <th align="left">Size</th>
        <td>{{ $enquiry->size ?: '-' }}</td>
    </tr>
    <tr>
        <th align="left">Message</th>
        <td>{{ $enquiry->message ?: '-' }}</td>
    </tr>
    <tr>
        <th align="left">Agreement to be contacted</th>
        <td>{{ $enquiry->agreement ? 'Yes' : 'No' }}</td>
    </tr>
</table>
