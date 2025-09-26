<h1>Add Contact</h1>

<form action="{{ route('contacts.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Name" required>
    <input type="text" name="surname" placeholder="Surname" required>
    <input type="text" name="phone_number" placeholder="Phone Number" required>
    <input type="text" name="company" placeholder="Company">
    <button type="submit">Add</button>
</form>

<a href="{{ route('contacts.index') }}">Back</a>
