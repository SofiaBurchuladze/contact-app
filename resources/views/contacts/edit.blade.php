<h1>Edit Contact</h1>

<form action="{{ route('contacts.update', $contact) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $contact->name }}" required>
    <input type="text" name="surname" value="{{ $contact->surname }}" required>
    <input type="text" name="phone_number" value="{{ $contact->phone_number }}" required>
    <input type="text" name="company" value="{{ $contact->company }}">
    <button type="submit">Update</button>
</form>

<a href="{{ route('contacts.index') }}">Back</a>
